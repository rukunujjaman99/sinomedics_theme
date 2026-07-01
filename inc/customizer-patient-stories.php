<?php





/* ============================================================
   1. REGISTER CUSTOM POST TYPE
   ============================================================ */

add_action( 'init', 'ps_register_post_type' );

function ps_register_post_type() {
    $labels = [
        'name'                  => 'Patient Stories',
        'singular_name'         => 'Patient Story',
        'menu_name'             => 'Patient Stories',
        'add_new'               => 'Add New',
        'add_new_item'          => 'Add New Patient Story',
        'edit_item'             => 'Edit Patient Story',
        'view_item'             => 'View Patient Story',
        'all_items'             => 'All Patient Stories',
        'search_items'          => 'Search Patient Stories',
        'not_found'             => 'No patient stories found.',
        'not_found_in_trash'    => 'No patient stories found in Trash.',
    ];
    register_post_type( 'patient_story', [
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => [ 'slug' => 'patient-stories' ],
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-heart',
        'supports'           => [ 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ],
       
    ] );
}


/* ============================================================
   2. REGISTER METABOXES
   ============================================================ */

add_action( 'add_meta_boxes', 'ps_register_metaboxes' );

function ps_register_metaboxes() {
    $boxes = [
        [ 'ps_patient_details',           '🧑 Patient Details',    'ps_render_patient_details',           'high'    ],
        [ 'ps_story_content',             '📝 Story Content',      'ps_render_story_content',             'high'    ],
        [ 'ps_journey_repeater',          '🗺️ Journey Content',    'ps_render_journey_repeater',          'default' ],
        [ 'ps_timeline_repeater',         '📅 Timeline',           'ps_render_timeline_repeater',         'default' ],
        [ 'ps_before_treatment_repeater', '⬅️ Before Treatment',   'ps_render_before_treatment_repeater', 'default' ],
        [ 'ps_after_treatment_repeater',  '✅ After Treatment',    'ps_render_after_treatment_repeater',  'default' ],
        [ 'ps_video_repeater',            '🎬 Videos',             'ps_render_video_repeater',            'default' ],
        [ 'ps_gallery_repeater',          '🖼️ Gallery',            'ps_render_gallery_repeater',          'default' ],
        [ 'ps_document_repeater',         '📄 Documents',          'ps_render_document_repeater',         'default' ],
        [ 'ps_full_testimonial',          '💬 Full Testimonial',   'ps_render_full_testimonial',          'default' ],
    ];
    foreach ( $boxes as $b ) {
        add_meta_box( $b[0], $b[1], $b[2], 'patient_story', 'normal', $b[3] );
    }
}


/* ============================================================
   3. HELPER FUNCTIONS
   ============================================================ */

function ps_nonce() {
    wp_nonce_field( 'ps_save_meta', 'ps_nonce' );
}

function ps_text( $post_id, $key, $label, $placeholder = '' ) {
    $val = esc_attr( get_post_meta( $post_id, $key, true ) );
    echo "<div class='ps-field'>
            <label for='{$key}'>{$label}</label>
            <input type='text' id='{$key}' name='{$key}' value='{$val}' placeholder='" . esc_attr( $placeholder ) . "'>
          </div>";
}

function ps_number( $post_id, $key, $label, $min = 0, $max = 999 ) {
    $val = esc_attr( get_post_meta( $post_id, $key, true ) );
    echo "<div class='ps-field'>
            <label for='{$key}'>{$label}</label>
            <input type='number' id='{$key}' name='{$key}' value='{$val}' min='{$min}' max='{$max}'>
          </div>";
}

function ps_textarea( $post_id, $key, $label, $rows = 4 ) {
    $val = esc_textarea( get_post_meta( $post_id, $key, true ) );
    echo "<div class='ps-field'>
            <label for='{$key}'>{$label}</label>
            <textarea id='{$key}' name='{$key}' rows='{$rows}'>{$val}</textarea>
          </div>";
}

function ps_select( $post_id, $key, $label, $options ) {
    $val = get_post_meta( $post_id, $key, true );
    echo "<div class='ps-field'><label for='{$key}'>{$label}</label><select id='{$key}' name='{$key}'>";
    foreach ( $options as $opt_val => $opt_label ) {
        $sel = selected( $val, $opt_val, false );
        echo "<option value='" . esc_attr( $opt_val ) . "'{$sel}>" . esc_html( $opt_label ) . "</option>";
    }
    echo "</select></div>";
}

