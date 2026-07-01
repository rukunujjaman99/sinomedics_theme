<?php
/**
 * ============================================================
 *  SERVICE — Custom Post Type + Query System (UPDATED)
 *  Paste this ENTIRE file into functions.php
 *
 *  NEW SECTIONS ADDED:
 *  - Overview Image meta field
 *  - Why Choose Us Image meta field
 *  - Why Choose Us Short Description meta field
 *  - Coverage Section (repeater: title + image)
 *  - Work Process (repeater: image + title + description)
 *
 *  Sections:
 *  1.  Register CPT "service"
 *  2.  Register meta boxes (Info, Overview, Why-Us, Features, FAQ, Coverage, Work Process)
 *  3.  Meta box renderers + admin styles/scripts
 *  4.  Save all meta
 *  5.  DB table: wp_service_queries
 *  6.  AJAX: form submit (modal query form)
 *  7.  AJAX: admin actions (status/notes/delete)
 *  8.  CSV export
 *  9.  Admin menu — separate "Service Queries" top-level menu
 *  10. Dashboard page (stats, table, modal, bulk delete)
 * ============================================================
 */

if ( ! defined('ABSPATH') ) exit;


/* ============================================================
   1. REGISTER CPT
   ============================================================ */

add_action('init', 'svc_register_cpt');
function svc_register_cpt() {
    if ( post_type_exists('service') ) return;
    register_post_type('service', [
        'labels' => [
            'name'          => 'Services',
            'singular_name' => 'Service',
            'add_new'       => 'Add Service',
            'add_new_item'  => 'Add New Service',
            'edit_item'     => 'Edit Service',
            'new_item'      => 'New Service',
            'view_item'     => 'View Service',
            'search_items'  => 'Search Services',
            'not_found'     => 'No services found',
            'menu_name'     => 'Services',
        ],
        'public'        => true,
        'menu_icon'     => 'dashicons-heart',
        'menu_position' => 5,
        'supports'      => ['title','editor','thumbnail','excerpt'],
        'has_archive'   => true,
        'rewrite'       => ['slug' => 'services'],
        'show_in_rest'  => true,
    ]);
}
add_action('after_switch_theme', function(){ svc_register_cpt(); flush_rewrite_rules(); });

/* Service Category taxonomy */
add_action('init', 'svc_register_taxonomy');
function svc_register_taxonomy() {
    if ( taxonomy_exists('service_category') ) return;
    register_taxonomy('service_category', 'service', [
        'labels' => [
            'name'          => 'Service Categories',
            'singular_name' => 'Category',
            'menu_name'     => 'Categories',
        ],
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => ['slug' => 'service-category'],
    ]);
}


/* ============================================================
   2. REGISTER META BOXES (UPDATED)
   ============================================================ */

add_action('add_meta_boxes', 'svc_register_metaboxes');
function svc_register_metaboxes() {
    $boxes = [
        ['svc_info',          '🩺 Service Information',        'svc_render_info',          'high'],
        ['svc_overview',      '📊 Overview Section',           'svc_render_overview',      'high'],
        ['svc_whychooseus',   '⭐ Why Choose Us',              'svc_render_whychooseus',   'high'],
        ['svc_features',      '✅ Features Checklist',         'svc_render_features',      'default'],
        ['svc_benefits',      '💡 Benefits',                   'svc_render_benefits',      'default'],
        ['svc_faq',           '❓ FAQ',                        'svc_render_faq',           'default'],
        ['svc_coverage',      '🌍 Coverage Areas',             'svc_render_coverage',      'default'],
        ['svc_workprocess',   '⚙️ Work Process',               'svc_render_workprocess',   'default'],
    ];
    foreach ($boxes as $b) add_meta_box($b[0], $b[1], $b[2], 'service', 'normal', $b[3]);
}


/* ============================================================
   3a. SHARED ADMIN STYLES & MEDIA UPLOADER
   ============================================================ */

