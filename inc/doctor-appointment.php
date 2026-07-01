<?php
/**
 * ============================================================
 *  DOCTOR APPOINTMENT SYSTEM
 *  Paste into functions.php (after the doctor CPT code)
 *
 *  Features:
 *  - DB table: wp_doctor_appointments
 *  - AJAX form handler (saves to DB)
 *  - Admin menu: Doctor Appointments
 *  - Dashboard: stats, search, filter by doctor/status
 *  - Data table: all columns, badges, pagination
 *  - Single view modal with admin notes
 *  - Inline status change (AJAX)
 *  - Single delete + bulk delete (AJAX)
 *  - CSV export
 *  - Admin + patient email on submission
 * ============================================================
 */

if ( ! defined('ABSPATH') ) exit;


/* ============================================================
   1. DATABASE TABLE
   ============================================================ */

add_action( 'init', 'dr_appt_create_table', 5 );

function dr_appt_create_table() {
    if ( get_option('dr_appt_db_version') === '1.0' ) return;
    global $wpdb;
    $table   = $wpdb->prefix . 'doctor_appointments';
    $charset = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE {$table} (
        id             BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        ref_num        VARCHAR(20)  NOT NULL DEFAULT '',
        doctor_id      BIGINT(20)   UNSIGNED NOT NULL DEFAULT 0,
        doctor_name    VARCHAR(255) NOT NULL DEFAULT '',
        specialty      VARCHAR(255) NOT NULL DEFAULT '',
        hospital       VARCHAR(255) NOT NULL DEFAULT '',
        patient_name   VARCHAR(255) NOT NULL DEFAULT '',
        email          VARCHAR(255) NOT NULL DEFAULT '',
        phone          VARCHAR(100) NOT NULL DEFAULT '',
        country        VARCHAR(100) NOT NULL DEFAULT '',
        country_code   VARCHAR(20)  NOT NULL DEFAULT '',
        medical_details TEXT        DEFAULT NULL,
        status         VARCHAR(30)  NOT NULL DEFAULT 'new',
        notes          TEXT         DEFAULT NULL,
        submitted_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY doctor_id (doctor_id),
        KEY status (status),
        KEY submitted_at (submitted_at)
    ) {$charset};";
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql);
    update_option('dr_appt_db_version', '1.0');
}


/* ============================================================
   2. HELPER — STATUS CONFIG
   ============================================================ */

if ( ! function_exists('dr_appt_status_config') ) :
function dr_appt_status_config() {
    return array(
        'new'         => array('label'=>'New',         'color'=>'#2271b1','bg'=>'#e8f0fb'),
        'in-progress' => array('label'=>'In Progress', 'color'=>'#996800','bg'=>'#fcf9e8'),
        'confirmed'   => array('label'=>'Confirmed',   'color'=>'#00693c','bg'=>'#edfaef'),
        'completed'   => array('label'=>'Completed',   'color'=>'#214081','bg'=>'#EEF3FB'),
        'cancelled'   => array('label'=>'Cancelled',   'color'=>'#d63638','bg'=>'#fce8e8'),
    );
}
endif;


/* ============================================================
   3. AJAX — FORM SUBMISSION
   ============================================================ */

add_action( 'wp_ajax_dr_appointment_submit',        'dr_appointment_submit' );
add_action( 'wp_ajax_nopriv_dr_appointment_submit', 'dr_appointment_submit' );

