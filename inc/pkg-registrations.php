<?php
/**
 * ============================================================
 *  PACKAGE REGISTRATIONS — Admin Dashboard
 *  Paste this ENTIRE file into functions.php
 *  OR paste below the existing package-cpt.php code.
 *
 *  Features:
 *  - Updated form with country selector (20 Asia + Other)
 *  - Custom DB table for registrations
 *  - Admin menu: Package Registrations
 *  - Data table with search, filter, pagination
 *  - Single view modal
 *  - Delete (single + bulk)
 *  - Status management (New / Contacted / Confirmed / Cancelled)
 *  - Export CSV
 * ============================================================
 */

if ( ! defined( 'ABSPATH' ) ) exit;

global $wpdb;
define( 'PKG_REG_TABLE', $wpdb->prefix . 'pkg_registrations' );


/* ============================================================
   1. CREATE DB TABLE ON INIT
   ============================================================ */

add_action( 'init', 'pkg_maybe_create_table' );

function pkg_maybe_create_table() {
    global $wpdb;
    $table   = PKG_REG_TABLE;
    $charset = $wpdb->get_charset_collate();

    if ( $wpdb->get_var("SHOW TABLES LIKE '{$table}'") !== $table ) {
        $sql = "CREATE TABLE {$table} (
            id           BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            pkg_id       BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
            pkg_title    VARCHAR(255) NOT NULL DEFAULT '',
            patient_name VARCHAR(255) NOT NULL DEFAULT '',
            email        VARCHAR(255) NOT NULL DEFAULT '',
            phone        VARCHAR(100) NOT NULL DEFAULT '',
            country      VARCHAR(100) NOT NULL DEFAULT '',
            travel_date  DATE         DEFAULT NULL,
            patients     VARCHAR(20)  NOT NULL DEFAULT '1',
            medical_notes TEXT        DEFAULT NULL,
            status       VARCHAR(30)  NOT NULL DEFAULT 'new',
            submitted_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY pkg_id (pkg_id),
            KEY status (status),
            KEY submitted_at (submitted_at)
        ) {$charset};";
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql );
    }
}


/* ============================================================
   2. AJAX — REGISTRATION HANDLER (replaces old one)
   ============================================================ */

/* Remove old handlers if they exist */
remove_action( 'wp_ajax_pkg_register',        'pkg_handle_registration' );
remove_action( 'wp_ajax_nopriv_pkg_register', 'pkg_handle_registration' );

add_action( 'wp_ajax_pkg_register',        'pkg_handle_registration_v2' );
add_action( 'wp_ajax_nopriv_pkg_register', 'pkg_handle_registration_v2' );

function pkg_handle_registration_v2() {
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'pkg_register' ) ) {
        wp_send_json_error( ['message' => 'Invalid request.'] );
    }

    global $wpdb;

    $patient_name  = sanitize_text_field( $_POST['patient_name']  ?? '' );
    $email         = sanitize_email(      $_POST['email']         ?? '' );
    $phone         = sanitize_text_field( $_POST['phone']         ?? '' );
    $country       = sanitize_text_field( $_POST['country']       ?? '' );
    $travel_date   = sanitize_text_field( $_POST['travel_date']   ?? '' );
    $patients      = sanitize_text_field( $_POST['patients']      ?? '1' );
    $medical_notes = sanitize_textarea_field( $_POST['message']   ?? '' );
    $pkg_title     = sanitize_text_field( $_POST['pkg_title']     ?? '' );
    $pkg_id        = absint( $_POST['pkg_id'] ?? 0 );

    if ( ! $patient_name || ! $email || ! $phone ) {
        wp_send_json_error( ['message' => 'Required fields missing.'] );
    }

    /* ── Insert into DB ──────────────────────────────────── */
    $inserted = $wpdb->insert(
        PKG_REG_TABLE,
        [
            'pkg_id'        => $pkg_id,
            'pkg_title'     => $pkg_title,
            'patient_name'  => $patient_name,
            'email'         => $email,
            'phone'         => $phone,
            'country'       => $country,
            'travel_date'   => $travel_date ?: null,
            'patients'      => $patients,
            'medical_notes' => $medical_notes,
            'status'        => 'new',
            'submitted_at'  => current_time('mysql'),
        ],
        [ '%d','%s','%s','%s','%s','%s','%s','%s','%s','%s','%s' ]
    );

    if ( ! $inserted ) {
        wp_send_json_error( ['message' => 'Failed to save registration.'] );
    }

    /* ── Email admin ─────────────────────────────────────── */
    $to      = get_option('admin_email');
    $subject = "New Package Registration: {$pkg_title}";
    $body    = "New registration received.\n\nPackage: {$pkg_title}\nPatient: {$patient_name}\nEmail: {$email}\nPhone: {$phone}\nCountry: {$country}\nTravel Date: {$travel_date}\nPatients: {$patients}\n\nMedical Notes:\n{$medical_notes}\n\nSubmitted: " . current_time('mysql');
    wp_mail( $to, $subject, $body, [ 'Content-Type: text/plain; charset=UTF-8', "Reply-To: {$patient_name} <{$email}>" ] );

    /* ── Auto-reply ──────────────────────────────────────── */
    if ( $email ) {
        $reply = "Dear {$patient_name},\n\nThank you for registering for the {$pkg_title} package. Our team will contact you within 24 hours.\n\nYour Details:\n- Package: {$pkg_title}\n- Country: {$country}\n- Travel Date: {$travel_date}\n- Patients: {$patients}\n\nBest regards,\n" . get_bloginfo('name');
        wp_mail( $email, "Your Registration for {$pkg_title} is Received", $reply );
    }

    wp_send_json_success( ['message' => 'Registration submitted successfully.', 'id' => $wpdb->insert_id] );
}


