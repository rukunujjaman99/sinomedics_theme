<?php 



























/* ============================================================
   6. DB TABLE — wp_service_queries
   ============================================================ */

add_action('init','svc_query_create_table',5);
function svc_query_create_table() {
    if (get_option('svc_query_db_ver') === '1.0') return;
    global $wpdb;
    $table   = $wpdb->prefix.'service_queries';
    $charset = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE {$table} (
        id            BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        service_id    BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
        service_name  VARCHAR(255) NOT NULL DEFAULT '',
        patient_name  VARCHAR(255) NOT NULL DEFAULT '',
        email         VARCHAR(255) NOT NULL DEFAULT '',
        phone         VARCHAR(100) NOT NULL DEFAULT '',
        country       VARCHAR(100) NOT NULL DEFAULT '',
        country_code  VARCHAR(20)  NOT NULL DEFAULT '',
        medical_details TEXT       DEFAULT NULL,
        passport_file_id BIGINT(20) UNSIGNED DEFAULT NULL,
        passport_file_url VARCHAR(500) DEFAULT NULL,
        document_file_id  BIGINT(20) UNSIGNED DEFAULT NULL,
        document_file_url VARCHAR(500) DEFAULT NULL,
        status        VARCHAR(30)  NOT NULL DEFAULT 'new',
        notes         TEXT         DEFAULT NULL,
        submitted_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY service_id (service_id),
        KEY status (status),
        KEY submitted_at (submitted_at)
    ) {$charset};";
    require_once ABSPATH.'wp-admin/includes/upgrade.php';
    dbDelta($sql);
    update_option('svc_query_db_ver','1.0');
}


/* ============================================================
   7. AJAX — FORM SUBMIT (modal query form)
   ============================================================ */

add_action('wp_ajax_svc_query_submit',        'svc_query_submit');
add_action('wp_ajax_nopriv_svc_query_submit', 'svc_query_submit');

function svc_query_submit() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'],'svc_query')) {
        wp_send_json_error(['message'=>'Invalid request.']);
    }
    global $wpdb;
    $table = $wpdb->prefix.'service_queries';

    $sid     = absint($_POST['svc_id'] ?? 0);
    $name    = sanitize_text_field($_POST['sq_name'] ?? '');
    $email   = sanitize_email($_POST['sq_email'] ?? '');
    $phone   = sanitize_text_field($_POST['sq_phone'] ?? '');
    $country = sanitize_text_field($_POST['sq_country'] ?? '');
    $code    = sanitize_text_field($_POST['sq_country_code'] ?? '');
    $medical = sanitize_textarea_field($_POST['sq_medical'] ?? '');

    if (!$name || !$email || !$phone) wp_send_json_error(['message'=>'Required fields missing.']);

    $sname = $sid ? get_the_title($sid) : sanitize_text_field($_POST['sq_service_name'] ?? '');

    /* File uploads */
    $passport_id = 0; $passport_url = '';
    $document_id = 0; $document_url = '';

    if (!empty($_FILES['sq_passport']) && $_FILES['sq_passport']['error'] === UPLOAD_ERR_OK) {
        require_once ABSPATH.'wp-admin/includes/file.php';
        require_once ABSPATH.'wp-admin/includes/media.php';
        require_once ABSPATH.'wp-admin/includes/image.php';
        $_FILES['sq_passport']['name'] = sanitize_file_name($_FILES['sq_passport']['name']);
        $att = media_handle_upload('sq_passport', 0);
        if (!is_wp_error($att)) { $passport_id = $att; $passport_url = wp_get_attachment_url($att); }
    }
    if (!empty($_FILES['sq_document']) && $_FILES['sq_document']['error'] === UPLOAD_ERR_OK) {
        require_once ABSPATH.'wp-admin/includes/file.php';
        require_once ABSPATH.'wp-admin/includes/media.php';
        require_once ABSPATH.'wp-admin/includes/image.php';
        $_FILES['sq_document']['name'] = sanitize_file_name($_FILES['sq_document']['name']);
        $att2 = media_handle_upload('sq_document', 0);
        if (!is_wp_error($att2)) { $document_id = $att2; $document_url = wp_get_attachment_url($att2); }
    }

    $inserted = $wpdb->insert($table, [
        'service_id'        => $sid,
        'service_name'      => $sname,
        'patient_name'      => $name,
        'email'             => $email,
        'phone'             => $phone,
        'country'           => $country,
        'country_code'      => $code,
        'medical_details'   => $medical,
        'passport_file_id'  => $passport_id ?: null,
        'passport_file_url' => $passport_url ?: null,
        'document_file_id'  => $document_id ?: null,
        'document_file_url' => $document_url ?: null,
        'status'            => 'new',
        'submitted_at'      => current_time('mysql'),
    ], ['%d','%s','%s','%s','%s','%s','%s','%s','%d','%s','%d','%s','%s','%s']);

    if (!$inserted) wp_send_json_error(['message'=>'Failed to save.']);

    $site = get_bloginfo('name');
    wp_mail(
        get_option('admin_email'),
        "[Service Query] {$sname} — {$name}",
        "Service: {$sname}\nPatient: {$name}\nEmail: {$email}\nPhone: {$code} {$phone}\nCountry: {$country}\n\nMedical Details:\n{$medical}\n\nSubmitted: ".current_time('mysql'),
        ['Content-Type: text/plain; charset=UTF-8', "Reply-To: {$name} <{$email}>"]
    );
    if ($email) {
        wp_mail($email, "Your Query Has Been Received — {$site}",
            "Dear {$name},\n\nThank you for your query about {$sname}. Our team will contact you within 24 hours.\n\nBest regards,\n{$site}",
            ['Content-Type: text/plain; charset=UTF-8']
        );
    }

    wp_send_json_success(['message'=>'Submitted.','id'=>$wpdb->insert_id]);
}


