<?php
/**
 * ============================================================
 *  APPOINTMENT SYSTEM — Fixed & Updated
 *  Paste into functions.php
 *
 *  Fixes:
 *  - APT_TABLE defined inside init hook (not at file scope)
 *  - All defines wrapped in defined() checks
 *  - No arrow functions (PHP 7.3 compatible)
 *  - Template name unified to "Book Appointment Page"
 *  - DB table check uses version option instead of SHOW TABLES
 *  - All functions wrapped in function_exists() guards
 *  - FIXED: preferred_date format specifier in wpdb->insert()
 * ============================================================
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* Safe constant — defined inside hook, not at file scope */
add_action( 'init', 'apt_define_constants', 0 );
function apt_define_constants() {
    global $wpdb;
    if ( ! defined('APT_TABLE') ) {
        define( 'APT_TABLE', $wpdb->prefix . 'appointments' );
    }
}


/* ============================================================
   1. DATABASE TABLE
   ============================================================ */

add_action( 'init', 'apt_maybe_create_table', 5 );

function apt_maybe_create_table() {
    global $wpdb;

    // Use a version option to avoid running SHOW TABLES on every page load
    if ( get_option('apt_db_version') === '1.1' ) return;

    $table   = $wpdb->prefix . 'appointments';
    $charset = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE {$table} (
        id               BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        name             VARCHAR(255)  NOT NULL DEFAULT '',
        email            VARCHAR(255)  NOT NULL DEFAULT '',
        phone            VARCHAR(100)  NOT NULL DEFAULT '',
        country          VARCHAR(100)  NOT NULL DEFAULT '',
        country_code     VARCHAR(20)   NOT NULL DEFAULT '',
        enquiry_type     VARCHAR(100)  NOT NULL DEFAULT '',
        comm_type        VARCHAR(100)  NOT NULL DEFAULT '',
        medical_details  TEXT          DEFAULT NULL,
        doc_file_id      BIGINT(20)    UNSIGNED DEFAULT NULL,
        doc_file_url     VARCHAR(500)  DEFAULT NULL,
        doc_file_name    VARCHAR(255)  DEFAULT NULL,
        status           VARCHAR(30)   NOT NULL DEFAULT 'new',
        preferred_date   DATE          DEFAULT NULL,
        notes            TEXT          DEFAULT NULL,
        submitted_at     DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY status (status),
        KEY enquiry_type (enquiry_type),
        KEY submitted_at (submitted_at)
    ) {$charset};";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );
    // Add preferred_date column to existing tables (safe ALTER for upgrades)
    $wpdb->query( "ALTER TABLE {$table} ADD COLUMN IF NOT EXISTS preferred_date DATE DEFAULT NULL AFTER medical_details" );
    update_option( 'apt_db_version', '1.1' );
}


/* ============================================================
   2. DATA FUNCTIONS  (all guarded with function_exists)
   ============================================================ */

if ( ! function_exists('apt_countries') ) :
function apt_countries() {
    return array(
        array('code'=>'AE','name'=>'UAE',          'dial'=>'+971','flag'=>'🇦🇪'),
        array('code'=>'SA','name'=>'Saudi Arabia',  'dial'=>'+966','flag'=>'🇸🇦'),
        array('code'=>'KW','name'=>'Kuwait',        'dial'=>'+965','flag'=>'🇰🇼'),
        array('code'=>'QA','name'=>'Qatar',         'dial'=>'+974','flag'=>'🇶🇦'),
        array('code'=>'BH','name'=>'Bahrain',       'dial'=>'+973','flag'=>'🇧🇭'),
        array('code'=>'OM','name'=>'Oman',          'dial'=>'+968','flag'=>'🇴🇲'),
        array('code'=>'BD','name'=>'Bangladesh',    'dial'=>'+880','flag'=>'🇧🇩'),
        array('code'=>'IN','name'=>'India',         'dial'=>'+91', 'flag'=>'🇮🇳'),
        array('code'=>'PK','name'=>'Pakistan',      'dial'=>'+92', 'flag'=>'🇵🇰'),
        array('code'=>'NP','name'=>'Nepal',         'dial'=>'+977','flag'=>'🇳🇵'),
        array('code'=>'LK','name'=>'Sri Lanka',     'dial'=>'+94', 'flag'=>'🇱🇰'),
        array('code'=>'TH','name'=>'Thailand',      'dial'=>'+66', 'flag'=>'🇹🇭'),
        array('code'=>'SG','name'=>'Singapore',     'dial'=>'+65', 'flag'=>'🇸🇬'),
        array('code'=>'MY','name'=>'Malaysia',      'dial'=>'+60', 'flag'=>'🇲🇾'),
        array('code'=>'ID','name'=>'Indonesia',     'dial'=>'+62', 'flag'=>'🇮🇩'),
        array('code'=>'PH','name'=>'Philippines',   'dial'=>'+63', 'flag'=>'🇵🇭'),
        array('code'=>'VN','name'=>'Vietnam',       'dial'=>'+84', 'flag'=>'🇻🇳'),
        array('code'=>'MM','name'=>'Myanmar',       'dial'=>'+95', 'flag'=>'🇲🇲'),
        array('code'=>'CN','name'=>'China',         'dial'=>'+86', 'flag'=>'🇨🇳'),
        array('code'=>'JP','name'=>'Japan',         'dial'=>'+81', 'flag'=>'🇯🇵'),
        array('code'=>'KR','name'=>'South Korea',   'dial'=>'+82', 'flag'=>'🇰🇷'),
        array('code'=>'GB','name'=>'United Kingdom','dial'=>'+44', 'flag'=>'🇬🇧'),
        array('code'=>'US','name'=>'United States', 'dial'=>'+1',  'flag'=>'🇺🇸'),
        array('code'=>'AU','name'=>'Australia',     'dial'=>'+61', 'flag'=>'🇦🇺'),
        array('code'=>'CA','name'=>'Canada',        'dial'=>'+1',  'flag'=>'🇨🇦'),
        array('code'=>'DE','name'=>'Germany',       'dial'=>'+49', 'flag'=>'🇩🇪'),
        array('code'=>'FR','name'=>'France',        'dial'=>'+33', 'flag'=>'🇫🇷'),
        array('code'=>'NG','name'=>'Nigeria',       'dial'=>'+234','flag'=>'🇳🇬'),
        array('code'=>'ZA','name'=>'South Africa',  'dial'=>'+27', 'flag'=>'🇿🇦'),
        array('code'=>'OT','name'=>'Other',         'dial'=>'',    'flag'=>'🌍'),
    );
}
endif;

if ( ! function_exists('apt_enquiry_types') ) :
function apt_enquiry_types() {
    return array(
        'make-appointment'     => array('label'=>'Make Appointment',     'icon'=>'fa-calendar-check',    'color'=>'#214081'),
        'medical-consultation' => array('label'=>'Medical Consultation', 'icon'=>'fa-user-doctor',       'color'=>'#0891b2'),
        'general-inquiry'      => array('label'=>'General Inquiry',      'icon'=>'fa-circle-question',   'color'=>'#059669'),
        'medicine-help'        => array('label'=>'Medicine Help',        'icon'=>'fa-pills',             'color'=>'#7c3aed'),
        'emergency-support'    => array('label'=>'Emergency Support',    'icon'=>'fa-truck-medical',     'color'=>'#E91D26'),
        'air-ambulance'        => array('label'=>'Air Ambulance',        'icon'=>'fa-helicopter-symbol', 'color'=>'#dc2626'),
        'other'                => array('label'=>'Other',                'icon'=>'fa-ellipsis',          'color'=>'#6b7280'),
    );
}
endif;

if ( ! function_exists('apt_comm_types') ) :
function apt_comm_types() {
    return array(
        'whatsapp' => array('label'=>'WhatsApp', 'icon'=>'fa-brands fa-whatsapp', 'color'=>'#25D366'),
        'wechat'   => array('label'=>'WeChat',   'icon'=>'fa-brands fa-weixin',   'color'=>'#07C160'),
        'line'     => array('label'=>'LINE',     'icon'=>'fa-brands fa-line',     'color'=>'#00B900'),
        'botim'    => array('label'=>'Botim',    'icon'=>'fa-video',              'color'=>'#FF6B35'),
        'email'    => array('label'=>'Email',    'icon'=>'fa-envelope',           'color'=>'#214081'),
        'other'    => array('label'=>'Other',    'icon'=>'fa-ellipsis',           'color'=>'#6b7280'),
    );
}
endif;