if ( ! function_exists('dr_appointment_submit') ) :
function dr_appointment_submit() {
    if ( ! isset($_POST['nonce']) || ! wp_verify_nonce($_POST['nonce'], 'dr_appointment') ) {
        wp_send_json_error( array('message' => 'Invalid request.') );
    }

    global $wpdb;
    $table = $wpdb->prefix . 'doctor_appointments';

    $doctor_id    = absint( $_POST['dr_doctor_id']    ?? 0 );
    $patient_name = sanitize_text_field( $_POST['dr_name']         ?? '' );
    $email        = sanitize_email(      $_POST['dr_email']        ?? '' );
    $phone        = sanitize_text_field( $_POST['dr_phone']        ?? '' );
    $country      = sanitize_text_field( $_POST['dr_country']      ?? '' );
    $country_code = sanitize_text_field( $_POST['dr_country_code'] ?? '' );
    $medical      = sanitize_textarea_field( $_POST['dr_medical']  ?? '' );

    if ( ! $patient_name || ! $email || ! $phone || ! $doctor_id ) {
        wp_send_json_error( array('message' => 'Required fields missing.') );
    }

    /* Doctor info */
    $doctor      = get_post($doctor_id);
    $doctor_name = $doctor ? $doctor->post_title : 'Unknown';
    $specialty   = get_post_meta($doctor_id, 'specialty', true);
    $hospital    = get_post_meta($doctor_id, 'hospital',  true);

    /* Reference number */
    $ref_count = (int) get_option('dr_appt_count', 0) + 1;
    update_option('dr_appt_count', $ref_count);
    $ref_num = 'DR-' . str_pad($ref_count, 4, '0', STR_PAD_LEFT);

    /* Insert to DB */
    $inserted = $wpdb->insert(
        $table,
        array(
            'ref_num'        => $ref_num,
            'doctor_id'      => $doctor_id,
            'doctor_name'    => $doctor_name,
            'specialty'      => $specialty ?: '',
            'hospital'       => $hospital  ?: '',
            'patient_name'   => $patient_name,
            'email'          => $email,
            'phone'          => $phone,
            'country'        => $country,
            'country_code'   => $country_code,
            'medical_details'=> $medical,
            'status'         => 'new',
            'submitted_at'   => current_time('mysql'),
        ),
        array('%s','%d','%s','%s','%s','%s','%s','%s','%s','%s','%s','%s','%s')
    );

    if ( ! $inserted ) {
        wp_send_json_error( array('message' => 'Failed to save. Please try again.') );
    }

    $site_name = get_bloginfo('name');

    /* Admin email */
    wp_mail(
        get_option('admin_email'),
        "[{$ref_num}] New Doctor Appointment — {$doctor_name}",
        "Reference: {$ref_num}\n\nDoctor: {$doctor_name}" . ($specialty ? " ({$specialty})" : '') . "\n"
        . ($hospital ? "Hospital: {$hospital}\n" : '')
        . "\nPatient: {$patient_name}\nEmail: {$email}\nPhone: {$country_code} {$phone}\nCountry: {$country}"
        . "\n\nMedical Details:\n{$medical}\n\nSubmitted: " . current_time('mysql'),
        array('Content-Type: text/plain; charset=UTF-8', "Reply-To: {$patient_name} <{$email}>")
    );

    /* Patient email */
    if ( $email ) {
        wp_mail(
            $email,
            "Appointment Confirmed [{$ref_num}] — {$site_name}",
            "Dear {$patient_name},\n\nYour appointment request has been received.\n\n"
            . "Reference No.: {$ref_num}\nDoctor: {$doctor_name}"
            . ($specialty ? " — {$specialty}" : '') . "\n"
            . ($hospital  ? "Hospital: {$hospital}\n" : '')
            . "\nWe will contact you within 24 hours.\n\nBest regards,\n{$site_name}",
            array('Content-Type: text/plain; charset=UTF-8')
        );
    }

    wp_send_json_success( array('message' => 'Appointment submitted.', 'ref' => $ref_num) );
}
endif;


/* ============================================================
   4. AJAX — ADMIN ACTIONS
   ============================================================ */

add_action( 'wp_ajax_dr_appt_update_status', 'dr_appt_update_status' );
if ( ! function_exists('dr_appt_update_status') ) :
function dr_appt_update_status() {
    check_ajax_referer('dr_appt_admin_nonce','nonce');
    if ( ! current_user_can('manage_options') ) wp_send_json_error();
    global $wpdb;
    $table  = $wpdb->prefix . 'doctor_appointments';
    $id     = absint($_POST['id'] ?? 0);
    $status = sanitize_text_field($_POST['status'] ?? 'new');
    $valid  = array_keys(dr_appt_status_config());
    if ( ! in_array($status, $valid, true) ) wp_send_json_error();
    $wpdb->update($table, array('status'=>$status), array('id'=>$id), array('%s'), array('%d'));
    wp_send_json_success();
}
endif;

add_action( 'wp_ajax_dr_appt_save_notes', 'dr_appt_save_notes' );
if ( ! function_exists('dr_appt_save_notes') ) :
function dr_appt_save_notes() {
    check_ajax_referer('dr_appt_admin_nonce','nonce');
    if ( ! current_user_can('manage_options') ) wp_send_json_error();
    global $wpdb;
    $table = $wpdb->prefix . 'doctor_appointments';
    $id    = absint($_POST['id'] ?? 0);
    $notes = sanitize_textarea_field($_POST['notes'] ?? '');
    $wpdb->update($table, array('notes'=>$notes), array('id'=>$id), array('%s'), array('%d'));
    wp_send_json_success();
}
endif;

add_action( 'wp_ajax_dr_appt_delete', 'dr_appt_delete' );
if ( ! function_exists('dr_appt_delete') ) :
function dr_appt_delete() {
    check_ajax_referer('dr_appt_admin_nonce','nonce');
    if ( ! current_user_can('manage_options') ) wp_send_json_error();
    global $wpdb;
    $table = $wpdb->prefix . 'doctor_appointments';
    $ids   = array_map('absint', (array)($_POST['ids'] ?? array()));
    if ( empty($ids) ) wp_send_json_error();
    $ph    = implode(',', array_fill(0, count($ids), '%d'));
    $wpdb->query($wpdb->prepare("DELETE FROM {$table} WHERE id IN ({$ph})", $ids));
    wp_send_json_success(array('deleted'=>count($ids)));
}
endif;

add_action( 'admin_post_dr_appt_export_csv', 'dr_appt_export_csv' );
if ( ! function_exists('dr_appt_export_csv') ) :
function dr_appt_export_csv() {
    if ( ! current_user_can('manage_options') ) wp_die('Forbidden');
    check_admin_referer('dr_appt_export_csv');
    global $wpdb;
    $table = $wpdb->prefix . 'doctor_appointments';
    $rows  = $wpdb->get_results("SELECT * FROM {$table} ORDER BY submitted_at DESC", ARRAY_A);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=doctor-appointments-' . date('Y-m-d') . '.csv');
    $out = fopen('php://output','w');
    fputcsv($out, array('ID','Ref','Doctor','Specialty','Hospital','Patient','Email','Phone','Country','Medical Details','Status','Notes','Submitted'));
    foreach ($rows as $r) {
        fputcsv($out, array(
            $r['id'],$r['ref_num'],$r['doctor_name'],$r['specialty'],$r['hospital'],
            $r['patient_name'],$r['email'],$r['country_code'].' '.$r['phone'],$r['country'],
            $r['medical_details'],$r['status'],$r['notes'],$r['submitted_at'],
        ));
    }
    fclose($out); exit;
}
endif;