/* ============================================================
   8. AJAX — ADMIN ACTIONS
   ============================================================ */

function svc_query_status_cfg() {
    return [
        'new'         => ['label'=>'New',        'color'=>'#2271b1','bg'=>'#e8f0fb'],
        'in-progress' => ['label'=>'In Progress','color'=>'#996800','bg'=>'#fcf9e8'],
        'confirmed'   => ['label'=>'Confirmed',  'color'=>'#00693c','bg'=>'#edfaef'],
        'completed'   => ['label'=>'Completed',  'color'=>'#214081','bg'=>'#EEF3FB'],
        'cancelled'   => ['label'=>'Cancelled',  'color'=>'#d63638','bg'=>'#fce8e8'],
    ];
}

add_action('wp_ajax_svc_query_update_status', function() {
    check_ajax_referer('svc_q_admin','nonce');
    if (!current_user_can('manage_options')) wp_send_json_error();
    global $wpdb;
    $id = absint($_POST['id']??0);
    $s  = sanitize_text_field($_POST['status']??'new');
    if (!array_key_exists($s, svc_query_status_cfg())) wp_send_json_error();
    $wpdb->update($wpdb->prefix.'service_queries',['status'=>$s],['id'=>$id],['%s'],['%d']);
    wp_send_json_success();
});

add_action('wp_ajax_svc_query_save_notes', function() {
    check_ajax_referer('svc_q_admin','nonce');
    if (!current_user_can('manage_options')) wp_send_json_error();
    global $wpdb;
    $id = absint($_POST['id']??0);
    $notes = sanitize_textarea_field($_POST['notes']??'');
    $wpdb->update($wpdb->prefix.'service_queries',['notes'=>$notes],['id'=>$id],['%s'],['%d']);
    wp_send_json_success();
});

add_action('wp_ajax_svc_query_delete', function() {
    check_ajax_referer('svc_q_admin','nonce');
    if (!current_user_can('manage_options')) wp_send_json_error();
    global $wpdb;
    $table = $wpdb->prefix.'service_queries';
    $ids = array_map('absint',(array)($_POST['ids']??[]));
    if (empty($ids)) wp_send_json_error();
    $ph = implode(',',array_fill(0,count($ids),'%d'));
    $wpdb->query($wpdb->prepare("DELETE FROM {$table} WHERE id IN ({$ph})",$ids));
    wp_send_json_success(['deleted'=>count($ids)]);
});


/* ============================================================
   9. CSV EXPORT
   ============================================================ */

add_action('admin_post_svc_query_csv', function() {
    if (!current_user_can('manage_options')) wp_die('Forbidden');
    check_admin_referer('svc_query_csv');
    global $wpdb;
    $rows = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}service_queries ORDER BY submitted_at DESC",ARRAY_A);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=service-queries-'.date('Y-m-d').'.csv');
    $f = fopen('php://output','w');
    fputcsv($f,['ID','Service','Patient','Email','Phone','Country','Medical Details','Passport','Document','Status','Notes','Submitted']);
    foreach ($rows as $r) {
        fputcsv($f,[$r['id'],$r['service_name'],$r['patient_name'],$r['email'],$r['country_code'].' '.$r['phone'],$r['country'],$r['medical_details'],$r['passport_file_url'],$r['document_file_url'],$r['status'],$r['notes'],$r['submitted_at']]);
    }
    fclose($f); exit;
});