if ( ! function_exists('apt_status_config') ) :
function apt_status_config() {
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

add_action( 'wp_ajax_apt_submit',        'apt_handle_submit' );
add_action( 'wp_ajax_nopriv_apt_submit', 'apt_handle_submit' );

if ( ! function_exists('apt_handle_submit') ) :
function apt_handle_submit() {
    if ( ! isset($_POST['nonce']) || ! wp_verify_nonce( $_POST['nonce'], 'apt_submit' ) ) {
        wp_send_json_error( array('message' => 'Invalid request.') );
    }

    global $wpdb;
    $table = $wpdb->prefix . 'appointments';

    $name            = sanitize_text_field( $_POST['apt_name']         ?? '' );
    $email           = sanitize_email(      $_POST['apt_email']        ?? '' );
    $phone           = sanitize_text_field( $_POST['apt_phone']        ?? '' );
    $country         = sanitize_text_field( $_POST['apt_country']      ?? '' );
    $country_code    = sanitize_text_field( $_POST['apt_country_code'] ?? '' );
    $enquiry_type    = sanitize_text_field( $_POST['apt_enquiry_type'] ?? '' );
    $comm_type       = sanitize_text_field( $_POST['apt_comm_type']    ?? '' );
    $medical_details  = sanitize_textarea_field( $_POST['apt_medical']         ?? '' );
    $preferred_date   = sanitize_text_field(    $_POST['apt_preferred_date']  ?? '' );
    // Validate date format (YYYY-MM-DD), reject anything else
    if ( $preferred_date && ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $preferred_date) ) {
        $preferred_date = '';
    }

    if ( ! $name || ! $email || ! $phone || ! $enquiry_type ) {
        wp_send_json_error( array('message' => 'Please fill in all required fields.') );
    }

    /* ── Phone digit validation: 5–15 digits (ITU-T E.164) ───── */
    $phone_digits = preg_replace( '/[^0-9]/', '', $phone );
    $digit_count  = strlen( $phone_digits );
    if ( $digit_count < 5 ) {
        wp_send_json_error( array('message' => 'Phone number is too short. Please enter at least 5 digits.') );
    }
    if ( $digit_count > 15 ) {
        wp_send_json_error( array('message' => 'Phone number is too long. Maximum 15 digits allowed (ITU-T E.164).') );
    }

    /* File upload */
    $file_id   = 0;
    $file_url  = '';
    $file_name = '';

    if ( ! empty($_FILES['apt_document']) && $_FILES['apt_document']['error'] === UPLOAD_ERR_OK ) {
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';

        $_FILES['apt_document']['name'] = sanitize_file_name( $_FILES['apt_document']['name'] );
        $attachment_id = media_handle_upload( 'apt_document', 0 );

        if ( ! is_wp_error($attachment_id) ) {
            $file_id   = $attachment_id;
            $file_url  = wp_get_attachment_url($attachment_id);
            $file_name = basename( get_attached_file($attachment_id) );
        }
    }

    /* Insert */
    $inserted = $wpdb->insert(
        $table,
        array(
            'name'            => $name,
            'email'           => $email,
            'phone'           => $phone,
            'country'         => $country,
            'country_code'    => $country_code,
            'enquiry_type'    => $enquiry_type,
            'comm_type'       => $comm_type,
            'medical_details' => $medical_details,
            'preferred_date'  => $preferred_date ? $preferred_date : null,
            'doc_file_id'     => $file_id ? $file_id : null,
            'doc_file_url'    => $file_url ? $file_url : null,
            'doc_file_name'   => $file_name ? $file_name : null,
            'status'          => 'new',
            'submitted_at'    => current_time('mysql'),
        ),
        array('%s','%s','%s','%s','%s','%s','%s','%s','%s','%d','%s','%s','%s','%s')
    );

    if ( ! $inserted ) {
        wp_send_json_error( array('message' => 'Submission failed. Please try again.') );
    }

    /* ── Email data ──────────────────────────────────────── */
    $eq_types      = apt_enquiry_types();
    $cm_types      = apt_comm_types();
    $eq_label      = isset($eq_types[$enquiry_type]) ? $eq_types[$enquiry_type]['label'] : $enquiry_type;
    $cm_label      = isset($cm_types[$comm_type])    ? $cm_types[$comm_type]['label']    : $comm_type;
    $site_name     = get_bloginfo('name');
    $site_url      = home_url();
    $apt_id        = $wpdb->insert_id;
    $ref_num       = 'APT-' . str_pad($apt_id, 4, '0', STR_PAD_LEFT);
    $pref_date_fmt = $preferred_date ? date('l, F j, Y', strtotime($preferred_date)) : 'Not specified';
    $submitted_fmt = date('F j, Y \a\t g:i A', strtotime(current_time('mysql')));

    /* ── Pull email settings ──────────────────────────── */
    $es = apt_get_email_settings();

    /* ── ADMIN HTML email ─────────────────────────────── */
    if ( $es['admin_enabled'] ) {

        $admin_to      = $es['admin_to'] ?: get_option('admin_email');
        $admin_subject = apt_parse_subject( $es['admin_subject'] ?: '[New Appointment] {ref} — {enquiry} from {name}', array(
            '{ref}'     => $ref_num,
            '{name}'    => $name,
            '{enquiry}' => $eq_label,
            '{email}'   => $email,
            '{date}'    => $pref_date_fmt,
        ));

        $admin_headers = array( 'Content-Type: text/html; charset=UTF-8' );
        if ( $es['admin_from_name'] && $es['admin_from_email'] ) {
            $admin_headers[] = "From: {$es['admin_from_name']} <{$es['admin_from_email']}>";
        }
        $admin_headers[] = "Reply-To: {$name} <{$email}>";
        if ( $es['admin_cc'] ) {
            $admin_headers[] = 'Cc: ' . $es['admin_cc'];
        }

        $admin_html = apt_admin_email_html(array(
            'ref_num'      => $ref_num,
            'name'         => $name,
            'email'        => $email,
            'phone'        => $country_code . ' ' . $phone,
            'country'      => $country,
            'eq_label'     => $eq_label,
            'cm_label'     => $cm_label,
            'pref_date'    => $pref_date_fmt,
            'medical'      => $medical_details,
            'doc_name'     => $file_name,
            'doc_url'      => $file_url,
            'submitted'    => $submitted_fmt,
            'site_name'    => $site_name,
            'site_url'     => $site_url,
            'reply_email'  => $email,
            'primary_color'=> $es['primary_color'],
            'accent_color' => $es['accent_color'],
            'logo_url'     => $es['logo_url'],
            'footer_text'  => $es['footer_text'],
        ));

        wp_mail( $admin_to, $admin_subject, $admin_html, $admin_headers );
    }

    /* ── USER confirmation HTML email ─────────────────── */
    if ( $email && $es['user_enabled'] ) {

        $user_subject = apt_parse_subject( $es['user_subject'] ?: '✅ Appointment Confirmed — {ref} | {site}', array(
            '{ref}'     => $ref_num,
            '{name}'    => $name,
            '{enquiry}' => $eq_label,
            '{site}'    => $site_name,
        ));

        $user_headers = array( 'Content-Type: text/html; charset=UTF-8' );
        if ( $es['user_from_name'] && $es['user_from_email'] ) {
            $user_headers[] = "From: {$es['user_from_name']} <{$es['user_from_email']}>";
        }
        if ( $es['user_reply_to'] ) {
            $user_headers[] = "Reply-To: {$es['user_reply_to']}";
        }

        $user_html = apt_user_email_html(array(
            'ref_num'      => $ref_num,
            'name'         => $name,
            'eq_label'     => $eq_label,
            'cm_label'     => $cm_label,
            'pref_date'    => $pref_date_fmt,
            'phone'        => $country_code . ' ' . $phone,
            'country'      => $country,
            'submitted'    => $submitted_fmt,
            'site_name'    => $site_name,
            'site_url'     => $site_url,
            'admin_email'  => get_option('admin_email'),
            'primary_color'=> $es['primary_color'],
            'accent_color' => $es['accent_color'],
            'logo_url'     => $es['logo_url'],
            'footer_text'  => $es['footer_text'],
        ));

        wp_mail( $email, $user_subject, $user_html, $user_headers );
    }

    wp_send_json_success( array(
        'message' => 'Appointment submitted successfully.',
        'id'      => $wpdb->insert_id,
    ) );
}
endif;


/* ============================================================
   4. AJAX — ADMIN ACTIONS
   ============================================================ */

add_action( 'wp_ajax_apt_update_status', 'apt_update_status' );
if ( ! function_exists('apt_update_status') ) :
function apt_update_status() {
    check_ajax_referer( 'apt_admin_nonce', 'nonce' );
    if ( ! current_user_can('manage_options') ) wp_send_json_error();
    global $wpdb;
    $table  = $wpdb->prefix . 'appointments';
    $id     = absint( $_POST['id']     ?? 0 );
    $status = sanitize_text_field( $_POST['status'] ?? 'new' );
    $valid  = array('new','in-progress','confirmed','completed','cancelled');
    if ( ! in_array($status, $valid, true) ) wp_send_json_error();
    $wpdb->update( $table, array('status'=>$status), array('id'=>$id), array('%s'), array('%d') );
    wp_send_json_success();
}
endif;

add_action( 'wp_ajax_apt_save_notes', 'apt_save_notes' );
if ( ! function_exists('apt_save_notes') ) :
function apt_save_notes() {
    check_ajax_referer( 'apt_admin_nonce', 'nonce' );
    if ( ! current_user_can('manage_options') ) wp_send_json_error();
    global $wpdb;
    $table = $wpdb->prefix . 'appointments';
    $id    = absint( $_POST['id'] ?? 0 );
    $notes = sanitize_textarea_field( $_POST['notes'] ?? '' );
    $wpdb->update( $table, array('notes'=>$notes), array('id'=>$id), array('%s'), array('%d') );
    wp_send_json_success();
}
endif;

add_action( 'wp_ajax_apt_delete', 'apt_delete' );
if ( ! function_exists('apt_delete') ) :
function apt_delete() {
    check_ajax_referer( 'apt_admin_nonce', 'nonce' );
    if ( ! current_user_can('manage_options') ) wp_send_json_error();
    global $wpdb;
    $table = $wpdb->prefix . 'appointments';
    $ids   = array_map( 'absint', (array)( $_POST['ids'] ?? array() ) );
    if ( empty($ids) ) wp_send_json_error();
    $ph    = implode( ',', array_fill(0, count($ids), '%d') );
    $wpdb->query( $wpdb->prepare( "DELETE FROM {$table} WHERE id IN ({$ph})", $ids ) );
    wp_send_json_success( array('deleted' => count($ids)) );
}
endif;

add_action( 'admin_post_apt_export_csv', 'apt_export_csv' );
if ( ! function_exists('apt_export_csv') ) :
function apt_export_csv() {
    if ( ! current_user_can('manage_options') ) wp_die('Forbidden');
    check_admin_referer('apt_export_csv');
    global $wpdb;
    $table = $wpdb->prefix . 'appointments';
    $rows  = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY submitted_at DESC", ARRAY_A );
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=appointments-' . date('Y-m-d') . '.csv');
    $out = fopen('php://output','w');
    fputcsv($out, array('ID','Name','Email','Phone','Country','Enquiry','Communication','Preferred Date','Medical Details','Document','Status','Notes','Submitted'));
    foreach ( $rows as $r ) {
        fputcsv($out, array(
            $r['id'], $r['name'], $r['email'],
            $r['country_code'].' '.$r['phone'], $r['country'],
            $r['enquiry_type'], $r['comm_type'],
            $r['preferred_date'] ? date('M j, Y', strtotime($r['preferred_date'])) : '',
            $r['medical_details'], $r['doc_file_name'],
            $r['status'], $r['notes'], $r['submitted_at'],
        ));
    }
    fclose($out);
    exit;
}
endif;


/* ============================================================
   5. ADMIN MENU + DASHBOARD
   ============================================================ */

add_action( 'admin_menu', 'apt_admin_menu' );
if ( ! function_exists('apt_admin_menu') ) :
function apt_admin_menu() {
    add_menu_page(
        'Appointments', 'Appointments', 'manage_options',
        'apt-dashboard', 'apt_dashboard_page',
        'dashicons-calendar-alt', 5
    );
    add_submenu_page(
        'apt-dashboard',
        'Email Settings',
        '✉️ Email Settings',
        'manage_options',
        'apt-email-settings',
        'apt_email_settings_page'
    );
}
endif;