function ps_image_field( $name_attr, $id_attr, $current_id, $label, $size = 'thumbnail' ) {
    $thumb = $current_id ? wp_get_attachment_image( $current_id, $size ) : '';
    echo "<div class='ps-field ps-field--image'>
            <label>{$label}</label>
            <div class='ps-image-preview'>{$thumb}</div>
            <input type='hidden' name='" . esc_attr( $name_attr ) . "' id='" . esc_attr( $id_attr ) . "' value='" . esc_attr( $current_id ) . "'>
            <button type='button' class='button ps-media-btn' data-target='" . esc_attr( $id_attr ) . "'>Choose Image</button>"
            . ( $current_id ? " <button type='button' class='button ps-remove-image' data-target='" . esc_attr( $id_attr ) . "'>Remove</button>" : '' ) .
          "</div>";
}

/* Build one repeater row wrapper (header + body) */
function ps_row_wrap( $label, $index, $inner_html ) {
    return "
    <div class='ps-repeater__row'>
      <div class='ps-repeater__row-header'>
        <span class='ps-repeater__row-title'>{$label} " . ( $index + 1 ) . "</span>
        <div class='ps-repeater__row-actions'>
          <button type='button' class='ps-repeater__toggle'>▾</button>
          <button type='button' class='ps-repeater__remove'>✕ Remove</button>
        </div>
      </div>
      <div class='ps-repeater__row-body'>{$inner_html}</div>
    </div>";
}

/* Render a repeater; $rows_cb returns HTML string for one row given ($i, $item, $id) */
function ps_repeater( $id, $row_label, $rows_cb ) {
    $items = get_post_meta( get_the_ID(), $id, true );
    if ( ! is_array( $items ) ) $items = [];

    echo "<div class='ps-repeater' data-repeater-id='" . esc_attr( $id ) . "'>";
    echo "<div class='ps-repeater__items'>";
    foreach ( $items as $i => $item ) {
        $inner = call_user_func( $rows_cb, $i, $item, $id );
        echo ps_row_wrap( $row_label, $i, $inner );
    }
    echo "</div>";
    echo "<button type='button' class='button button-primary ps-repeater__add'
            data-repeater='" . esc_attr( $id ) . "'
            data-label='" . esc_attr( $row_label ) . "'>+ Add " . esc_html( $row_label ) . "</button>";
    echo "</div>";
}


/* ============================================================
   4. ROW TEMPLATE BUILDERS  (return HTML string)
      These are called by PHP for existing rows AND by JS
      (via wp_localize_script JSON) for brand-new rows.
   ============================================================ */

/* Journey */
function ps_journey_row( $i, $item, $id ) {
    $k       = "{$id}[{$i}]";
    $heading = esc_attr( $item['heading']     ?? '' );
    $desc    = esc_textarea( $item['description'] ?? '' );
    $img     = absint( $item['image'] ?? 0 );
    $ikey    = "{$id}_{$i}_image";
    $thumb   = $img ? wp_get_attachment_image( $img, 'thumbnail' ) : '';
    return "
    <div class='ps-field'><label>Heading</label>
      <input type='text' name='{$k}[heading]' value='{$heading}' placeholder='Step heading'></div>
    <div class='ps-field'><label>Description</label>
      <textarea name='{$k}[description]' rows='3'>{$desc}</textarea></div>
    <div class='ps-field ps-field--image'><label>Image</label>
      <div class='ps-image-preview'>{$thumb}</div>
      <input type='hidden' name='{$k}[image]' id='{$ikey}' value='" . esc_attr( $img ) . "'>
      <button type='button' class='button ps-media-btn' data-target='{$ikey}'>Choose Image</button>
      " . ( $img ? "<button type='button' class='button ps-remove-image' data-target='{$ikey}'>Remove</button>" : '' ) . "
    </div>";
}

/* Timeline */
function ps_timeline_row( $i, $item, $id ) {
    $k     = "{$id}[{$i}]";
    $date  = esc_attr( $item['date']  ?? '' );
    $title = esc_attr( $item['title'] ?? '' );
    $desc  = esc_textarea( $item['desc'] ?? '' );
    return "
    <div class='ps-grid ps-grid--2'>
      <div class='ps-field'><label>Date / Period</label>
        <input type='text' name='{$k}[date]' value='{$date}' placeholder='e.g. Day 1'></div>
      <div class='ps-field'><label>Event Title</label>
        <input type='text' name='{$k}[title]' value='{$title}' placeholder='e.g. Arrived at Hospital'></div>
    </div>
    <div class='ps-field'><label>Description</label>
      <textarea name='{$k}[desc]' rows='2'>{$desc}</textarea></div>";
}