/* ============================================================
   3. AJAX — STATUS UPDATE
   ============================================================ */

add_action( 'wp_ajax_pkg_update_status', 'pkg_update_status' );

function pkg_update_status() {
    check_ajax_referer( 'pkg_admin_nonce', 'nonce' );
    if ( ! current_user_can('manage_options') ) wp_send_json_error();

    global $wpdb;
    $id     = absint( $_POST['id']     ?? 0 );
    $status = sanitize_text_field( $_POST['status'] ?? 'new' );
    $valid  = ['new','contacted','confirmed','cancelled'];
    if ( ! in_array($status,$valid,true) ) wp_send_json_error();

    $wpdb->update( PKG_REG_TABLE, ['status'=>$status], ['id'=>$id], ['%s'], ['%d'] );
    wp_send_json_success();
}


/* ============================================================
   4. AJAX — DELETE (single + bulk)
   ============================================================ */

add_action( 'wp_ajax_pkg_delete_reg', 'pkg_delete_reg' );

function pkg_delete_reg() {
    check_ajax_referer( 'pkg_admin_nonce', 'nonce' );
    if ( ! current_user_can('manage_options') ) wp_send_json_error();

    global $wpdb;
    $ids = array_map('absint', (array)($_POST['ids'] ?? []));
    if ( empty($ids) ) wp_send_json_error(['message'=>'No IDs.']);

    $placeholders = implode(',', array_fill(0,count($ids),'%d'));
    $wpdb->query( $wpdb->prepare("DELETE FROM " . PKG_REG_TABLE . " WHERE id IN ({$placeholders})", ...$ids) );
    wp_send_json_success(['deleted'=>count($ids)]);
}


/* ============================================================
   5. AJAX — EXPORT CSV
   ============================================================ */

add_action( 'admin_post_pkg_export_csv', 'pkg_export_csv' );

function pkg_export_csv() {
    if ( ! current_user_can('manage_options') ) wp_die('Forbidden');
    check_admin_referer('pkg_export_csv');

    global $wpdb;
    $rows = $wpdb->get_results("SELECT * FROM " . PKG_REG_TABLE . " ORDER BY submitted_at DESC", ARRAY_A);

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=package-registrations-' . date('Y-m-d') . '.csv');

    $out = fopen('php://output','w');
    fputcsv($out,['ID','Package','Patient Name','Email','Phone','Country','Travel Date','Patients','Medical Notes','Status','Submitted']);
    foreach ($rows as $r) {
        fputcsv($out,[
            $r['id'],$r['pkg_title'],$r['patient_name'],
            $r['email'],$r['phone'],$r['country'],
            $r['travel_date'],$r['patients'],
            $r['medical_notes'],$r['status'],$r['submitted_at'],
        ]);
    }
    fclose($out);
    exit;
}


/* ============================================================
   6. ADMIN MENU
   ============================================================ */

add_action( 'admin_menu', 'pkg_add_admin_menu' );

function pkg_add_admin_menu() {
    add_menu_page(
        'Package Registrations',
        'Pkg Registrations',
        'manage_options',
        'pkg-registrations',
        'pkg_registrations_page',
        'dashicons-groups',
        6
    );
}


/* ============================================================
   7. ADMIN PAGE RENDERER
   ============================================================ */