/* ── Save email settings ──────────────────────────────── */
add_action( 'admin_post_apt_save_email_settings', 'apt_save_email_settings' );
if ( ! function_exists('apt_save_email_settings') ) :
function apt_save_email_settings() {
    if ( ! current_user_can('manage_options') ) wp_die('Forbidden');
    check_admin_referer('apt_email_settings_nonce');

    $fields = array(
        'apt_email_admin_enabled',
        'apt_email_admin_to',
        'apt_email_admin_cc',
        'apt_email_admin_from_name',
        'apt_email_admin_from_email',
        'apt_email_admin_subject',
        'apt_email_user_enabled',
        'apt_email_user_from_name',
        'apt_email_user_from_email',
        'apt_email_user_subject',
        'apt_email_user_reply_to',
        'apt_email_logo_url',
        'apt_email_footer_text',
        'apt_email_primary_color',
        'apt_email_accent_color',
    );

    foreach ( $fields as $f ) {
        if ( $f === 'apt_email_admin_enabled' || $f === 'apt_email_user_enabled' ) {
            update_option( $f, isset($_POST[$f]) ? '1' : '0' );
        } elseif ( $f === 'apt_email_admin_cc' ) {
            // Store CC as comma-separated, validate each
            $raw = sanitize_text_field( $_POST[$f] ?? '' );
            update_option( $f, $raw );
        } elseif ( strpos($f,'email') !== false && strpos($f,'subject') === false ) {
            update_option( $f, sanitize_email( $_POST[$f] ?? '' ) );
        } elseif ( $f === 'apt_email_logo_url' ) {
            update_option( $f, esc_url_raw( $_POST[$f] ?? '' ) );
        } elseif ( $f === 'apt_email_primary_color' || $f === 'apt_email_accent_color' ) {
            $val = sanitize_hex_color( $_POST[$f] ?? '' );
            update_option( $f, $val ?: ( $f === 'apt_email_primary_color' ? '#214081' : '#E91D26' ) );
        } else {
            update_option( $f, sanitize_text_field( $_POST[$f] ?? '' ) );
        }
    }

    wp_redirect( add_query_arg(array('page'=>'apt-email-settings','saved'=>'1'), admin_url('admin.php')) );
    exit;
}
endif;