/* Before / After Treatment (shared structure) */
function ps_treatment_row( $i, $item, $id ) {
    $k     = "{$id}[{$i}]";
    $title = esc_attr( $item['title'] ?? '' );
    $desc  = esc_textarea( $item['desc'] ?? '' );
    $img   = absint( $item['image'] ?? 0 );
    $ikey  = "{$id}_{$i}_image";
    $thumb = $img ? wp_get_attachment_image( $img, 'thumbnail' ) : '';
    return "
    <div class='ps-grid ps-grid--2'>
      <div class='ps-field'><label>Title</label>
        <input type='text' name='{$k}[title]' value='{$title}' placeholder='Item title'></div>
      <div class='ps-field ps-field--image'><label>Image</label>
        <div class='ps-image-preview'>{$thumb}</div>
        <input type='hidden' name='{$k}[image]' id='{$ikey}' value='" . esc_attr( $img ) . "'>
        <button type='button' class='button ps-media-btn' data-target='{$ikey}'>Choose Image</button>
        " . ( $img ? "<button type='button' class='button ps-remove-image' data-target='{$ikey}'>Remove</button>" : '' ) . "
      </div>
    </div>
    <div class='ps-field'><label>Description</label>
      <textarea name='{$k}[desc]' rows='2'>{$desc}</textarea></div>";
}

/* Video */
function ps_video_row( $i, $item, $id ) {
    $k       = "{$id}[{$i}]";
    $title   = esc_attr( $item['title']   ?? '' );
    $url     = esc_attr( $item['url']     ?? '' );
    $caption = esc_attr( $item['caption'] ?? '' );
    return "
    <div class='ps-grid ps-grid--2'>
      <div class='ps-field'><label>Video Title</label>
        <input type='text' name='{$k}[title]' value='{$title}' placeholder='Video title'></div>
      <div class='ps-field'><label>Video URL (YouTube / Vimeo)</label>
        <input type='url' name='{$k}[url]' value='{$url}' placeholder='https://youtube.com/watch?v=...'></div>
    </div>
    <div class='ps-field'><label>Caption</label>
      <input type='text' name='{$k}[caption]' value='{$caption}' placeholder='Short caption'></div>";
}

/* Gallery */
function ps_gallery_row( $i, $item, $id ) {
    $k       = "{$id}[{$i}]";
    $img     = absint( $item['image']   ?? 0 );
    $caption = esc_textarea( $item['caption'] ?? '' );
    $ikey    = "{$id}_{$i}_image";
    $thumb   = $img ? wp_get_attachment_image( $img, 'medium' ) : '';
    return "
    <div class='ps-grid ps-grid--2'>
      <div class='ps-field ps-field--image'><label>Image</label>
        <div class='ps-image-preview'>{$thumb}</div>
        <input type='hidden' name='{$k}[image]' id='{$ikey}' value='" . esc_attr( $img ) . "'>
        <button type='button' class='button ps-media-btn' data-target='{$ikey}'>Choose Image</button>
        " . ( $img ? "<button type='button' class='button ps-remove-image' data-target='{$ikey}'>Remove</button>" : '' ) . "
      </div>
      <div class='ps-field'><label>Caption</label>
        <textarea name='{$k}[caption]' rows='4'>{$caption}</textarea></div>
    </div>";
}

/* Document */
function ps_document_row( $i, $item, $id ) {
    $k     = "{$id}[{$i}]";
    $title = esc_attr( $item['title'] ?? '' );
    $file  = absint( $item['file']  ?? 0 );
    $note  = esc_attr( $item['note']  ?? '' );
    $fkey  = "{$id}_{$i}_file";
    $fname = $file ? esc_html( basename( get_attached_file( $file ) ) ) : '';
    return "
    <div class='ps-grid ps-grid--2'>
      <div class='ps-field'><label>Document Title</label>
        <input type='text' name='{$k}[title]' value='{$title}' placeholder='e.g. Medical Report'></div>
      <div class='ps-field'><label>Note</label>
        <input type='text' name='{$k}[note]' value='{$note}' placeholder='Optional note'></div>
    </div>
    <div class='ps-field ps-field--image'><label>File</label>
      " . ( $fname ? "<p class='ps-file-name'>📎 {$fname}</p>" : '' ) . "
      <input type='hidden' name='{$k}[file]' id='{$fkey}' value='" . esc_attr( $file ) . "'>
      <button type='button' class='button ps-media-btn' data-target='{$fkey}' data-type='application'>Upload / Choose File</button>
      " . ( $file ? "<button type='button' class='button ps-remove-image' data-target='{$fkey}'>Remove</button>" : '' ) . "
    </div>";
}