/* ============================================================
   5. ADMIN MENU
   ============================================================ */

add_action( 'admin_menu', 'dr_appt_admin_menu' );
if ( ! function_exists('dr_appt_admin_menu') ) :
function dr_appt_admin_menu() {
    add_menu_page(
        'Doctor Appointments',
        'Dr. Appointments',
        'manage_options',
        'dr-appointments',
        'dr_appt_dashboard_page',
        'dashicons-businessperson',
        6
    );
}
endif;


/* ============================================================
   6. ADMIN DASHBOARD PAGE
   ============================================================ */

if ( ! function_exists('dr_appt_dashboard_page') ) :
function dr_appt_dashboard_page() {
    global $wpdb;
    $table      = $wpdb->prefix . 'doctor_appointments';
    $nonce      = wp_create_nonce('dr_appt_admin_nonce');
    $exp_url    = wp_nonce_url(admin_url('admin-post.php?action=dr_appt_export_csv'), 'dr_appt_export_csv');
    $status_cfg = dr_appt_status_config();

    /* ── Filters ───────────────────────────────────────── */
    $s        = sanitize_text_field($_GET['s']         ?? '');
    $fstatus  = sanitize_text_field($_GET['status']    ?? '');
    $fdoctor  = absint($_GET['doctor_id']              ?? 0);
    $page     = max(1, absint($_GET['paged']           ?? 1));
    $per      = 20;
    $offset   = ($page - 1) * $per;

    /* ── WHERE clause ──────────────────────────────────── */
    $where  = 'WHERE 1=1';
    $params = array();
    if ( $s ) {
        $like   = '%' . $wpdb->esc_like($s) . '%';
        $where .= ' AND (patient_name LIKE %s OR email LIKE %s OR ref_num LIKE %s OR doctor_name LIKE %s)';
        $params = array_merge($params, array($like,$like,$like,$like));
    }
    if ( $fstatus ) { $where .= ' AND status=%s';    $params[] = $fstatus; }
    if ( $fdoctor ) { $where .= ' AND doctor_id=%d'; $params[] = $fdoctor; }

    if ( $params ) {
        $total = $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$table} {$where}", $params));
        $rows  = $wpdb->get_results($wpdb->prepare("SELECT * FROM {$table} {$where} ORDER BY submitted_at DESC LIMIT %d OFFSET %d", array_merge($params, array($per,$offset))));
    } else {
        $total = $wpdb->get_var("SELECT COUNT(*) FROM {$table}");
        $rows  = $wpdb->get_results("SELECT * FROM {$table} ORDER BY submitted_at DESC LIMIT {$per} OFFSET {$offset}");
    }
    $pages = max(1, ceil($total / $per));

    /* ── Stats ─────────────────────────────────────────── */
    $stat_rows = $wpdb->get_results("SELECT status, COUNT(*) cnt FROM {$table} GROUP BY status", OBJECT_K);
    $stats = array();
    foreach (array_keys($status_cfg) as $sk) {
        $stats[$sk] = isset($stat_rows[$sk]) ? (int)$stat_rows[$sk]->cnt : 0;
    }

    /* ── Doctors list for filter dropdown ─────────────── */
    $doctor_list = get_posts(array('post_type'=>'doctor','post_status'=>'publish','numberposts'=>-1,'orderby'=>'title','order'=>'ASC'));

    /* ── Rows JSON for modal ───────────────────────────── */
    $rows_json = array();
    foreach ($rows as $r) { $rows_json[$r->id] = (array)$r; }

    $sc_js = array();
    foreach ($status_cfg as $k=>$v) { $sc_js[$k] = array('label'=>$v['label'],'color'=>$v['color'],'bg'=>$v['bg']); }
    ?>
    <style>
    /* ── Doctor Appointments Dashboard ── */
    .dra-wrap{max-width:1400px}
    .dra-hdr{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:24px}
    .dra-hdr-title{font-size:22px;font-weight:800;color:#1d2327;display:flex;align-items:center;gap:10px}
    .dra-hdr-title .dashicons{font-size:26px;color:#214081;width:26px;height:26px;line-height:1}
    .dra-badge{font-size:12px;font-weight:500;color:#6b7280;background:#f0f0f1;padding:3px 10px;border-radius:20px}
    .dra-stats{display:grid;grid-template-columns:repeat(6,1fr);gap:14px;margin-bottom:24px}
    .dra-stat{background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:15px 16px;display:flex;align-items:center;gap:10px;box-shadow:0 1px 4px rgba(0,0,0,.04)}
    .dra-stat-ico{width:38px;height:38px;border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
    .dra-stat-ico .dashicons{font-size:17px;width:17px;height:17px;line-height:1}
    .dra-stat-num{font-size:22px;font-weight:900;color:#1d2327;line-height:1}
    .dra-stat-lbl{font-size:10.5px;color:#6b7280;font-weight:600;margin-top:2px}
    .dra-toolbar{display:flex;align-items:center;gap:10px;flex-wrap:wrap;background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:12px 16px;margin-bottom:14px}
    .dra-toolbar input,.dra-toolbar select{border:1px solid #c3c4c7;border-radius:5px;padding:7px 10px;font-size:13px;color:#1d2327;background:#fff;outline:none}
    .dra-toolbar input{width:220px}
    .dra-toolbar input:focus,.dra-toolbar select:focus{border-color:#214081;box-shadow:0 0 0 1px #214081}
    .dra-sp{flex:1}
    /* Table */
    .dra-tbl-wrap{background:#fff;border:1px solid #e5e7eb;border-radius:10px;overflow:hidden;box-shadow:0 1px 4px rgba(0,0,0,.04)}
    .dra-tbl{width:100%;border-collapse:collapse;font-size:13px}
    .dra-tbl th{background:#f9fafb;border-bottom:1px solid #e5e7eb;padding:10px 12px;text-align:left;font-weight:700;color:#374151;font-size:11px;text-transform:uppercase;letter-spacing:.4px;white-space:nowrap}
    .dra-tbl td{padding:11px 12px;border-bottom:1px solid #f3f4f6;color:#1d2327;vertical-align:middle}
    .dra-tbl tr:last-child td{border-bottom:none}
    .dra-tbl tr:hover td{background:#fafafa}
    .dra-tbl tr.dra-sel td{background:#eff6ff}
    .dra-cb{width:14px;height:14px;accent-color:#214081;cursor:pointer}
    .dra-ref{font-size:11.5px;font-weight:800;color:#214081;background:#EEF3FB;padding:3px 8px;border-radius:5px}
    .dra-doctor-cell{display:flex;align-items:center;gap:8px}
    .dra-doctor-thumb{width:32px;height:32px;border-radius:50%;overflow:hidden;background:#EEF3FB;display:flex;align-items:center;justify-content:center;flex-shrink:0}
    .dra-doctor-thumb img{width:100%;height:100%;object-fit:cover;object-position:top}
    .dra-doctor-thumb .dashicons{font-size:16px;width:16px;height:16px;color:#214081}
    .dra-doctor-name{font-weight:700;font-size:13px;color:#1d2327}
    .dra-doctor-spec{font-size:11px;color:#6b7280}
    .dra-status-sel{font-size:12px;border:1px solid #e5e7eb;border-radius:5px;padding:3px 6px;background:#fff;cursor:pointer;color:#1d2327;font-weight:600}
    .dra-actions{display:flex;gap:5px}
    .dra-btn-v{background:#EEF3FB;border:none;color:#214081;border-radius:5px;padding:5px 9px;font-size:12px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:3px}
    .dra-btn-v:hover{background:#dde8fa}
    .dra-btn-d{background:#fce8e8;border:none;color:#d63638;border-radius:5px;padding:5px 9px;font-size:12px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:3px}
    .dra-btn-d:hover{background:#f8b8b8}
    .dra-bulk-bar{display:none;align-items:center;gap:10px;padding:10px 16px;background:#eff6ff;border-bottom:1px solid #dbeafe;font-size:13px;color:#214081;font-weight:600}
    .dra-bulk-bar.on{display:flex}
    .dra-bulk-del{background:#d63638;color:#fff;border:none;border-radius:5px;padding:6px 14px;font-size:12px;font-weight:700;cursor:pointer}
    /* Pagination */
    .dra-pg{display:flex;align-items:center;gap:5px;padding:12px 16px;border-top:1px solid #e5e7eb;background:#f9fafb;flex-wrap:wrap}
    .dra-pg-info{font-size:12px;color:#6b7280;flex:1}
    .dra-pg-btn{display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid #e5e7eb;background:#fff;color:#1d2327;font-size:13px;text-decoration:none;font-weight:600;transition:all .15s}
    .dra-pg-btn:hover{border-color:#214081;color:#214081}
    .dra-pg-btn.on{background:#214081;border-color:#214081;color:#fff}
    .dra-pg-btn.off{opacity:.4;pointer-events:none}
    .dra-empty td{text-align:center;padding:52px;color:#6b7280}
    /* Modal */
    .dra-overlay{display:none;position:fixed;inset:0;z-index:99999;background:rgba(0,0,0,.55);align-items:center;justify-content:center;padding:20px}
    .dra-overlay.on{display:flex}
    .dra-modal{background:#fff;border-radius:14px;width:100%;max-width:700px;max-height:92vh;overflow-y:auto;box-shadow:0 24px 80px rgba(0,0,0,.3);animation:draIn .2s ease}
    @keyframes draIn{from{opacity:0;transform:scale(.95)}to{opacity:1;transform:scale(1)}}
    .dra-modal-hd{background:linear-gradient(135deg,#162C60,#214081);padding:18px 24px;border-radius:14px 14px 0 0;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:1}
    .dra-modal-hd h2{font-size:16px;font-weight:800;color:#fff}
    .dra-modal-hd p{font-size:12px;color:rgba(255,255,255,.65);margin-top:2px}
    .dra-modal-x{background:rgba(255,255,255,.15);border:none;color:#fff;width:30px;height:30px;border-radius:50%;cursor:pointer;font-size:18px;display:flex;align-items:center;justify-content:center;flex-shrink:0;line-height:1}
    .dra-modal-x:hover{background:rgba(255,255,255,.25)}
    .dra-modal-bd{padding:24px}
    .dra-modal-ft{padding:14px 24px;border-top:1px solid #e5e7eb;display:flex;gap:10px;justify-content:flex-end;background:#f9fafb;border-radius:0 0 14px 14px}
    /* Modal doctor card */
    .dra-modal-doctor{display:flex;align-items:center;gap:14px;background:#EEF3FB;border:1px solid rgba(33,64,129,.15);border-radius:10px;padding:14px 16px;margin-bottom:20px}
    .dra-modal-doctor-img{width:52px;height:52px;border-radius:50%;overflow:hidden;background:#214081;display:flex;align-items:center;justify-content:center;flex-shrink:0}
    .dra-modal-doctor-img img{width:100%;height:100%;object-fit:cover;object-position:top}
    .dra-modal-doctor-img .dashicons{font-size:24px;width:24px;height:24px;color:#fff}
    .dra-modal-doctor-name{font-size:16px;font-weight:800;color:#1d2327}
    .dra-modal-doctor-sub{font-size:12px;color:#214081;font-weight:600;margin-top:2px}
    /* Detail grid */
    .dra-dg{display:grid;grid-template-columns:1fr 1fr;gap:14px}
    .dra-di{display:flex;flex-direction:column;gap:3px}
    .dra-di.full{grid-column:1/-1}
    .dra-dl{font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#6b7280}
    .dra-dv{font-size:14px;color:#1d2327;font-weight:600;word-break:break-word}
    .dra-notes-ta{width:100%;border:1.5px solid #e5e7eb;border-radius:8px;padding:10px;font-size:13px;color:#1d2327;resize:vertical;min-height:80px;font-family:inherit;outline:none;box-sizing:border-box}
    .dra-notes-ta:focus{border-color:#214081;box-shadow:0 0 0 2px rgba(33,64,129,.1)}
    .dra-save-notes{background:#214081;color:#fff;border:none;border-radius:7px;padding:7px 16px;font-size:13px;font-weight:700;cursor:pointer;margin-top:8px;display:inline-block}
    .dra-del-btn{background:#d63638;color:#fff;border:none;border-radius:7px;padding:8px 16px;font-size:13px;font-weight:700;cursor:pointer}
    .dra-section-sep{border:none;border-top:1px solid #e5e7eb;margin:18px 0}
    /* Responsive */
    @media(max-width:1100px){.dra-stats{grid-template-columns:repeat(3,1fr)}}
    @media(max-width:700px){.dra-stats{grid-template-columns:repeat(2,1fr)}.dra-dg{grid-template-columns:1fr}.dra-toolbar input{width:150px}}
    @media(max-width:480px){.dra-stats{grid-template-columns:1fr 1fr}}
    </style>

    <div class="wrap dra-wrap">

    <!-- Header -->
    <div class="dra-hdr">
        <div class="dra-hdr-title">
            <span class="dashicons dashicons-businessperson"></span>
            Doctor Appointments
            <span class="dra-badge"><?php echo number_format($total); ?> total</span>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <a href="<?php echo esc_url(admin_url('edit.php?post_type=doctor')); ?>" class="button">
                <span class="dashicons dashicons-admin-users" style="margin-top:3px;font-size:15px;width:15px;height:15px;"></span> Manage Doctors
            </a>
            <a href="<?php echo esc_url($exp_url); ?>" class="button">
                <span class="dashicons dashicons-download" style="margin-top:3px;font-size:15px;width:15px;height:15px;"></span> Export CSV
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="dra-stats">
    <?php
    $stat_defs = array(
        array('label'=>'Total',       'n'=>$total,              'ico'=>'dashicons-businessperson','ic_bg'=>'#EEF3FB','ic_c'=>'#214081'),
        array('label'=>'New',         'n'=>$stats['new'],       'ico'=>'dashicons-bell',          'ic_bg'=>'#e8f0fb','ic_c'=>'#2271b1'),
        array('label'=>'In Progress', 'n'=>$stats['in-progress'],'ico'=>'dashicons-update',       'ic_bg'=>'#fcf9e8','ic_c'=>'#996800'),
        array('label'=>'Confirmed',   'n'=>$stats['confirmed'], 'ico'=>'dashicons-yes-alt',       'ic_bg'=>'#edfaef','ic_c'=>'#00693c'),
        array('label'=>'Completed',   'n'=>$stats['completed'], 'ico'=>'dashicons-saved',         'ic_bg'=>'#EEF3FB','ic_c'=>'#214081'),
        array('label'=>'Cancelled',   'n'=>$stats['cancelled'], 'ico'=>'dashicons-dismiss',       'ic_bg'=>'#fce8e8','ic_c'=>'#d63638'),
    );
    foreach ($stat_defs as $sd) : ?>
    <div class="dra-stat">
        <div class="dra-stat-ico" style="background:<?php echo $sd['ic_bg']; ?>">
            <span class="dashicons <?php echo $sd['ico']; ?>" style="color:<?php echo $sd['ic_c']; ?>"></span>
        </div>
        <div>
            <div class="dra-stat-num"><?php echo number_format($sd['n']); ?></div>
            <div class="dra-stat-lbl"><?php echo $sd['label']; ?></div>
        </div>
    </div>
    <?php endforeach; ?>
    </div>

    <!-- Toolbar -->
    <form method="get" action="">
    <input type="hidden" name="page" value="dr-appointments">
    <div class="dra-toolbar">
        <input type="text" name="s" value="<?php echo esc_attr($s); ?>"
               placeholder="Search name, email, ref, doctor…">
        <select name="status" onchange="this.form.submit()">
            <option value="">All Statuses</option>
            <?php foreach ($status_cfg as $sk => $sv) : ?>
            <option value="<?php echo $sk; ?>" <?php selected($fstatus,$sk); ?>><?php echo $sv['label']; ?></option>
            <?php endforeach; ?>
        </select>
        <select name="doctor_id" onchange="this.form.submit()">
            <option value="">All Doctors</option>
            <?php foreach ($doctor_list as $dl) : ?>
            <option value="<?php echo $dl->ID; ?>" <?php selected($fdoctor,$dl->ID); ?>><?php echo esc_html($dl->post_title); ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="button">Search</button>
        <?php if ($s||$fstatus||$fdoctor) : ?>
        <a href="<?php echo admin_url('admin.php?page=dr-appointments'); ?>" class="button">Clear</a>
        <?php endif; ?>
        <div class="dra-sp"></div>
        <span style="font-size:12px;color:#6b7280"><?php echo count($rows); ?> of <?php echo $total; ?></span>
    </div>
    </form>

    <!-- Bulk bar -->
    <div class="dra-bulk-bar" id="draBulkBar">
        <span id="draBulkCnt">0 selected</span>
        <button class="dra-bulk-del" onclick="draBulkDel()">🗑 Delete Selected</button>
        <button class="button" onclick="draClearSel()">Cancel</button>
    </div>

    <!-- Table -->
    <div class="dra-tbl-wrap">
    <table class="dra-tbl">
        <thead>
        <tr>
            <th><input type="checkbox" class="dra-cb" id="draSelAll" onclick="draToggleAll(this)"></th>
            <th>Ref</th>
            <th>Doctor</th>
            <th>Patient</th>
            <th>Contact</th>
            <th>Country</th>
            <th>Status</th>
            <th>Submitted</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php if ( empty($rows) ) : ?>
        <tr class="dra-empty">
            <td colspan="9">
                <span class="dashicons dashicons-businessperson" style="font-size:36px;width:36px;height:36px;color:#d1d5db;display:block;margin:0 auto 10px;"></span>
                No appointments found.
            </td>
        </tr>
        <?php else : ?>
        <?php foreach ($rows as $r) :
            $sc        = isset($status_cfg[$r->status]) ? $status_cfg[$r->status] : $status_cfg['new'];
            $dr_thumb  = get_the_post_thumbnail_url($r->doctor_id, 'thumbnail');
        ?>
        <tr id="dra-row-<?php echo $r->id; ?>">
            <td><input type="checkbox" class="dra-cb dra-rcb" value="<?php echo $r->id; ?>" onchange="draRowSel(this)"></td>
            <td><span class="dra-ref"><?php echo esc_html($r->ref_num); ?></span></td>
            <td>
                <div class="dra-doctor-cell">
                    <div class="dra-doctor-thumb">
                        <?php if ($dr_thumb) : ?>
                        <img src="<?php echo esc_url($dr_thumb); ?>" alt="">
                        <?php else : ?>
                        <span class="dashicons dashicons-businessperson"></span>
                        <?php endif; ?>
                    </div>
                    <div>
                        <div class="dra-doctor-name"><?php echo esc_html($r->doctor_name); ?></div>
                        <?php if ($r->specialty) : ?>
                        <div class="dra-doctor-spec"><?php echo esc_html($r->specialty); ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </td>
            <td>
                <strong><?php echo esc_html($r->patient_name); ?></strong>
                <div style="font-size:11px;color:#6b7280"><?php echo esc_html($r->email); ?></div>
            </td>
            <td>
                <span style="font-weight:600;font-size:12px"><?php echo esc_html($r->country_code); ?></span>
                <?php echo esc_html($r->phone); ?>
            </td>
            <td style="font-size:12px"><?php echo esc_html($r->country ?: '—'); ?></td>
            <td>
                <select class="dra-status-sel"
                        onchange="draUpdStatus(<?php echo $r->id; ?>,this.value,this)"
                        style="background:<?php echo $sc['bg']; ?>;color:<?php echo $sc['color']; ?>;">
                    <?php foreach ($status_cfg as $sk => $sv) : ?>
                    <option value="<?php echo $sk; ?>" <?php selected($r->status,$sk); ?>><?php echo $sv['label']; ?></option>
                    <?php endforeach; ?>
                </select>
            </td>
            <td style="font-size:11.5px;color:#6b7280;white-space:nowrap">
                <?php echo date('M j, Y', strtotime($r->submitted_at)); ?><br>
                <?php echo date('g:i A', strtotime($r->submitted_at)); ?>
            </td>
            <td>
                <div class="dra-actions">
                    <button class="dra-btn-v" onclick="draView(<?php echo $r->id; ?>)">
                        <span class="dashicons dashicons-visibility" style="font-size:13px;width:13px;height:13px;line-height:1;"></span> View
                    </button>
                    <button class="dra-btn-d" onclick="draDelOne(<?php echo $r->id; ?>)">
                        <span class="dashicons dashicons-trash" style="font-size:13px;width:13px;height:13px;line-height:1;"></span>
                    </button>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>

    <?php if ($pages > 1) : ?>
    <div class="dra-pg">
        <div class="dra-pg-info">Page <?php echo $page; ?> of <?php echo $pages; ?> &nbsp;·&nbsp; <?php echo number_format($total); ?> total</div>
        <?php
        $bu = add_query_arg(array_filter(array('page'=>'dr-appointments','s'=>$s,'status'=>$fstatus,'doctor_id'=>$fdoctor?:null)), admin_url('admin.php'));
        echo '<a class="dra-pg-btn'.($page<=1?' off':'').'" href="'.add_query_arg('paged',$page-1,$bu).'">‹</a>';
        $st=max(1,$page-2);$en=min($pages,$page+2);
        if($st>1) echo '<a class="dra-pg-btn" href="'.add_query_arg('paged',1,$bu).'">1</a>';
        if($st>2) echo '<span style="padding:0 4px;color:#6b7280">…</span>';
        for($p=$st;$p<=$en;$p++) echo '<a class="dra-pg-btn'.($p==$page?' on':'').'" href="'.add_query_arg('paged',$p,$bu).'">'.$p.'</a>';
        if($en<$pages-1) echo '<span style="padding:0 4px;color:#6b7280">…</span>';
        if($en<$pages) echo '<a class="dra-pg-btn" href="'.add_query_arg('paged',$pages,$bu).'">'.$pages.'</a>';
        echo '<a class="dra-pg-btn'.($page>=$pages?' off':'').'" href="'.add_query_arg('paged',$page+1,$bu).'">›</a>';
        ?>
    </div>
    <?php endif; ?>
    </div><!-- .dra-tbl-wrap -->
    </div><!-- .wrap -->


    <!-- ── SINGLE VIEW MODAL ──────────────────────────── -->
    <div class="dra-overlay" id="draModal">
    <div class="dra-modal">
        <div class="dra-modal-hd">
            <div>
                <h2 id="draModalTitle">Appointment Details</h2>
                <p id="draModalSub">—</p>
            </div>
            <button class="dra-modal-x" onclick="draCloseModal()">&#215;</button>
        </div>
        <div class="dra-modal-bd" id="draModalBody">
            <p style="text-align:center;padding:32px;color:#6b7280">Loading…</p>
        </div>
        <div class="dra-modal-ft">
            <button class="button button-secondary" onclick="draCloseModal()">Close</button>
            <button class="dra-del-btn" id="draModalDelBtn">🗑 Delete</button>
        </div>
    </div>
    </div>


    <!-- ── JS ─────────────────────────────────────────── -->
    <script>
    var DRA_NONCE = '<?php echo esc_js($nonce); ?>';
    var DRA_AJAX  = '<?php echo esc_js(admin_url("admin-ajax.php")); ?>';
    var DRA_ROWS  = <?php echo wp_json_encode($rows_json); ?>;
    var DRA_SC    = <?php echo wp_json_encode($sc_js); ?>;

    function escH(s){ return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }

    /* ── View modal ───────────────────────────────── */
    function draView(id) {
        var r = DRA_ROWS[id]; if(!r) return;
        var sc  = DRA_SC[r.status] || DRA_SC['new'];
        var sub = new Date(r.submitted_at).toLocaleString('en-US',{year:'numeric',month:'short',day:'numeric',hour:'2-digit',minute:'2-digit'});
        document.getElementById('draModalTitle').textContent = 'Appointment ' + r.ref_num;
        document.getElementById('draModalSub').textContent   = 'Submitted ' + sub;
        document.getElementById('draModalDelBtn').onclick    = function(){ draDelOne(id); };

        var drImg = '';
        <?php
        // Precompute doctor thumbnail URLs for JS
        $dr_thumbs_js = array();
        foreach ($rows as $rr) {
            $t = get_the_post_thumbnail_url($rr->doctor_id, 'thumbnail');
            $dr_thumbs_js[$rr->doctor_id] = $t ?: '';
        }
        echo 'var DRA_DR_THUMBS = ' . wp_json_encode($dr_thumbs_js) . ';';
        ?>
        var thumb = DRA_DR_THUMBS[r.doctor_id] || '';
        var imgHtml = thumb
            ? '<img src="'+escH(thumb)+'" style="width:52px;height:52px;object-fit:cover;object-position:top;border-radius:50%;display:block;">'
            : '<span class="dashicons dashicons-businessperson" style="font-size:24px;width:24px;height:24px;color:#fff;"></span>';

        document.getElementById('draModalBody').innerHTML =
          '<div class="dra-modal-doctor">'
          +'<div class="dra-modal-doctor-img">'+imgHtml+'</div>'
          +'<div>'
          +'<div class="dra-modal-doctor-name">'+escH(r.doctor_name)+'</div>'
          +'<div class="dra-modal-doctor-sub">'+(r.specialty||'')+(r.hospital?' · '+r.hospital:'')+'</div>'
          +'</div></div>'
          +'<div class="dra-dg">'
          +di('Patient Name',   escH(r.patient_name))
          +di('Reference',      '<span style="background:#EEF3FB;color:#214081;padding:3px 9px;border-radius:5px;font-size:13px;font-weight:800;">'+escH(r.ref_num)+'</span>', true)
          +di('Email',          '<a href="mailto:'+escH(r.email)+'">'+escH(r.email)+'</a>', true)
          +di('Phone',          escH(r.country_code)+' '+escH(r.phone))
          +di('Country',        escH(r.country)||'—')
          +di('Status',         '<span style="background:'+sc.bg+';color:'+sc.color+';padding:3px 10px;border-radius:20px;font-size:12px;font-weight:700;">'+escH(sc.label)+'</span>', true)
          +di('Submitted',      escH(sub))
          +di('Hospital',       escH(r.hospital)||'—')
          +(r.medical_details ? di('Medical Details','<div style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;padding:12px;font-size:13px;white-space:pre-wrap;line-height:1.6;color:#374151">'+escH(r.medical_details)+'</div>',true,true) : '')
          +'</div>'
          +'<hr class="dra-section-sep">'
          +'<div class="dra-dl" style="margin-bottom:6px">Admin Notes</div>'
          +'<textarea class="dra-notes-ta" id="draNotesTA" placeholder="Add internal notes…">'+escH(r.notes||'')+'</textarea>'
          +'<button class="dra-save-notes" onclick="draSaveNotes('+r.id+')">Save Notes</button>';

        document.getElementById('draModal').classList.add('on');
        document.body.style.overflow = 'hidden';
    }

    function di(label,value,raw,full){
        return '<div class="dra-di'+(full?' full':'')+'"><div class="dra-dl">'+label+'</div><div class="dra-dv">'+(raw?value:escH(value||'—'))+'</div></div>';
    }

    function draCloseModal(){
        document.getElementById('draModal').classList.remove('on');
        document.body.style.overflow='';
    }
    document.getElementById('draModal').addEventListener('click',function(e){if(e.target===this)draCloseModal();});
    document.addEventListener('keydown',function(e){if(e.key==='Escape')draCloseModal();});

    /* ── Save notes ────────────────────────────────── */
    function draSaveNotes(id){
        var notes=document.getElementById('draNotesTA').value;
        var fd=new FormData();
        fd.append('action','dr_appt_save_notes');fd.append('nonce',DRA_NONCE);
        fd.append('id',id);fd.append('notes',notes);
        fetch(DRA_AJAX,{method:'POST',body:fd,credentials:'same-origin'}).then(function(r){return r.json();}).then(function(res){
            if(res.success){
                var btn=document.querySelector('.dra-save-notes');
                btn.textContent='✓ Saved!';btn.style.background='#00693c';
                setTimeout(function(){btn.textContent='Save Notes';btn.style.background='';},2000);
            }
        });
    }

    /* ── Status update ─────────────────────────────── */
    function draUpdStatus(id,status,sel){
        var fd=new FormData();
        fd.append('action','dr_appt_update_status');fd.append('nonce',DRA_NONCE);
        fd.append('id',id);fd.append('status',status);
        fetch(DRA_AJAX,{method:'POST',body:fd,credentials:'same-origin'}).then(function(r){return r.json();}).then(function(res){
            if(res.success&&DRA_SC[status]){
                sel.style.background=DRA_SC[status].bg;
                sel.style.color=DRA_SC[status].color;
            }
        });
    }

    /* ── Delete ────────────────────────────────────── */
    function draDelOne(id){
        if(!confirm('Delete this appointment? Cannot be undone.')) return;
        draDoDelete([id],function(){var r=document.getElementById('dra-row-'+id);if(r)r.remove();draCloseModal();});
    }
    function draBulkDel(){
        var ids=Array.from(document.querySelectorAll('.dra-rcb:checked')).map(function(c){return c.value;});
        if(!ids.length) return;
        if(!confirm('Delete '+ids.length+' appointment(s)?')) return;
        draDoDelete(ids,function(){ids.forEach(function(id){var r=document.getElementById('dra-row-'+id);if(r)r.remove();});draClearSel();});
    }
    function draDoDelete(ids,cb){
        var fd=new FormData();
        fd.append('action','dr_appt_delete');fd.append('nonce',DRA_NONCE);
        ids.forEach(function(id){fd.append('ids[]',id);});
        fetch(DRA_AJAX,{method:'POST',body:fd,credentials:'same-origin'}).then(function(r){return r.json();}).then(function(){if(cb)cb();});
    }

    /* ── Bulk select ───────────────────────────────── */
    function draToggleAll(cb){document.querySelectorAll('.dra-rcb').forEach(function(c){c.checked=cb.checked;draRowSel(c,true);});draUpdBulkBar();}
    function draRowSel(cb,silent){var r=cb.closest('tr');if(cb.checked)r.classList.add('dra-sel');else{r.classList.remove('dra-sel');document.getElementById('draSelAll').checked=false;}if(!silent)draUpdBulkBar();}
    function draUpdBulkBar(){var sel=document.querySelectorAll('.dra-rcb:checked');document.getElementById('draBulkBar').classList.toggle('on',sel.length>0);document.getElementById('draBulkCnt').textContent=sel.length+' selected';}
    function draClearSel(){document.querySelectorAll('.dra-rcb,#draSelAll').forEach(function(c){c.checked=false;});document.querySelectorAll('tr.dra-sel').forEach(function(r){r.classList.remove('dra-sel');});draUpdBulkBar();}
    </script>
    <?php
}
endif;


/* ============================================================
   7. FLUSH REWRITE RULES
   ============================================================ */

add_action( 'after_switch_theme', function() {
    if ( function_exists('register_doctor_cpt') ) register_doctor_cpt();
    flush_rewrite_rules();
} );


/* ============================================================
   END DOCTOR APPOINTMENT SYSTEM
   ============================================================ */
   
   ?>