if ( ! function_exists('apt_dashboard_page') ) :
function apt_dashboard_page() {
    global $wpdb;
    $table     = $wpdb->prefix . 'appointments';
    $nonce     = wp_create_nonce('apt_admin_nonce');
    $exp_url   = wp_nonce_url( admin_url('admin-post.php?action=apt_export_csv'), 'apt_export_csv' );
    $eq_types  = apt_enquiry_types();
    $cm_types  = apt_comm_types();
    $status_cfg= apt_status_config();

    /* Filters */
    $s       = sanitize_text_field( $_GET['s']      ?? '' );
    $fstatus = sanitize_text_field( $_GET['status'] ?? '' );
    $ftype   = sanitize_text_field( $_GET['type']   ?? '' );
    $page    = max(1, absint( $_GET['paged'] ?? 1 ) );
    $per     = 20;
    $offset  = ($page - 1) * $per;

    /* Build WHERE */
    $where  = 'WHERE 1=1';
    $params = array();
    if ( $s ) {
        $like    = '%' . $wpdb->esc_like($s) . '%';
        $where  .= ' AND (name LIKE %s OR email LIKE %s OR phone LIKE %s)';
        $params  = array_merge($params, array($like, $like, $like));
    }
    if ( $fstatus ) { $where .= ' AND status = %s'; $params[] = $fstatus; }
    if ( $ftype   ) { $where .= ' AND enquiry_type = %s'; $params[] = $ftype; }

    if ( $params ) {
        $total = $wpdb->get_var( $wpdb->prepare("SELECT COUNT(*) FROM {$table} {$where}", $params) );
        $data_sql = "SELECT * FROM {$table} {$where} ORDER BY submitted_at DESC LIMIT %d OFFSET %d";
        $rows = $wpdb->get_results( $wpdb->prepare($data_sql, array_merge($params, array($per, $offset))) );
    } else {
        $total = $wpdb->get_var("SELECT COUNT(*) FROM {$table}");
        $rows  = $wpdb->get_results("SELECT * FROM {$table} ORDER BY submitted_at DESC LIMIT {$per} OFFSET {$offset}");
    }
    $pages = max(1, ceil($total / $per));

    /* Stats */
    $stat_rows = $wpdb->get_results("SELECT status, COUNT(*) cnt FROM {$table} GROUP BY status", OBJECT_K);
    $stats = array();
    foreach ( array('new','in-progress','confirmed','completed','cancelled') as $sk ) {
        $stats[$sk] = isset($stat_rows[$sk]) ? (int)$stat_rows[$sk]->cnt : 0;
    }

    /* Rows JSON for modal */
    $rows_json = array();
    foreach ( $rows as $r ) {
        $rows_json[$r->id] = (array)$r;
    }

    /* Enquiry/comm as simple key=>label arrays for JS */
    $eq_labels = array();
    foreach ( $eq_types as $k => $v ) { $eq_labels[$k] = $v['label']; }
    $cm_labels = array();
    foreach ( $cm_types as $k => $v ) { $cm_labels[$k] = $v['label']; }
    $sc_js = array();
    foreach ( $status_cfg as $k => $v ) { $sc_js[$k] = array('label'=>$v['label'],'color'=>$v['color'],'bg'=>$v['bg']); }

    ?>
    <style>
    .apt-wrap{max-width:1400px}
    .apt-hdr{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:24px}
    .apt-hdr-title{font-size:22px;font-weight:800;color:#1d2327;display:flex;align-items:center;gap:10px}
    .apt-hdr-title .dashicons{font-size:26px;color:#214081;width:26px;height:26px}
    .apt-badge-count{font-size:12px;font-weight:500;color:#6b7280;background:#f0f0f1;padding:3px 10px;border-radius:20px}
    .apt-stats{display:grid;grid-template-columns:repeat(5,1fr);gap:14px;margin-bottom:24px}
    .apt-stat{background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:16px 18px;display:flex;align-items:center;gap:12px;box-shadow:0 1px 4px rgba(0,0,0,.04)}
    .apt-stat-ico{width:40px;height:40px;border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
    .apt-stat-ico .dashicons{font-size:18px;width:18px;height:18px;line-height:1}
    .apt-stat-num{font-size:24px;font-weight:900;color:#1d2327;line-height:1}
    .apt-stat-lbl{font-size:11px;color:#6b7280;font-weight:600;margin-top:2px}
    .apt-toolbar{display:flex;align-items:center;gap:10px;flex-wrap:wrap;background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:12px 16px;margin-bottom:14px}
    .apt-toolbar input,.apt-toolbar select{border:1px solid #c3c4c7;border-radius:5px;padding:7px 10px;font-size:13px;color:#1d2327;background:#fff;outline:none}
    .apt-toolbar input{width:220px}
    .apt-toolbar input:focus,.apt-toolbar select:focus{border-color:#2271b1;box-shadow:0 0 0 1px #2271b1}
    .apt-sp{flex:1}
    .apt-table-wrap{background:#fff;border:1px solid #e5e7eb;border-radius:10px;overflow:hidden;box-shadow:0 1px 4px rgba(0,0,0,.04)}
    .apt-table{width:100%;border-collapse:collapse;font-size:13px}
    .apt-table th{background:#f9fafb;border-bottom:1px solid #e5e7eb;padding:10px 12px;text-align:left;font-weight:700;color:#374151;font-size:11px;text-transform:uppercase;letter-spacing:.4px;white-space:nowrap}
    .apt-table td{padding:11px 12px;border-bottom:1px solid #f3f4f6;color:#1d2327;vertical-align:middle}
    .apt-table tr:last-child td{border-bottom:none}
    .apt-table tr:hover td{background:#fafafa}
    .apt-table tr.apt-sel td{background:#eff6ff}
    .apt-cb{width:14px;height:14px;accent-color:#214081;cursor:pointer}
    .apt-badge-eq{display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:600;padding:3px 9px;border-radius:6px;background:#EEF3FB;color:#214081;white-space:nowrap}
    .apt-sel-status{font-size:12px;border:1px solid #e5e7eb;border-radius:5px;padding:3px 6px;background:#fff;cursor:pointer;color:#1d2327}
    .apt-actions{display:flex;gap:5px}
    .apt-btn-v{background:#EEF3FB;border:none;color:#214081;border-radius:5px;padding:5px 9px;font-size:12px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:3px}
    .apt-btn-v:hover{background:#dde8fa}
    .apt-btn-d{background:#fce8e8;border:none;color:#d63638;border-radius:5px;padding:5px 9px;font-size:12px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:3px}
    .apt-btn-d:hover{background:#f8b8b8}
    .apt-bulk-bar{display:none;align-items:center;gap:10px;padding:10px 16px;background:#eff6ff;border-bottom:1px solid #dbeafe;font-size:13px;color:#214081;font-weight:600}
    .apt-bulk-bar.on{display:flex}
    .apt-bulk-del{background:#d63638;color:#fff;border:none;border-radius:5px;padding:6px 14px;font-size:12px;font-weight:700;cursor:pointer}
    .apt-pg{display:flex;align-items:center;gap:5px;padding:12px 16px;border-top:1px solid #e5e7eb;background:#f9fafb;flex-wrap:wrap}
    .apt-pg-info{font-size:12px;color:#6b7280;flex:1}
    .apt-pg-btn{display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid #e5e7eb;background:#fff;color:#1d2327;font-size:13px;text-decoration:none;font-weight:600}
    .apt-pg-btn:hover{border-color:#214081;color:#214081}
    .apt-pg-btn.on{background:#214081;border-color:#214081;color:#fff}
    .apt-pg-btn.off{opacity:.4;pointer-events:none}
    .apt-empty-row td{text-align:center;padding:48px;color:#6b7280}
    /* Modal */
    .apt-overlay{display:none;position:fixed;inset:0;z-index:99999;background:rgba(0,0,0,.55);align-items:center;justify-content:center;padding:20px}
    .apt-overlay.on{display:flex}
    .apt-modal{background:#fff;border-radius:14px;width:100%;max-width:680px;max-height:92vh;overflow-y:auto;box-shadow:0 24px 80px rgba(0,0,0,.3);animation:aptIn .2s ease}
    @keyframes aptIn{from{opacity:0;transform:scale(.95)}to{opacity:1;transform:scale(1)}}
    .apt-modal-hd{display:flex;align-items:center;justify-content:space-between;padding:18px 22px;border-bottom:1px solid #e5e7eb;position:sticky;top:0;background:#fff;z-index:1}
    .apt-modal-hd h2{font-size:16px;font-weight:800;color:#1d2327}
    .apt-modal-x{background:none;border:none;font-size:22px;cursor:pointer;color:#6b7280;padding:2px 6px;border-radius:5px;line-height:1}
    .apt-modal-x:hover{background:#f3f4f6}
    .apt-modal-bd{padding:22px}
    .apt-modal-ft{padding:14px 22px;border-top:1px solid #e5e7eb;display:flex;gap:10px;justify-content:flex-end;background:#f9fafb;border-radius:0 0 14px 14px}
    .apt-dg{display:grid;grid-template-columns:1fr 1fr;gap:14px}
    .apt-di{display:flex;flex-direction:column;gap:3px}
    .apt-di.full{grid-column:1/-1}
    .apt-dl{font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#6b7280}
    .apt-dv{font-size:14px;color:#1d2327;font-weight:600;word-break:break-word}
    .apt-notes-ta{width:100%;border:1px solid #e5e7eb;border-radius:8px;padding:10px;font-size:13px;color:#1d2327;resize:vertical;min-height:80px;font-family:inherit;outline:none;box-sizing:border-box}
    .apt-notes-ta:focus{border-color:#214081;box-shadow:0 0 0 2px rgba(33,64,129,.1)}
    .apt-save-notes{background:#214081;color:#fff;border:none;border-radius:7px;padding:7px 16px;font-size:13px;font-weight:700;cursor:pointer;margin-top:8px}
    .apt-del-btn{background:#d63638;color:#fff;border:none;border-radius:7px;padding:8px 16px;font-size:13px;font-weight:700;cursor:pointer}
    @media(max-width:900px){.apt-stats{grid-template-columns:repeat(3,1fr)}.apt-dg{grid-template-columns:1fr}}
    @media(max-width:600px){.apt-stats{grid-template-columns:1fr 1fr}.apt-toolbar input{width:140px}}
    </style>

    <div class="wrap apt-wrap">

    <div class="apt-hdr">
        <div class="apt-hdr-title">
            <span class="dashicons dashicons-calendar-alt"></span>
            Appointments
            <span class="apt-badge-count"><?php echo number_format($total); ?> total</span>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <a href="<?php echo esc_url($exp_url); ?>" class="button">
                <span class="dashicons dashicons-download" style="margin-top:3px;font-size:15px;width:15px;height:15px;"></span> Export CSV
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="apt-stats">
    <?php
    $stat_defs = array(
        array('label'=>'Total',       'n'=>$total,              'ico'=>'dashicons-calendar-alt','ic_bg'=>'#EEF3FB','ic_c'=>'#214081'),
        array('label'=>'New',         'n'=>$stats['new'],       'ico'=>'dashicons-bell',        'ic_bg'=>'#e8f0fb','ic_c'=>'#2271b1'),
        array('label'=>'In Progress', 'n'=>$stats['in-progress'],'ico'=>'dashicons-update',     'ic_bg'=>'#fcf9e8','ic_c'=>'#996800'),
        array('label'=>'Confirmed',   'n'=>$stats['confirmed'], 'ico'=>'dashicons-yes-alt',     'ic_bg'=>'#edfaef','ic_c'=>'#00693c'),
        array('label'=>'Completed',   'n'=>$stats['completed'], 'ico'=>'dashicons-saved',       'ic_bg'=>'#EEF3FB','ic_c'=>'#214081'),
    );
    foreach ( $stat_defs as $sd ) : ?>
    <div class="apt-stat">
        <div class="apt-stat-ico" style="background:<?php echo $sd['ic_bg']; ?>">
            <span class="dashicons <?php echo $sd['ico']; ?>" style="color:<?php echo $sd['ic_c']; ?>"></span>
        </div>
        <div>
            <div class="apt-stat-num"><?php echo number_format($sd['n']); ?></div>
            <div class="apt-stat-lbl"><?php echo $sd['label']; ?></div>
        </div>
    </div>
    <?php endforeach; ?>
    </div>

    <!-- Toolbar -->
    <form method="get" action="">
    <input type="hidden" name="page" value="apt-dashboard">
    <div class="apt-toolbar">
        <input type="text" name="s" value="<?php echo esc_attr($s); ?>" placeholder="Search name, email, phone…">
        <select name="status" onchange="this.form.submit()">
            <option value="">All Statuses</option>
            <?php foreach ( $status_cfg as $sk => $sv ) : ?>
            <option value="<?php echo $sk; ?>" <?php selected($fstatus,$sk); ?>><?php echo $sv['label']; ?></option>
            <?php endforeach; ?>
        </select>
        <select name="type" onchange="this.form.submit()">
            <option value="">All Enquiry Types</option>
            <?php foreach ( $eq_types as $ek => $ev ) : ?>
            <option value="<?php echo $ek; ?>" <?php selected($ftype,$ek); ?>><?php echo $ev['label']; ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="button">Search</button>
        <?php if ( $s || $fstatus || $ftype ) : ?>
        <a href="<?php echo admin_url('admin.php?page=apt-dashboard'); ?>" class="button">Clear</a>
        <?php endif; ?>
        <div class="apt-sp"></div>
        <span style="font-size:12px;color:#6b7280"><?php echo count($rows); ?> of <?php echo $total; ?></span>
    </div>
    </form>

    <!-- Bulk bar -->
    <div class="apt-bulk-bar" id="aptBulkBar">
        <span id="aptBulkCnt">0 selected</span>
        <button class="apt-bulk-del" onclick="aptBulkDel()">🗑 Delete Selected</button>
        <button class="button" onclick="aptClearSel()">Cancel</button>
    </div>

    <!-- Table -->
    <div class="apt-table-wrap">
    <table class="apt-table">
        <thead>
        <tr>
            <th><input type="checkbox" class="apt-cb" id="aptSelAll" onclick="aptToggleAll(this)"></th>
            <th>#</th><th>Patient</th><th>Contact</th><th>Country</th>
            <th>Enquiry</th><th>Via</th><th>Pref. Date</th><th>Document</th><th>Status</th>
            <th>Submitted</th><th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php if ( empty($rows) ) : ?>
        <tr class="apt-empty-row">
            <td colspan="11">
                <span class="dashicons dashicons-calendar" style="font-size:36px;width:36px;height:36px;color:#d1d5db;display:block;margin:0 auto 10px;"></span>
                No appointments found.
            </td>
        </tr>
        <?php else : ?>
        <?php foreach ( $rows as $r ) :
            $sc = isset($status_cfg[$r->status]) ? $status_cfg[$r->status] : $status_cfg['new'];
            $eq = isset($eq_types[$r->enquiry_type]) ? $eq_types[$r->enquiry_type] : null;
            $cm = isset($cm_types[$r->comm_type])    ? $cm_types[$r->comm_type]    : null;
        ?>
        <tr id="apt-row-<?php echo $r->id; ?>">
            <td><input type="checkbox" class="apt-cb apt-rcb" value="<?php echo $r->id; ?>" onchange="aptRowSel(this)"></td>
            <td style="color:#6b7280;font-size:12px">#<?php echo $r->id; ?></td>
            <td>
                <strong><?php echo esc_html($r->name); ?></strong>
                <div style="font-size:11px;color:#6b7280"><?php echo esc_html($r->email); ?></div>
            </td>
            <td>
                <span style="font-weight:600"><?php echo esc_html($r->country_code); ?></span>
                <?php echo esc_html($r->phone); ?>
            </td>
            <td style="font-size:12px"><?php echo esc_html($r->country); ?></td>
            <td>
                <?php if ( $eq ) : ?>
                <span class="apt-badge-eq">
                    <i class="fas <?php echo $eq['icon']; ?>" style="color:<?php echo $eq['color']; ?>;font-size:11px;"></i>
                    <?php echo esc_html($eq['label']); ?>
                </span>
                <?php else : echo esc_html($r->enquiry_type); endif; ?>
            </td>
            <td>
                <?php if ( $cm ) : ?>
                <span style="font-size:12px;display:inline-flex;align-items:center;gap:5px;">
                    <span style="width:20px;height:20px;border-radius:50%;background:<?php echo $cm['color']; ?>;display:inline-flex;align-items:center;justify-content:center;">
                        <i class="<?php echo $cm['icon']; ?>" style="font-size:10px;color:#fff;"></i>
                    </span>
                    <?php echo esc_html($cm['label']); ?>
                </span>
                <?php else : echo esc_html($r->comm_type); endif; ?>
            </td>
            <td style="white-space:nowrap;font-size:12px;">
                <?php if ( $r->preferred_date ) : ?>
                    <strong style="color:var(--blue,#214081)"><?php echo date('M j, Y', strtotime($r->preferred_date)); ?></strong>
                <?php else : ?>
                    <span style="color:#9ca3af">— </span>
                <?php endif; ?>
            </td>
            <td>
                <?php if ( $r->doc_file_url ) : ?>
                <a href="<?php echo esc_url($r->doc_file_url); ?>" target="_blank" rel="noopener"
                   style="font-size:12px;color:#214081;display:inline-flex;align-items:center;gap:3px;">
                    <span class="dashicons dashicons-media-document" style="font-size:14px;width:14px;height:14px;color:#E91D26;"></span>
                    <?php echo esc_html( substr($r->doc_file_name, 0, 16) . (strlen($r->doc_file_name)>16?'…':'') ); ?>
                </a>
                <?php else : echo '<span style="color:#9ca3af;font-size:12px;">—</span>'; endif; ?>
            </td>
            <td>
                <select class="apt-sel-status"
                        onchange="aptUpdStatus(<?php echo $r->id; ?>,this.value,this)"
                        style="background:<?php echo $sc['bg']; ?>;color:<?php echo $sc['color']; ?>;">
                    <?php foreach ( $status_cfg as $sk => $sv ) : ?>
                    <option value="<?php echo $sk; ?>" <?php selected($r->status,$sk); ?>><?php echo $sv['label']; ?></option>
                    <?php endforeach; ?>
                </select>
            </td>
            <td style="font-size:11.5px;color:#6b7280;white-space:nowrap">
                <?php echo date('M j, Y', strtotime($r->submitted_at)); ?><br>
                <?php echo date('g:i A',  strtotime($r->submitted_at)); ?>
            </td>
            <td>
                <div class="apt-actions">
                    <button class="apt-btn-v" onclick="aptView(<?php echo $r->id; ?>)">
                        <span class="dashicons dashicons-visibility" style="font-size:13px;width:13px;height:13px;line-height:1;"></span> View
                    </button>
                    <button class="apt-btn-d" onclick="aptDelOne(<?php echo $r->id; ?>)">
                        <span class="dashicons dashicons-trash" style="font-size:13px;width:13px;height:13px;line-height:1;"></span>
                    </button>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>

    <?php if ( $pages > 1 ) : ?>
    <div class="apt-pg">
        <div class="apt-pg-info">Page <?php echo $page; ?> of <?php echo $pages; ?></div>
        <?php
        $bu = add_query_arg(
            array_filter(array('page'=>'apt-dashboard','s'=>$s,'status'=>$fstatus,'type'=>$ftype)),
            admin_url('admin.php')
        );
        echo '<a class="apt-pg-btn'.($page<=1?' off':'').'" href="'.add_query_arg('paged',$page-1,$bu).'">‹</a>';
        $st=max(1,$page-2); $en=min($pages,$page+2);
        if($st>1)  echo '<a class="apt-pg-btn" href="'.add_query_arg('paged',1,$bu).'">1</a>';
        if($st>2)  echo '<span style="padding:0 4px;color:#6b7280">…</span>';
        for($p=$st;$p<=$en;$p++) echo '<a class="apt-pg-btn'.($p==$page?' on':'').'" href="'.add_query_arg('paged',$p,$bu).'">'.$p.'</a>';
        if($en<$pages-1) echo '<span style="padding:0 4px;color:#6b7280">…</span>';
        if($en<$pages) echo '<a class="apt-pg-btn" href="'.add_query_arg('paged',$pages,$bu).'">'.$pages.'</a>';
        echo '<a class="apt-pg-btn'.($page>=$pages?' off':'').'" href="'.add_query_arg('paged',$page+1,$bu).'">›</a>';
        ?>
    </div>
    <?php endif; ?>
    </div>
    </div>

    <!-- Modal -->
    <div class="apt-overlay" id="aptModal">
    <div class="apt-modal">
        <div class="apt-modal-hd">
            <h2 id="aptModalTitle">Appointment Details</h2>
            <button class="apt-modal-x" onclick="aptCloseModal()">&#215;</button>
        </div>
        <div class="apt-modal-bd" id="aptModalBody">
            <p style="text-align:center;padding:24px;color:#6b7280">Loading…</p>
        </div>
        <div class="apt-modal-ft">
            <button class="button button-secondary" onclick="aptCloseModal()">Close</button>
            <button class="apt-del-btn" id="aptModalDelBtn">🗑 Delete</button>
        </div>
    </div>
    </div>

    <script>
    var APT_NONCE   = '<?php echo esc_js($nonce); ?>';
    var APT_AJAX    = '<?php echo esc_js(admin_url("admin-ajax.php")); ?>';
    var APT_ROWS    = <?php echo wp_json_encode($rows_json); ?>;
    var APT_EQ_LBL  = <?php echo wp_json_encode($eq_labels); ?>;
    var APT_CM_LBL  = <?php echo wp_json_encode($cm_labels); ?>;
    var APT_SC      = <?php echo wp_json_encode($sc_js); ?>;

    function escH(s){return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')}

    function aptView(id) {
        var r = APT_ROWS[id]; if(!r) return;
        document.getElementById('aptModalTitle').textContent = 'Appointment #'+r.id;
        document.getElementById('aptModalDelBtn').onclick = function(){ aptDelOne(id); };
        var sc  = APT_SC[r.status] || APT_SC['new'];
        var sub = new Date(r.submitted_at).toLocaleString('en-US',{year:'numeric',month:'short',day:'numeric',hour:'2-digit',minute:'2-digit'});
        var docHtml = r.doc_file_url
            ? '<a href="'+escH(r.doc_file_url)+'" target="_blank" rel="noopener" style="color:#214081;display:inline-flex;align-items:center;gap:5px;">📎 '+escH(r.doc_file_name)+'</a>'
            : '<span style="color:#9ca3af">None</span>';
        document.getElementById('aptModalBody').innerHTML =
            '<div class="apt-dg">'
            +di('Name',      escH(r.name))
            +di('Email',     '<a href="mailto:'+escH(r.email)+'">'+escH(r.email)+'</a>',true)
            +di('Phone',     escH(r.country_code)+' '+escH(r.phone))
            +di('Country',   escH(r.country))
            +di('Enquiry',         escH(APT_EQ_LBL[r.enquiry_type]||r.enquiry_type))
            +di('Via',             escH(APT_CM_LBL[r.comm_type]||r.comm_type))
            +di('Preferred Date',  r.preferred_date ? escH(new Date(r.preferred_date+'T00:00:00').toLocaleDateString('en-US',{weekday:'short',year:'numeric',month:'long',day:'numeric'})) : '—')
            
            +di('Status',    '<span style="background:'+sc.bg+';color:'+sc.color+';padding:3px 10px;border-radius:20px;font-size:12px;font-weight:700">'+escH(sc.label)+'</span>',true)
            +di('Submitted', escH(sub))
            +(r.medical_details ? di('Medical Details','<div style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;padding:12px;font-size:13px;white-space:pre-wrap;line-height:1.6;color:#374151">'+escH(r.medical_details)+'</div>',true,true) : '')
            +di('Document',  docHtml, true, true)
            +'<div class="apt-di full"><div class="apt-dl" style="margin-bottom:6px">Admin Notes</div>'
            +'<textarea class="apt-notes-ta" id="aptNotesTA" placeholder="Internal notes…">'+escH(r.notes||'')+'</textarea>'
            +'<button class="apt-save-notes" onclick="aptSaveNotes('+r.id+')">Save Notes</button>'
            +'</div>'
            +'</div>';
        document.getElementById('aptModal').classList.add('on');
        document.body.style.overflow='hidden';
    }
    function di(label,value,raw,full){
        return '<div class="apt-di'+(full?' full':'')+'"><div class="apt-dl">'+label+'</div><div class="apt-dv">'+(raw?value:escH(value||'—'))+'</div></div>';
    }
    function aptCloseModal(){
        document.getElementById('aptModal').classList.remove('on');
        document.body.style.overflow='';
    }
    document.getElementById('aptModal').addEventListener('click',function(e){if(e.target===this)aptCloseModal();});
    document.addEventListener('keydown',function(e){if(e.key==='Escape')aptCloseModal();});

    function aptSaveNotes(id){
        var notes=document.getElementById('aptNotesTA').value;
        var fd=new FormData();
        fd.append('action','apt_save_notes');fd.append('nonce',APT_NONCE);
        fd.append('id',id);fd.append('notes',notes);
        fetch(APT_AJAX,{method:'POST',body:fd,credentials:'same-origin'}).then(function(r){return r.json()}).then(function(res){
            if(res.success){var btn=document.querySelector('.apt-save-notes');btn.textContent='✓ Saved!';btn.style.background='#00693c';setTimeout(function(){btn.textContent='Save Notes';btn.style.background='';},2000);}
        });
    }
    function aptUpdStatus(id,status,sel){
        var fd=new FormData();
        fd.append('action','apt_update_status');fd.append('nonce',APT_NONCE);
        fd.append('id',id);fd.append('status',status);
        fetch(APT_AJAX,{method:'POST',body:fd,credentials:'same-origin'}).then(function(r){return r.json()}).then(function(res){
            if(res.success&&APT_SC[status]){sel.style.background=APT_SC[status].bg;sel.style.color=APT_SC[status].color;}
        });
    }
    function aptDelOne(id){
        if(!confirm('Delete this appointment?')) return;
        aptDoDelete([id],function(){var r=document.getElementById('apt-row-'+id);if(r)r.remove();aptCloseModal();});
    }
    function aptBulkDel(){
        var ids=Array.from(document.querySelectorAll('.apt-rcb:checked')).map(function(c){return c.value;});
        if(!ids.length) return;
        if(!confirm('Delete '+ids.length+' appointment(s)?')) return;
        aptDoDelete(ids,function(){ids.forEach(function(id){var r=document.getElementById('apt-row-'+id);if(r)r.remove();});aptClearSel();});
    }
    function aptDoDelete(ids,cb){
        var fd=new FormData();
        fd.append('action','apt_delete');fd.append('nonce',APT_NONCE);
        ids.forEach(function(id){fd.append('ids[]',id);});
        fetch(APT_AJAX,{method:'POST',body:fd,credentials:'same-origin'}).then(function(r){return r.json()}).then(function(){if(cb)cb();});
    }
    function aptToggleAll(cb){document.querySelectorAll('.apt-rcb').forEach(function(c){c.checked=cb.checked;aptRowSel(c,true);});aptUpdBulkBar();}
    function aptRowSel(cb,silent){var r=cb.closest('tr');if(cb.checked)r.classList.add('apt-sel');else{r.classList.remove('apt-sel');document.getElementById('aptSelAll').checked=false;}if(!silent)aptUpdBulkBar();}
    function aptUpdBulkBar(){var sel=document.querySelectorAll('.apt-rcb:checked');document.getElementById('aptBulkBar').classList.toggle('on',sel.length>0);document.getElementById('aptBulkCnt').textContent=sel.length+' selected';}
    function aptClearSel(){document.querySelectorAll('.apt-rcb,#aptSelAll').forEach(function(c){c.checked=false;});document.querySelectorAll('tr.apt-sel').forEach(function(r){r.classList.remove('apt-sel');});aptUpdBulkBar();}
    </script>
    <?php
}
endif;

/* ============================================================
   6. EMAIL SETTINGS HELPERS
   ============================================================ */

if ( ! function_exists('apt_get_email_settings') ) :
function apt_get_email_settings() {
    return array(
        'admin_enabled'    => get_option('apt_email_admin_enabled', '1') === '1',
        'admin_to'         => get_option('apt_email_admin_to',         ''),
        'admin_cc'         => get_option('apt_email_admin_cc',         ''),
        'admin_from_name'  => get_option('apt_email_admin_from_name',  get_bloginfo('name')),
        'admin_from_email' => get_option('apt_email_admin_from_email', get_option('admin_email')),
        'admin_subject'    => get_option('apt_email_admin_subject',    '[New Appointment] {ref} — {enquiry} from {name}'),
        'user_enabled'     => get_option('apt_email_user_enabled',  '1') === '1',
        'user_from_name'   => get_option('apt_email_user_from_name',   get_bloginfo('name')),
        'user_from_email'  => get_option('apt_email_user_from_email',  get_option('admin_email')),
        'user_subject'     => get_option('apt_email_user_subject',     '✅ Appointment Confirmed — {ref} | {site}'),
        'user_reply_to'    => get_option('apt_email_user_reply_to',    get_option('admin_email')),
        'logo_url'         => get_option('apt_email_logo_url',         ''),
        'footer_text'      => get_option('apt_email_footer_text',      ''),
        'primary_color'    => get_option('apt_email_primary_color',    '#214081'),
        'accent_color'     => get_option('apt_email_accent_color',     '#E91D26'),
    );
}
endif;

if ( ! function_exists('apt_parse_subject') ) :
function apt_parse_subject( $template, $vars ) {
    return str_replace( array_keys($vars), array_values($vars), $template );
}
endif;


/* ============================================================
   7. EMAIL SETTINGS PAGE
   ============================================================ */

if ( ! function_exists('apt_email_settings_page') ) :
function apt_email_settings_page() {
    $es      = apt_get_email_settings();
    $saved   = isset($_GET['saved']) && $_GET['saved'] === '1';
    $act_url = admin_url('admin-post.php');

    /* Send test email */
    $test_sent = false;
    if ( isset($_POST['apt_send_test']) && check_admin_referer('apt_test_email_nonce') ) {
        $test_to = sanitize_email($_POST['apt_test_to'] ?? get_option('admin_email'));
        $site_name = get_bloginfo('name');
        $test_html = apt_user_email_html(array(
            'ref_num'      => 'APT-TEST',
            'name'         => 'Test User',
            'eq_label'     => 'Make Appointment',
            'cm_label'     => 'WhatsApp',
            'pref_date'    => date('l, F j, Y'),
            'phone'        => '+66 123456789',
            'country'      => 'Thailand',
            'submitted'    => date('F j, Y \a\t g:i A'),
            'site_name'    => $site_name,
            'site_url'     => home_url(),
            'admin_email'  => get_option('admin_email'),
            'primary_color'=> $es['primary_color'],
            'accent_color' => $es['accent_color'],
            'logo_url'     => $es['logo_url'],
            'footer_text'  => $es['footer_text'],
        ));
        $test_headers = array('Content-Type: text/html; charset=UTF-8');
        if ( $es['user_from_name'] && $es['user_from_email'] ) {
            $test_headers[] = "From: {$es['user_from_name']} <{$es['user_from_email']}>";
        }
        wp_mail( $test_to, "✅ Test Email — {$site_name} Appointment System", $test_html, $test_headers );
        $test_sent = true;
    }
    ?>
    <style>
    .apt-es-wrap{max-width:860px;margin-top:20px}
    .apt-es-card{background:#fff;border:1px solid #e5e7eb;border-radius:12px;overflow:hidden;margin-bottom:24px;box-shadow:0 1px 4px rgba(0,0,0,.05)}
    .apt-es-card-head{background:linear-gradient(135deg,#162C60,#214081);padding:18px 24px;display:flex;align-items:center;gap:12px}
    .apt-es-card-head h2{font-size:15px;font-weight:800;color:#fff;margin:0}
    .apt-es-card-head p{font-size:12px;color:rgba(255,255,255,.6);margin:3px 0 0}
    .apt-es-card-head .dashicons{font-size:22px;width:22px;height:22px;color:rgba(255,255,255,.8)}
    .apt-es-body{padding:24px}
    .apt-es-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px}
    .apt-es-row.full{grid-template-columns:1fr}
    .apt-es-field{display:flex;flex-direction:column;gap:5px}
    .apt-es-field label{font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#374151}
    .apt-es-field .hint{font-size:11px;color:#9ca3af;margin-top:2px;line-height:1.4}
    .apt-es-field input[type=text],
    .apt-es-field input[type=email],
    .apt-es-field input[type=url],
    .apt-es-field input[type=color],
    .apt-es-field select,
    .apt-es-field textarea{
        border:1.5px solid #e5e7eb;border-radius:8px;padding:9px 12px;
        font-size:13.5px;color:#1d2327;background:#fff;outline:none;width:100%;box-sizing:border-box;
        transition:border-color .2s,box-shadow .2s;font-family:inherit;
    }
    .apt-es-field input:focus,.apt-es-field select:focus,.apt-es-field textarea:focus{border-color:#214081;box-shadow:0 0 0 3px rgba(33,64,129,.1)}
    .apt-es-field input[type=color]{padding:3px 6px;height:42px;cursor:pointer}
    .apt-es-toggle{display:flex;align-items:center;gap:10px;padding:12px 16px;background:#f9fafb;border:1.5px solid #e5e7eb;border-radius:8px;cursor:pointer}
    .apt-es-toggle input{width:18px;height:18px;accent-color:#214081;cursor:pointer;flex-shrink:0}
    .apt-es-toggle-lbl{font-size:14px;font-weight:700;color:#1d2327}
    .apt-es-toggle-sub{font-size:12px;color:#6b7280}
    .apt-es-divider{border:none;border-top:1px solid #f3f4f6;margin:20px 0}
    .apt-es-vars{background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;padding:14px 16px;margin-top:8px}
    .apt-es-vars p{font-size:11px;font-weight:700;color:#374151;margin:0 0 8px;text-transform:uppercase;letter-spacing:.5px}
    .apt-es-var-list{display:flex;flex-wrap:wrap;gap:6px}
    .apt-es-var{background:#EEF3FB;color:#214081;font-size:11px;font-weight:700;padding:3px 9px;border-radius:4px;font-family:monospace}
    .apt-save-btn{background:#214081;color:#fff;border:none;border-radius:8px;padding:11px 28px;font-size:14px;font-weight:700;cursor:pointer;transition:all .2s}
    .apt-save-btn:hover{background:#162C60;transform:translateY(-1px);box-shadow:0 6px 20px rgba(33,64,129,.3)}
    .apt-test-btn{background:#f9fafb;color:#214081;border:1.5px solid #214081;border-radius:8px;padding:10px 20px;font-size:13px;font-weight:700;cursor:pointer;transition:all .2s}
    .apt-test-btn:hover{background:#EEF3FB}
    .apt-notice-ok{background:#edfaef;border:1px solid rgba(22,163,74,.3);border-radius:8px;padding:12px 16px;color:#00693c;font-size:13px;font-weight:600;display:flex;align-items:center;gap:8px;margin-bottom:20px}
    .apt-notice-ok .dashicons{color:#00693c}
    .apt-section-badge{display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px}
    @media(max-width:700px){.apt-es-row{grid-template-columns:1fr}}
    </style>

    <div class="wrap apt-es-wrap">
    <h1 style="font-size:22px;font-weight:800;color:#1d2327;display:flex;align-items:center;gap:10px;margin-bottom:24px">
        <span class="dashicons dashicons-email-alt" style="font-size:28px;width:28px;height:28px;color:#214081"></span>
        Email Integration Settings
    </h1>

    <?php if ($saved) : ?>
    <div class="apt-notice-ok">
        <span class="dashicons dashicons-yes-alt"></span>
        Settings saved successfully! Emails will now use these configuration values.
    </div>
    <?php endif; ?>

    <?php if ($test_sent) : ?>
    <div class="apt-notice-ok">
        <span class="dashicons dashicons-email"></span>
        Test email sent! Check your inbox (and spam folder) within a few minutes.
    </div>
    <?php endif; ?>

    <form method="post" action="<?php echo esc_url($act_url); ?>">
    <?php wp_nonce_field('apt_email_settings_nonce'); ?>
    <input type="hidden" name="action" value="apt_save_email_settings">

    <!-- ── ADMIN EMAIL ──────────────────────────────── -->
    <div class="apt-es-card">
        <div class="apt-es-card-head">
            <span class="dashicons dashicons-admin-users"></span>
            <div>
                <h2>Admin Notification Email</h2>
                <p>Sent to your team when a new appointment is submitted</p>
            </div>
            <span class="apt-es-toggle" style="margin-left:auto;background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.2)">
                <input type="checkbox" name="apt_email_admin_enabled" id="adminEnabled" value="1"
                       <?php checked($es['admin_enabled']); ?>>
                <label for="adminEnabled" style="color:#fff;font-size:13px;font-weight:700;cursor:pointer">
                    <?php echo $es['admin_enabled'] ? 'Enabled' : 'Disabled'; ?>
                </label>
            </span>
        </div>
        <div class="apt-es-body">

            <div class="apt-es-row">
                <div class="apt-es-field">
                    <label>Send To <span style="color:#E91D26">*</span></label>
                    <input type="email" name="apt_email_admin_to"
                           value="<?php echo esc_attr($es['admin_to'] ?: get_option('admin_email')); ?>"
                           placeholder="<?php echo esc_attr(get_option('admin_email')); ?>">
                    <span class="hint">The email address that receives new appointment alerts</span>
                </div>
                <div class="apt-es-field">
                    <label>CC (optional)</label>
                    <input type="text" name="apt_email_admin_cc"
                           value="<?php echo esc_attr($es['admin_cc']); ?>"
                           placeholder="manager@example.com, team@example.com">
                    <span class="hint">Comma-separated — extra recipients copied on every alert</span>
                </div>
            </div>

            <div class="apt-es-row">
                <div class="apt-es-field">
                    <label>From Name</label>
                    <input type="text" name="apt_email_admin_from_name"
                           value="<?php echo esc_attr($es['admin_from_name']); ?>"
                           placeholder="<?php echo esc_attr(get_bloginfo('name')); ?>">
                </div>
                <div class="apt-es-field">
                    <label>From Email</label>
                    <input type="email" name="apt_email_admin_from_email"
                           value="<?php echo esc_attr($es['admin_from_email']); ?>"
                           placeholder="noreply@yourdomain.com">
                    <span class="hint">Use a domain email (e.g. noreply@yourdomain.com) to avoid spam filters</span>
                </div>
            </div>

            <div class="apt-es-row full">
                <div class="apt-es-field">
                    <label>Email Subject Line</label>
                    <input type="text" name="apt_email_admin_subject"
                           value="<?php echo esc_attr($es['admin_subject']); ?>"
                           placeholder="[New Appointment] {ref} — {enquiry} from {name}">
                    <div class="apt-es-vars">
                        <p>Available variables:</p>
                        <div class="apt-es-var-list">
                            <span class="apt-es-var">{ref}</span>
                            <span class="apt-es-var">{name}</span>
                            <span class="apt-es-var">{enquiry}</span>
                            <span class="apt-es-var">{email}</span>
                            <span class="apt-es-var">{date}</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- ── USER EMAIL ───────────────────────────────── -->
    <div class="apt-es-card">
        <div class="apt-es-card-head">
            <span class="dashicons dashicons-admin-generic"></span>
            <div>
                <h2>Patient Confirmation Email</h2>
                <p>Sent automatically to the patient when their request is submitted</p>
            </div>
            <span class="apt-es-toggle" style="margin-left:auto;background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.2)">
                <input type="checkbox" name="apt_email_user_enabled" id="userEnabled" value="1"
                       <?php checked($es['user_enabled']); ?>>
                <label for="userEnabled" style="color:#fff;font-size:13px;font-weight:700;cursor:pointer">
                    <?php echo $es['user_enabled'] ? 'Enabled' : 'Disabled'; ?>
                </label>
            </span>
        </div>
        <div class="apt-es-body">

            <div class="apt-es-row">
                <div class="apt-es-field">
                    <label>From Name</label>
                    <input type="text" name="apt_email_user_from_name"
                           value="<?php echo esc_attr($es['user_from_name']); ?>"
                           placeholder="<?php echo esc_attr(get_bloginfo('name')); ?>">
                    <span class="hint">The name patients see in their inbox</span>
                </div>
                <div class="apt-es-field">
                    <label>From Email</label>
                    <input type="email" name="apt_email_user_from_email"
                           value="<?php echo esc_attr($es['user_from_email']); ?>"
                           placeholder="appointments@yourdomain.com">
                    <span class="hint">Patients will see this as the sender address</span>
                </div>
            </div>

            <div class="apt-es-row">
                <div class="apt-es-field">
                    <label>Reply-To Email</label>
                    <input type="email" name="apt_email_user_reply_to"
                           value="<?php echo esc_attr($es['user_reply_to']); ?>"
                           placeholder="<?php echo esc_attr(get_option('admin_email')); ?>">
                    <span class="hint">When patients click Reply, this address receives it</span>
                </div>
                <div class="apt-es-field" style="align-self:start"><!-- spacer --></div>
            </div>

            <div class="apt-es-row full">
                <div class="apt-es-field">
                    <label>Email Subject Line</label>
                    <input type="text" name="apt_email_user_subject"
                           value="<?php echo esc_attr($es['user_subject']); ?>"
                           placeholder="✅ Appointment Confirmed — {ref} | {site}">
                    <div class="apt-es-vars">
                        <p>Available variables:</p>
                        <div class="apt-es-var-list">
                            <span class="apt-es-var">{ref}</span>
                            <span class="apt-es-var">{name}</span>
                            <span class="apt-es-var">{enquiry}</span>
                            <span class="apt-es-var">{site}</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- ── BRANDING ─────────────────────────────────── -->
    <div class="apt-es-card">
        <div class="apt-es-card-head">
            <span class="dashicons dashicons-art"></span>
            <div>
                <h2>Email Branding</h2>
                <p>Customise the colours, logo, and footer text in both emails</p>
            </div>
        </div>
        <div class="apt-es-body">

            <div class="apt-es-row">
                <div class="apt-es-field">
                    <label>Primary Colour</label>
                    <div style="display:flex;gap:8px;align-items:center">
                        <input type="color" name="apt_email_primary_color"
                               value="<?php echo esc_attr($es['primary_color']); ?>"
                               style="width:60px;flex-shrink:0">
                        <input type="text" id="aptPrimaryHex"
                               value="<?php echo esc_attr($es['primary_color']); ?>"
                               style="flex:1" placeholder="#214081"
                               oninput="document.querySelector('[name=apt_email_primary_color]').value=this.value">
                    </div>
                    <span class="hint">Header background and button colour</span>
                </div>
                <div class="apt-es-field">
                    <label>Accent Colour</label>
                    <div style="display:flex;gap:8px;align-items:center">
                        <input type="color" name="apt_email_accent_color"
                               value="<?php echo esc_attr($es['accent_color']); ?>"
                               style="width:60px;flex-shrink:0">
                        <input type="text" id="aptAccentHex"
                               value="<?php echo esc_attr($es['accent_color']); ?>"
                               style="flex:1" placeholder="#E91D26"
                               oninput="document.querySelector('[name=apt_email_accent_color]').value=this.value">
                    </div>
                    <span class="hint">Alert banners and highlights</span>
                </div>
            </div>

            <div class="apt-es-row full">
                <div class="apt-es-field">
                    <label>Logo URL <span style="font-weight:500;text-transform:none;letter-spacing:0;font-size:11px;color:#9ca3af">(optional — leave blank to use site name text)</span></label>
                    <input type="url" name="apt_email_logo_url"
                           value="<?php echo esc_attr($es['logo_url']); ?>"
                           placeholder="https://yourdomain.com/wp-content/uploads/logo.png">
                    <span class="hint">Full URL to your logo image. Recommended: PNG, max 200px wide</span>
                </div>
            </div>

            <div class="apt-es-row full">
                <div class="apt-es-field">
                    <label>Footer Text <span style="font-weight:500;text-transform:none;letter-spacing:0;font-size:11px;color:#9ca3af">(optional)</span></label>
                    <input type="text" name="apt_email_footer_text"
                           value="<?php echo esc_attr($es['footer_text']); ?>"
                           placeholder="© 2025 YourCompany. All rights reserved.">
                    <span class="hint">Replaces the default copyright footer line</span>
                </div>
            </div>

        </div>
    </div>

    <!-- ── SAVE + TEST ──────────────────────────────── -->
    <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:32px">
        <button type="submit" class="apt-save-btn">
            <span class="dashicons dashicons-saved" style="font-size:16px;width:16px;height:16px;line-height:1;vertical-align:middle;margin-right:4px;"></span>
            Save Settings
        </button>
        <span style="color:#9ca3af;font-size:13px;">— or —</span>
    </div>
    </form>

    <!-- ── SEND TEST EMAIL ──────────────────────────── -->
    <div class="apt-es-card">
        <div class="apt-es-card-head">
            <span class="dashicons dashicons-email"></span>
            <div>
                <h2>Send Test Email</h2>
                <p>Preview the patient confirmation email with current branding settings</p>
            </div>
        </div>
        <div class="apt-es-body">
            <form method="post">
            <?php wp_nonce_field('apt_test_email_nonce'); ?>
            <div class="apt-es-row">
                <div class="apt-es-field">
                    <label>Send Test To</label>
                    <input type="email" name="apt_test_to"
                           value="<?php echo esc_attr(get_option('admin_email')); ?>"
                           placeholder="your@email.com">
                    <span class="hint">Enter the email address where you want to receive the test</span>
                </div>
                <div style="display:flex;align-items:flex-end">
                    <button type="submit" name="apt_send_test" value="1" class="apt-test-btn">
                        <span class="dashicons dashicons-controls-forward" style="font-size:15px;width:15px;height:15px;line-height:1;vertical-align:middle;margin-right:4px;"></span>
                        Send Test Email
                    </button>
                </div>
            </div>
            </form>
        </div>
    </div>

    </div><!-- .wrap -->

    <script>
    // Sync colour picker and hex input
    document.querySelector('[name="apt_email_primary_color"]').addEventListener('input',function(){
        document.getElementById('aptPrimaryHex').value = this.value;
    });
    document.querySelector('[name="apt_email_accent_color"]').addEventListener('input',function(){
        document.getElementById('aptAccentHex').value = this.value;
    });
    // Toggle enabled/disabled label
    document.getElementById('adminEnabled').addEventListener('change',function(){
        this.closest('.apt-es-toggle').querySelector('label').textContent = this.checked ? 'Enabled' : 'Disabled';
    });
    document.getElementById('userEnabled').addEventListener('change',function(){
        this.closest('.apt-es-toggle').querySelector('label').textContent = this.checked ? 'Enabled' : 'Disabled';
    });
    </script>
    <?php
}
endif;


/* ============================================================
   8. HTML EMAIL TEMPLATES
   ============================================================ */

if ( ! function_exists('apt_email_base') ) :
/**
 * Shared email shell — injects content between header and footer.
 */
function apt_email_base( $content, $site_name, $site_url, $opts = array() ) {
    $primary    = ! empty($opts['primary_color']) ? $opts['primary_color'] : '#214081';
    $logo_url   = ! empty($opts['logo_url'])      ? $opts['logo_url']      : '';
    $footer_txt = ! empty($opts['footer_text'])   ? $opts['footer_text']
                                                  : '&copy; ' . date('Y') . ' ' . esc_html($site_name);

    $header_logo = $logo_url
        ? '<img src="' . esc_url($logo_url) . '" alt="' . esc_attr($site_name) . '" style="max-width:180px;max-height:60px;display:block;margin:0 auto 10px;" />'
        : '<div style="font-size:28px;font-weight:900;color:#ffffff;letter-spacing:-0.5px;line-height:1;">'
          . esc_html($site_name)
          . '</div><div style="font-size:13px;color:rgba(255,255,255,0.6);margin-top:6px;letter-spacing:1px;text-transform:uppercase;">Medical Tourism &amp; Healthcare</div>';

    return '<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>' . esc_html($site_name) . '</title>
</head>
<body style="margin:0;padding:0;background:#F0F4FA;font-family:\'Segoe UI\',Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#F0F4FA;padding:32px 16px;">
  <tr><td align="center">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width:620px;">

      <!-- HEADER -->
      <tr>
        <td style="background:' . esc_attr($primary) . ';border-radius:16px 16px 0 0;padding:36px 40px;text-align:center;">
          ' . $header_logo . '
        </td>
      </tr>

      <!-- BODY -->
      <tr>
        <td style="background:#ffffff;padding:40px;">
          ' . $content . '
        </td>
      </tr>

      <!-- FOOTER -->
      <tr>
        <td style="background:#1a2a4a;border-radius:0 0 16px 16px;padding:24px 40px;text-align:center;">
          <p style="margin:0 0 8px;font-size:13px;color:rgba(255,255,255,0.7);">
            ' . $footer_txt . ' &nbsp;|&nbsp;
            <a href="' . esc_url($site_url) . '" style="color:#7ca4de;text-decoration:none;">Visit Website</a>
          </p>
          <p style="margin:0;font-size:11px;color:rgba(255,255,255,0.4);">
            This email was sent automatically. Please do not reply directly to this message.
          </p>
        </td>
      </tr>

    </table>
  </td></tr>
</table>
</body>
</html>';
}
endif;


/* ── Admin notification email ─────────────────────────── */
if ( ! function_exists('apt_admin_email_html') ) :
function apt_admin_email_html( $d ) {
    $medical_block = $d['medical']
        ? '<tr>
            <td style="background:#F9FAFB;border:1px solid #E5E7EB;border-radius:10px;padding:16px;font-size:14px;color:#374151;line-height:1.7;white-space:pre-wrap;">'
              . nl2br(esc_html($d['medical'])) . '
            </td>
           </tr>'
        : '<tr><td style="font-size:14px;color:#9CA3AF;font-style:italic;">No medical details provided.</td></tr>';

    $doc_block = '';
    if ( $d['doc_url'] && $d['doc_name'] ) {
        $doc_block = '
        <tr><td height="16"></td></tr>
        <tr>
          <td>
            <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.6px;color:#6B7280;margin-bottom:8px;">Attached Document</div>
            <a href="' . esc_url($d['doc_url']) . '"
               style="display:inline-flex;align-items:center;gap:8px;background:#EEF3FB;
                      border:1px solid rgba(33,64,129,0.2);border-radius:8px;
                      padding:10px 16px;text-decoration:none;color:#214081;font-size:13px;font-weight:600;">
              &#128196; ' . esc_html($d['doc_name']) . '
            </a>
          </td>
        </tr>';
    }

    $rows = array(
        array('icon'=>'&#128100;', 'label'=>'Patient Name',    'value'=> esc_html($d['name'])),
        array('icon'=>'&#9993;',   'label'=>'Email',           'value'=> '<a href="mailto:'.esc_attr($d['email']).'" style="color:#214081;">'.esc_html($d['email']).'</a>'),
        array('icon'=>'&#128222;', 'label'=>'Phone',           'value'=> esc_html($d['phone'])),
        array('icon'=>'&#127758;', 'label'=>'Country',         'value'=> esc_html($d['country'])),
        array('icon'=>'&#128203;', 'label'=>'Enquiry Type',    'value'=> '<strong style="color:#214081;">'.esc_html($d['eq_label']).'</strong>'),
        array('icon'=>'&#128172;', 'label'=>'Contact Via',     'value'=> esc_html($d['cm_label'])),
        array('icon'=>'&#128197;', 'label'=>'Preferred Date',  'value'=> esc_html($d['pref_date'])),
        array('icon'=>'&#128336;', 'label'=>'Submitted',       'value'=> esc_html($d['submitted'])),
    );

    $detail_rows = '';
    foreach ( $rows as $row ) {
        $detail_rows .= '
        <tr>
          <td style="padding:10px 0;border-bottom:1px solid #F3F4F6;">
            <table width="100%" cellpadding="0" cellspacing="0">
              <tr>
                <td width="32" style="font-size:18px;vertical-align:top;padding-top:2px;">' . $row['icon'] . '</td>
                <td style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#6B7280;vertical-align:top;padding-top:4px;width:140px;">' . $row['label'] . '</td>
                <td style="font-size:14px;color:#1B2436;font-weight:600;vertical-align:top;padding-top:2px;">' . $row['value'] . '</td>
              </tr>
            </table>
          </td>
        </tr>';
    }

    $content = '
    <!-- Alert banner -->
    <div style="background:#EEF3FB;border-left:4px solid #214081;border-radius:0 8px 8px 0;
                padding:14px 18px;margin-bottom:28px;display:flex;align-items:center;">
      <span style="font-size:20px;margin-right:12px;">&#128276;</span>
      <div>
        <div style="font-size:16px;font-weight:800;color:#162C60;">New Appointment Request</div>
        <div style="font-size:12px;color:#6B7280;margin-top:2px;">Reference: <strong style="color:#214081;">' . esc_html($d['ref_num']) . '</strong> &nbsp;·&nbsp; Submitted ' . esc_html($d['submitted']) . '</div>
      </div>
    </div>

    <!-- Details table -->
    <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
      ' . $detail_rows . '
    </table>

    <!-- Medical details -->
    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.6px;color:#6B7280;margin-bottom:10px;">Medical Details</div>
    <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:8px;">
      ' . $medical_block . '
    </table>
    ' . $doc_block . '

    <!-- CTA -->
    <table width="100%" cellpadding="0" cellspacing="0" style="margin-top:28px;">
      <tr>
        <td>
          <a href="mailto:' . esc_attr($d['reply_email']) . '"
             style="display:inline-block;background:#214081;color:#ffffff;font-size:14px;
                    font-weight:700;padding:13px 28px;border-radius:10px;text-decoration:none;margin-right:10px;">
            &#9993; Reply to Patient
          </a>
          <a href="' . esc_url($d['site_url']) . '/wp-admin/admin.php?page=apt-dashboard"
             style="display:inline-block;background:#F9FAFB;border:1.5px solid #E5E7EB;
                    color:#1B2436;font-size:14px;font-weight:600;padding:12px 24px;
                    border-radius:10px;text-decoration:none;">
            &#128202; View Dashboard
          </a>
        </td>
      </tr>
    </table>';

    return apt_email_base($content, $d['site_name'], $d['site_url'], $d);
}
endif;


/* ── User confirmation email ──────────────────────────── */
if ( ! function_exists('apt_user_email_html') ) :
function apt_user_email_html( $d ) {

    $steps = array(
        array('num'=>'1', 'title'=>'Request Received',   'desc'=>'We have your appointment details'),
        array('num'=>'2', 'title'=>'Under Review',       'desc'=>'Our team is reviewing your request'),
        array('num'=>'3', 'title'=>'Contact Within 24h', 'desc'=>'We will reach you via ' . esc_html($d['cm_label'])),
        array('num'=>'4', 'title'=>'Appointment Set',    'desc'=>'Your care journey begins'),
    );

    $steps_html = '';
    foreach ( $steps as $i => $step ) {
        $is_done = $i === 0;
        $circle_bg   = $is_done ? '#214081' : '#E5E7EB';
        $circle_color= $is_done ? '#fff'    : '#6B7280';
        $line_color  = $i < count($steps) - 1 ? ($is_done ? '#214081' : '#E5E7EB') : 'transparent';

        $steps_html .= '
        <td align="center" style="position:relative;padding:0 8px;">
          <div style="width:36px;height:36px;border-radius:50%;background:' . $circle_bg . ';
                      color:' . $circle_color . ';font-size:14px;font-weight:800;
                      display:flex;align-items:center;justify-content:center;
                      margin:0 auto 8px;line-height:36px;text-align:center;">
            ' . ($is_done ? '&#10003;' : $step['num']) . '
          </div>
          <div style="font-size:11px;font-weight:700;color:' . ($is_done ? '#214081' : '#374151') . ';margin-bottom:2px;">' . $step['title'] . '</div>
          <div style="font-size:10px;color:#9CA3AF;line-height:1.4;">' . $step['desc'] . '</div>
        </td>';
    }

    $summary_rows = array(
        array('label'=>'Reference No.',   'value'=> '<strong style="color:#214081;">' . esc_html($d['ref_num']) . '</strong>'),
        array('label'=>'Enquiry Type',    'value'=> esc_html($d['eq_label'])),
        array('label'=>'Contact Via',     'value'=> esc_html($d['cm_label'])),
        array('label'=>'Preferred Date',  'value'=> esc_html($d['pref_date'])),
        array('label'=>'Country',         'value'=> esc_html($d['country'])),
        array('label'=>'Phone',           'value'=> esc_html($d['phone'])),
    );

    $summary_html = '';
    foreach ( $summary_rows as $i => $row ) {
        $bg = ($i % 2 === 0) ? '#F9FAFB' : '#FFFFFF';
        $summary_html .= '
        <tr style="background:' . $bg . ';">
          <td style="padding:11px 14px;font-size:12px;font-weight:700;color:#6B7280;
                     text-transform:uppercase;letter-spacing:0.4px;border-bottom:1px solid #F3F4F6;
                     width:45%;">' . $row['label'] . '</td>
          <td style="padding:11px 14px;font-size:14px;color:#1B2436;font-weight:600;
                     border-bottom:1px solid #F3F4F6;">' . $row['value'] . '</td>
        </tr>';
    }

    $content = '
    <!-- Greeting -->
    <p style="margin:0 0 6px;font-size:22px;font-weight:900;color:#1B2436;">
      Hello, ' . esc_html($d['name']) . '! &#128075;
    </p>
    <p style="margin:0 0 28px;font-size:15px;color:#6B7280;line-height:1.6;">
      Your appointment request has been received successfully. We will contact you within
      <strong style="color:#1B2436;">24 hours</strong> to confirm your appointment.
    </p>

    <!-- Success badge -->
    <div style="background:linear-gradient(135deg,#162C60 0%,#214081 100%);
                border-radius:14px;padding:22px 28px;margin-bottom:28px;text-align:center;">
      <div style="font-size:36px;margin-bottom:8px;">&#9989;</div>
      <div style="font-size:18px;font-weight:800;color:#fff;margin-bottom:4px;">Request Submitted</div>
      <div style="font-size:13px;color:rgba(255,255,255,0.7);">
        Reference: <strong style="color:#ffffff;">' . esc_html($d['ref_num']) . '</strong>
        &nbsp;·&nbsp; ' . esc_html($d['submitted']) . '
      </div>
    </div>

    <!-- Progress steps -->
    <div style="background:#F9FAFB;border:1px solid #E5E7EB;border-radius:12px;padding:20px;margin-bottom:28px;">
      <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.6px;
                  color:#6B7280;text-align:center;margin-bottom:16px;">What Happens Next</div>
      <table width="100%" cellpadding="0" cellspacing="0">
        <tr>' . $steps_html . '</tr>
      </table>
    </div>

    <!-- Summary table -->
    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.6px;
                color:#6B7280;margin-bottom:10px;">Your Appointment Summary</div>
    <table width="100%" cellpadding="0" cellspacing="0"
           style="border:1px solid #E5E7EB;border-radius:10px;overflow:hidden;margin-bottom:28px;">
      ' . $summary_html . '
    </table>

    <!-- Important notice -->
    <div style="background:#FFF5F5;border:1px solid rgba(233,29,38,0.2);border-radius:10px;
                padding:16px 18px;margin-bottom:28px;display:flex;align-items:flex-start;gap:12px;">
      <span style="font-size:20px;flex-shrink:0;">&#128274;</span>
      <div>
        <div style="font-size:13px;font-weight:700;color:#1B2436;margin-bottom:4px;">Your Privacy is Protected</div>
        <div style="font-size:13px;color:#6B7280;line-height:1.6;">
          Your medical details are 100% confidential and will never be shared with third parties.
          All communications are encrypted and secure.
        </div>
      </div>
    </div>

    <!-- Contact block -->
    <div style="background:#EEF3FB;border-radius:10px;padding:18px 22px;text-align:center;">
      <div style="font-size:13px;color:#6B7280;margin-bottom:12px;">
        Have questions? Contact us directly:
      </div>
      <a href="mailto:' . esc_attr($d['admin_email']) . '"
         style="display:inline-block;background:#214081;color:#ffffff;font-size:14px;
                font-weight:700;padding:12px 28px;border-radius:8px;text-decoration:none;">
        &#9993;&nbsp; ' . esc_html($d['admin_email']) . '
      </a>
    </div>';

    return apt_email_base($content, $d['site_name'], $d['site_url'], $d);
}
endif;


/* ============================================================
   END OF APPOINTMENT SYSTEM
   ============================================================ */
   
   ?>