<?php 





// hospital custom post type


/**
 * ============================================================
 *  HOSPITAL — Complete CPT + Meta Boxes + FAQ + Query System
 *
 *  Paste ENTIRE FILE into functions.php (replaces old hospital code)
 *
 *  Sections:
 *  1.  Register CPT
 *  2.  Register all meta boxes (Basic Info + FAQ)
 *  3.  Meta box renderers
 *  4.  Save all meta
 *  5.  Admin enqueue scripts
 *  6.  DB table: wp_hospital_queries
 *  7.  AJAX: form submit
 *  8.  AJAX: admin actions (status, notes, delete)
 *  9.  AJAX: CSV export
 *  10. TOP-LEVEL admin menu — Hospital Queries (separate from Hospitals CPT)
 *  11. Dashboard page renderer
 * ============================================================
 */

if ( ! defined('ABSPATH') ) exit;


/* ============================================================
   1. REGISTER CPT
   ============================================================ */

add_action('init', 'hospital_cpt_register');

function hospital_cpt_register() {
    if ( post_type_exists('hospital') ) return;
    register_post_type('hospital', [
        'labels' => [
            'name'               => 'Hospitals',
            'singular_name'      => 'Hospital',
            'add_new'            => 'Add Hospital',
            'add_new_item'       => 'Add New Hospital',
            'edit_item'          => 'Edit Hospital',
            'new_item'           => 'New Hospital',
            'view_item'          => 'View Hospital',
            'search_items'       => 'Search Hospitals',
            'not_found'          => 'No Hospital Found',
            'menu_name'          => 'Hospitals',
        ],
        'public'       => true,
        'menu_icon'    => 'dashicons-building',
        'menu_position'=> 5,
        'supports'     => ['title','editor','thumbnail'],
        'has_archive'  => true,
        'rewrite'      => ['slug'=>'hospitals'],
       
    ]);
}

add_action('after_switch_theme', function(){
    hospital_cpt_register();
    flush_rewrite_rules();
});


/* ============================================================
   2. REGISTER META BOXES
   ============================================================ */

add_action('add_meta_boxes', 'hospital_register_all_metaboxes');

function hospital_register_all_metaboxes() {
    $boxes = [
        ['hospital_info',     '🏥 Hospital Information',             'hospital_render_info',     'high'],
        ['hospital_specs',    '🩺 Specialities & Doctors',          'hospital_render_specs',    'default'],
        ['hospital_programs', '💊 Treatment & Medical Programs',     'hospital_render_programs', 'default'],
        ['hospital_media',    '🖼️ Gallery & Videos',                'hospital_render_media',    'default'],
        ['hospital_faq',      '❓ FAQ — Frequently Asked Questions', 'hospital_render_faq',      'default'],
    ];
    foreach ($boxes as $b) {
        add_meta_box($b[0], $b[1], $b[2], 'hospital', 'normal', $b[3]);
    }
}


/* ============================================================
   3a. SHARED ADMIN STYLES
   ============================================================ */