function pkg_registrations_page() {
    global $wpdb;

    $table      = PKG_REG_TABLE;
    $nonce      = wp_create_nonce('pkg_admin_nonce');
    $export_url = wp_nonce_url( admin_url('admin-post.php?action=pkg_export_csv'), 'pkg_export_csv' );

    /* ── Filters ─────────────────────────────────────────── */
    $search  = sanitize_text_field( $_GET['s']      ?? '' );
    $fstatus = sanitize_text_field( $_GET['status'] ?? '' );
    $fpkg    = absint( $_GET['pkg_id'] ?? 0 );
    $page    = max(1, absint($_GET['paged'] ?? 1));
    $per     = 20;
    $offset  = ($page - 1) * $per;

    /* ── Build WHERE ─────────────────────────────────────── */
    $where   = 'WHERE 1=1';
    $params  = [];
    if ($search) {
        $like    = '%' . $wpdb->esc_like($search) . '%';
        $where  .= ' AND (patient_name LIKE %s OR email LIKE %s OR phone LIKE %s OR pkg_title LIKE %s)';
        $params  = array_merge($params, [$like,$like,$like,$like]);
    }
    if ($fstatus) { $where .= ' AND status = %s'; $params[] = $fstatus; }
    if ($fpkg)    { $where .= ' AND pkg_id = %d'; $params[] = $fpkg; }

    $count_sql = "SELECT COUNT(*) FROM {$table} {$where}";
    $data_sql  = "SELECT * FROM {$table} {$where} ORDER BY submitted_at DESC LIMIT %d OFFSET %d";
    $params_p  = array_merge($params, [$per, $offset]);

    $total = $params ? $wpdb->get_var($wpdb->prepare($count_sql,...$params)) : $wpdb->get_var("SELECT COUNT(*) FROM {$table}");
    $rows  = $params_p ? $wpdb->get_results($wpdb->prepare($data_sql,...$params_p)) : $wpdb->get_results("SELECT * FROM {$table} ORDER BY submitted_at DESC LIMIT {$per} OFFSET {$offset}");

    $pages = ceil($total / $per);

    /* ── Stats ───────────────────────────────────────────── */
    $stats = $wpdb->get_results("SELECT status, COUNT(*) as cnt FROM {$table} GROUP BY status", OBJECT_K);
    $stat_new  = $stats['new']->cnt        ?? 0;
    $stat_cont = $stats['contacted']->cnt  ?? 0;
    $stat_conf = $stats['confirmed']->cnt  ?? 0;
    $stat_canc = $stats['cancelled']->cnt  ?? 0;

    /* ── Packages list for filter ────────────────────────── */
    $pkg_list = get_posts(['post_type'=>'package','post_status'=>'publish','numberposts'=>-1,'orderby'=>'title','order'=>'ASC']);

    /* ── Status config ───────────────────────────────────── */
    $status_cfg = [
        'new'       => ['label'=>'New',       'color'=>'#2271b1','bg'=>'#e8f0fb'],
        'contacted' => ['label'=>'Contacted', 'color'=>'#996800','bg'=>'#fcf9e8'],
        'confirmed' => ['label'=>'Confirmed', 'color'=>'#00693c','bg'=>'#edfaef'],
        'cancelled' => ['label'=>'Cancelled', 'color'=>'#d63638','bg'=>'#fce8e8'],
    ];

    /* ── Single view row (from JS click) ─────────────────── */
    $view_id = absint($_GET['view'] ?? 0);
    $vrow    = $view_id ? $wpdb->get_row($wpdb->prepare("SELECT * FROM {$table} WHERE id=%d",$view_id)) : null;

    ?>
    <style>
    /* ── Admin Dashboard Styles ─────────────────────────── */
    .pkg-admin-wrap { max-width:1400px; }
    .pkg-admin-header {
        display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:12px; margin-bottom:24px;
    }
    .pkg-admin-title { font-size:22px; font-weight:800; color:#1d2327; display:flex; align-items:center; gap:10px; }
    .pkg-admin-title span { font-size:13px; font-weight:500; color:#6b7280; background:#f0f0f1; padding:3px 10px; border-radius:20px; }

    .pkg-stat-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:28px; }
    .pkg-stat-card {
        background:#fff; border:1px solid #e5e7eb; border-radius:10px;
        padding:18px 20px; display:flex; align-items:center; gap:14px;
        box-shadow:0 1px 4px rgba(0,0,0,.05);
    }
    .pkg-stat-icon { width:42px; height:42px; border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
    .pkg-stat-icon .dashicons { font-size:20px; width:20px; height:20px; line-height:1; }
    .pkg-stat-num  { font-size:26px; font-weight:900; color:#1d2327; line-height:1; }
    .pkg-stat-label{ font-size:12px; color:#6b7280; font-weight:600; margin-top:2px; }

    .pkg-toolbar {
        display:flex; align-items:center; gap:10px; flex-wrap:wrap;
        background:#fff; border:1px solid #e5e7eb; border-radius:8px;
        padding:14px 16px; margin-bottom:16px;
    }
    .pkg-toolbar input[type=text],
    .pkg-toolbar select {
        border:1px solid #c3c4c7; border-radius:5px; padding:7px 10px;
        font-size:13px; color:#1d2327; background:#fff; outline:none;
    }
    .pkg-toolbar input[type=text] { width:240px; }
    .pkg-toolbar input[type=text]:focus,
    .pkg-toolbar select:focus { border-color:#2271b1; box-shadow:0 0 0 1px #2271b1; }
    .pkg-toolbar-spacer { flex:1; }

    /* Table */
    .pkg-table-wrap { background:#fff; border:1px solid #e5e7eb; border-radius:10px; overflow:hidden; box-shadow:0 1px 4px rgba(0,0,0,.05); }
    .pkg-table { width:100%; border-collapse:collapse; font-size:13px; }
    .pkg-table th { background:#f9fafb; border-bottom:1px solid #e5e7eb; padding:11px 14px; text-align:left; font-weight:700; color:#374151; font-size:11.5px; text-transform:uppercase; letter-spacing:.4px; white-space:nowrap; }
    .pkg-table th:first-child,.pkg-table td:first-child { padding-left:16px; }
    .pkg-table td { padding:12px 14px; border-bottom:1px solid #f3f4f6; color:#1d2327; vertical-align:middle; }
    .pkg-table tr:last-child td { border-bottom:none; }
    .pkg-table tr:hover td { background:#f9fafb; }
    .pkg-table tr.selected td { background:#eff6ff; }

    .pkg-cb { width:15px; height:15px; accent-color:#214081; cursor:pointer; }

    /* Status badge */
    .pkg-status { display:inline-flex; align-items:center; gap:5px; font-size:11.5px; font-weight:700; padding:3px 10px; border-radius:20px; white-space:nowrap; }
    .pkg-status-dot { width:6px; height:6px; border-radius:50%; background:currentColor; }

    /* Status select inline */
    .pkg-status-sel { font-size:12px; border:1px solid #e5e7eb; border-radius:5px; padding:3px 6px; background:#fff; cursor:pointer; color:#1d2327; }
    .pkg-status-sel:focus { border-color:#2271b1; outline:none; }

    /* Action btns */
    .pkg-action-btns { display:flex; gap:6px; align-items:center; }
    .pkg-btn-view { background:#EEF3FB; border:none; color:#214081; border-radius:5px; padding:5px 10px; font-size:12px; font-weight:600; cursor:pointer; display:flex; align-items:center; gap:4px; }
    .pkg-btn-view:hover { background:#dde8fa; }
    .pkg-btn-del  { background:#fce8e8; border:none; color:#d63638; border-radius:5px; padding:5px 10px; font-size:12px; font-weight:600; cursor:pointer; display:flex; align-items:center; gap:4px; }
    .pkg-btn-del:hover { background:#f8b8b8; }

    /* Bulk actions */
    .pkg-bulk-bar {
        display:none; align-items:center; gap:10px; padding:10px 16px;
        background:#eff6ff; border-bottom:1px solid #dbeafe;
        font-size:13px; color:#214081; font-weight:600;
    }
    .pkg-bulk-bar.visible { display:flex; }
    .pkg-bulk-del { background:#d63638; color:#fff; border:none; border-radius:5px; padding:6px 14px; font-size:12px; font-weight:700; cursor:pointer; }

    /* Pagination */
    .pkg-pagination { display:flex; align-items:center; gap:6px; padding:14px 16px; border-top:1px solid #e5e7eb; background:#f9fafb; flex-wrap:wrap; }
    .pkg-page-info { font-size:12px; color:#6b7280; flex:1; }
    .pkg-page-btn  { display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; border-radius:6px; border:1px solid #e5e7eb; background:#fff; color:#1d2327; font-size:13px; text-decoration:none; font-weight:600; }
    .pkg-page-btn:hover { border-color:#214081; color:#214081; }
    .pkg-page-btn.active { background:#214081; border-color:#214081; color:#fff; }
    .pkg-page-btn.disabled { opacity:.4; pointer-events:none; }

    /* Empty state */
    .pkg-empty-row td { text-align:center; padding:48px; color:#6b7280; }
    .pkg-empty-row .dashicons { font-size:36px; width:36px; height:36px; color:#d1d5db; display:block; margin:0 auto 12px; }

    /* ── MODAL ── */
    .pkg-modal-overlay {
        display:none; position:fixed; inset:0; z-index:99999;
        background:rgba(0,0,0,.55); align-items:center; justify-content:center; padding:20px;
    }
    .pkg-modal-overlay.open { display:flex; }
    .pkg-modal {
        background:#fff; border-radius:12px; width:100%; max-width:640px;
        max-height:90vh; overflow-y:auto; box-shadow:0 24px 80px rgba(0,0,0,.35);
        animation:pkModalIn .25s ease;
    }
    @keyframes pkModalIn { from{opacity:0;transform:scale(.95)} to{opacity:1;transform:scale(1)} }
    .pkg-modal-head {
        display:flex; align-items:center; justify-content:space-between;
        padding:20px 24px; border-bottom:1px solid #e5e7eb;
        position:sticky; top:0; background:#fff; z-index:1;
    }
    .pkg-modal-head h2 { font-size:17px; font-weight:800; color:#1d2327; }
    .pkg-modal-close { background:none; border:none; font-size:22px; cursor:pointer; color:#6b7280; line-height:1; padding:2px 6px; border-radius:5px; }
    .pkg-modal-close:hover { background:#f3f4f6; color:#1d2327; }
    .pkg-modal-body { padding:24px; }

    .pkg-detail-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
    .pkg-detail-item { display:flex; flex-direction:column; gap:3px; }
    .pkg-detail-item.full { grid-column:1/-1; }
    .pkg-detail-label { font-size:10.5px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; color:#6b7280; }
    .pkg-detail-value { font-size:14px; color:#1d2327; font-weight:600; word-break:break-word; }
    .pkg-detail-notes { background:#f9fafb; border:1px solid #e5e7eb; border-radius:8px; padding:14px; font-size:13px; color:#374151; line-height:1.6; white-space:pre-wrap; margin-top:4px; }
    .pkg-modal-footer { padding:16px 24px; border-top:1px solid #e5e7eb; display:flex; gap:10px; align-items:center; justify-content:flex-end; background:#f9fafb; border-radius:0 0 12px 12px; }
    .pkg-modal-del { background:#d63638; color:#fff; border:none; border-radius:7px; padding:8px 18px; font-size:13px; font-weight:700; cursor:pointer; }
    .pkg-modal-del:hover { background:#b52a2a; }

    /* Responsive */
    @media(max-width:900px){
        .pkg-stat-grid{grid-template-columns:1fr 1fr;}
        .pkg-detail-grid{grid-template-columns:1fr;}
    }
    @media(max-width:600px){
        .pkg-stat-grid{grid-template-columns:1fr;}
        .pkg-toolbar input[type=text]{width:160px;}
    }
    </style>

    <div class="wrap pkg-admin-wrap">

        <!-- Header -->
        <div class="pkg-admin-header">
            <div class="pkg-admin-title">
                <span class="dashicons dashicons-groups" style="font-size:24px;color:#214081;"></span>
                Package Registrations
                <span><?php echo number_format($total); ?> total</span>
            </div>
            <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                <a href="<?php echo esc_url($export_url); ?>" class="button button-secondary">
                    <span class="dashicons dashicons-download" style="margin-top:2px;"></span>
                    Export CSV
                </a>
            </div>
        </div>

        <!-- Stats -->
        <div class="pkg-stat-grid">
            <?php
            $stat_cards = [
                ['count'=>$total,     'label'=>'Total',     'icon'=>'dashicons-clipboard', 'ic_bg'=>'#EEF3FB','ic_color'=>'#214081'],
                ['count'=>$stat_new,  'label'=>'New',       'icon'=>'dashicons-bell',      'ic_bg'=>'#eff6ff', 'ic_color'=>'#2271b1'],
                ['count'=>$stat_conf, 'label'=>'Confirmed', 'icon'=>'dashicons-yes-alt',   'ic_bg'=>'#edfaef', 'ic_color'=>'#00693c'],
                ['count'=>$stat_canc, 'label'=>'Cancelled', 'icon'=>'dashicons-dismiss',   'ic_bg'=>'#fce8e8', 'ic_color'=>'#d63638'],
            ];
            foreach ($stat_cards as $sc) : ?>
            <div class="pkg-stat-card">
                <div class="pkg-stat-icon" style="background:<?php echo $sc['ic_bg']; ?>">
                    <span class="dashicons <?php echo $sc['icon']; ?>" style="color:<?php echo $sc['ic_color']; ?>"></span>
                </div>
                <div>
                    <div class="pkg-stat-num"><?php echo number_format($sc['count']); ?></div>
                    <div class="pkg-stat-label"><?php echo $sc['label']; ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Toolbar -->
        <form method="get" action="" id="pkFilterForm">
            <input type="hidden" name="page" value="pkg-registrations">
            <div class="pkg-toolbar">
                <input type="text" name="s" value="<?php echo esc_attr($search); ?>"
                       placeholder="Search name, email, phone…">
                <select name="status" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <?php foreach ($status_cfg as $sk => $sv) : ?>
                    <option value="<?php echo $sk; ?>" <?php selected($fstatus,$sk); ?>>
                        <?php echo $sv['label']; ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <select name="pkg_id" onchange="this.form.submit()">
                    <option value="">All Packages</option>
                    <?php foreach ($pkg_list as $pl) : ?>
                    <option value="<?php echo $pl->ID; ?>" <?php selected($fpkg,$pl->ID); ?>>
                        <?php echo esc_html(wp_trim_words($pl->post_title,5,'…')); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="button">Search</button>
                <?php if ($search || $fstatus || $fpkg) : ?>
                <a href="<?php echo admin_url('admin.php?page=pkg-registrations'); ?>" class="button">Clear</a>
                <?php endif; ?>
                <div class="pkg-toolbar-spacer"></div>
                <span style="font-size:12px;color:#6b7280;">Showing <?php echo count($rows); ?> of <?php echo $total; ?></span>
            </div>
        </form>

        <!-- Bulk action bar -->
        <div class="pkg-bulk-bar" id="pkBulkBar">
            <span id="pkBulkCount">0 selected</span>
            <button class="pkg-bulk-del" onclick="pkBulkDelete()">
                <span class="dashicons dashicons-trash" style="font-size:13px;width:13px;height:13px;line-height:1;margin-right:4px;"></span>
                Delete Selected
            </button>
            <button class="button" onclick="pkClearSelection()">Cancel</button>
        </div>

        <!-- Table -->
        <div class="pkg-table-wrap">
            <table class="pkg-table">
                <thead>
                    <tr>
                        <th><input type="checkbox" class="pkg-cb" id="pkSelectAll" onclick="pkToggleAll(this)"></th>
                        <th>#</th>
                        <th>Patient</th>
                        <th>Contact</th>
                        <th>Country</th>
                        <th>Package</th>
                        <th>Travel Date</th>
                        <th>Patients</th>
                        <th>Status</th>
                        <th>Submitted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($rows)) : ?>
                <tr class="pkg-empty-row">
                    <td colspan="11">
                        <span class="dashicons dashicons-groups"></span>
                        No registrations found.
                    </td>
                </tr>
                <?php else : ?>
                <?php foreach ($rows as $r) :
                    $sc = $status_cfg[$r->status] ?? $status_cfg['new'];
                ?>
                <tr id="row-<?php echo $r->id; ?>">
                    <td><input type="checkbox" class="pkg-cb pkg-row-cb" value="<?php echo $r->id; ?>" onchange="pkRowSelect(this)"></td>
                    <td style="color:#6b7280;font-size:12px;">#<?php echo $r->id; ?></td>
                    <td>
                        <strong><?php echo esc_html($r->patient_name); ?></strong>
                    </td>
                    <td>
                        <div><?php echo esc_html($r->email); ?></div>
                        <div style="font-size:12px;color:#6b7280;"><?php echo esc_html($r->phone); ?></div>
                    </td>
                    <td><?php echo esc_html($r->country ?: '—'); ?></td>
                    <td style="max-width:160px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        <?php echo esc_html($r->pkg_title); ?>
                    </td>
                    <td><?php echo $r->travel_date ? date('M j, Y',strtotime($r->travel_date)) : '—'; ?></td>
                    <td style="text-align:center;"><?php echo esc_html($r->patients); ?></td>
                    <td>
                        <select class="pkg-status-sel" onchange="pkUpdateStatus(<?php echo $r->id; ?>,this.value)"
                                style="background:<?php echo $sc['bg']; ?>;color:<?php echo $sc['color']; ?>;border-color:<?php echo $sc['color']; ?>20;">
                            <?php foreach ($status_cfg as $sk => $sv) : ?>
                            <option value="<?php echo $sk; ?>" <?php selected($r->status,$sk); ?>>
                                <?php echo $sv['label']; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td style="font-size:12px;color:#6b7280;white-space:nowrap;">
                        <?php echo date('M j, Y',strtotime($r->submitted_at)); ?><br>
                        <?php echo date('g:i A',strtotime($r->submitted_at)); ?>
                    </td>
                    <td>
                        <div class="pkg-action-btns">
                            <button class="pkg-btn-view" onclick="pkViewReg(<?php echo $r->id; ?>)">
                                <span class="dashicons dashicons-visibility" style="font-size:13px;width:13px;height:13px;line-height:1;"></span>
                                View
                            </button>
                            <button class="pkg-btn-del" onclick="pkDeleteOne(<?php echo $r->id; ?>)">
                                <span class="dashicons dashicons-trash" style="font-size:13px;width:13px;height:13px;line-height:1;"></span>
                                Del
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>

            <!-- Pagination -->
            <?php if ($pages > 1) : ?>
            <div class="pkg-pagination">
                <div class="pkg-page-info">
                    Page <?php echo $page; ?> of <?php echo $pages; ?> &nbsp;·&nbsp;
                    <?php echo number_format($total); ?> total registrations
                </div>
                <?php
                $base_url = add_query_arg(array_filter(['page'=>'pkg-registrations','s'=>$search,'status'=>$fstatus,'pkg_id'=>$fpkg]), admin_url('admin.php'));
                // Prev
                $prev_class = $page <= 1 ? ' disabled' : '';
                echo '<a class="pkg-page-btn'.$prev_class.'" href="'.add_query_arg('paged',$page-1,$base_url).'">‹</a>';
                // Pages
                $start = max(1,$page-2); $end = min($pages,$page+2);
                if ($start > 1) echo '<a class="pkg-page-btn" href="'.add_query_arg('paged',1,$base_url).'">1</a>';
                if ($start > 2) echo '<span style="color:#6b7280;padding:0 4px;">…</span>';
                for ($p=$start;$p<=$end;$p++) {
                    $active = $p==$page?' active':'';
                    echo '<a class="pkg-page-btn'.$active.'" href="'.add_query_arg('paged',$p,$base_url).'">'.$p.'</a>';
                }
                if ($end < $pages-1) echo '<span style="color:#6b7280;padding:0 4px;">…</span>';
                if ($end < $pages) echo '<a class="pkg-page-btn" href="'.add_query_arg('paged',$pages,$base_url).'">'.$pages.'</a>';
                // Next
                $next_class = $page >= $pages ? ' disabled' : '';
                echo '<a class="pkg-page-btn'.$next_class.'" href="'.add_query_arg('paged',$page+1,$base_url).'">›</a>';
                ?>
            </div>
            <?php endif; ?>
        </div>

    </div><!-- .wrap -->


    <!-- ── SINGLE VIEW MODAL ──────────────────────────── -->
    <div class="pkg-modal-overlay" id="pkModal">
        <div class="pkg-modal" id="pkModalContent">
            <div class="pkg-modal-head">
                <h2 id="pkModalTitle">Registration Details</h2>
                <button class="pkg-modal-close" onclick="pkCloseModal()">&#215;</button>
            </div>
            <div class="pkg-modal-body" id="pkModalBody">
                <p style="text-align:center;color:#6b7280;padding:24px 0;">Loading…</p>
            </div>
            <div class="pkg-modal-footer">
                <button class="button button-secondary" onclick="pkCloseModal()">Close</button>
                <button class="pkg-modal-del" id="pkModalDelBtn" onclick="">Delete</button>
            </div>
        </div>
    </div>


    <!-- ── REGISTRATIONS DATA (JSON for modal) ────────── -->
    <?php
    /* Pass all visible rows to JS for instant modal rendering */
    $rows_json = [];
    foreach ($rows as $r) {
        $rows_json[$r->id] = [
            'id'           => $r->id,
            'pkg_title'    => $r->pkg_title,
            'patient_name' => $r->patient_name,
            'email'        => $r->email,
            'phone'        => $r->phone,
            'country'      => $r->country,
            'travel_date'  => $r->travel_date,
            'patients'     => $r->patients,
            'medical_notes'=> $r->medical_notes,
            'status'       => $r->status,
            'submitted_at' => $r->submitted_at,
        ];
    }
    ?>
    <script>
    var PKG_NONCE = '<?php echo esc_js($nonce); ?>';
    var PKG_AJAX  = '<?php echo esc_js(admin_url("admin-ajax.php")); ?>';
    var PKG_ROWS  = <?php echo wp_json_encode($rows_json); ?>;

    var STATUS_LABELS = {
        new:'New', contacted:'Contacted', confirmed:'Confirmed', cancelled:'Cancelled'
    };
    var STATUS_COLORS = {
        new:{color:'#2271b1',bg:'#e8f0fb'},
        contacted:{color:'#996800',bg:'#fcf9e8'},
        confirmed:{color:'#00693c',bg:'#edfaef'},
        cancelled:{color:'#d63638',bg:'#fce8e8'},
    };

    /* ── View modal ─────────────────────────────────────── */
    function pkViewReg(id) {
        var r = PKG_ROWS[id];
        if (!r) return;

        document.getElementById('pkModalTitle').textContent = 'Registration #' + r.id;
        document.getElementById('pkModalDelBtn').setAttribute('onclick','pkDeleteOne('+r.id+')');

        var sc = STATUS_COLORS[r.status] || STATUS_COLORS.new;
        var statusBadge = '<span style="display:inline-flex;align-items:center;gap:5px;font-size:12px;font-weight:700;padding:4px 12px;border-radius:20px;background:'+sc.bg+';color:'+sc.color+'">'
            + '<span style="width:6px;height:6px;border-radius:50%;background:'+sc.color+';display:inline-block;"></span>'
            + (STATUS_LABELS[r.status]||r.status) + '</span>';

        var td = r.travel_date ? new Date(r.travel_date).toLocaleDateString('en-US',{year:'numeric',month:'long',day:'numeric'}) : '—';
        var sub = new Date(r.submitted_at).toLocaleString('en-US',{year:'numeric',month:'short',day:'numeric',hour:'2-digit',minute:'2-digit'});

        document.getElementById('pkModalBody').innerHTML =
            '<div style="margin-bottom:16px;padding-bottom:16px;border-bottom:1px solid #e5e7eb;">'
            + '<div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#6b7280;margin-bottom:6px;">Package</div>'
            + '<div style="font-size:15px;font-weight:700;color:#1d2327;">'+escH(r.pkg_title)+'</div>'
            + '</div>'
            + '<div class="pkg-detail-grid">'
            + pkDI('Patient Name', escH(r.patient_name))
            + pkDI('Status', statusBadge, true)
            + pkDI('Email', '<a href="mailto:'+escH(r.email)+'">'+escH(r.email)+'</a>')
            + pkDI('Phone', '<a href="tel:'+escH(r.phone)+'">'+escH(r.phone)+'</a>')
            + pkDI('Country', escH(r.country) || '—')
            + pkDI('No. of Patients', escH(r.patients))
            + pkDI('Preferred Travel Date', td)
            + pkDI('Submitted', sub)
            + (r.medical_notes ? pkDI('Medical Notes','<div class="pkg-detail-notes">'+escH(r.medical_notes)+'</div>',true,true) : '')
            + '</div>';

        document.getElementById('pkModal').classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function pkDI(label, value, raw, full) {
        return '<div class="pkg-detail-item'+(full?' full':'')+'"><div class="pkg-detail-label">'+label+'</div><div class="pkg-detail-value">'+(raw?value:value)+'</div></div>';
    }

    function pkCloseModal() {
        document.getElementById('pkModal').classList.remove('open');
        document.body.style.overflow = '';
    }
    document.getElementById('pkModal').addEventListener('click', function(e){
        if(e.target===this) pkCloseModal();
    });
    document.addEventListener('keydown', function(e){ if(e.key==='Escape') pkCloseModal(); });

    function escH(s) { return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }

    /* ── Delete single ──────────────────────────────────── */
    function pkDeleteOne(id) {
        if (!confirm('Delete this registration? This cannot be undone.')) return;
        pkDoDelete([id], function() {
            var row = document.getElementById('row-'+id);
            if (row) row.remove();
            pkCloseModal();
        });
    }

    /* ── Bulk select ─────────────────────────────────────── */
    function pkToggleAll(cb) {
        document.querySelectorAll('.pkg-row-cb').forEach(c => { c.checked=cb.checked; pkRowSelect(c,true); });
        pkUpdateBulkBar();
    }
    function pkRowSelect(cb, silent) {
        var row = cb.closest('tr');
        if (cb.checked) row.classList.add('selected');
        else { row.classList.remove('selected'); document.getElementById('pkSelectAll').checked=false; }
        if (!silent) pkUpdateBulkBar();
    }
    function pkUpdateBulkBar() {
        var sel = document.querySelectorAll('.pkg-row-cb:checked');
        var bar = document.getElementById('pkBulkBar');
        bar.classList.toggle('visible', sel.length>0);
        document.getElementById('pkBulkCount').textContent = sel.length + ' selected';
    }
    function pkClearSelection() {
        document.querySelectorAll('.pkg-row-cb, #pkSelectAll').forEach(c => c.checked=false);
        document.querySelectorAll('tr.selected').forEach(r => r.classList.remove('selected'));
        pkUpdateBulkBar();
    }
    function pkBulkDelete() {
        var ids = Array.from(document.querySelectorAll('.pkg-row-cb:checked')).map(c=>c.value);
        if (!ids.length) return;
        if (!confirm('Delete '+ids.length+' registration(s)?')) return;
        pkDoDelete(ids, function() {
            ids.forEach(id => { var r=document.getElementById('row-'+id); if(r) r.remove(); });
            pkClearSelection();
        });
    }

    /* ── AJAX delete ─────────────────────────────────────── */
    function pkDoDelete(ids, cb) {
        var fd = new FormData();
        fd.append('action','pkg_delete_reg');
        fd.append('nonce', PKG_NONCE);
        ids.forEach(id => fd.append('ids[]',id));
        fetch(PKG_AJAX,{method:'POST',body:fd,credentials:'same-origin'})
            .then(r=>r.json()).then(()=>{ if(cb) cb(); });
    }

    /* ── AJAX status update ──────────────────────────────── */
    function pkUpdateStatus(id, status) {
        var fd = new FormData();
        fd.append('action','pkg_update_status');
        fd.append('nonce',PKG_NONCE);
        fd.append('id',id);
        fd.append('status',status);
        fetch(PKG_AJAX,{method:'POST',body:fd,credentials:'same-origin'})
            .then(r=>r.json())
            .then(res => {
                if (res.success) {
                    var sel = document.querySelector('#row-'+id+' .pkg-status-sel');
                    if (sel) {
                        var sc = STATUS_COLORS[status]||STATUS_COLORS.new;
                        sel.style.background  = sc.bg;
                        sel.style.color       = sc.color;
                        sel.style.borderColor = sc.color+'20';
                    }
                }
            });
    }
    </script>
    <?php
}

/* ============================================================
   END OF PACKAGE REGISTRATIONS CODE
   ============================================================ */

/* ── Country dial code helper ─────────────────────────── */
if ( ! function_exists('pkg_country_dial') ) {
    function pkg_country_dial( $code ) {
        $dials = [
            'TH'=>'+66','SG'=>'+65','IN'=>'+91','MY'=>'+60','KR'=>'+82',
            'JP'=>'+81','CN'=>'+86','AE'=>'+971','SA'=>'+966','KW'=>'+965',
            'QA'=>'+974','BH'=>'+973','OM'=>'+968','ID'=>'+62','PH'=>'+63',
            'VN'=>'+84','BD'=>'+880','PK'=>'+92','NP'=>'+977','MM'=>'+95',
            'GB'=>'+44','US'=>'+1','AU'=>'+61','CA'=>'+1','DE'=>'+49',
            'FR'=>'+33','NG'=>'+234','ZA'=>'+27','OT'=>'',
        ];
        return $dials[$code] ?? '';
    }
}

?>