/* ============================================================
   5. METABOX RENDERERS
   ============================================================ */

function ps_render_patient_details( $post ) {
    ps_nonce();
    $pid = $post->ID;
    echo "<div class='ps-metabox'>";
    echo "<div class='ps-grid ps-grid--3'>";
    ps_text( $pid, 'ps_patient_name',    'Patient Name',    'e.g. John Doe'    );
    ps_text( $pid, 'ps_patient_country', 'Patient Country', 'e.g. Bangladesh'  );
    ps_text( $pid, 'ps_patient_city',    'Patient City',    'e.g. Dhaka'       );
    echo "</div><div class='ps-grid ps-grid--3'>";
    ps_number( $pid, 'ps_patient_age', 'Patient Age', 1, 120 );
    ps_text( $pid, 'ps_condition', 'Patient Condition', 'e.g. Cardiac Arrest' );
    ps_text( $pid, 'ps_treatment', 'Treatment',         'e.g. Heart Surgery'  );
    echo "</div><div class='ps-grid ps-grid--2'>";
    ps_text( $pid, 'ps_recovery_time', 'Recovery Time', 'e.g. 3 weeks' );
    ps_select( $pid, 'ps_rating', 'Rating', [
        ''  => '— Select Rating —',
        '1' => '⭐ 1 Star',
        '2' => '⭐⭐ 2 Stars',
        '3' => '⭐⭐⭐ 3 Stars',
        '4' => '⭐⭐⭐⭐ 4 Stars',
        '5' => '⭐⭐⭐⭐⭐ 5 Stars',
    ] );
    echo "</div></div>";
}

function ps_render_story_content( $post ) {
    $pid = $post->ID;
    echo "<div class='ps-metabox'>";
    ps_textarea( $pid, 'ps_short_quote',      'Short Quote',      3 );
    ps_textarea( $pid, 'ps_hero_description', 'Hero Description', 5 );
    ps_image_field( 'ps_featured_image', 'ps_featured_image',
        get_post_meta( $pid, 'ps_featured_image', true ), 'Featured Image', 'medium' );
    echo "</div>";
}

function ps_render_journey_repeater( $post ) {
    echo "<div class='ps-metabox'>";
    ps_repeater( 'ps_journey', 'Journey Step', 'ps_journey_row' );
    echo "</div>";
}

function ps_render_timeline_repeater( $post ) {
    echo "<div class='ps-metabox'>";
    ps_repeater( 'ps_timeline', 'Timeline Event', 'ps_timeline_row' );
    echo "</div>";
}

function ps_render_before_treatment_repeater( $post ) {
    echo "<div class='ps-metabox'>";
    ps_repeater( 'ps_before_treatment', 'Before Item', 'ps_treatment_row' );
    echo "</div>";
}

function ps_render_after_treatment_repeater( $post ) {
    echo "<div class='ps-metabox'>";
    ps_repeater( 'ps_after_treatment', 'After Item', 'ps_treatment_row' );
    echo "</div>";
}

function ps_render_video_repeater( $post ) {
    echo "<div class='ps-metabox'>";
    ps_repeater( 'ps_videos', 'Video', 'ps_video_row' );
    echo "</div>";
}

function ps_render_gallery_repeater( $post ) {
    echo "<div class='ps-metabox'>";
    ps_repeater( 'ps_gallery', 'Gallery Image', 'ps_gallery_row' );
    echo "</div>";
}

function ps_render_document_repeater( $post ) {
    echo "<div class='ps-metabox'>";
    ps_repeater( 'ps_documents', 'Document', 'ps_document_row' );
    echo "</div>";
}

function ps_render_full_testimonial( $post ) {
    echo "<div class='ps-metabox'>";
    ps_textarea( $post->ID, 'ps_full_testimonial', 'Full Testimonial', 10 );
    echo "<p class='description'>Write the complete patient testimonial. Displayed on the full story page.</p>";
    echo "</div>";
}


/* ============================================================
   6. SAVE META DATA
   ============================================================ */

add_action( 'save_post_patient_story', 'ps_save_meta', 10, 2 );