function svc_admin_styles() { ?>
<style>
.svc-meta{padding:4px 0}
.svc-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px}
.svc-field{display:flex;flex-direction:column;gap:5px}
.svc-field.full{grid-column:1/-1}
.svc-field label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#1d2327}
.svc-field input,.svc-field textarea,.svc-field select{
    border:1px solid #c3c4c7;border-radius:6px;padding:9px 12px;font-size:13px;color:#1d2327;
    width:100%;box-sizing:border-box;transition:border-color .15s,box-shadow .15s;font-family:inherit;
}
.svc-field input:focus,.svc-field textarea:focus,.svc-field select:focus{border-color:#214081;outline:none;box-shadow:0 0 0 2px rgba(33,64,129,.12)}
.svc-field textarea{resize:vertical;min-height:70px}
.svc-img-preview{max-width:20% !important;height:auto;border-radius:8px;margin-top:8px;border:1px solid #e5e7eb}
.svc-img-upload-btn{background:#214081;color:#fff;border:none;padding:8px 14px;border-radius:6px;font-size:12px;font-weight:700;cursor:pointer;margin-top:6px}
.svc-img-upload-btn:hover{background:#162C60}
.svc-img-remove-btn{background:#d63638;color:#fff;border:none;padding:6px 12px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;margin-top:6px}
.svc-img-remove-btn:hover{background:#a71617}
.svc-img-wrapper{margin-top:8px;padding:12px;background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px}
.svc-rep-list{display:flex;flex-direction:column;gap:10px;margin-bottom:12px}
.svc-rep-row{background:#f9fafb;border:1px solid #e5e7eb;border-left:4px solid #214081;border-radius:8px;padding:14px;position:relative}
.svc-rep-num{display:inline-block;background:#214081;color:#fff;font-size:10px;font-weight:800;padding:2px 8px;border-radius:4px;margin-bottom:10px}
.svc-rem-btn{position:absolute;top:10px;right:10px;background:#fce8e8;color:#d63638;border:none;border-radius:5px;padding:4px 10px;font-size:12px;font-weight:700;cursor:pointer}
.svc-rem-btn:hover{background:#d63638;color:#fff}
.svc-add-btn{display:flex;align-items:center;gap:6px;background:#214081;color:#fff;border:none;padding:8px 18px;border-radius:6px;font-size:13px;font-weight:700;cursor:pointer;margin-top:4px}
.svc-add-btn:hover{background:#162C60}
</style>
<?php }

function svc_enqueue_media() {
    wp_enqueue_media();
}


/* ============================================================
   3b. META BOX: SERVICE INFO (BASIC)
   ============================================================ */

function svc_render_info($post) {
    wp_nonce_field('svc_save_meta','svc_nonce');
    svc_admin_styles();
    svc_enqueue_media();
    $f = function($k) use ($post){ return get_post_meta($post->ID,$k,true); };
    ?>
    <div class="svc-meta">
        <div class="svc-grid">
            <div class="svc-field"><label>Badge Label</label>
                <input type="text" name="svc_badge" value="<?php echo esc_attr($f('svc_badge')); ?>" placeholder="e.g. 24/7 Emergency"></div>
            <div class="svc-field"><label>Time / Tag</label>
                <input type="text" name="svc_time_tag" value="<?php echo esc_attr($f('svc_time_tag')); ?>" placeholder="e.g. Rapid Air Evacuation"></div>
            <div class="svc-field full"><label>Short Description (Card Excerpt)</label>
                <textarea name="svc_short_desc" placeholder="Brief 1-2 sentence summary for listing cards…"><?php echo esc_textarea($f('svc_short_desc')); ?></textarea></div>
            <div class="svc-field full"><label>Hero Intro Heading</label>
                <input type="text" name="svc_intro_heading" value="<?php echo esc_attr($f('svc_intro_heading')); ?>" placeholder="e.g. Specialised Medical Transportation for Patients Requiring Extra Care"></div>
            <div class="svc-field full"><label>Hero Intro Paragraph 1</label>
                <textarea name="svc_intro_p1" placeholder="First paragraph under the heading…"><?php echo esc_textarea($f('svc_intro_p1')); ?></textarea></div>
            <div class="svc-field full"><label>Hero Intro Paragraph 2</label>
                <textarea name="svc_intro_p2" placeholder="Second paragraph…"><?php echo esc_textarea($f('svc_intro_p2')); ?></textarea></div>
        </div>
    </div>
    <?php
}


/* ============================================================
   3c. META BOX: OVERVIEW SECTION (NEW)
   ============================================================ */

function svc_render_overview($post) {
    svc_admin_styles();
    svc_enqueue_media();
    $f = function($k) use ($post){ return get_post_meta($post->ID,$k,true); };
    $heading = $f('svc_overview_heading');
    $desc = $f('svc_overview_desc');
    $img_id = $f('svc_overview_image');
    $img_url = $img_id ? wp_get_attachment_image_url($img_id, 'large') : '';
    ?>
    <div class="svc-meta">
        <div class="svc-grid">
            <div class="svc-field full"><label>Overview Heading</label>
                <input type="text" name="svc_overview_heading" value="<?php echo esc_attr($heading); ?>" placeholder="e.g. Seconds Matter: Bypassing Traffic to Save Lives"></div>
            <div class="svc-field full"><label>Overview Description</label>
                <textarea name="svc_overview_desc" placeholder="Blue band description text…"><?php echo esc_textarea($desc); ?></textarea></div>
            <div class="svc-field full"><label>Overview Image</label>
                <input type="hidden" name="svc_overview_image" id="svc_overview_image" value="<?php echo esc_attr($img_id); ?>">
                <button type="button" class="svc-img-upload-btn" data-field="svc_overview_image">📸 Upload / Choose Image</button>
                <?php if ($img_url): ?>
                    <div class="svc-img-wrapper">
                        <img src="<?php echo esc_url($img_url); ?>" alt="Overview image" class="svc-img-preview" id="svc_overview_image_preview">
                        <button type="button" class="svc-img-remove-btn" data-field="svc_overview_image">✕ Remove Image</button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php
}


/* ============================================================
   3d. META BOX: WHY CHOOSE US SECTION (NEW)
   ============================================================ */

function svc_render_whychooseus($post) {
    svc_admin_styles();
    svc_enqueue_media();
    $f = function($k) use ($post){ return get_post_meta($post->ID,$k,true); };
    $short_desc = $f('svc_whychooseus_short_desc');
    $img_id = $f('svc_whychooseus_image');
    $img_url = $img_id ? wp_get_attachment_image_url($img_id, 'large') : '';
    ?>
    <div class="svc-meta">
        <div class="svc-grid">
            <div class="svc-field full"><label>Why Choose Us - Short Description</label>
                <textarea name="svc_whychooseus_short_desc" placeholder="Brief description for the Why Choose Us section…"><?php echo esc_textarea($short_desc); ?></textarea></div>
            <div class="svc-field full"><label>Why Choose Us - Image</label>
                <input type="hidden" name="svc_whychooseus_image" id="svc_whychooseus_image" value="<?php echo esc_attr($img_id); ?>">
                <button type="button" class="svc-img-upload-btn" data-field="svc_whychooseus_image">📸 Upload / Choose Image</button>
                <?php if ($img_url): ?>
                    <div class="svc-img-wrapper">
                        <img src="<?php echo esc_url($img_url); ?>" alt="Why Choose Us image" class="svc-img-preview" id="svc_whychooseus_image_preview">
                        <button type="button" class="svc-img-remove-btn" data-field="svc_whychooseus_image">✕ Remove Image</button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php
}


/* ============================================================
   3e. META BOX: FEATURES CHECKLIST
   ============================================================ */

function svc_render_features($post) {
    svc_admin_styles();
    $features = get_post_meta($post->ID,'svc_features',true);
    if (!is_array($features)) $features = [];
    ?>
    <div class="svc-meta">
        <p style="font-size:13px;color:#6b7280;margin-bottom:12px">Checklist items shown in the "Why Choose Us" section.</p>
        <div class="svc-rep-list" id="svc_feat_list">
        <?php foreach ($features as $i=>$item): ?>
            <div class="svc-rep-row">
                <span class="svc-rep-num">Item <?php echo $i+1; ?></span>
                <button type="button" class="svc-rem-btn svc-feat-rem">✕ Remove</button>
                <div class="svc-field"><input type="text" name="svc_feature[]" value="<?php echo esc_attr($item); ?>" placeholder="e.g. Expert Medical Transport"></div>
            </div>
        <?php endforeach; ?>
        </div>
        <button type="button" class="svc-add-btn" id="svc_feat_add">+ Add Feature</button>
    </div>
    <?php
}


/* ============================================================
   3f. META BOX: BENEFITS (3-column grid)
   ============================================================ */

function svc_render_benefits($post) {
    svc_admin_styles();
    $benefits = get_post_meta($post->ID,'svc_benefits',true);
    if (!is_array($benefits)) $benefits = [];
    ?>
    <div class="svc-meta">
        <p style="font-size:13px;color:#6b7280;margin-bottom:12px">Benefit cards with icon + text, shown in a 3-column grid.</p>
        <div class="svc-rep-list" id="svc_ben_list">
        <?php foreach ($benefits as $i=>$b): ?>
            <div class="svc-rep-row" style="border-left-color:#7c3aed">
                <span class="svc-rep-num" style="background:#7c3aed">Benefit <?php echo $i+1; ?></span>
                <button type="button" class="svc-rem-btn svc-ben-rem">✕ Remove</button>
                <div class="svc-grid">
                    <div class="svc-field"><label>Icon (Font Awesome class)</label>
                        <input type="text" name="svc_ben_icon[]" value="<?php echo esc_attr($b['icon']??''); ?>" placeholder="e.g. fa-heart-pulse"></div>
                    <div class="svc-field"><label>Text</label>
                        <input type="text" name="svc_ben_text[]" value="<?php echo esc_attr($b['text']??''); ?>" placeholder="e.g. Continuous medical monitoring"></div>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
        <button type="button" class="svc-add-btn" id="svc_ben_add" style="background:#7c3aed">+ Add Benefit</button>
    </div>
    <?php
}


/* ============================================================
   3g. META BOX: FAQ
   ============================================================ */

function svc_render_faq($post) {
    svc_admin_styles();
    $faqs = get_post_meta($post->ID,'svc_faqs',true);
    if (!is_array($faqs)) $faqs = [];
    ?>
    <div class="svc-meta">
        <div class="svc-rep-list" id="svc_faq_list">
        <?php foreach ($faqs as $i=>$faq): ?>
            <div class="svc-rep-row" style="border-left-color:#996800">
                <span class="svc-rep-num" style="background:#996800">FAQ <?php echo $i+1; ?></span>
                <button type="button" class="svc-rem-btn svc-faq-rem">✕ Remove</button>
                <div class="svc-field" style="margin-bottom:10px"><label>Question</label>
                    <input type="text" name="svc_faq_q[]" value="<?php echo esc_attr($faq['q']??''); ?>" placeholder="e.g. What is included in this service?"></div>
                <div class="svc-field"><label>Answer</label>
                    <textarea name="svc_faq_a[]" placeholder="Write the answer…"><?php echo esc_textarea($faq['a']??''); ?></textarea></div>
            </div>
        <?php endforeach; ?>
        </div>
        <button type="button" class="svc-add-btn" id="svc_faq_add" style="background:#996800">+ Add FAQ</button>
    </div>
    <?php
}


/* ============================================================
   3h. META BOX: COVERAGE AREAS (NEW - REPEATER)
   ============================================================ */

function svc_render_coverage($post) {
    svc_admin_styles();
    svc_enqueue_media();
    $f = function($k) use ($post){ return get_post_meta($post->ID,$k,true); };
    $heading = $f('svc_coverage_heading');
    $short_desc = $f('svc_coverage_short_desc');
    $coverage_items = get_post_meta($post->ID,'svc_coverage_items',true);
    if (!is_array($coverage_items)) $coverage_items = [];
    ?>
    <div class="svc-meta">
        <div class="svc-grid">
            <div class="svc-field full"><label>Coverage Section Heading</label>
                <input type="text" name="svc_coverage_heading" value="<?php echo esc_attr($heading); ?>" placeholder="e.g. Our Coverage Areas"></div>
            <div class="svc-field full"><label>Coverage Short Description</label>
                <textarea name="svc_coverage_short_desc" placeholder="Brief description about coverage areas…"><?php echo esc_textarea($short_desc); ?></textarea></div>
        </div>

        <p style="font-size:13px;color:#6b7280;margin-bottom:12px;margin-top:16px">Coverage area items (title + image):</p>
        <div class="svc-rep-list" id="svc_cov_list">
        <?php foreach ($coverage_items as $i=>$item): ?>
            <div class="svc-rep-row" style="border-left-color:#059669">
                <span class="svc-rep-num" style="background:#059669">Area <?php echo $i+1; ?></span>
                <button type="button" class="svc-rem-btn svc-cov-rem">✕ Remove</button>
                <div class="svc-field" style="margin-bottom:10px"><label>Coverage Area Title</label>
                    <input type="text" name="svc_cov_title[]" value="<?php echo esc_attr($item['title']??''); ?>" placeholder="e.g. Southeast Asia"></div>
                <div class="svc-field" style="margin-bottom:10px">
                    <label>Coverage Area Image</label>
                    <input type="hidden" name="svc_cov_image[]" class="svc-cov-img-id" value="<?php echo esc_attr($item['image_id']??''); ?>">
                    <button type="button" class="svc-img-upload-btn svc-cov-img-btn" data-index="<?php echo $i; ?>">📸 Upload Image</button>
                    <?php $img_url = ($item['image_id']??'') ? wp_get_attachment_image_url($item['image_id'], 'medium') : ''; ?>
                    <?php if ($img_url): ?>
                        <div class="svc-img-wrapper">
                            <img src="<?php echo esc_url($img_url); ?>" alt="Coverage area" class="svc-img-preview svc-cov-preview" data-index="<?php echo $i; ?>">
                            <button type="button" class="svc-img-remove-btn svc-cov-img-remove" data-index="<?php echo $i; ?>">✕ Remove</button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
        <button type="button" class="svc-add-btn" id="svc_cov_add" style="background:#059669">+ Add Coverage Area</button>
    </div>
    <?php
}


/* ============================================================
   3i. META BOX: WORK PROCESS (NEW - REPEATER)
   ============================================================ */

function svc_render_workprocess($post) {
    svc_admin_styles();
    svc_enqueue_media();
    $processes = get_post_meta($post->ID,'svc_workprocess',true);
    if (!is_array($processes)) $processes = [];
    ?>
    <div class="svc-meta">
        <p style="font-size:13px;color:#6b7280;margin-bottom:12px">Work process steps (image + title + description):</p>
        <div class="svc-rep-list" id="svc_work_list">
        <?php foreach ($processes as $i=>$proc): ?>
            <div class="svc-rep-row" style="border-left-color:#dc2626">
                <span class="svc-rep-num" style="background:#dc2626">Step <?php echo $i+1; ?></span>
                <button type="button" class="svc-rem-btn svc-work-rem">✕ Remove</button>
                
                <div class="svc-field" style="margin-bottom:10px">
                    <label>Step Image</label>
                    <input type="hidden" name="svc_work_image[]" class="svc-work-img-id" value="<?php echo esc_attr($proc['image_id']??''); ?>">
                    <button type="button" class="svc-img-upload-btn svc-work-img-btn" data-index="<?php echo $i; ?>">📸 Upload Image</button>
                    <?php $img_url = ($proc['image_id']??'') ? wp_get_attachment_image_url($proc['image_id'], 'medium') : ''; ?>
                    <?php if ($img_url): ?>
                        <div class="svc-img-wrapper">
                            <img src="<?php echo esc_url($img_url); ?>" alt="Work process step" class="svc-img-preview svc-work-preview" data-index="<?php echo $i; ?>">
                            <button type="button" class="svc-img-remove-btn svc-work-img-remove" data-index="<?php echo $i; ?>">✕ Remove</button>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="svc-field" style="margin-bottom:10px"><label>Step Title</label>
                    <input type="text" name="svc_work_title[]" value="<?php echo esc_attr($proc['title']??''); ?>" placeholder="e.g. Booking & Verification"></div>
                
                <div class="svc-field"><label>Step Description</label>
                    <textarea name="svc_work_desc[]" placeholder="Brief description of this step…"><?php echo esc_textarea($proc['desc']??''); ?></textarea></div>
            </div>
        <?php endforeach; ?>
        </div>
        <button type="button" class="svc-add-btn" id="svc_work_add" style="background:#dc2626">+ Add Work Process Step</button>
    </div>
    <?php
}


/* ============================================================
   4. ENQUEUE ADMIN JS (repeaters + media uploader)
   ============================================================ */

add_action('admin_enqueue_scripts','svc_admin_scripts');
function svc_admin_scripts($hook) {
    global $post_type;
    if (!in_array($hook,['post.php','post-new.php']) || $post_type!=='service') return;
    
    wp_add_inline_script('jquery', <<<'JS'
jQuery(function($){
    // ── Media Uploader (General)
    $(document).on('click', '.svc-img-upload-btn', function(e) {
        e.preventDefault();
        var $btn = $(this);
        var fieldName = $btn.data('field');
        var frame = wp.media({
            title: 'Select Image',
            button: { text: 'Use this image' },
            multiple: false
        });
        frame.on('select', function() {
            var attachment = frame.state().get('selection').first().toJSON();
            $('#' + fieldName).val(attachment.id);
            $('#' + fieldName + '_preview').attr('src', attachment.sizes.large ? attachment.sizes.large.url : attachment.url);
            
            if ($('#' + fieldName + '_preview').length) {
                if (!$('#' + fieldName).closest('.svc-field').next().hasClass('svc-img-wrapper')) {
                    $('<div class="svc-img-wrapper"><img class="svc-img-preview" id="' + fieldName + '_preview" src="' + (attachment.sizes.large ? attachment.sizes.large.url : attachment.url) + '" alt="preview"><button type="button" class="svc-img-remove-btn" data-field="' + fieldName + '">✕ Remove Image</button></div>').insertAfter($btn);
                }
            } else {
                $('<div class="svc-img-wrapper"><img class="svc-img-preview" id="' + fieldName + '_preview" src="' + (attachment.sizes.large ? attachment.sizes.large.url : attachment.url) + '" alt="preview"><button type="button" class="svc-img-remove-btn" data-field="' + fieldName + '">✕ Remove Image</button></div>').insertAfter($btn);
            }
        });
        frame.open();
    });

    $(document).on('click', '.svc-img-remove-btn', function(e) {
        e.preventDefault();
        var fieldName = $(this).data('field');
        $('#' + fieldName).val('');
        $(this).closest('.svc-img-wrapper').remove();
    });

    // ── Coverage Image Uploader
    $(document).on('click', '.svc-cov-img-btn', function(e) {
        e.preventDefault();
        var $btn = $(this);
        var index = $btn.data('index');
        var frame = wp.media({
            title: 'Select Coverage Area Image',
            button: { text: 'Use this image' },
            multiple: false
        });
        frame.on('select', function() {
            var attachment = frame.state().get('selection').first().toJSON();
            $btn.closest('.svc-rep-row').find('.svc-cov-img-id').val(attachment.id);
            var imgUrl = attachment.sizes.medium ? attachment.sizes.medium.url : attachment.url;
            
            var $existing = $btn.closest('.svc-rep-row').find('.svc-img-wrapper');
            if ($existing.length) {
                $existing.find('img').attr('src', imgUrl);
            } else {
                $('<div class="svc-img-wrapper"><img class="svc-img-preview svc-cov-preview" data-index="' + index + '" src="' + imgUrl + '" alt="coverage"><button type="button" class="svc-img-remove-btn svc-cov-img-remove" data-index="' + index + '">✕ Remove</button></div>').insertAfter($btn);
            }
        });
        frame.open();
    });

    $(document).on('click', '.svc-cov-img-remove', function(e) {
        e.preventDefault();
        var index = $(this).data('index');
        $(this).closest('.svc-rep-row').find('.svc-cov-img-id').val('');
        $(this).closest('.svc-img-wrapper').remove();
    });

    // ── Work Process Image Uploader
    $(document).on('click', '.svc-work-img-btn', function(e) {
        e.preventDefault();
        var $btn = $(this);
        var index = $btn.data('index');
        var frame = wp.media({
            title: 'Select Work Process Image',
            button: { text: 'Use this image' },
            multiple: false
        });
        frame.on('select', function() {
            var attachment = frame.state().get('selection').first().toJSON();
            $btn.closest('.svc-rep-row').find('.svc-work-img-id').val(attachment.id);
            var imgUrl = attachment.sizes.medium ? attachment.sizes.medium.url : attachment.url;
            
            var $existing = $btn.closest('.svc-rep-row').find('.svc-img-wrapper');
            if ($existing.length) {
                $existing.find('img').attr('src', imgUrl);
            } else {
                $('<div class="svc-img-wrapper"><img class="svc-img-preview svc-work-preview" data-index="' + index + '" src="' + imgUrl + '" alt="work process"><button type="button" class="svc-img-remove-btn svc-work-img-remove" data-index="' + index + '">✕ Remove</button></div>').insertAfter($btn);
            }
        });
        frame.open();
    });

    $(document).on('click', '.svc-work-img-remove', function(e) {
        e.preventDefault();
        var index = $(this).data('index');
        $(this).closest('.svc-rep-row').find('.svc-work-img-id').val('');
        $(this).closest('.svc-img-wrapper').remove();
    });

    // ── Remove Buttons (Features, Benefits, FAQ, etc)
    $(document).on('click','.svc-rem-btn',function(e){
        e.stopPropagation();
        if(!confirm('Remove this item?')) return;
        var $list=$(this).closest('.svc-rep-row').parent();
        $(this).closest('.svc-rep-row').slideUp(150,function(){$(this).remove();renum($list);});
    });

    function renum($list){
        $list.children('.svc-rep-row').each(function(i){
            $(this).find('.svc-rep-num').first().text(function(){
                return $(this).text().replace(/\d+$/,i+1);
            });
        });
    }

    // ── Add Feature
    $('#svc_feat_add').click(function(){
        var n=$('#svc_feat_list .svc-rep-row').length+1;
        $('#svc_feat_list').append(
            '<div class="svc-rep-row"><span class="svc-rep-num">Item '+n+'</span>'
            +'<button type="button" class="svc-rem-btn svc-feat-rem">✕ Remove</button>'
            +'<div class="svc-field"><input type="text" name="svc_feature[]" placeholder="e.g. Expert Medical Transport"></div></div>'
        );
    });

    // ── Add Benefit
    $('#svc_ben_add').click(function(){
        var n=$('#svc_ben_list .svc-rep-row').length+1;
        $('#svc_ben_list').append(
            '<div class="svc-rep-row" style="border-left-color:#7c3aed"><span class="svc-rep-num" style="background:#7c3aed">Benefit '+n+'</span>'
            +'<button type="button" class="svc-rem-btn svc-ben-rem">✕ Remove</button>'
            +'<div class="svc-grid">'
            +'<div class="svc-field"><label>Icon (Font Awesome class)</label><input type="text" name="svc_ben_icon[]" placeholder="e.g. fa-heart-pulse"></div>'
            +'<div class="svc-field"><label>Text</label><input type="text" name="svc_ben_text[]" placeholder="e.g. Continuous monitoring"></div>'
            +'</div></div>'
        );
    });

    // ── Add FAQ
    $('#svc_faq_add').click(function(){
        var n=$('#svc_faq_list .svc-rep-row').length+1;
        $('#svc_faq_list').append(
            '<div class="svc-rep-row" style="border-left-color:#996800"><span class="svc-rep-num" style="background:#996800">FAQ '+n+'</span>'
            +'<button type="button" class="svc-rem-btn svc-faq-rem">✕ Remove</button>'
            +'<div class="svc-field" style="margin-bottom:10px"><label>Question</label><input type="text" name="svc_faq_q[]" placeholder="e.g. What is included?"></div>'
            +'<div class="svc-field"><label>Answer</label><textarea name="svc_faq_a[]" placeholder="Write the answer…"></textarea></div></div>'
        );
    });

    // ── Add Coverage Area
    $('#svc_cov_add').click(function(){
        var n=$('#svc_cov_list .svc-rep-row').length+1;
        $('#svc_cov_list').append(
            '<div class="svc-rep-row" style="border-left-color:#059669"><span class="svc-rep-num" style="background:#059669">Area '+n+'</span>'
            +'<button type="button" class="svc-rem-btn svc-cov-rem">✕ Remove</button>'
            +'<div class="svc-field" style="margin-bottom:10px"><label>Coverage Area Title</label><input type="text" name="svc_cov_title[]" placeholder="e.g. Southeast Asia"></div>'
            +'<div class="svc-field" style="margin-bottom:10px"><label>Coverage Area Image</label>'
            +'<input type="hidden" name="svc_cov_image[]" class="svc-cov-img-id" value="">'
            +'<button type="button" class="svc-img-upload-btn svc-cov-img-btn" data-index="'+(n-1)+'">📸 Upload Image</button></div></div>'
        );
    });

    // ── Add Work Process
    $('#svc_work_add').click(function(){
        var n=$('#svc_work_list .svc-rep-row').length+1;
        $('#svc_work_list').append(
            '<div class="svc-rep-row" style="border-left-color:#dc2626"><span class="svc-rep-num" style="background:#dc2626">Step '+n+'</span>'
            +'<button type="button" class="svc-rem-btn svc-work-rem">✕ Remove</button>'
            +'<div class="svc-field" style="margin-bottom:10px"><label>Step Image</label>'
            +'<input type="hidden" name="svc_work_image[]" class="svc-work-img-id" value="">'
            +'<button type="button" class="svc-img-upload-btn svc-work-img-btn" data-index="'+(n-1)+'">📸 Upload Image</button></div>'
            +'<div class="svc-field" style="margin-bottom:10px"><label>Step Title</label><input type="text" name="svc_work_title[]" placeholder="e.g. Booking & Verification"></div>'
            +'<div class="svc-field"><label>Step Description</label><textarea name="svc_work_desc[]" placeholder="Brief description…"></textarea></div></div>'
        );
    });
});
JS
    );
}


/* ============================================================
   5. SAVE ALL META (UPDATED)
   ============================================================ */

add_action('save_post_service','svc_save_meta',10,2);
function svc_save_meta($post_id) {
    if (!isset($_POST['svc_nonce']) || !wp_verify_nonce($_POST['svc_nonce'],'svc_save_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post',$post_id)) return;

    // Text fields
    $text_fields = ['svc_badge','svc_time_tag','svc_intro_heading','svc_overview_heading','svc_coverage_heading'];
    foreach ($text_fields as $f) if (isset($_POST[$f])) update_post_meta($post_id,$f,sanitize_text_field($_POST[$f]));

    // Textarea fields
    $textarea_fields = ['svc_short_desc','svc_intro_p1','svc_intro_p2','svc_overview_desc','svc_whychooseus_short_desc','svc_coverage_short_desc'];
    foreach ($textarea_fields as $f) if (isset($_POST[$f])) update_post_meta($post_id,$f,sanitize_textarea_field($_POST[$f]));

    // Image fields (Overview, Why Choose Us)
    $img_fields = ['svc_overview_image','svc_whychooseus_image'];
    foreach ($img_fields as $f) {
        if (isset($_POST[$f])) {
            $val = absint($_POST[$f]);
            if ($val) update_post_meta($post_id,$f,$val);
            else delete_post_meta($post_id,$f);
        }
    }

    // Features
    if (!empty($_POST['svc_feature']) && is_array($_POST['svc_feature'])) {
        $items = array_values(array_filter(array_map('sanitize_text_field',$_POST['svc_feature'])));
        update_post_meta($post_id,'svc_features',$items);
    } else { delete_post_meta($post_id,'svc_features'); }

    // Benefits
    if (!empty($_POST['svc_ben_text']) && is_array($_POST['svc_ben_text'])) {
        $ben = [];
        foreach ($_POST['svc_ben_text'] as $k=>$v) {
            $t = sanitize_text_field($v);
            if ($t) $ben[] = ['icon'=>sanitize_text_field($_POST['svc_ben_icon'][$k]??'fa-check'),'text'=>$t];
        }
        update_post_meta($post_id,'svc_benefits',$ben);
    } else { delete_post_meta($post_id,'svc_benefits'); }

    // FAQ
    if (!empty($_POST['svc_faq_q']) && is_array($_POST['svc_faq_q'])) {
        $faqs = [];
        foreach ($_POST['svc_faq_q'] as $k=>$v) {
            $q = sanitize_text_field($v);
            $a = sanitize_textarea_field($_POST['svc_faq_a'][$k]??'');
            if ($q || $a) $faqs[] = ['q'=>$q,'a'=>$a];
        }
        update_post_meta($post_id,'svc_faqs',$faqs);
    } else { delete_post_meta($post_id,'svc_faqs'); }

    // Coverage Areas
    if (!empty($_POST['svc_cov_title']) && is_array($_POST['svc_cov_title'])) {
        $coverage = [];
        foreach ($_POST['svc_cov_title'] as $k=>$title) {
            $t = sanitize_text_field($title);
            $img_id = absint($_POST['svc_cov_image'][$k]??0);
            if ($t) $coverage[] = ['title'=>$t,'image_id'=>$img_id];
        }
        update_post_meta($post_id,'svc_coverage_items',$coverage);
    } else { delete_post_meta($post_id,'svc_coverage_items'); }

    // Work Process
    if (!empty($_POST['svc_work_title']) && is_array($_POST['svc_work_title'])) {
        $process = [];
        foreach ($_POST['svc_work_title'] as $k=>$title) {
            $t = sanitize_text_field($title);
            $d = sanitize_textarea_field($_POST['svc_work_desc'][$k]??'');
            $img_id = absint($_POST['svc_work_image'][$k]??0);
            if ($t || $d) $process[] = ['image_id'=>$img_id,'title'=>$t,'desc'=>$d];
        }
        update_post_meta($post_id,'svc_workprocess',$process);
    } else { delete_post_meta($post_id,'svc_workprocess'); }
}

?>