function hospital_admin_styles() { ?>
<style>
.hosp-meta{padding:4px 0}
.hosp-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px}
.hosp-grid-3{grid-template-columns:1fr 1fr 1fr}
.hosp-field{display:flex;flex-direction:column;gap:5px}
.hosp-field.full{grid-column:1/-1}
.hosp-field label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#1d2327}
.hosp-field input,.hosp-field textarea,.hosp-field select{
    border:1px solid #c3c4c7;border-radius:6px;padding:9px 12px;
    font-size:13px;color:#1d2327;width:100%;box-sizing:border-box;
    transition:border-color .15s,box-shadow .15s;font-family:inherit;
}
.hosp-field input:focus,.hosp-field textarea:focus,.hosp-field select:focus{
    border-color:#214081;outline:none;box-shadow:0 0 0 2px rgba(33,64,129,.12);
}
.hosp-field textarea{resize:vertical;min-height:80px}
/* Repeater rows */
.hosp-rep-list{display:flex;flex-direction:column;gap:10px;margin-bottom:12px}
.hosp-rep-row{background:#f9fafb;border:1px solid #e5e7eb;border-left:4px solid #214081;border-radius:8px;padding:14px;position:relative;transition:box-shadow .2s}
.hosp-rep-row:hover{box-shadow:0 2px 12px rgba(0,0,0,.07)}
.hosp-rep-row .hosp-grid{margin-bottom:0}
.hosp-rep-num{display:inline-block;background:#214081;color:#fff;font-size:10px;font-weight:800;padding:2px 8px;border-radius:4px;margin-bottom:10px}
.hosp-rem-btn{position:absolute;top:10px;right:10px;background:#fce8e8;color:#d63638;border:none;border-radius:5px;padding:4px 10px;font-size:12px;font-weight:700;cursor:pointer}
.hosp-rem-btn:hover{background:#d63638;color:#fff}
.hosp-add-btn{display:flex;align-items:center;gap:6px;background:#214081;color:#fff;border:none;padding:8px 18px;border-radius:6px;font-size:13px;font-weight:700;cursor:pointer;margin-top:4px}
.hosp-add-btn:hover{background:#162C60}
/* Section headings inside meta boxes */
.hosp-sub{font-size:13px;font-weight:800;color:#1d2327;margin:16px 0 10px;padding-bottom:6px;border-bottom:2px solid #EEF3FB;display:flex;align-items:center;gap:7px}
.hosp-sub i{color:#214081}
</style>
<?php }


/* ============================================================
   3b. META BOX: BASIC INFO
   ============================================================ */

function hospital_render_info($post) {
    wp_nonce_field('hospital_save_meta','hospital_nonce');
    hospital_admin_styles();

    $f = fn($k) => get_post_meta($post->ID, $k, true);
    ?>
    <div class="hosp-meta">
        <div class="hosp-grid">
            <div class="hosp-field">
                <label>Location</label>
                <input type="text" name="location" value="<?php echo esc_attr($f('location')); ?>" placeholder="e.g. Bangkok, Thailand">
            </div>
            <div class="hosp-field">
                <label>Established Year</label>
                <input type="text" name="established_year" value="<?php echo esc_attr($f('established_year')); ?>" placeholder="e.g. 1985">
            </div>
            <div class="hosp-field">
                <label>Number of Beds</label>
                <input type="number" name="beds" value="<?php echo esc_attr($f('beds')); ?>" placeholder="e.g. 500">
            </div>
            <div class="hosp-field">
                <label>Total Doctors</label>
                <input type="number" name="total_doctors" value="<?php echo esc_attr($f('total_doctors')); ?>" placeholder="e.g. 150">
            </div>
            <div class="hosp-field full">
                <label>Accreditations <span style="font-weight:400;text-transform:none;font-size:11px">(comma-separated)</span></label>
                <input type="text" name="accreditations" value="<?php echo esc_attr($f('accreditations')); ?>" placeholder="e.g. JCI, ISO 9001, NABH">
            </div>
        </div>
    </div>
    <?php
}


/* ============================================================
   3c. META BOX: SPECIALITIES + DOCTORS
   ============================================================ */

function hospital_render_specs($post) {
    $specialities = get_post_meta($post->ID,'specialities',true);
    if(!is_array($specialities)) $specialities=[];
    $doctors = get_post_meta($post->ID,'doctors',true);
    if(!is_array($doctors)) $doctors=[];
    ?>
    <div class="hosp-meta">

        <!-- Specialities simple repeater -->
        <div class="hosp-sub"><i class="dashicons dashicons-heart"></i> Specialities</div>
        <div class="hosp-rep-list" id="hosp_spec_list">
        <?php foreach($specialities as $i=>$item): ?>
            <div class="hosp-rep-row" style="border-left-color:#0891b2">
                <span class="hosp-rep-num" style="background:#0891b2">Speciality <?php echo $i+1; ?></span>
                <button type="button" class="hosp-rem-btn hosp-spec-rem">✕ Remove</button>
                <div class="hosp-field">
                    <input type="text" name="specialities[]" value="<?php echo esc_attr($item); ?>" placeholder="e.g. Cardiology">
                </div>
            </div>
        <?php endforeach; ?>
        </div>
        <button type="button" class="hosp-add-btn" id="hosp_spec_add" style="background:#0891b2">
            <span class="dashicons dashicons-plus-alt" style="font-size:15px;width:15px;height:15px;margin-top:1px"></span> Add Speciality
        </button>

        <!-- Doctors repeater -->
        <div class="hosp-sub" style="margin-top:24px"><i class="dashicons dashicons-businessperson"></i> Doctors</div>
        <div class="hosp-rep-list" id="hosp_doc_list">
        <?php foreach($doctors as $i=>$d): ?>
            <div class="hosp-rep-row">
                <span class="hosp-rep-num">Doctor <?php echo $i+1; ?></span>
                <button type="button" class="hosp-rem-btn hosp-doc-rem">✕ Remove</button>
                <div class="hosp-grid hosp-grid-3">
                    <div class="hosp-field"><label>Name</label>
                        <input type="text" name="doctor_name[]" value="<?php echo esc_attr($d['name']??''); ?>" placeholder="Doctor Name"></div>
                    <div class="hosp-field"><label>Specialty</label>
                        <input type="text" name="doctor_specialty[]" value="<?php echo esc_attr($d['specialty']??''); ?>" placeholder="e.g. Cardiologist"></div>
                    <div class="hosp-field"><label>Profile URL</label>
                        <input type="url" name="doctor_url[]" value="<?php echo esc_attr($d['url']??''); ?>" placeholder="https://…"></div>
                    <div class="hosp-field full"><label>Image URL</label>
                        <input type="url" name="doctor_image[]" value="<?php echo esc_attr($d['image']??''); ?>" placeholder="https://…/photo.jpg"></div>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
        <button type="button" class="hosp-add-btn" id="hosp_doc_add">
            <span class="dashicons dashicons-plus-alt" style="font-size:15px;width:15px;height:15px;margin-top:1px"></span> Add Doctor
        </button>

    </div>
    <?php
}


/* ============================================================
   3d. META BOX: TREATMENTS + MEDICAL SPECIALTIES
   ============================================================ */

function hospital_render_programs($post) {
    $treatments = get_post_meta($post->ID,'treatment_programs',true);
    if(!is_array($treatments)) $treatments=[];
    $medical    = get_post_meta($post->ID,'medical_specialties',true);
    if(!is_array($medical)) $medical=[];
    ?>
    <div class="hosp-meta">

        <!-- Treatment Programs -->
        <div class="hosp-sub"><i class="dashicons dashicons-heart-empty"></i> Treatment Programs</div>
        <div class="hosp-rep-list" id="hosp_treat_list">
        <?php foreach($treatments as $i=>$t): ?>
            <div class="hosp-rep-row" style="border-left-color:#7c3aed">
                <span class="hosp-rep-num" style="background:#7c3aed">Program <?php echo $i+1; ?></span>
                <button type="button" class="hosp-rem-btn hosp-treat-rem">✕ Remove</button>
                <div class="hosp-grid">
                    <div class="hosp-field"><label>Title</label>
                        <input type="text" name="treatment_title[]" value="<?php echo esc_attr($t['title']??''); ?>" placeholder="Treatment Title"></div>
                    <div class="hosp-field"><label>Image URL</label>
                        <input type="url" name="treatment_image[]" value="<?php echo esc_attr($t['image']??''); ?>" placeholder="https://…"></div>
                    <div class="hosp-field full"><label>Description</label>
                        <textarea name="treatment_desc[]" placeholder="Brief description…"><?php echo esc_textarea($t['description']??''); ?></textarea></div>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
        <button type="button" class="hosp-add-btn" id="hosp_treat_add" style="background:#7c3aed">
            <span class="dashicons dashicons-plus-alt" style="font-size:15px;width:15px;height:15px;margin-top:1px"></span> Add Treatment
        </button>

        <!-- Medical Specialties -->
        <div class="hosp-sub" style="margin-top:24px"><i class="dashicons dashicons-plus-alt"></i> Medical Specialties</div>
        <div class="hosp-rep-list" id="hosp_med_list">
        <?php foreach($medical as $i=>$m): ?>
            <div class="hosp-rep-row" style="border-left-color:#059669">
                <span class="hosp-rep-num" style="background:#059669">Specialty <?php echo $i+1; ?></span>
                <button type="button" class="hosp-rem-btn hosp-med-rem">✕ Remove</button>
                <div class="hosp-grid">
                    <div class="hosp-field"><label>Title</label>
                        <input type="text" name="medical_title[]" value="<?php echo esc_attr($m['title']??''); ?>" placeholder="Specialty Title"></div>
                    <div class="hosp-field"><label>Image URL</label>
                        <input type="url" name="medical_image[]" value="<?php echo esc_attr($m['image']??''); ?>" placeholder="https://…"></div>
                    <div class="hosp-field full"><label>Description</label>
                        <textarea name="medical_desc[]" placeholder="Brief description…"><?php echo esc_textarea($m['description']??''); ?></textarea></div>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
        <button type="button" class="hosp-add-btn" id="hosp_med_add" style="background:#059669">
            <span class="dashicons dashicons-plus-alt" style="font-size:15px;width:15px;height:15px;margin-top:1px"></span> Add Medical Specialty
        </button>

    </div>
    <?php
}


/* ============================================================
   3e. META BOX: GALLERY + VIDEOS
   ============================================================ */

function hospital_render_media($post) {
    $gallery_sections = get_post_meta($post->ID,'gallery_sections',true);
    if(!is_array($gallery_sections)) $gallery_sections=[];
    $videos = get_post_meta($post->ID,'videos',true);
    if(!is_array($videos)) $videos=[];
    ?>
    <div class="hosp-meta">

        <!-- Gallery -->
        <div class="hosp-sub"><i class="dashicons dashicons-format-gallery"></i> Gallery Sections</div>
        <div class="hosp-rep-list" id="hosp_gal_list">
        <?php foreach($gallery_sections as $i=>$g): ?>
            <div class="hosp-rep-row" style="border-left-color:#E91D26">
                <span class="hosp-rep-num" style="background:#E91D26">Gallery <?php echo $i+1; ?></span>
                <button type="button" class="hosp-rem-btn hosp-gal-rem">✕ Remove</button>
                <div class="hosp-field" style="margin-bottom:10px"><label>Gallery Title</label>
                    <input type="text" name="gallery_title[]" value="<?php echo esc_attr($g['title']??''); ?>" placeholder="e.g. Operating Theatre"></div>
                <div class="hosp-field"><label>Image URLs <span style="font-weight:400;text-transform:none">(comma-separated)</span></label>
                    <textarea name="gallery_images[]" placeholder="https://img1.jpg, https://img2.jpg, …"><?php echo esc_textarea($g['images']??''); ?></textarea></div>
            </div>
        <?php endforeach; ?>
        </div>
        <button type="button" class="hosp-add-btn" id="hosp_gal_add" style="background:#E91D26">
            <span class="dashicons dashicons-plus-alt" style="font-size:15px;width:15px;height:15px;margin-top:1px"></span> Add Gallery
        </button>

        <!-- Videos -->
        <div class="hosp-sub" style="margin-top:24px"><i class="dashicons dashicons-video-alt3"></i> Videos</div>
        <div class="hosp-rep-list" id="hosp_vid_list">
        <?php foreach($videos as $i=>$v): ?>
            <div class="hosp-rep-row" style="border-left-color:#162C60">
                <span class="hosp-rep-num" style="background:#162C60">Video <?php echo $i+1; ?></span>
                <button type="button" class="hosp-rem-btn hosp-vid-rem">✕ Remove</button>
                <div class="hosp-grid">
                    <div class="hosp-field"><label>Title</label>
                        <input type="text" name="video_title[]" value="<?php echo esc_attr($v['title']??''); ?>" placeholder="Video Title"></div>
                    <div class="hosp-field"><label>YouTube / Vimeo URL</label>
                        <input type="url" name="video_url[]" value="<?php echo esc_attr($v['url']??''); ?>" placeholder="https://youtube.com/watch?v=…"></div>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
        <button type="button" class="hosp-add-btn" id="hosp_vid_add" style="background:#162C60">
            <span class="dashicons dashicons-plus-alt" style="font-size:15px;width:15px;height:15px;margin-top:1px"></span> Add Video
        </button>

    </div>
    <?php
}


/* ============================================================
   3f. META BOX: FAQ REPEATER
   ============================================================ */

function hospital_render_faq($post) {
    $faqs = get_post_meta($post->ID,'hospital_faqs',true);
    if(!is_array($faqs)) $faqs=[];
    ?>
    <div class="hosp-meta">
        <p style="font-size:13px;color:#6b7280;margin-bottom:14px">Add frequently asked questions about this hospital — displayed as an accordion on the details page.</p>
        <div class="hosp-rep-list" id="hosp_faq_list">
        <?php foreach($faqs as $i=>$faq): ?>
            <div class="hosp-rep-row" style="border-left-color:#996800">
                <span class="hosp-rep-num" style="background:#996800">FAQ <?php echo $i+1; ?></span>
                <button type="button" class="hosp-rem-btn hosp-faq-rem">✕ Remove</button>
                <div class="hosp-field" style="margin-bottom:10px"><label>Question / Title</label>
                    <input type="text" name="hfaq_title[]" value="<?php echo esc_attr($faq['title']??''); ?>" placeholder="e.g. What are your visiting hours?"></div>
                <div class="hosp-field"><label>Answer / Description</label>
                    <textarea name="hfaq_desc[]" placeholder="Write the answer here…"><?php echo esc_textarea($faq['desc']??''); ?></textarea></div>
            </div>
        <?php endforeach; ?>
        </div>
        <button type="button" class="hosp-add-btn" id="hosp_faq_add" style="background:#996800">
            <span class="dashicons dashicons-plus-alt" style="font-size:15px;width:15px;height:15px;margin-top:1px"></span> Add FAQ
        </button>
    </div>
    <?php
}


/* ============================================================
   4. ENQUEUE ADMIN JS (all repeaters in one script)
   ============================================================ */

add_action('admin_enqueue_scripts','hospital_admin_scripts');
function hospital_admin_scripts($hook) {
    global $post_type;
    if(!in_array($hook,['post.php','post-new.php'])||$post_type!=='hospital') return;

    wp_add_inline_script('jquery', <<<'JS'
jQuery(function($){
    /* Generic remove */
    $(document).on('click','.hosp-rem-btn',function(e){
        e.stopPropagation();
        if(!confirm('Remove this item?')) return;
        var $list = $(this).closest('.hosp-rep-row').parent();
        $(this).closest('.hosp-rep-row').slideUp(180,function(){$(this).remove();renum($list);});
    });

    function renum($list) {
        $list.children('.hosp-rep-row').each(function(i){
            $(this).find('.hosp-rep-num').first().text(function(){
                var t=$(this).text();
                return t.replace(/\d+$/,i+1);
            });
        });
    }

    /* ── Specialities ── */
    $('#hosp_spec_add').click(function(){
        var n = $('#hosp_spec_list .hosp-rep-row').length+1;
        $('#hosp_spec_list').append(
            '<div class="hosp-rep-row" style="border-left-color:#0891b2">'
            +'<span class="hosp-rep-num" style="background:#0891b2">Speciality '+n+'</span>'
            +'<button type="button" class="hosp-rem-btn hosp-spec-rem">✕ Remove</button>'
            +'<div class="hosp-field"><input type="text" name="specialities[]" placeholder="e.g. Cardiology"></div>'
            +'</div>'
        );
    });

    /* ── Doctors ── */
    $('#hosp_doc_add').click(function(){
        var n = $('#hosp_doc_list .hosp-rep-row').length+1;
        $('#hosp_doc_list').append(
            '<div class="hosp-rep-row">'
            +'<span class="hosp-rep-num">Doctor '+n+'</span>'
            +'<button type="button" class="hosp-rem-btn hosp-doc-rem">✕ Remove</button>'
            +'<div class="hosp-grid hosp-grid-3">'
            +'<div class="hosp-field"><label>Name</label><input type="text" name="doctor_name[]" placeholder="Doctor Name"></div>'
            +'<div class="hosp-field"><label>Specialty</label><input type="text" name="doctor_specialty[]" placeholder="e.g. Cardiologist"></div>'
            +'<div class="hosp-field"><label>Profile URL</label><input type="url" name="doctor_url[]" placeholder="https://…"></div>'
            +'<div class="hosp-field full"><label>Image URL</label><input type="url" name="doctor_image[]" placeholder="https://…/photo.jpg"></div>'
            +'</div></div>'
        );
    });

    /* ── Treatments ── */
    $('#hosp_treat_add').click(function(){
        var n = $('#hosp_treat_list .hosp-rep-row').length+1;
        $('#hosp_treat_list').append(
            '<div class="hosp-rep-row" style="border-left-color:#7c3aed">'
            +'<span class="hosp-rep-num" style="background:#7c3aed">Program '+n+'</span>'
            +'<button type="button" class="hosp-rem-btn hosp-treat-rem">✕ Remove</button>'
            +'<div class="hosp-grid">'
            +'<div class="hosp-field"><label>Title</label><input type="text" name="treatment_title[]" placeholder="Treatment Title"></div>'
            +'<div class="hosp-field"><label>Image URL</label><input type="url" name="treatment_image[]" placeholder="https://…"></div>'
            +'<div class="hosp-field full"><label>Description</label><textarea name="treatment_desc[]" placeholder="Brief description…"></textarea></div>'
            +'</div></div>'
        );
    });

    /* ── Medical Specialties ── */
    $('#hosp_med_add').click(function(){
        var n = $('#hosp_med_list .hosp-rep-row').length+1;
        $('#hosp_med_list').append(
            '<div class="hosp-rep-row" style="border-left-color:#059669">'
            +'<span class="hosp-rep-num" style="background:#059669">Specialty '+n+'</span>'
            +'<button type="button" class="hosp-rem-btn hosp-med-rem">✕ Remove</button>'
            +'<div class="hosp-grid">'
            +'<div class="hosp-field"><label>Title</label><input type="text" name="medical_title[]" placeholder="Specialty Title"></div>'
            +'<div class="hosp-field"><label>Image URL</label><input type="url" name="medical_image[]" placeholder="https://…"></div>'
            +'<div class="hosp-field full"><label>Description</label><textarea name="medical_desc[]" placeholder="Brief description…"></textarea></div>'
            +'</div></div>'
        );
    });

    /* ── Gallery ── */
    $('#hosp_gal_add').click(function(){
        var n = $('#hosp_gal_list .hosp-rep-row').length+1;
        $('#hosp_gal_list').append(
            '<div class="hosp-rep-row" style="border-left-color:#E91D26">'
            +'<span class="hosp-rep-num" style="background:#E91D26">Gallery '+n+'</span>'
            +'<button type="button" class="hosp-rem-btn hosp-gal-rem">✕ Remove</button>'
            +'<div class="hosp-field" style="margin-bottom:10px"><label>Gallery Title</label><input type="text" name="gallery_title[]" placeholder="e.g. Operating Theatre"></div>'
            +'<div class="hosp-field"><label>Image URLs (comma-separated)</label><textarea name="gallery_images[]" placeholder="https://img1.jpg, https://img2.jpg"></textarea></div>'
            +'</div>'
        );
    });

    /* ── Videos ── */
    $('#hosp_vid_add').click(function(){
        var n = $('#hosp_vid_list .hosp-rep-row').length+1;
        $('#hosp_vid_list').append(
            '<div class="hosp-rep-row" style="border-left-color:#162C60">'
            +'<span class="hosp-rep-num" style="background:#162C60">Video '+n+'</span>'
            +'<button type="button" class="hosp-rem-btn hosp-vid-rem">✕ Remove</button>'
            +'<div class="hosp-grid">'
            +'<div class="hosp-field"><label>Title</label><input type="text" name="video_title[]" placeholder="Video Title"></div>'
            +'<div class="hosp-field"><label>YouTube / Vimeo URL</label><input type="url" name="video_url[]" placeholder="https://youtube.com/watch?v=…"></div>'
            +'</div></div>'
        );
    });

    /* ── FAQ ── */
    $('#hosp_faq_add').click(function(){
        var n = $('#hosp_faq_list .hosp-rep-row').length+1;
        $('#hosp_faq_list').append(
            '<div class="hosp-rep-row" style="border-left-color:#996800">'
            +'<span class="hosp-rep-num" style="background:#996800">FAQ '+n+'</span>'
            +'<button type="button" class="hosp-rem-btn hosp-faq-rem">✕ Remove</button>'
            +'<div class="hosp-field" style="margin-bottom:10px"><label>Question / Title</label><input type="text" name="hfaq_title[]" placeholder="e.g. What are your visiting hours?"></div>'
            +'<div class="hosp-field"><label>Answer / Description</label><textarea name="hfaq_desc[]" placeholder="Write the answer here…"></textarea></div>'
            +'</div>'
        );
    });
});
JS
    );
}


/* ============================================================
   5. SAVE ALL META
   ============================================================ */

add_action('save_post_hospital','hospital_save_all_meta',10,2);

function hospital_save_all_meta($post_id) {
    if(!isset($_POST['hospital_nonce'])||!wp_verify_nonce($_POST['hospital_nonce'],'hospital_save_meta')) return;
    if(defined('DOING_AUTOSAVE')&&DOING_AUTOSAVE) return;
    if(!current_user_can('edit_post',$post_id)) return;

    /* Simple text fields */
    foreach(['location','beds','established_year','total_doctors','accreditations'] as $f) {
        if(isset($_POST[$f])) update_post_meta($post_id,$f,sanitize_text_field($_POST[$f]));
    }

    /* Specialities */
    if(!empty($_POST['specialities'])&&is_array($_POST['specialities'])) {
        $sp=array_values(array_filter(array_map('sanitize_text_field',$_POST['specialities'])));
        update_post_meta($post_id,'specialities',$sp);
    } else { delete_post_meta($post_id,'specialities'); }

    /* Doctors */
    if(!empty($_POST['doctor_name'])&&is_array($_POST['doctor_name'])) {
        $docs=[];
        foreach($_POST['doctor_name'] as $k=>$v) {
            $n=sanitize_text_field($v);
            if($n) $docs[]=['name'=>$n,'specialty'=>sanitize_text_field($_POST['doctor_specialty'][$k]??''),'url'=>esc_url_raw($_POST['doctor_url'][$k]??''),'image'=>esc_url_raw($_POST['doctor_image'][$k]??'')];
        }
        update_post_meta($post_id,'doctors',$docs);
    } else { delete_post_meta($post_id,'doctors'); }

    /* Treatments */
    if(!empty($_POST['treatment_title'])&&is_array($_POST['treatment_title'])) {
        $tr=[];
        foreach($_POST['treatment_title'] as $k=>$v) {
            $t=sanitize_text_field($v);
            if($t) $tr[]=['title'=>$t,'image'=>esc_url_raw($_POST['treatment_image'][$k]??''),'description'=>sanitize_textarea_field($_POST['treatment_desc'][$k]??'')];
        }
        update_post_meta($post_id,'treatment_programs',$tr);
    } else { delete_post_meta($post_id,'treatment_programs'); }

    /* Medical Specialties */
    if(!empty($_POST['medical_title'])&&is_array($_POST['medical_title'])) {
        $ms=[];
        foreach($_POST['medical_title'] as $k=>$v) {
            $t=sanitize_text_field($v);
            if($t) $ms[]=['title'=>$t,'image'=>esc_url_raw($_POST['medical_image'][$k]??''),'description'=>sanitize_textarea_field($_POST['medical_desc'][$k]??'')];
        }
        update_post_meta($post_id,'medical_specialties',$ms);
    } else { delete_post_meta($post_id,'medical_specialties'); }

    /* Gallery Sections */
    if(!empty($_POST['gallery_title'])&&is_array($_POST['gallery_title'])) {
        $gal=[];
        foreach($_POST['gallery_title'] as $k=>$v) {
            $gal[]=['title'=>sanitize_text_field($v),'images'=>sanitize_textarea_field($_POST['gallery_images'][$k]??'')];
        }
        update_post_meta($post_id,'gallery_sections',$gal);
    } else { delete_post_meta($post_id,'gallery_sections'); }

    /* Videos */
    if(!empty($_POST['video_title'])&&is_array($_POST['video_title'])) {
        $vids=[];
        foreach($_POST['video_title'] as $k=>$v) {
            $u=esc_url_raw($_POST['video_url'][$k]??'');
            if($u) $vids[]=['title'=>sanitize_text_field($v),'url'=>$u];
        }
        update_post_meta($post_id,'videos',$vids);
    } else { delete_post_meta($post_id,'videos'); }

    /* FAQs */
    if(!empty($_POST['hfaq_title'])&&is_array($_POST['hfaq_title'])) {
        $faqs=[];
        foreach($_POST['hfaq_title'] as $k=>$v) {
            $t=sanitize_text_field($v);
            $d=sanitize_textarea_field($_POST['hfaq_desc'][$k]??'');
            if($t||$d) $faqs[]=['title'=>$t,'desc'=>$d];
        }
        update_post_meta($post_id,'hospital_faqs',$faqs);
    } else { delete_post_meta($post_id,'hospital_faqs'); }
}


/* ============================================================
   6. DB TABLE — wp_hospital_queries
   ============================================================ */

add_action('init','hosp_query_create_table',5);
function hosp_query_create_table() {
    if(get_option('hosp_query_db_ver')==='1.1') return;
    global $wpdb;
    $table=$wpdb->prefix.'hospital_queries';
    $charset=$wpdb->get_charset_collate();
    $sql="CREATE TABLE {$table} (
        id             BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        hospital_id    BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
        hospital_name  VARCHAR(255) NOT NULL DEFAULT '',
        patient_name   VARCHAR(255) NOT NULL DEFAULT '',
        email          VARCHAR(255) NOT NULL DEFAULT '',
        phone          VARCHAR(100) NOT NULL DEFAULT '',
        country        VARCHAR(100) NOT NULL DEFAULT '',
        country_code   VARCHAR(20)  NOT NULL DEFAULT '',
        treatment      VARCHAR(255) NOT NULL DEFAULT '',
        message        TEXT         DEFAULT NULL,
        status         VARCHAR(30)  NOT NULL DEFAULT 'new',
        notes          TEXT         DEFAULT NULL,
        submitted_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY hospital_id (hospital_id),
        KEY status (status),
        KEY submitted_at (submitted_at)
    ) {$charset};";
    require_once ABSPATH.'wp-admin/includes/upgrade.php';
    dbDelta($sql);
    update_option('hosp_query_db_ver','1.1');
}


/* ============================================================
   7. AJAX — FORM SUBMISSION
   ============================================================ */

add_action('wp_ajax_hosp_query_submit',        'hosp_query_submit');
add_action('wp_ajax_nopriv_hosp_query_submit', 'hosp_query_submit');

if(!function_exists('hosp_query_submit')):
function hosp_query_submit() {
    if(!isset($_POST['nonce'])||!wp_verify_nonce($_POST['nonce'],'hosp_query')) {
        wp_send_json_error(['message'=>'Invalid request.']);
    }
    global $wpdb;
    $table=$wpdb->prefix.'hospital_queries';
    $hid  =absint($_POST['hosp_id']??0);
    $name =sanitize_text_field($_POST['hq_name']??'');
    $email=sanitize_email($_POST['hq_email']??'');
    $phone=sanitize_text_field($_POST['hq_phone']??'');
    $ctry =sanitize_text_field($_POST['hq_country']??'');
    $code =sanitize_text_field($_POST['hq_country_code']??'');
    $treat=sanitize_text_field($_POST['hq_treatment']??'');
    $msg  =sanitize_textarea_field($_POST['hq_message']??'');
    if(!$name||!$email||!$phone) wp_send_json_error(['message'=>'Required fields missing.']);
    $hname=$hid?get_the_title($hid):'';
    $ins=$wpdb->insert($table,['hospital_id'=>$hid,'hospital_name'=>$hname,'patient_name'=>$name,'email'=>$email,'phone'=>$phone,'country'=>$ctry,'country_code'=>$code,'treatment'=>$treat,'message'=>$msg,'status'=>'new','submitted_at'=>current_time('mysql')],['%d','%s','%s','%s','%s','%s','%s','%s','%s','%s','%s']);
    if(!$ins) wp_send_json_error(['message'=>'Failed to save.']);
    $site=get_bloginfo('name');
    wp_mail(get_option('admin_email'),"[Hospital Query] {$hname} — {$name}","Hospital: {$hname}\nPatient: {$name}\nEmail: {$email}\nPhone: {$code} {$phone}\nCountry: {$ctry}\nTreatment: {$treat}\n\nMessage:\n{$msg}\n\nSubmitted: ".current_time('mysql'),['Content-Type: text/plain; charset=UTF-8',"Reply-To: {$name} <{$email}>"]);
    if($email) wp_mail($email,"Your Hospital Query — {$site}","Dear {$name},\n\nThank you for your query about {$hname}. Our team will contact you within 24 hours.\n\nBest regards,\n{$site}",['Content-Type: text/plain; charset=UTF-8']);
    wp_send_json_success(['message'=>'Submitted.','id'=>$wpdb->insert_id]);
}
endif;


/* ============================================================
   8. AJAX — ADMIN ACTIONS
   ============================================================ */

function hosp_query_status_cfg() {
    return [
        'new'         =>['label'=>'New',        'color'=>'#2271b1','bg'=>'#e8f0fb'],
        'in-progress' =>['label'=>'In Progress','color'=>'#996800','bg'=>'#fcf9e8'],
        'confirmed'   =>['label'=>'Confirmed',  'color'=>'#00693c','bg'=>'#edfaef'],
        'completed'   =>['label'=>'Completed',  'color'=>'#214081','bg'=>'#EEF3FB'],
        'cancelled'   =>['label'=>'Cancelled',  'color'=>'#d63638','bg'=>'#fce8e8'],
    ];
}

add_action('wp_ajax_hosp_query_update_status','hosp_ajax_update_status');
function hosp_ajax_update_status() {
    check_ajax_referer('hosp_q_admin','nonce');
    if(!current_user_can('manage_options')) wp_send_json_error();
    global $wpdb;
    $id=absint($_POST['id']??0);
    $s=sanitize_text_field($_POST['status']??'new');
    if(!array_key_exists($s,hosp_query_status_cfg())) wp_send_json_error();
    $wpdb->update($wpdb->prefix.'hospital_queries',['status'=>$s],['id'=>$id],['%s'],['%d']);
    wp_send_json_success();
}

add_action('wp_ajax_hosp_query_save_notes','hosp_ajax_save_notes');
function hosp_ajax_save_notes() {
    check_ajax_referer('hosp_q_admin','nonce');
    if(!current_user_can('manage_options')) wp_send_json_error();
    global $wpdb;
    $id=absint($_POST['id']??0);
    $notes=sanitize_textarea_field($_POST['notes']??'');
    $wpdb->update($wpdb->prefix.'hospital_queries',['notes'=>$notes],['id'=>$id],['%s'],['%d']);
    wp_send_json_success();
}

add_action('wp_ajax_hosp_query_delete','hosp_ajax_delete');
function hosp_ajax_delete() {
    check_ajax_referer('hosp_q_admin','nonce');
    if(!current_user_can('manage_options')) wp_send_json_error();
    global $wpdb;
    $table=$wpdb->prefix.'hospital_queries';
    $ids=array_map('absint',(array)($_POST['ids']??[]));
    if(empty($ids)) wp_send_json_error();
    $ph=implode(',',array_fill(0,count($ids),'%d'));
    $wpdb->query($wpdb->prepare("DELETE FROM {$table} WHERE id IN ({$ph})",$ids));
    wp_send_json_success(['deleted'=>count($ids)]);
}


/* ============================================================
   9. CSV EXPORT
   ============================================================ */

add_action('admin_post_hosp_query_csv','hosp_export_csv');
function hosp_export_csv() {
    if(!current_user_can('manage_options')) wp_die('Forbidden');
    check_admin_referer('hosp_query_csv');
    global $wpdb;
    $rows=$wpdb->get_results("SELECT * FROM {$wpdb->prefix}hospital_queries ORDER BY submitted_at DESC",ARRAY_A);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=hospital-queries-'.date('Y-m-d').'.csv');
    $f=fopen('php://output','w');
    fputcsv($f,['ID','Hospital','Patient','Email','Phone','Country','Treatment','Message','Status','Notes','Submitted']);
    foreach($rows as $r) fputcsv($f,[$r['id'],$r['hospital_name'],$r['patient_name'],$r['email'],$r['country_code'].' '.$r['phone'],$r['country'],$r['treatment'],$r['message'],$r['status'],$r['notes'],$r['submitted_at']]);
    fclose($f);exit;
}


/* ============================================================
   10. ADMIN MENU — SEPARATE TOP-LEVEL "Hospital Queries"
       (sits below Hospitals CPT, above other items)
   ============================================================ */

add_action('admin_menu','hosp_queries_admin_menu');
function hosp_queries_admin_menu() {
    /* Top-level menu — completely separate from the Hospitals CPT menu */
    add_menu_page(
        'Hospital Queries',       // Page title
        'Hospital Queries',       // Menu label
        'manage_options',         // Capability
        'hospital-queries',       // Slug
        'hosp_queries_page',      // Callback
        'dashicons-email-alt',    // Icon (distinct from Hospitals CPT building icon)
        6                         // Position — just below Hospitals (5)
    );
}


/* ============================================================
   11. DASHBOARD PAGE
   ============================================================ */

function hosp_queries_page() {
    global $wpdb;
    $table     = $wpdb->prefix.'hospital_queries';
    $nonce     = wp_create_nonce('hosp_q_admin');
    $exp_url   = wp_nonce_url(admin_url('admin-post.php?action=hosp_query_csv'),'hosp_query_csv');
    $status_cfg= hosp_query_status_cfg();

    /* Filters */
    $s      = sanitize_text_field($_GET['s']          ?? '');
    $fstatus= sanitize_text_field($_GET['status']     ?? '');
    $fhosp  = absint($_GET['hospital_id']             ?? 0);
    $page   = max(1,absint($_GET['paged']             ?? 1));
    $per    = 20; $offset=($page-1)*$per;

    $where='WHERE 1=1';$params=[];
    if($s){$like="%{$wpdb->esc_like($s)}%";$where.=' AND (patient_name LIKE %s OR email LIKE %s OR hospital_name LIKE %s)';$params=array_merge($params,[$like,$like,$like]);}
    if($fstatus){$where.=' AND status=%s';$params[]=$fstatus;}
    if($fhosp){$where.=' AND hospital_id=%d';$params[]=$fhosp;}

    $total=$params?$wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$table} {$where}",$params)):$wpdb->get_var("SELECT COUNT(*) FROM {$table}");
    $rows =$params?$wpdb->get_results($wpdb->prepare("SELECT * FROM {$table} {$where} ORDER BY submitted_at DESC LIMIT %d OFFSET %d",array_merge($params,[$per,$offset]))):$wpdb->get_results("SELECT * FROM {$table} ORDER BY submitted_at DESC LIMIT {$per} OFFSET {$offset}");
    $pages=max(1,ceil($total/$per));

    $srows=$wpdb->get_results("SELECT status,COUNT(*) cnt FROM {$table} GROUP BY status",OBJECT_K);
    $stats=[];foreach(array_keys($status_cfg) as $sk) $stats[$sk]=isset($srows[$sk])?(int)$srows[$sk]->cnt:0;

    $hosp_list=get_posts(['post_type'=>'hospital','post_status'=>'publish','numberposts'=>-1,'orderby'=>'title','order'=>'ASC']);
    $rows_json=[];foreach($rows as $r) $rows_json[$r->id]=(array)$r;
    $sc_js=[];foreach($status_cfg as $k=>$v) $sc_js[$k]=['label'=>$v['label'],'color'=>$v['color'],'bg'=>$v['bg']];
    ?>
    <style>
    .hq2-wrap{max-width:1380px}
    .hq2-hdr{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:20px}
    .hq2-title{font-size:21px;font-weight:800;color:#1d2327;display:flex;align-items:center;gap:10px}
    .hq2-title .dashicons{font-size:24px;color:#214081;width:24px;height:24px}
    .hq2-badge{font-size:12px;color:#6b7280;background:#f0f0f1;padding:3px 10px;border-radius:20px;font-weight:500}
    /* Stat cards */
    .hq2-stats{display:grid;grid-template-columns:repeat(6,1fr);gap:12px;margin-bottom:20px}
    .hq2-stat{background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:14px 15px;display:flex;align-items:center;gap:10px;box-shadow:0 1px 3px rgba(0,0,0,.04)}
    .hq2-stat-ico{width:36px;height:36px;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
    .hq2-stat-ico .dashicons{font-size:16px;width:16px;height:16px;line-height:1}
    .hq2-stat-n{font-size:20px;font-weight:900;color:#1d2327;line-height:1}
    .hq2-stat-l{font-size:10px;color:#6b7280;font-weight:600;margin-top:2px;text-transform:uppercase;letter-spacing:.4px}
    /* Toolbar */
    .hq2-bar{display:flex;align-items:center;gap:9px;flex-wrap:wrap;background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:11px 14px;margin-bottom:12px}
    .hq2-bar input,.hq2-bar select{border:1px solid #c3c4c7;border-radius:5px;padding:7px 10px;font-size:13px;color:#1d2327;background:#fff;outline:none}
    .hq2-bar input{width:210px}
    .hq2-bar input:focus,.hq2-bar select:focus{border-color:#214081;box-shadow:0 0 0 1px #214081}
    .hq2-sp{flex:1}
    /* Table */
    .hq2-tbl-wrap{background:#fff;border:1px solid #e5e7eb;border-radius:10px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,.04)}
    .hq2-tbl{width:100%;border-collapse:collapse;font-size:13px}
    .hq2-tbl th{background:#f9fafb;border-bottom:1px solid #e5e7eb;padding:10px 12px;text-align:left;font-weight:700;color:#374151;font-size:11px;text-transform:uppercase;letter-spacing:.4px;white-space:nowrap}
    .hq2-tbl td{padding:10px 12px;border-bottom:1px solid #f3f4f6;color:#1d2327;vertical-align:middle}
    .hq2-tbl tr:last-child td{border-bottom:none}
    .hq2-tbl tr:hover td{background:#fafafa}
    .hq2-tbl tr.hq2-sel td{background:#eff6ff}
    .hq2-cb{width:14px;height:14px;accent-color:#214081;cursor:pointer}
    .hq2-hosp{background:#EEF3FB;color:#214081;font-size:11px;font-weight:700;padding:3px 9px;border-radius:5px;display:inline-block;max-width:140px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    .hq2-sel-s{font-size:12px;border:1px solid #e5e7eb;border-radius:5px;padding:3px 6px;background:#fff;cursor:pointer;color:#1d2327;font-weight:600}
    .hq2-act{display:flex;gap:5px}
    .hq2-v{background:#EEF3FB;border:none;color:#214081;border-radius:5px;padding:5px 9px;font-size:12px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:3px}
    .hq2-v:hover{background:#dde8fa}
    .hq2-d{background:#fce8e8;border:none;color:#d63638;border-radius:5px;padding:5px 9px;font-size:12px;font-weight:600;cursor:pointer}
    .hq2-d:hover{background:#f8b8b8}
    /* Bulk bar */
    .hq2-bulk{display:none;align-items:center;gap:10px;padding:10px 14px;background:#eff6ff;border-bottom:1px solid #dbeafe;font-size:13px;color:#214081;font-weight:600}
    .hq2-bulk.on{display:flex}
    .hq2-bulk-del{background:#d63638;color:#fff;border:none;border-radius:5px;padding:6px 14px;font-size:12px;font-weight:700;cursor:pointer}
    /* Pagination */
    .hq2-pg{display:flex;align-items:center;gap:5px;padding:11px 14px;border-top:1px solid #e5e7eb;background:#f9fafb;flex-wrap:wrap}
    .hq2-pg-inf{font-size:12px;color:#6b7280;flex:1}
    .hq2-pgb{display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid #e5e7eb;background:#fff;color:#1d2327;font-size:13px;text-decoration:none;font-weight:600}
    .hq2-pgb:hover{border-color:#214081;color:#214081}
    .hq2-pgb.on{background:#214081;border-color:#214081;color:#fff}
    .hq2-pgb.off{opacity:.4;pointer-events:none}
    .hq2-empty td{text-align:center;padding:48px;color:#6b7280}
    /* Modal */
    .hq2-ov{display:none;position:fixed;inset:0;z-index:99999;background:rgba(0,0,0,.55);align-items:center;justify-content:center;padding:20px}
    .hq2-ov.on{display:flex}
    .hq2-modal{background:#fff;border-radius:14px;width:100%;max-width:660px;max-height:92vh;overflow-y:auto;box-shadow:0 24px 80px rgba(0,0,0,.3);animation:hq2In .22s ease}
    @keyframes hq2In{from{opacity:0;transform:scale(.95)}to{opacity:1;transform:scale(1)}}
    .hq2-mhd{background:linear-gradient(135deg,#162C60,#214081);padding:18px 22px;border-radius:14px 14px 0 0;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:1}
    .hq2-mhd h2{font-size:16px;font-weight:800;color:#fff}
    .hq2-mhd p{font-size:12px;color:rgba(255,255,255,.6);margin-top:2px}
    .hq2-mx{background:rgba(255,255,255,.15);border:none;color:#fff;width:30px;height:30px;border-radius:50%;cursor:pointer;font-size:18px;display:flex;align-items:center;justify-content:center;line-height:1}
    .hq2-mx:hover{background:rgba(255,255,255,.25)}
    .hq2-mbd{padding:22px}
    .hq2-mft{padding:14px 22px;border-top:1px solid #e5e7eb;display:flex;gap:10px;justify-content:flex-end;background:#f9fafb;border-radius:0 0 14px 14px}
    .hq2-dg{display:grid;grid-template-columns:1fr 1fr;gap:12px}
    .hq2-di{display:flex;flex-direction:column;gap:3px}
    .hq2-di.full{grid-column:1/-1}
    .hq2-dl{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#6b7280}
    .hq2-dv{font-size:13.5px;color:#1d2327;font-weight:600;word-break:break-word}
    .hq2-nta{width:100%;border:1.5px solid #e5e7eb;border-radius:8px;padding:10px;font-size:13px;resize:vertical;min-height:80px;font-family:inherit;outline:none;box-sizing:border-box}
    .hq2-nta:focus{border-color:#214081;box-shadow:0 0 0 2px rgba(33,64,129,.1)}
    .hq2-nsave{background:#214081;color:#fff;border:none;border-radius:7px;padding:7px 16px;font-size:13px;font-weight:700;cursor:pointer;margin-top:8px;display:inline-block}
    .hq2-delbtn{background:#d63638;color:#fff;border:none;border-radius:7px;padding:8px 16px;font-size:13px;font-weight:700;cursor:pointer}
    .hq2-hosp-strip{display:flex;align-items:center;gap:10px;background:#EEF3FB;border:1px solid rgba(33,64,129,.15);border-radius:9px;padding:11px 14px;margin-bottom:16px}
    .hq2-hosp-strip i{font-size:20px;color:#214081}
    .hq2-hosp-strip-name{font-size:14px;font-weight:800;color:#1d2327}
    @media(max-width:1100px){.hq2-stats{grid-template-columns:repeat(3,1fr)}}
    @media(max-width:700px){.hq2-stats{grid-template-columns:repeat(2,1fr)}.hq2-dg{grid-template-columns:1fr}.hq2-bar input{width:160px}}
    </style>

    <div class="wrap hq2-wrap">

    <!-- Header -->
    <div class="hq2-hdr">
        <div class="hq2-title">
            <span class="dashicons dashicons-email-alt"></span>
            Hospital Queries
            <span class="hq2-badge"><?php echo number_format($total);?> total</span>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <a href="<?php echo esc_url(admin_url('edit.php?post_type=hospital'));?>" class="button">
                <span class="dashicons dashicons-building" style="font-size:14px;width:14px;height:14px;margin-top:3px;margin-right:4px"></span>Manage Hospitals
            </a>
            <a href="<?php echo esc_url($exp_url);?>" class="button">
                <span class="dashicons dashicons-download" style="font-size:14px;width:14px;height:14px;margin-top:3px;margin-right:4px"></span>Export CSV
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="hq2-stats">
    <?php $sdefs=[
        ['label'=>'Total',       'n'=>$total,              'ico'=>'dashicons-email-alt','ib'=>'#EEF3FB','ic'=>'#214081'],
        ['label'=>'New',         'n'=>$stats['new'],       'ico'=>'dashicons-bell',    'ib'=>'#e8f0fb','ic'=>'#2271b1'],
        ['label'=>'In Progress', 'n'=>$stats['in-progress'],'ico'=>'dashicons-update', 'ib'=>'#fcf9e8','ic'=>'#996800'],
        ['label'=>'Confirmed',   'n'=>$stats['confirmed'], 'ico'=>'dashicons-yes-alt', 'ib'=>'#edfaef','ic'=>'#00693c'],
        ['label'=>'Completed',   'n'=>$stats['completed'], 'ico'=>'dashicons-saved',   'ib'=>'#EEF3FB','ic'=>'#214081'],
        ['label'=>'Cancelled',   'n'=>$stats['cancelled'], 'ico'=>'dashicons-dismiss', 'ib'=>'#fce8e8','ic'=>'#d63638'],
    ];
    foreach($sdefs as $sd):?>
    <div class="hq2-stat">
        <div class="hq2-stat-ico" style="background:<?php echo $sd['ib'];?>">
            <span class="dashicons <?php echo $sd['ico'];?>" style="color:<?php echo $sd['ic'];?>"></span>
        </div>
        <div><div class="hq2-stat-n"><?php echo number_format($sd['n']);?></div><div class="hq2-stat-l"><?php echo $sd['label'];?></div></div>
    </div>
    <?php endforeach;?>
    </div>

    <!-- Toolbar -->
    <form method="get"><input type="hidden" name="page" value="hospital-queries">
    <div class="hq2-bar">
        <input type="text" name="s" value="<?php echo esc_attr($s);?>" placeholder="Search name, email, hospital…">
        <select name="status" onchange="this.form.submit()">
            <option value="">All Statuses</option>
            <?php foreach($status_cfg as $sk=>$sv):?><option value="<?php echo $sk;?>" <?php selected($fstatus,$sk);?>><?php echo $sv['label'];?></option><?php endforeach;?>
        </select>
        <select name="hospital_id" onchange="this.form.submit()">
            <option value="">All Hospitals</option>
            <?php foreach($hosp_list as $hl):?><option value="<?php echo $hl->ID;?>" <?php selected($fhosp,$hl->ID);?>><?php echo esc_html($hl->post_title);?></option><?php endforeach;?>
        </select>
        <button type="submit" class="button">Search</button>
        <?php if($s||$fstatus||$fhosp):?><a href="<?php echo admin_url('admin.php?page=hospital-queries');?>" class="button">Clear</a><?php endif;?>
        <div class="hq2-sp"></div>
        <span style="font-size:12px;color:#6b7280"><?php echo count($rows);?> of <?php echo $total;?></span>
    </div></form>

    <!-- Bulk bar -->
    <div class="hq2-bulk" id="hq2BulkBar">
        <span id="hq2BulkCnt">0 selected</span>
        <button class="hq2-bulk-del" onclick="hq2BulkDel()">🗑 Delete Selected</button>
        <button class="button" onclick="hq2ClearSel()">Cancel</button>
    </div>

    <!-- Table -->
    <div class="hq2-tbl-wrap">
    <table class="hq2-tbl">
        <thead><tr>
            <th><input type="checkbox" class="hq2-cb" id="hq2SelAll" onclick="hq2ToggleAll(this)"></th>
            <th>#</th><th>Hospital</th><th>Patient</th><th>Contact</th>
            <th>Country</th><th>Treatment</th><th>Status</th><th>Submitted</th><th>Actions</th>
        </tr></thead>
        <tbody>
        <?php if(empty($rows)):?>
        <tr class="hq2-empty"><td colspan="10">
            <span class="dashicons dashicons-email-alt" style="font-size:34px;width:34px;height:34px;color:#d1d5db;display:block;margin:0 auto 10px"></span>
            No queries found yet.
        </td></tr>
        <?php else: foreach($rows as $r):
            $sc=isset($status_cfg[$r->status])?$status_cfg[$r->status]:$status_cfg['new'];
        ?>
        <tr id="hq2-row-<?php echo $r->id;?>">
            <td><input type="checkbox" class="hq2-cb hq2-rcb" value="<?php echo $r->id;?>" onchange="hq2RowSel(this)"></td>
            <td style="color:#6b7280;font-size:12px">#<?php echo $r->id;?></td>
            <td><span class="hq2-hosp" title="<?php echo esc_attr($r->hospital_name);?>"><?php echo esc_html($r->hospital_name?:'—');?></span></td>
            <td><strong><?php echo esc_html($r->patient_name);?></strong><div style="font-size:11px;color:#6b7280"><?php echo esc_html($r->email);?></div></td>
            <td><span style="font-weight:600;font-size:12px"><?php echo esc_html($r->country_code);?></span> <?php echo esc_html($r->phone);?></td>
            <td style="font-size:12px"><?php echo esc_html($r->country?:'—');?></td>
            <td style="font-size:12px;max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?php echo esc_html($r->treatment?:'—');?></td>
            <td>
                <select class="hq2-sel-s" onchange="hq2UpdStatus(<?php echo $r->id;?>,this.value,this)"
                    style="background:<?php echo $sc['bg'];?>;color:<?php echo $sc['color'];?>">
                    <?php foreach($status_cfg as $sk=>$sv):?><option value="<?php echo $sk;?>" <?php selected($r->status,$sk);?>><?php echo $sv['label'];?></option><?php endforeach;?>
                </select>
            </td>
            <td style="font-size:11px;color:#6b7280;white-space:nowrap"><?php echo date('M j, Y',strtotime($r->submitted_at));?><br><?php echo date('g:i A',strtotime($r->submitted_at));?></td>
            <td><div class="hq2-act">
                <button class="hq2-v" onclick="hq2View(<?php echo $r->id;?>)">
                    <span class="dashicons dashicons-visibility" style="font-size:13px;width:13px;height:13px;line-height:1"></span> View
                </button>
                <button class="hq2-d" onclick="hq2DelOne(<?php echo $r->id;?>)">
                    <span class="dashicons dashicons-trash" style="font-size:13px;width:13px;height:13px;line-height:1"></span>
                </button>
            </div></td>
        </tr>
        <?php endforeach;endif;?>
        </tbody>
    </table>

    <?php if($pages>1):?>
    <div class="hq2-pg">
        <div class="hq2-pg-inf">Page <?php echo $page;?> of <?php echo $pages;?> &nbsp;·&nbsp; <?php echo number_format($total);?> total</div>
        <?php $bu=add_query_arg(array_filter(['page'=>'hospital-queries','s'=>$s,'status'=>$fstatus,'hospital_id'=>$fhosp?:null]),admin_url('admin.php'));
        echo '<a class="hq2-pgb'.($page<=1?' off':'').'" href="'.add_query_arg('paged',$page-1,$bu).'">‹</a>';
        $st=max(1,$page-2);$en=min($pages,$page+2);
        if($st>1)echo '<a class="hq2-pgb" href="'.add_query_arg('paged',1,$bu).'">1</a>';
        if($st>2)echo '<span style="color:#6b7280;padding:0 4px">…</span>';
        for($p=$st;$p<=$en;$p++) echo '<a class="hq2-pgb'.($p==$page?' on':'').'" href="'.add_query_arg('paged',$p,$bu).'">'.$p.'</a>';
        if($en<$pages-1)echo '<span style="color:#6b7280;padding:0 4px">…</span>';
        if($en<$pages)echo '<a class="hq2-pgb" href="'.add_query_arg('paged',$pages,$bu).'">'.$pages.'</a>';
        echo '<a class="hq2-pgb'.($page>=$pages?' off':'').'" href="'.add_query_arg('paged',$page+1,$bu).'">›</a>';?>
    </div>
    <?php endif;?>
    </div><!-- .hq2-tbl-wrap -->
    </div><!-- .wrap -->

    <!-- MODAL -->
    <div class="hq2-ov" id="hq2Modal">
    <div class="hq2-modal">
        <div class="hq2-mhd">
            <div><h2 id="hq2MTitle">Query Details</h2><p id="hq2MSub">—</p></div>
            <button class="hq2-mx" onclick="hq2CloseModal()">&#215;</button>
        </div>
        <div class="hq2-mbd" id="hq2MBody"><p style="text-align:center;padding:30px;color:#6b7280">Loading…</p></div>
        <div class="hq2-mft">
            <button class="button button-secondary" onclick="hq2CloseModal()">Close</button>
            <button class="hq2-delbtn" id="hq2MDelBtn">🗑 Delete</button>
        </div>
    </div>
    </div>

    <script>
    var HQ2_NONCE=<?php echo wp_json_encode($nonce);?>;
    var HQ2_AJAX=<?php echo wp_json_encode(admin_url('admin-ajax.php'));?>;
    var HQ2_ROWS=<?php echo wp_json_encode($rows_json);?>;
    var HQ2_SC=<?php echo wp_json_encode($sc_js);?>;
    function _eh(s){return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');}
    function _di(l,v,raw,full){return '<div class="hq2-di'+(full?' full':'')+'"><div class="hq2-dl">'+l+'</div><div class="hq2-dv">'+(raw?v:_eh(v||'—'))+'</div></div>';}
    function hq2View(id){
        var r=HQ2_ROWS[id];if(!r)return;
        var sc=HQ2_SC[r.status]||HQ2_SC['new'];
        var sub=new Date(r.submitted_at).toLocaleString('en-US',{year:'numeric',month:'short',day:'numeric',hour:'2-digit',minute:'2-digit'});
        document.getElementById('hq2MTitle').textContent='Hospital Query #'+r.id;
        document.getElementById('hq2MSub').textContent='Submitted '+sub;
        document.getElementById('hq2MDelBtn').onclick=function(){hq2DelOne(id);};
        document.getElementById('hq2MBody').innerHTML=
            '<div class="hq2-hosp-strip"><i class="dashicons dashicons-building"></i>'
            +'<div><div class="hq2-hosp-strip-name">'+_eh(r.hospital_name||'—')+'</div></div></div>'
            +'<div class="hq2-dg">'
            +_di('Patient Name',_eh(r.patient_name))
            +_di('Email','<a href="mailto:'+_eh(r.email)+'">'+_eh(r.email)+'</a>',true)
            +_di('Phone',_eh(r.country_code)+' '+_eh(r.phone))
            +_di('Country',_eh(r.country)||'—')
            +_di('Treatment',_eh(r.treatment)||'—')
            +_di('Status','<span style="background:'+sc.bg+';color:'+sc.color+';padding:3px 10px;border-radius:20px;font-size:12px;font-weight:700">'+_eh(sc.label)+'</span>',true)
            +_di('Submitted',_eh(sub))
            +(r.message?_di('Message','<div style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;padding:12px;font-size:13px;white-space:pre-wrap;line-height:1.6;color:#374151">'+_eh(r.message)+'</div>',true,true):'')
            +'</div>'
            +'<hr style="border:none;border-top:1px solid #e5e7eb;margin:16px 0">'
            +'<div class="hq2-dl" style="margin-bottom:6px">Admin Notes</div>'
            +'<textarea class="hq2-nta" id="hq2NTA" placeholder="Internal notes…">'+_eh(r.notes||'')+'</textarea>'
            +'<button class="hq2-nsave" onclick="hq2SaveNotes('+r.id+')">Save Notes</button>';
        document.getElementById('hq2Modal').classList.add('on');
        document.body.style.overflow='hidden';
    }
    function hq2CloseModal(){document.getElementById('hq2Modal').classList.remove('on');document.body.style.overflow='';}
    document.getElementById('hq2Modal').addEventListener('click',function(e){if(e.target===this)hq2CloseModal();});
    document.addEventListener('keydown',function(e){if(e.key==='Escape')hq2CloseModal();});
    function hq2SaveNotes(id){
        var n=document.getElementById('hq2NTA').value;
        var fd=new FormData();fd.append('action','hosp_query_save_notes');fd.append('nonce',HQ2_NONCE);fd.append('id',id);fd.append('notes',n);
        fetch(HQ2_AJAX,{method:'POST',body:fd,credentials:'same-origin'}).then(r=>r.json()).then(res=>{
            if(res.success){var b=document.querySelector('.hq2-nsave');b.textContent='✓ Saved!';b.style.background='#00693c';setTimeout(()=>{b.textContent='Save Notes';b.style.background='';},2000);}
        });
    }
    function hq2UpdStatus(id,status,sel){
        var fd=new FormData();fd.append('action','hosp_query_update_status');fd.append('nonce',HQ2_NONCE);fd.append('id',id);fd.append('status',status);
        fetch(HQ2_AJAX,{method:'POST',body:fd,credentials:'same-origin'}).then(r=>r.json()).then(res=>{
            if(res.success&&HQ2_SC[status]){sel.style.background=HQ2_SC[status].bg;sel.style.color=HQ2_SC[status].color;}
        });
    }
    function hq2DelOne(id){if(!confirm('Delete this query? Cannot be undone.'))return;hq2DoDel([id],()=>{var r=document.getElementById('hq2-row-'+id);if(r)r.remove();hq2CloseModal();});}
    function hq2BulkDel(){
        var ids=Array.from(document.querySelectorAll('.hq2-rcb:checked')).map(c=>c.value);
        if(!ids.length)return;
        if(!confirm('Delete '+ids.length+' quer'+(ids.length===1?'y':'ies')+'?'))return;
        hq2DoDel(ids,()=>{ids.forEach(id=>{var r=document.getElementById('hq2-row-'+id);if(r)r.remove();});hq2ClearSel();});
    }
    function hq2DoDel(ids,cb){
        var fd=new FormData();fd.append('action','hosp_query_delete');fd.append('nonce',HQ2_NONCE);
        ids.forEach(id=>fd.append('ids[]',id));
        fetch(HQ2_AJAX,{method:'POST',body:fd,credentials:'same-origin'}).then(r=>r.json()).then(()=>{if(cb)cb();});
    }
    function hq2ToggleAll(cb){document.querySelectorAll('.hq2-rcb').forEach(c=>{c.checked=cb.checked;hq2RowSel(c,true);});hq2UpdBulk();}
    function hq2RowSel(cb,silent){var r=cb.closest('tr');if(cb.checked)r.classList.add('hq2-sel');else{r.classList.remove('hq2-sel');document.getElementById('hq2SelAll').checked=false;}if(!silent)hq2UpdBulk();}
    function hq2UpdBulk(){var sel=document.querySelectorAll('.hq2-rcb:checked');document.getElementById('hq2BulkBar').classList.toggle('on',sel.length>0);document.getElementById('hq2BulkCnt').textContent=sel.length+' selected';}
    function hq2ClearSel(){document.querySelectorAll('.hq2-rcb,#hq2SelAll').forEach(c=>c.checked=false);document.querySelectorAll('tr.hq2-sel').forEach(r=>r.classList.remove('hq2-sel'));hq2UpdBulk();}
    </script>
    <?php
}

/* ============================================================
   END — HOSPITAL COMPLETE
   ============================================================ */







/*
|--------------------------------------------------------------------------
| Hospital Section Customizer
|--------------------------------------------------------------------------
*/

add_action('customize_register', 'sinomedics_hospital_section_customizer');

function sinomedics_hospital_section_customizer($wp_customize){

    $wp_customize->add_section('hospital_section_settings', array(
        'title'    => __('Hospital Section', 'sinomedics'),
        'priority' => 35,
    ));

    // Section Label
    $wp_customize->add_setting('hospital_section_label', array(
        'default'           => 'Partner Hospitals',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('hospital_section_label', array(
        'label'   => 'Section Label',
        'section' => 'hospital_section_settings',
        'type'    => 'text',
    ));

    // Section Title
    $wp_customize->add_setting('hospital_section_title', array(
        'default'           => "China's Most Trusted<br>Medical Institutions",
        'sanitize_callback' => 'wp_kses_post',
    ));

    $wp_customize->add_control('hospital_section_title', array(
        'label'   => 'Section Title',
        'section' => 'hospital_section_settings',
        'type'    => 'textarea',
    ));

    // Button Text
    $wp_customize->add_setting('hospital_section_btn_text', array(
        'default'           => 'Hospitals',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('hospital_section_btn_text', array(
        'label'   => 'Button Text',
        'section' => 'hospital_section_settings',
        'type'    => 'text',
    ));

    // Button URL
    $wp_customize->add_setting('hospital_section_btn_url', array(
        'default'           => '/hospitals',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control('hospital_section_btn_url', array(
        'label'   => 'Button URL',
        'section' => 'hospital_section_settings',
        'type'    => 'url',
    ));
}












































?>