function ps_save_meta( $post_id, $post ) {
    if ( ! isset( $_POST['ps_nonce'] ) )                             return;
    if ( ! wp_verify_nonce( $_POST['ps_nonce'], 'ps_save_meta' ) )  return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )            return;
    if ( ! current_user_can( 'edit_post', $post_id ) )              return;

    /* Text */
    foreach ( [ 'ps_patient_name','ps_patient_country','ps_patient_city',
                'ps_condition','ps_treatment','ps_recovery_time','ps_short_quote' ] as $f ) {
        if ( isset( $_POST[ $f ] ) ) update_post_meta( $post_id, $f, sanitize_text_field( $_POST[ $f ] ) );
    }
    /* Textarea */
    foreach ( [ 'ps_hero_description', 'ps_full_testimonial' ] as $f ) {
        if ( isset( $_POST[ $f ] ) ) update_post_meta( $post_id, $f, wp_kses_post( $_POST[ $f ] ) );
    }
    /* Number */
    if ( isset( $_POST['ps_patient_age'] ) ) update_post_meta( $post_id, 'ps_patient_age', absint( $_POST['ps_patient_age'] ) );
    /* Rating */
    if ( isset( $_POST['ps_rating'] ) ) {
        $r = absint( $_POST['ps_rating'] );
        update_post_meta( $post_id, 'ps_rating', ( $r >= 1 && $r <= 5 ) ? $r : '' );
    }
    /* Featured image */
    if ( isset( $_POST['ps_featured_image'] ) ) update_post_meta( $post_id, 'ps_featured_image', absint( $_POST['ps_featured_image'] ) );

    /* Repeaters */
    $repeater_map = [
        'ps_journey' => function( $row ) { return [
            'heading'     => sanitize_text_field( $row['heading']     ?? '' ),
            'description' => sanitize_textarea_field( $row['description'] ?? '' ),
            'image'       => absint( $row['image'] ?? 0 ),
        ]; },
        'ps_timeline' => function( $row ) { return [
            'date'  => sanitize_text_field( $row['date']  ?? '' ),
            'title' => sanitize_text_field( $row['title'] ?? '' ),
            'desc'  => sanitize_textarea_field( $row['desc'] ?? '' ),
        ]; },
        'ps_before_treatment' => function( $row ) { return [
            'title' => sanitize_text_field( $row['title'] ?? '' ),
            'desc'  => sanitize_textarea_field( $row['desc'] ?? '' ),
            'image' => absint( $row['image'] ?? 0 ),
        ]; },
        'ps_after_treatment' => function( $row ) { return [
            'title' => sanitize_text_field( $row['title'] ?? '' ),
            'desc'  => sanitize_textarea_field( $row['desc'] ?? '' ),
            'image' => absint( $row['image'] ?? 0 ),
        ]; },
        'ps_videos' => function( $row ) { return [
            'title'   => sanitize_text_field( $row['title']   ?? '' ),
            'url'     => esc_url_raw( $row['url']     ?? '' ),
            'caption' => sanitize_text_field( $row['caption'] ?? '' ),
        ]; },
        'ps_gallery' => function( $row ) { return [
            'image'   => absint( $row['image']   ?? 0 ),
            'caption' => sanitize_text_field( $row['caption'] ?? '' ),
        ]; },
        'ps_documents' => function( $row ) { return [
            'title' => sanitize_text_field( $row['title'] ?? '' ),
            'file'  => absint( $row['file']  ?? 0 ),
            'note'  => sanitize_text_field( $row['note']  ?? '' ),
        ]; },
    ];

    foreach ( $repeater_map as $key => $sanitizer ) {
        if ( ! empty( $_POST[ $key ] ) && is_array( $_POST[ $key ] ) ) {
            update_post_meta( $post_id, $key, array_map( $sanitizer, $_POST[ $key ] ) );
        } else {
            delete_post_meta( $post_id, $key );
        }
    }
}


/* ============================================================
   7. ADMIN ASSETS
   ============================================================ */

add_action( 'admin_enqueue_scripts', 'ps_enqueue_admin_assets' );