/* ============================================================
   10. ADMIN MENU — separate top-level "Service Queries"
   ============================================================ */

add_action('admin_menu', function() {
    add_menu_page('Service Queries','Service Queries','manage_options','service-queries','svc_queries_page','dashicons-email-alt',6);
});


/* ============================================================
   11. DASHBOARD PAGE
   ============================================================ */

function svc_queries_page() {
    global $wpdb;
    $table      = $wpdb->prefix.'service_queries';
    $nonce      = wp_create_nonce('svc_q_admin');
    $exp_url    = wp_nonce_url(admin_url('admin-post.php?action=svc_query_csv'),'svc_query_csv');
    $status_cfg = svc_query_status_cfg();

    $s       = sanitize_text_field($_GET['s']      ?? '');
    $fstatus = sanitize_text_field($_GET['status'] ?? '');
    $fsvc    = absint($_GET['service_id']          ?? 0);
    $page    = max(1,absint($_GET['paged']         ?? 1));
    $per     = 20; $offset = ($page-1)*$per;

    $where='WHERE 1=1'; $params=[];
    if ($s) { $like="%{$wpdb->esc_like($s)}%"; $where.=' AND (patient_name LIKE %s OR email LIKE %s OR service_name LIKE %s)'; $params=array_merge($params,[$like,$like,$like]); }
    if ($fstatus) { $where.=' AND status=%s'; $params[]=$fstatus; }
    if ($fsvc)    { $where.=' AND service_id=%d'; $params[]=$fsvc; }

    $total = $params ? $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$table} {$where}",$params)) : $wpdb->get_var("SELECT COUNT(*) FROM {$table}");
    $rows  = $params ? $wpdb->get_results($wpdb->prepare("SELECT * FROM {$table} {$where} ORDER BY submitted_at DESC LIMIT %d OFFSET %d",array_merge($params,[$per,$offset]))) : $wpdb->get_results("SELECT * FROM {$table} ORDER BY submitted_at DESC LIMIT {$per} OFFSET {$offset}");
    $pages = max(1,ceil($total/$per));

    $srows = $wpdb->get_results("SELECT status,COUNT(*) cnt FROM {$table} GROUP BY status",OBJECT_K);
    $stats = []; foreach (array_keys($status_cfg) as $sk) $stats[$sk] = isset($srows[$sk]) ? (int)$srows[$sk]->cnt : 0;

    $svc_list  = get_posts(['post_type'=>'service','post_status'=>'publish','numberposts'=>-1,'orderby'=>'title','order'=>'ASC']);
    $rows_json = []; foreach ($rows as $r) $rows_json[$r->id] = (array)$r;
    $sc_js = []; foreach ($status_cfg as $k=>$v) $sc_js[$k] = ['label'=>$v['label'],'color'=>$v['color'],'bg'=>$v['bg']];
    ?>
    <style>
    .sq-wrap{max-width:1380px}
    .sq-hdr{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:20px}
    .sq-title{font-size:21px;font-weight:800;color:#1d2327;display:flex;align-items:center;gap:10px}
    .sq-title .dashicons{font-size:24px;color:#214081;width:24px;height:24px}
    .sq-badge{font-size:12px;color:#6b7280;background:#f0f0f1;padding:3px 10px;border-radius:20px;font-weight:500}
    .sq-stats{display:grid;grid-template-columns:repeat(6,1fr);gap:12px;margin-bottom:20px}
    .sq-stat{background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:14px 15px;display:flex;align-items:center;gap:10px;box-shadow:0 1px 3px rgba(0,0,0,.04)}
    .sq-stat-ico{width:36px;height:36px;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
    .sq-stat-ico .dashicons{font-size:16px;width:16px;height:16px;line-height:1}
    .sq-stat-n{font-size:20px;font-weight:900;color:#1d2327;line-height:1}
    .sq-stat-l{font-size:10px;color:#6b7280;font-weight:600;margin-top:2px;text-transform:uppercase;letter-spacing:.4px}
    .sq-bar{display:flex;align-items:center;gap:9px;flex-wrap:wrap;background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:11px 14px;margin-bottom:12px}
    .sq-bar input,.sq-bar select{border:1px solid #c3c4c7;border-radius:5px;padding:7px 10px;font-size:13px;color:#1d2327;background:#fff;outline:none}
    .sq-bar input{width:210px}
    .sq-bar input:focus,.sq-bar select:focus{border-color:#214081;box-shadow:0 0 0 1px #214081}
    .sq-sp{flex:1}
    .sq-tbl-wrap{background:#fff;border:1px solid #e5e7eb;border-radius:10px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,.04)}
    .sq-tbl{width:100%;border-collapse:collapse;font-size:13px}
    .sq-tbl th{background:#f9fafb;border-bottom:1px solid #e5e7eb;padding:10px 12px;text-align:left;font-weight:700;color:#374151;font-size:11px;text-transform:uppercase;letter-spacing:.4px;white-space:nowrap}
    .sq-tbl td{padding:10px 12px;border-bottom:1px solid #f3f4f6;color:#1d2327;vertical-align:middle}
    .sq-tbl tr:last-child td{border-bottom:none}
    .sq-tbl tr:hover td{background:#fafafa}
    .sq-tbl tr.sq-sel td{background:#eff6ff}
    .sq-cb{width:14px;height:14px;accent-color:#214081;cursor:pointer}
    .sq-svc{background:#EEF3FB;color:#214081;font-size:11px;font-weight:700;padding:3px 9px;border-radius:5px;display:inline-block;max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    .sq-sel-s{font-size:12px;border:1px solid #e5e7eb;border-radius:5px;padding:3px 6px;background:#fff;cursor:pointer;color:#1d2327;font-weight:600}
    .sq-act{display:flex;gap:5px}
    .sq-v{background:#EEF3FB;border:none;color:#214081;border-radius:5px;padding:5px 9px;font-size:12px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:3px}
    .sq-v:hover{background:#dde8fa}
    .sq-d{background:#fce8e8;border:none;color:#d63638;border-radius:5px;padding:5px 9px;font-size:12px;font-weight:600;cursor:pointer}
    .sq-d:hover{background:#f8b8b8}
    .sq-bulk{display:none;align-items:center;gap:10px;padding:10px 14px;background:#eff6ff;border-bottom:1px solid #dbeafe;font-size:13px;color:#214081;font-weight:600}
    .sq-bulk.on{display:flex}
    .sq-bulk-del{background:#d63638;color:#fff;border:none;border-radius:5px;padding:6px 14px;font-size:12px;font-weight:700;cursor:pointer}
    .sq-pg{display:flex;align-items:center;gap:5px;padding:11px 14px;border-top:1px solid #e5e7eb;background:#f9fafb;flex-wrap:wrap}
    .sq-pg-inf{font-size:12px;color:#6b7280;flex:1}
    .sq-pgb{display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid #e5e7eb;background:#fff;color:#1d2327;font-size:13px;text-decoration:none;font-weight:600}
    .sq-pgb:hover{border-color:#214081;color:#214081}
    .sq-pgb.on{background:#214081;border-color:#214081;color:#fff}
    .sq-pgb.off{opacity:.4;pointer-events:none}
    .sq-empty td{text-align:center;padding:48px;color:#6b7280}
    .sq-ov{display:none;position:fixed;inset:0;z-index:99999;background:rgba(0,0,0,.55);align-items:center;justify-content:center;padding:20px}
    .sq-ov.on{display:flex}
    .sq-modal{background:#fff;border-radius:14px;width:100%;max-width:680px;max-height:92vh;overflow-y:auto;box-shadow:0 24px 80px rgba(0,0,0,.3);animation:sqIn .22s ease}
    @keyframes sqIn{from{opacity:0;transform:scale(.95)}to{opacity:1;transform:scale(1)}}
    .sq-mhd{background:linear-gradient(135deg,#162C60,#214081);padding:18px 22px;border-radius:14px 14px 0 0;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:1}
    .sq-mhd h2{font-size:16px;font-weight:800;color:#fff}
    .sq-mhd p{font-size:12px;color:rgba(255,255,255,.6);margin-top:2px}
    .sq-mx{background:rgba(255,255,255,.15);border:none;color:#fff;width:30px;height:30px;border-radius:50%;cursor:pointer;font-size:18px;display:flex;align-items:center;justify-content:center;line-height:1}
    .sq-mx:hover{background:rgba(255,255,255,.25)}
    .sq-mbd{padding:22px}
    .sq-mft{padding:14px 22px;border-top:1px solid #e5e7eb;display:flex;gap:10px;justify-content:flex-end;background:#f9fafb;border-radius:0 0 14px 14px}
    .sq-dg{display:grid;grid-template-columns:1fr 1fr;gap:12px}
    .sq-di{display:flex;flex-direction:column;gap:3px}
    .sq-di.full{grid-column:1/-1}
    .sq-dl{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#6b7280}
    .sq-dv{font-size:13.5px;color:#1d2327;font-weight:600;word-break:break-word}
    .sq-nta{width:100%;border:1.5px solid #e5e7eb;border-radius:8px;padding:10px;font-size:13px;resize:vertical;min-height:80px;font-family:inherit;outline:none;box-sizing:border-box}
    .sq-nta:focus{border-color:#214081;box-shadow:0 0 0 2px rgba(33,64,129,.1)}
    .sq-nsave{background:#214081;color:#fff;border:none;border-radius:7px;padding:7px 16px;font-size:13px;font-weight:700;cursor:pointer;margin-top:8px;display:inline-block}
    .sq-delbtn{background:#d63638;color:#fff;border:none;border-radius:7px;padding:8px 16px;font-size:13px;font-weight:700;cursor:pointer}
    .sq-svc-strip{display:flex;align-items:center;gap:10px;background:#EEF3FB;border:1px solid rgba(33,64,129,.15);border-radius:9px;padding:11px 14px;margin-bottom:16px}
    .sq-svc-strip i{font-size:20px;color:#214081}
    .sq-svc-strip-name{font-size:14px;font-weight:800;color:#1d2327}
    .sq-file-link{display:inline-flex;align-items:center;gap:6px;color:#214081;font-weight:700;font-size:13px}
    @media(max-width:1100px){.sq-stats{grid-template-columns:repeat(3,1fr)}}
    @media(max-width:700px){.sq-stats{grid-template-columns:repeat(2,1fr)}.sq-dg{grid-template-columns:1fr}.sq-bar input{width:160px}}
    </style>

    <div class="wrap sq-wrap">
    <div class="sq-hdr">
        <div class="sq-title">
            <span class="dashicons dashicons-email-alt"></span>
            Service Queries
            <span class="sq-badge"><?php echo number_format($total); ?> total</span>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <a href="<?php echo esc_url(admin_url('edit.php?post_type=service')); ?>" class="button">
                <span class="dashicons dashicons-heart" style="font-size:14px;width:14px;height:14px;margin-top:3px;margin-right:4px"></span>Manage Services
            </a>
            <a href="<?php echo esc_url($exp_url); ?>" class="button">
                <span class="dashicons dashicons-download" style="font-size:14px;width:14px;height:14px;margin-top:3px;margin-right:4px"></span>Export CSV
            </a>
        </div>
    </div>

    <div class="sq-stats">
    <?php $sdefs=[
        ['label'=>'Total','n'=>$total,'ico'=>'dashicons-email-alt','ib'=>'#EEF3FB','ic'=>'#214081'],
        ['label'=>'New','n'=>$stats['new'],'ico'=>'dashicons-bell','ib'=>'#e8f0fb','ic'=>'#2271b1'],
        ['label'=>'In Progress','n'=>$stats['in-progress'],'ico'=>'dashicons-update','ib'=>'#fcf9e8','ic'=>'#996800'],
        ['label'=>'Confirmed','n'=>$stats['confirmed'],'ico'=>'dashicons-yes-alt','ib'=>'#edfaef','ic'=>'#00693c'],
        ['label'=>'Completed','n'=>$stats['completed'],'ico'=>'dashicons-saved','ib'=>'#EEF3FB','ic'=>'#214081'],
        ['label'=>'Cancelled','n'=>$stats['cancelled'],'ico'=>'dashicons-dismiss','ib'=>'#fce8e8','ic'=>'#d63638'],
    ]; foreach($sdefs as $sd):?>
    <div class="sq-stat">
        <div class="sq-stat-ico" style="background:<?php echo $sd['ib']; ?>"><span class="dashicons <?php echo $sd['ico']; ?>" style="color:<?php echo $sd['ic']; ?>"></span></div>
        <div><div class="sq-stat-n"><?php echo number_format($sd['n']); ?></div><div class="sq-stat-l"><?php echo $sd['label']; ?></div></div>
    </div>
    <?php endforeach; ?>
    </div>

    <form method="get"><input type="hidden" name="page" value="service-queries">
    <div class="sq-bar">
        <input type="text" name="s" value="<?php echo esc_attr($s); ?>" placeholder="Search name, email, service…">
        <select name="status" onchange="this.form.submit()">
            <option value="">All Statuses</option>
            <?php foreach ($status_cfg as $sk=>$sv): ?><option value="<?php echo $sk; ?>" <?php selected($fstatus,$sk); ?>><?php echo $sv['label']; ?></option><?php endforeach; ?>
        </select>
        <select name="service_id" onchange="this.form.submit()">
            <option value="">All Services</option>
            <?php foreach ($svc_list as $sl): ?><option value="<?php echo $sl->ID; ?>" <?php selected($fsvc,$sl->ID); ?>><?php echo esc_html($sl->post_title); ?></option><?php endforeach; ?>
        </select>
        <button type="submit" class="button">Search</button>
        <?php if ($s||$fstatus||$fsvc): ?><a href="<?php echo admin_url('admin.php?page=service-queries'); ?>" class="button">Clear</a><?php endif; ?>
        <div class="sq-sp"></div>
        <span style="font-size:12px;color:#6b7280"><?php echo count($rows); ?> of <?php echo $total; ?></span>
    </div></form>

    <div class="sq-bulk" id="sqBulkBar">
        <span id="sqBulkCnt">0 selected</span>
        <button class="sq-bulk-del" onclick="sqBulkDel()">🗑 Delete Selected</button>
        <button class="button" onclick="sqClearSel()">Cancel</button>
    </div>

    <div class="sq-tbl-wrap">
    <table class="sq-tbl">
        <thead><tr>
            <th><input type="checkbox" class="sq-cb" id="sqSelAll" onclick="sqToggleAll(this)"></th>
            <th>#</th><th>Service</th><th>Patient</th><th>Contact</th><th>Country</th><th>Files</th><th>Status</th><th>Submitted</th><th>Actions</th>
        </tr></thead>
        <tbody>
        <?php if (empty($rows)): ?>
        <tr class="sq-empty"><td colspan="10">
            <span class="dashicons dashicons-email-alt" style="font-size:34px;width:34px;height:34px;color:#d1d5db;display:block;margin:0 auto 10px"></span>
            No queries found yet.
        </td></tr>
        <?php else: foreach ($rows as $r):
            $sc = isset($status_cfg[$r->status]) ? $status_cfg[$r->status] : $status_cfg['new'];
        ?>
        <tr id="sq-row-<?php echo $r->id; ?>">
            <td><input type="checkbox" class="sq-cb sq-rcb" value="<?php echo $r->id; ?>" onchange="sqRowSel(this)"></td>
            <td style="color:#6b7280;font-size:12px">#<?php echo $r->id; ?></td>
            <td><span class="sq-svc" title="<?php echo esc_attr($r->service_name); ?>"><?php echo esc_html($r->service_name?:'—'); ?></span></td>
            <td><strong><?php echo esc_html($r->patient_name); ?></strong><div style="font-size:11px;color:#6b7280"><?php echo esc_html($r->email); ?></div></td>
            <td><span style="font-weight:600;font-size:12px"><?php echo esc_html($r->country_code); ?></span> <?php echo esc_html($r->phone); ?></td>
            <td style="font-size:12px"><?php echo esc_html($r->country?:'—'); ?></td>
            <td style="font-size:11px">
                <?php if ($r->passport_file_url): ?><span title="Passport">📎P</span><?php endif; ?>
                <?php if ($r->document_file_url): ?><span title="Document">📎D</span><?php endif; ?>
                <?php if (!$r->passport_file_url && !$r->document_file_url): ?><span style="color:#9ca3af">—</span><?php endif; ?>
            </td>
            <td>
                <select class="sq-sel-s" onchange="sqUpdStatus(<?php echo $r->id; ?>,this.value,this)" style="background:<?php echo $sc['bg']; ?>;color:<?php echo $sc['color']; ?>">
                    <?php foreach ($status_cfg as $sk=>$sv): ?><option value="<?php echo $sk; ?>" <?php selected($r->status,$sk); ?>><?php echo $sv['label']; ?></option><?php endforeach; ?>
                </select>
            </td>
            <td style="font-size:11px;color:#6b7280;white-space:nowrap"><?php echo date('M j, Y',strtotime($r->submitted_at)); ?><br><?php echo date('g:i A',strtotime($r->submitted_at)); ?></td>
            <td><div class="sq-act">
                <button class="sq-v" onclick="sqView(<?php echo $r->id; ?>)"><span class="dashicons dashicons-visibility" style="font-size:13px;width:13px;height:13px;line-height:1"></span> View</button>
                <button class="sq-d" onclick="sqDelOne(<?php echo $r->id; ?>)"><span class="dashicons dashicons-trash" style="font-size:13px;width:13px;height:13px;line-height:1"></span></button>
            </div></td>
        </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
    <?php if ($pages > 1): ?>
    <div class="sq-pg">
        <div class="sq-pg-inf">Page <?php echo $page; ?> of <?php echo $pages; ?> &nbsp;·&nbsp; <?php echo number_format($total); ?> total</div>
        <?php $bu = add_query_arg(array_filter(['page'=>'service-queries','s'=>$s,'status'=>$fstatus,'service_id'=>$fsvc?:null]),admin_url('admin.php'));
        echo '<a class="sq-pgb'.($page<=1?' off':'').'" href="'.add_query_arg('paged',$page-1,$bu).'">‹</a>';
        $st=max(1,$page-2);$en=min($pages,$page+2);
        if ($st>1) echo '<a class="sq-pgb" href="'.add_query_arg('paged',1,$bu).'">1</a>';
        if ($st>2) echo '<span style="color:#6b7280;padding:0 4px">…</span>';
        for ($p=$st;$p<=$en;$p++) echo '<a class="sq-pgb'.($p==$page?' on':'').'" href="'.add_query_arg('paged',$p,$bu).'">'.$p.'</a>';
        if ($en<$pages-1) echo '<span style="color:#6b7280;padding:0 4px">…</span>';
        if ($en<$pages) echo '<a class="sq-pgb" href="'.add_query_arg('paged',$pages,$bu).'">'.$pages.'</a>';
        echo '<a class="sq-pgb'.($page>=$pages?' off':'').'" href="'.add_query_arg('paged',$page+1,$bu).'">›</a>';?>
    </div>
    <?php endif; ?>
    </div>
    </div>

    <div class="sq-ov" id="sqModal">
    <div class="sq-modal">
        <div class="sq-mhd">
            <div><h2 id="sqMTitle">Query Details</h2><p id="sqMSub">—</p></div>
            <button class="sq-mx" onclick="sqCloseModal()">&#215;</button>
        </div>
        <div class="sq-mbd" id="sqMBody"><p style="text-align:center;padding:30px;color:#6b7280">Loading…</p></div>
        <div class="sq-mft">
            <button class="button button-secondary" onclick="sqCloseModal()">Close</button>
            <button class="sq-delbtn" id="sqMDelBtn">🗑 Delete</button>
        </div>
    </div>
    </div>

    <script>
    var SQ_NONCE=<?php echo wp_json_encode($nonce); ?>;
    var SQ_AJAX=<?php echo wp_json_encode(admin_url('admin-ajax.php')); ?>;
    var SQ_ROWS=<?php echo wp_json_encode($rows_json); ?>;
    var SQ_SC=<?php echo wp_json_encode($sc_js); ?>;
    function _eh(s){return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');}
    function _di(l,v,raw,full){return '<div class="sq-di'+(full?' full':'')+'"><div class="sq-dl">'+l+'</div><div class="sq-dv">'+(raw?v:_eh(v||'—'))+'</div></div>';}
    function sqView(id){
        var r=SQ_ROWS[id]; if(!r) return;
        var sc=SQ_SC[r.status]||SQ_SC['new'];
        var sub=new Date(r.submitted_at).toLocaleString('en-US',{year:'numeric',month:'short',day:'numeric',hour:'2-digit',minute:'2-digit'});
        document.getElementById('sqMTitle').textContent='Query #'+r.id;
        document.getElementById('sqMSub').textContent='Submitted '+sub;
        document.getElementById('sqMDelBtn').onclick=function(){sqDelOne(id);};
        var filesHtml='';
        if(r.passport_file_url) filesHtml+='<a href="'+_eh(r.passport_file_url)+'" target="_blank" class="sq-file-link">📎 Passport File</a><br>';
        if(r.document_file_url) filesHtml+='<a href="'+_eh(r.document_file_url)+'" target="_blank" class="sq-file-link">📎 Medical Document</a>';
        if(!filesHtml) filesHtml='<span style="color:#9ca3af">No files uploaded</span>';
        document.getElementById('sqMBody').innerHTML=
            '<div class="sq-svc-strip"><i class="dashicons dashicons-heart"></i><div><div class="sq-svc-strip-name">'+_eh(r.service_name||'—')+'</div></div></div>'
            +'<div class="sq-dg">'
            +_di('Patient Name',_eh(r.patient_name))
            +_di('Email','<a href="mailto:'+_eh(r.email)+'">'+_eh(r.email)+'</a>',true)
            +_di('Phone',_eh(r.country_code)+' '+_eh(r.phone))
            +_di('Country',_eh(r.country)||'—')
            +_di('Status','<span style="background:'+sc.bg+';color:'+sc.color+';padding:3px 10px;border-radius:20px;font-size:12px;font-weight:700">'+_eh(sc.label)+'</span>',true)
            +_di('Submitted',_eh(sub))
            +(r.medical_details?_di('Medical Details','<div style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;padding:12px;font-size:13px;white-space:pre-wrap;line-height:1.6;color:#374151">'+_eh(r.medical_details)+'</div>',true,true):'')
            +_di('Files',filesHtml,true,true)
            +'</div>'
            +'<hr style="border:none;border-top:1px solid #e5e7eb;margin:16px 0">'
            +'<div class="sq-dl" style="margin-bottom:6px">Admin Notes</div>'
            +'<textarea class="sq-nta" id="sqNTA" placeholder="Internal notes…">'+_eh(r.notes||'')+'</textarea>'
            +'<button class="sq-nsave" onclick="sqSaveNotes('+r.id+')">Save Notes</button>';
        document.getElementById('sqModal').classList.add('on');
        document.body.style.overflow='hidden';
    }
    function sqCloseModal(){document.getElementById('sqModal').classList.remove('on');document.body.style.overflow='';}
    document.getElementById('sqModal').addEventListener('click',function(e){if(e.target===this)sqCloseModal();});
    document.addEventListener('keydown',function(e){if(e.key==='Escape')sqCloseModal();});
    function sqSaveNotes(id){
        var n=document.getElementById('sqNTA').value;
        var fd=new FormData();fd.append('action','svc_query_save_notes');fd.append('nonce',SQ_NONCE);fd.append('id',id);fd.append('notes',n);
        fetch(SQ_AJAX,{method:'POST',body:fd,credentials:'same-origin'}).then(r=>r.json()).then(res=>{
            if(res.success){var b=document.querySelector('.sq-nsave');b.textContent='✓ Saved!';b.style.background='#00693c';setTimeout(()=>{b.textContent='Save Notes';b.style.background='';},2000);}
        });
    }
    function sqUpdStatus(id,status,sel){
        var fd=new FormData();fd.append('action','svc_query_update_status');fd.append('nonce',SQ_NONCE);fd.append('id',id);fd.append('status',status);
        fetch(SQ_AJAX,{method:'POST',body:fd,credentials:'same-origin'}).then(r=>r.json()).then(res=>{
            if(res.success&&SQ_SC[status]){sel.style.background=SQ_SC[status].bg;sel.style.color=SQ_SC[status].color;}
        });
    }
    function sqDelOne(id){if(!confirm('Delete this query? Cannot be undone.'))return;sqDoDel([id],()=>{var r=document.getElementById('sq-row-'+id);if(r)r.remove();sqCloseModal();});}
    function sqBulkDel(){
        var ids=Array.from(document.querySelectorAll('.sq-rcb:checked')).map(c=>c.value);
        if(!ids.length)return;
        if(!confirm('Delete '+ids.length+' quer'+(ids.length===1?'y':'ies')+'?'))return;
        sqDoDel(ids,()=>{ids.forEach(id=>{var r=document.getElementById('sq-row-'+id);if(r)r.remove();});sqClearSel();});
    }
    function sqDoDel(ids,cb){
        var fd=new FormData();fd.append('action','svc_query_delete');fd.append('nonce',SQ_NONCE);
        ids.forEach(id=>fd.append('ids[]',id));
        fetch(SQ_AJAX,{method:'POST',body:fd,credentials:'same-origin'}).then(r=>r.json()).then(()=>{if(cb)cb();});
    }
    function sqToggleAll(cb){document.querySelectorAll('.sq-rcb').forEach(c=>{c.checked=cb.checked;sqRowSel(c,true);});sqUpdBulk();}
    function sqRowSel(cb,silent){var r=cb.closest('tr');if(cb.checked)r.classList.add('sq-sel');else{r.classList.remove('sq-sel');document.getElementById('sqSelAll').checked=false;}if(!silent)sqUpdBulk();}
    function sqUpdBulk(){var sel=document.querySelectorAll('.sq-rcb:checked');document.getElementById('sqBulkBar').classList.toggle('on',sel.length>0);document.getElementById('sqBulkCnt').textContent=sel.length+' selected';}
    function sqClearSel(){document.querySelectorAll('.sq-rcb,#sqSelAll').forEach(c=>c.checked=false);document.querySelectorAll('tr.sq-sel').forEach(r=>r.classList.remove('sq-sel'));sqUpdBulk();}
    </script>
    <?php
}

/* END */




























?>