function ps_enqueue_admin_assets( $hook ) {
    global $post_type;
    if ( ! in_array( $hook, [ 'post.php', 'post-new.php' ] ) || $post_type !== 'patient_story' ) return;

    wp_enqueue_media();

    /* ── CSS ──────────────────────────────────────────────── */
    $css = '
.ps-metabox { padding: 8px 4px 4px; }
.ps-grid { display:grid; gap:16px; margin-bottom:16px; }
.ps-grid--2 { grid-template-columns:1fr 1fr; }
.ps-grid--3 { grid-template-columns:1fr 1fr 1fr; }
@media(max-width:900px){ .ps-grid--2,.ps-grid--3{ grid-template-columns:1fr 1fr; } }
@media(max-width:600px){ .ps-grid--2,.ps-grid--3{ grid-template-columns:1fr; } }

.ps-field { display:flex; flex-direction:column; gap:5px; margin-bottom:14px; }
.ps-field label { font-weight:600; font-size:11.5px; text-transform:uppercase; letter-spacing:.5px; color:#1d2327; }

.ps-field input[type=text],
.ps-field input[type=number],
.ps-field input[type=url],
.ps-field select,
.ps-field textarea {
  width:100%; box-sizing:border-box;
  border:1px solid #c3c4c7; border-radius:4px;
  padding:8px 10px; font-size:13px; line-height:1.5;
  color:#1d2327; background:#fff;
  transition:border-color .15s,box-shadow .15s;
}
.ps-field input:focus,.ps-field select:focus,.ps-field textarea:focus {
  border-color:#2271b1; outline:none; box-shadow:0 0 0 1px #2271b1;
}
.ps-field textarea { resize:vertical; min-height:80px; }
.ps-field select   { cursor:pointer; }

.ps-field--image .ps-image-preview { margin-bottom:8px; min-height:4px; }
.ps-field--image .ps-image-preview img { max-width:130px; height:85px; object-fit:cover; border-radius:4px; border:1px solid #ddd; display:block; }
.ps-file-name { margin:0 0 8px; font-size:12px; color:#50575e; }

/* Repeater */
.ps-repeater { margin-top:4px; }
.ps-repeater__items { display:flex; flex-direction:column; gap:12px; margin-bottom:14px; }
.ps-repeater__row { border:1px solid #c3c4c7; border-radius:6px; background:#f9f9f9; overflow:hidden; }
.ps-repeater__row-header {
  display:flex; align-items:center; justify-content:space-between;
  padding:10px 14px; background:#f0f0f1;
  border-bottom:1px solid #c3c4c7; cursor:pointer; user-select:none;
}
.ps-repeater__row-title { font-weight:600; font-size:13px; color:#1d2327; }
.ps-repeater__row-actions { display:flex; gap:8px; align-items:center; }
.ps-repeater__toggle { background:none; border:none; font-size:16px; cursor:pointer; color:#50575e; padding:0 4px; line-height:1; }
.ps-repeater__remove { background:none; border:1px solid #d63638; color:#d63638; font-size:12px; border-radius:3px; padding:3px 8px; cursor:pointer; }
.ps-repeater__remove:hover { background:#d63638; color:#fff; }
.ps-repeater__row-body { padding:16px; }
.ps-repeater__row-body.ps-collapsed { display:none; }
.ps-repeater__add {
  background:#2271b1 !important; color:#fff !important;
  border-color:#2271b1 !important; padding:6px 18px !important;
  border-radius:4px !important; font-size:13px !important; cursor:pointer !important;
}
.ps-repeater__add:hover { background:#135e96 !important; border-color:#135e96 !important; }
';
    wp_add_inline_style( 'wp-admin', $css );

    /* ── Row HTML Templates (passed to JS) ────────────────── */
    /*
     * Each template uses {{ID}} as placeholder for the meta key
     * and {{IDX}} as placeholder for the row index.
     * JS will str-replace those before inserting.
     */
    $templates = [

        'ps_journey' => "
          <div class='ps-field'><label>Heading</label>
            <input type='text' name='{{ID}}[{{IDX}}][heading]' value='' placeholder='Step heading'></div>
          <div class='ps-field'><label>Description</label>
            <textarea name='{{ID}}[{{IDX}}][description]' rows='3'></textarea></div>
          <div class='ps-field ps-field--image'><label>Image</label>
            <div class='ps-image-preview'></div>
            <input type='hidden' name='{{ID}}[{{IDX}}][image]' id='{{ID}}_{{IDX}}_image' value=''>
            <button type='button' class='button ps-media-btn' data-target='{{ID}}_{{IDX}}_image'>Choose Image</button>
          </div>",

        'ps_timeline' => "
          <div class='ps-grid ps-grid--2'>
            <div class='ps-field'><label>Date / Period</label>
              <input type='text' name='{{ID}}[{{IDX}}][date]' value='' placeholder='e.g. Day 1'></div>
            <div class='ps-field'><label>Event Title</label>
              <input type='text' name='{{ID}}[{{IDX}}][title]' value='' placeholder='e.g. Arrived at Hospital'></div>
          </div>
          <div class='ps-field'><label>Description</label>
            <textarea name='{{ID}}[{{IDX}}][desc]' rows='2'></textarea></div>",

        'ps_before_treatment' => "
          <div class='ps-grid ps-grid--2'>
            <div class='ps-field'><label>Title</label>
              <input type='text' name='{{ID}}[{{IDX}}][title]' value='' placeholder='Item title'></div>
            <div class='ps-field ps-field--image'><label>Image</label>
              <div class='ps-image-preview'></div>
              <input type='hidden' name='{{ID}}[{{IDX}}][image]' id='{{ID}}_{{IDX}}_image' value=''>
              <button type='button' class='button ps-media-btn' data-target='{{ID}}_{{IDX}}_image'>Choose Image</button>
            </div>
          </div>
          <div class='ps-field'><label>Description</label>
            <textarea name='{{ID}}[{{IDX}}][desc]' rows='2'></textarea></div>",

        'ps_after_treatment' => "
          <div class='ps-grid ps-grid--2'>
            <div class='ps-field'><label>Title</label>
              <input type='text' name='{{ID}}[{{IDX}}][title]' value='' placeholder='Item title'></div>
            <div class='ps-field ps-field--image'><label>Image</label>
              <div class='ps-image-preview'></div>
              <input type='hidden' name='{{ID}}[{{IDX}}][image]' id='{{ID}}_{{IDX}}_image' value=''>
              <button type='button' class='button ps-media-btn' data-target='{{ID}}_{{IDX}}_image'>Choose Image</button>
            </div>
          </div>
          <div class='ps-field'><label>Description</label>
            <textarea name='{{ID}}[{{IDX}}][desc]' rows='2'></textarea></div>",

        'ps_videos' => "
          <div class='ps-grid ps-grid--2'>
            <div class='ps-field'><label>Video Title</label>
              <input type='text' name='{{ID}}[{{IDX}}][title]' value='' placeholder='Video title'></div>
            <div class='ps-field'><label>Video URL (YouTube / Vimeo)</label>
              <input type='url' name='{{ID}}[{{IDX}}][url]' value='' placeholder='https://youtube.com/watch?v=...'></div>
          </div>
          <div class='ps-field'><label>Caption</label>
            <input type='text' name='{{ID}}[{{IDX}}][caption]' value='' placeholder='Short caption'></div>",

        'ps_gallery' => "
          <div class='ps-grid ps-grid--2'>
            <div class='ps-field ps-field--image'><label>Image</label>
              <div class='ps-image-preview'></div>
              <input type='hidden' name='{{ID}}[{{IDX}}][image]' id='{{ID}}_{{IDX}}_image' value=''>
              <button type='button' class='button ps-media-btn' data-target='{{ID}}_{{IDX}}_image'>Choose Image</button>
            </div>
            <div class='ps-field'><label>Caption</label>
              <textarea name='{{ID}}[{{IDX}}][caption]' rows='4'></textarea></div>
          </div>",

        'ps_documents' => "
          <div class='ps-grid ps-grid--2'>
            <div class='ps-field'><label>Document Title</label>
              <input type='text' name='{{ID}}[{{IDX}}][title]' value='' placeholder='e.g. Medical Report'></div>
            <div class='ps-field'><label>Note</label>
              <input type='text' name='{{ID}}[{{IDX}}][note]' value='' placeholder='Optional note'></div>
          </div>
          <div class='ps-field ps-field--image'><label>File</label>
            <input type='hidden' name='{{ID}}[{{IDX}}][file]' id='{{ID}}_{{IDX}}_file' value=''>
            <button type='button' class='button ps-media-btn' data-target='{{ID}}_{{IDX}}_file' data-type='application'>Upload / Choose File</button>
          </div>",
    ];

    /* Collapse whitespace so it's safe inside a JS string */
    $clean = [];
    foreach ( $templates as $k => $tpl ) {
        $clean[ $k ] = preg_replace( '/\s+/', ' ', trim( $tpl ) );
    }

    wp_localize_script( 'jquery', 'psRepeaterTemplates', $clean );

    /* ── JS ───────────────────────────────────────────────── */
    $js = <<<'JS'
(function($){
  "use strict";

  /* ── Media Picker ─────────────────────────────── */
  $(document).on("click", ".ps-media-btn", function(e){
    e.preventDefault();
    var btn    = $(this);
    var target = btn.data("target");
    var type   = btn.data("type") || "image";

    var frame = wp.media({
      title   : "Select / Upload",
      button  : { text: "Use this file" },
      library : { type: type },
      multiple: false
    });

    frame.on("select", function(){
      var att    = frame.state().get("selection").first().toJSON();
      var $input = $("#" + target);
      $input.val(att.id);

      var $field   = btn.closest(".ps-field--image");
      var $preview = $field.find(".ps-image-preview");

      if (type === "image") {
        var url = (att.sizes && att.sizes.thumbnail) ? att.sizes.thumbnail.url : att.url;
        $preview.html('<img src="' + url + '">');
      } else {
        $preview.html('<p class="ps-file-name">&#128206; ' + att.filename + '</p>');
      }

      if (!$field.find(".ps-remove-image").length) {
        btn.after('<button type="button" class="button ps-remove-image" data-target="' + target + '">Remove</button>');
      }
    });
    frame.open();
  });

  /* ── Remove Image / File ──────────────────────── */
  $(document).on("click", ".ps-remove-image", function(e){
    e.preventDefault();
    var $field = $(this).closest(".ps-field--image");
    var target = $(this).data("target");
    $("#" + target).val("");
    $field.find(".ps-image-preview").html("");
    $(this).remove();
  });

  /* ── Collapse / Expand Row ────────────────────── */
  $(document).on("click", ".ps-repeater__row-header", function(e){
    if ($(e.target).closest(".ps-repeater__remove").length) return;
    var $row    = $(this).closest(".ps-repeater__row");
    var $body   = $row.find(".ps-repeater__row-body");
    var $toggle = $row.find(".ps-repeater__toggle");
    $body.toggleClass("ps-collapsed");
    $toggle.text($body.hasClass("ps-collapsed") ? "\u25b8" : "\u25be");
  });

  /* ── Remove Row ───────────────────────────────── */
  $(document).on("click", ".ps-repeater__remove", function(e){
    e.stopPropagation();
    if (!confirm("Remove this item?")) return;
    var $rep = $(this).closest(".ps-repeater");
    $(this).closest(".ps-repeater__row").remove();
    psReindex($rep);
  });

  /* ── Add Row (template-based, no clone needed) ── */
  $(document).on("click", ".ps-repeater__add", function(){
    var id    = $(this).data("repeater");
    var label = $(this).data("label");
    var $list = $(this).closest(".ps-repeater").find(".ps-repeater__items");
    var idx   = $list.children(".ps-repeater__row").length;

    var tpl = (typeof psRepeaterTemplates !== "undefined") ? psRepeaterTemplates[id] : null;
    if (!tpl) {
      alert("Template missing for: " + id);
      return;
    }

    /* Replace placeholders */
    var inner = tpl.split("{{ID}}").join(id).split("{{IDX}}").join(idx);

    var $row = $(
      "<div class='ps-repeater__row'>" +
        "<div class='ps-repeater__row-header'>" +
          "<span class='ps-repeater__row-title'>" + label + " " + (idx + 1) + "</span>" +
          "<div class='ps-repeater__row-actions'>" +
            "<button type='button' class='ps-repeater__toggle'>\u25be</button>" +
            "<button type='button' class='ps-repeater__remove'>\u2715 Remove</button>" +
          "</div>" +
        "</div>" +
        "<div class='ps-repeater__row-body'>" + inner + "</div>" +
      "</div>"
    );

    $list.append($row);
    /* Smooth scroll to new row */
    $("html,body").animate({ scrollTop: $row.offset().top - 80 }, 300);
  });

  /* ── Reindex after remove ─────────────────────── */
  function psReindex($rep) {
    var label = $rep.find(".ps-repeater__add").data("label");
    var id    = $rep.find(".ps-repeater__add").data("repeater");
    $rep.find(".ps-repeater__row").each(function(i){
      $(this).find(".ps-repeater__row-title").text(label + " " + (i + 1));
      $(this).find("[name]").each(function(){
        $(this).attr("name", $(this).attr("name").replace(/\[\d+\]/, "[" + i + "]"));
      });
      $(this).find("[id]").each(function(){
        $(this).attr("id", $(this).attr("id").replace(new RegExp(id + "_\\d+_"), id + "_" + i + "_"));
      });
      $(this).find("[data-target]").each(function(){
        $(this).attr("data-target", $(this).attr("data-target").replace(new RegExp(id + "_\\d+_"), id + "_" + i + "_"));
      });
    });
  }

}(jQuery));
JS;

    wp_add_inline_script( 'jquery', $js );
}















































?>