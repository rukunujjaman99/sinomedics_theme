<?php 










/* ============================================================
   1. REGISTER CUSTOM POST TYPE
   ============================================================ */

add_action( 'init', 'ev_register_post_type' );

function ev_register_post_type() {
    register_post_type( 'event', [
        'labels' => [
            'name'               => 'Events',
            'singular_name'      => 'Event',
            'menu_name'          => 'Events',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New Event',
            'edit_item'          => 'Edit Event',
            'view_item'          => 'View Event',
            'all_items'          => 'All Events',
            'search_items'       => 'Search Events',
            'not_found'          => 'No events found.',
            'not_found_in_trash' => 'No events found in Trash.',
        ],
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => [ 'slug' => 'events' ],
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-calendar-alt',
        'supports'           => [ 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ],
      
    ] );
}


/* ============================================================
   2. REGISTER METABOXES
   ============================================================ */

add_action( 'add_meta_boxes', 'ev_register_metaboxes' );

function ev_register_metaboxes() {
    $boxes = [
        [ 'ev_basic',        '📋 Basic Information',        'ev_render_basic',        'high'    ],
        [ 'ev_stats',        '📊 Event Statistics',         'ev_render_stats',        'high'    ],
        [ 'ev_hero',         '🖼️ Hero Section',             'ev_render_hero',         'default' ],
        [ 'ev_registration', '🎟️ Registration Section',     'ev_render_registration', 'default' ],
        [ 'ev_agenda',       '📅 Agenda',                   'ev_render_agenda',       'default' ],
        [ 'ev_speakers',     '🎤 Speakers',                 'ev_render_speakers',     'default' ],
        [ 'ev_gallery',      '🖼️ Gallery & Files',          'ev_render_gallery',      'default' ],
    ];
    foreach ( $boxes as $b ) {
        add_meta_box( $b[0], $b[1], $b[2], 'event', 'normal', $b[3] );
    }
}


/* ============================================================
   3. FIELD HELPERS
   ============================================================ */

function ev_nonce() {
    wp_nonce_field( 'ev_save_meta', 'ev_nonce' );
}

function ev_text( $pid, $key, $label, $placeholder = '' ) {
    $v = esc_attr( get_post_meta( $pid, $key, true ) );
    echo "<div class='ev-field'>
            <label for='{$key}'>{$label}</label>
            <input type='text' id='{$key}' name='{$key}' value='{$v}' placeholder='" . esc_attr($placeholder) . "'>
          </div>";
}

function ev_textarea( $pid, $key, $label, $rows = 3 ) {
    $v = esc_textarea( get_post_meta( $pid, $key, true ) );
    echo "<div class='ev-field'>
            <label for='{$key}'>{$label}</label>
            <textarea id='{$key}' name='{$key}' rows='{$rows}'>{$v}</textarea>
          </div>";
}

function ev_url( $pid, $key, $label, $placeholder = 'https://' ) {
    $v = esc_attr( get_post_meta( $pid, $key, true ) );
    echo "<div class='ev-field'>
            <label for='{$key}'>{$label}</label>
            <input type='url' id='{$key}' name='{$key}' value='{$v}' placeholder='" . esc_attr($placeholder) . "'>
          </div>";
}

function ev_date( $pid, $key, $label ) {
    $v = esc_attr( get_post_meta( $pid, $key, true ) );
    echo "<div class='ev-field'>
            <label for='{$key}'>{$label}</label>
            <input type='date' id='{$key}' name='{$key}' value='{$v}'>
          </div>";
}

function ev_time( $pid, $key, $label ) {
    $v = esc_attr( get_post_meta( $pid, $key, true ) );
    echo "<div class='ev-field'>
            <label for='{$key}'>{$label}</label>
            <input type='time' id='{$key}' name='{$key}' value='{$v}'>
          </div>";
}

function ev_number( $pid, $key, $label, $min = 0 ) {
    $v = esc_attr( get_post_meta( $pid, $key, true ) );
    echo "<div class='ev-field'>
            <label for='{$key}'>{$label}</label>
            <input type='number' id='{$key}' name='{$key}' value='{$v}' min='{$min}'>
          </div>";
}

function ev_select( $pid, $key, $label, $options ) {
    $v = get_post_meta( $pid, $key, true );
    echo "<div class='ev-field'><label for='{$key}'>{$label}</label><select id='{$key}' name='{$key}'>";
    foreach ( $options as $val => $opt_label ) {
        echo "<option value='" . esc_attr($val) . "'" . selected($v, $val, false) . ">" . esc_html($opt_label) . "</option>";
    }
    echo "</select></div>";
}

function ev_image( $pid, $key, $label, $size = 'thumbnail' ) {
    $id    = get_post_meta( $pid, $key, true );
    $thumb = $id ? wp_get_attachment_image( $id, $size ) : '';
    $ikey  = esc_attr( $key );
    echo "<div class='ev-field ev-field--image'>
            <label>{$label}</label>
            <div class='ev-img-preview'>{$thumb}</div>
            <input type='hidden' name='{$ikey}' id='{$ikey}' value='" . esc_attr($id) . "'>
            <button type='button' class='button ev-media-btn' data-target='{$ikey}'>Choose Image</button>"
            . ( $id ? "<button type='button' class='button ev-remove-img' data-target='{$ikey}'>Remove</button>" : '' ) .
          "</div>";
}

/* Repeater wrapper */
function ev_repeater( $id, $row_label, $row_cb ) {
    $items = get_post_meta( get_the_ID(), $id, true );
    if ( ! is_array( $items ) ) $items = [];

    echo "<div class='ev-repeater' data-rep='" . esc_attr($id) . "'>";
    echo "<div class='ev-rep-items'>";
    foreach ( $items as $i => $item ) {
        echo "<div class='ev-rep-row'>";
        echo "<div class='ev-rep-header'>
                <span class='ev-rep-title'>" . esc_html($row_label) . " " . ($i+1) . "</span>
                <div class='ev-rep-actions'>
                  <button type='button' class='ev-rep-toggle'>▾</button>
                  <button type='button' class='ev-rep-remove'>✕ Remove</button>
                </div>
              </div>";
        echo "<div class='ev-rep-body'>";
        call_user_func( $row_cb, $i, $item, $id );
        echo "</div></div>";
    }
    echo "</div>";
    echo "<button type='button' class='button button-primary ev-rep-add'
            data-rep='" . esc_attr($id) . "'
            data-label='" . esc_attr($row_label) . "'>+ Add " . esc_html($row_label) . "</button>";
    echo "</div>";
}


/* ============================================================
   4. METABOX RENDERERS
   ============================================================ */

/* ── Basic Information ─────────────────────────────────────── */
function ev_render_basic( $post ) {
    ev_nonce();
    $pid = $post->ID;
    echo "<div class='ev-metabox'>";

    echo "<div class='ev-grid ev-grid--2'>";
    ev_text( $pid, 'ev_subtitle', 'Event Subtitle', 'e.g. Annual Medical Conference 2025' );
    ev_select( $pid, 'ev_category', 'Event Category', [
        ''              => '— Select Category —',
        'conference'    => 'Conference',
        'seminar'       => 'Seminar',
        'workshop'      => 'Workshop',
        'webinar'       => 'Webinar',
        'symposium'     => 'Symposium',
        'summit'        => 'Summit',
        'exhibition'    => 'Exhibition',
        'other'         => 'Other',
    ] );
    echo "</div>";

    ev_textarea( $pid, 'ev_short_description', 'Event Short Description', 3 );

    echo "<div class='ev-grid ev-grid--3'>";
    ev_date( $pid, 'ev_start_date',  'Event Start Date' );
    ev_date( $pid, 'ev_end_date',    'Event End Date'   );
    ev_time( $pid, 'ev_time',        'Event Time'        );
    echo "</div>";

    echo "<div class='ev-grid ev-grid--3'>";
    ev_text( $pid, 'ev_duration', 'Event Duration', 'e.g. 3 Days' );
    ev_select( $pid, 'ev_status', 'Event Status', [
        ''           => '— Select Status —',
        'upcoming'   => 'Upcoming',
        'ongoing'    => 'Ongoing',
        'completed'  => 'Completed',
        'cancelled'  => 'Cancelled',
        'postponed'  => 'Postponed',
    ] );
    ev_text( $pid, 'ev_location', 'Event Location', 'e.g. Bangkok Convention Centre' );
    echo "</div>";

    ev_url( $pid, 'ev_map_url', 'Google Map URL', 'https://maps.google.com/...' );

    echo "</div>";
}

/* ── Event Statistics ─────────────────────────────────────── */
function ev_render_stats( $post ) {
    $pid = $post->ID;
    echo "<div class='ev-metabox'>";
    echo "<div class='ev-grid ev-grid--4'>";
    ev_number( $pid, 'ev_expected_attendees', 'Expected Attendees', 0 );
    ev_number( $pid, 'ev_total_speakers',     'Total Speakers',     0 );
    ev_number( $pid, 'ev_total_sessions',     'Total Sessions',     0 );
    ev_number( $pid, 'ev_cme_credit_hours',   'CME Credit Hours',   0 );
    echo "</div>";
    echo "</div>";
}

/* ── Hero Section ─────────────────────────────────────────── */
function ev_render_hero( $post ) {
    $pid = $post->ID;
    echo "<div class='ev-metabox'>";
    echo "<div class='ev-grid ev-grid--2'>";
    ev_image( $pid, 'ev_hero_image',   'Hero Image',         'medium' );
    ev_image( $pid, 'ev_banner_image', 'Event Banner Image', 'medium' );
    echo "</div>";
    ev_url( $pid, 'ev_video_url', 'Event Video URL', 'https://youtube.com/...' );
    echo "</div>";
}

/* ── Registration ─────────────────────────────────────────── */
function ev_render_registration( $post ) {
    $pid = $post->ID;
    echo "<div class='ev-metabox'>";

    echo "<div class='ev-grid ev-grid--2'>";
    ev_text( $pid, 'ev_reg_title',       'Registration Title',       'e.g. Register Now' );
    ev_text( $pid, 'ev_reg_btn_text',    'Registration Button Text', 'e.g. Book Your Seat' );
    echo "</div>";

    ev_textarea( $pid, 'ev_reg_description', 'Registration Description', 3 );

    echo "<div class='ev-grid ev-grid--2'>";
    ev_url(  $pid, 'ev_reg_url',       'Registration URL',       'https://' );
    ev_text( $pid, 'ev_reg_shortcode', 'Registration Form Shortcode', '[contact-form-7 id="123"]' );
    echo "</div>";

    echo "<div class='ev-grid ev-grid--2'>";
    ev_date( $pid, 'ev_reg_deadline', 'Registration Deadline' );
    ev_text( $pid, 'ev_ticket_price', 'Ticket Price', 'e.g. Free / $299 / THB 1500' );
    echo "</div>";

    echo "</div>";
}

/* ── Agenda Repeater ──────────────────────────────────────── */
function ev_render_agenda( $post ) {
    echo "<div class='ev-metabox'>";
    echo "<p class='description' style='margin-bottom:16px;'>
            Tip: Enter multiple sessions under the same Day Title / Date to group them.
          </p>";
    ev_repeater( 'ev_agenda', 'Session', function( $i, $item, $id ) {
        $k = "{$id}[{$i}]";

        echo "<div class='ev-grid ev-grid--2'>";
        echo "<div class='ev-field'><label>Day Title</label>
              <input type='text' name='{$k}[day_title]' value='" . esc_attr($item['day_title'] ?? '') . "' placeholder='e.g. Day 1'></div>";
        echo "<div class='ev-field'><label>Agenda Date</label>
              <input type='date' name='{$k}[agenda_date]' value='" . esc_attr($item['agenda_date'] ?? '') . "'></div>";
        echo "</div>";

        echo "<div class='ev-grid ev-grid--2'>";
        echo "<div class='ev-field'><label>Session Time</label>
              <input type='text' name='{$k}[session_time]' value='" . esc_attr($item['session_time'] ?? '') . "' placeholder='e.g. 09:00 – 10:00 AM'></div>";
        echo "<div class='ev-field'><label>Session Location</label>
              <input type='text' name='{$k}[session_location]' value='" . esc_attr($item['session_location'] ?? '') . "' placeholder='e.g. Hall A'></div>";
        echo "</div>";

        echo "<div class='ev-field'><label>Session Title</label>
              <input type='text' name='{$k}[session_title]' value='" . esc_attr($item['session_title'] ?? '') . "' placeholder='e.g. Keynote: Future of AI in Medicine'></div>";

        echo "<div class='ev-field'><label>Session Description</label>
              <textarea name='{$k}[session_description]' rows='2'>" . esc_textarea($item['session_description'] ?? '') . "</textarea></div>";

        echo "<div class='ev-field'><label>Session Speaker</label>
              <input type='text' name='{$k}[session_speaker]' value='" . esc_attr($item['session_speaker'] ?? '') . "' placeholder='e.g. Dr. John Smith'></div>";
    } );
    echo "</div>";
}

/* ── Speakers Repeater ────────────────────────────────────── */
function ev_render_speakers( $post ) {
    echo "<div class='ev-metabox'>";
    ev_repeater( 'ev_speakers', 'Speaker', function( $i, $item, $id ) {
        $k    = "{$id}[{$i}]";
        $ikey = "{$id}_{$i}_image";
        $img  = absint( $item['image'] ?? 0 );
        $thumb = $img ? wp_get_attachment_image( $img, 'thumbnail' ) : '';

        echo "<div class='ev-grid ev-grid--2'>";
        echo "<div>";
        echo "<div class='ev-field'><label>Speaker Name</label>
              <input type='text' name='{$k}[name]' value='" . esc_attr($item['name'] ?? '') . "' placeholder='Dr. Jane Smith'></div>";
        echo "<div class='ev-field'><label>Designation</label>
              <input type='text' name='{$k}[designation]' value='" . esc_attr($item['designation'] ?? '') . "' placeholder='e.g. Cardiologist'></div>";
        echo "<div class='ev-field'><label>Organization</label>
              <input type='text' name='{$k}[organization]' value='" . esc_attr($item['organization'] ?? '') . "' placeholder='e.g. Bangkok Hospital'></div>";
        echo "<div class='ev-field'><label>Specialization</label>
              <input type='text' name='{$k}[specialization]' value='" . esc_attr($item['specialization'] ?? '') . "' placeholder='e.g. Interventional Cardiology'></div>";
        echo "</div>";

        echo "<div class='ev-field ev-field--image'><label>Speaker Image</label>
              <div class='ev-img-preview'>{$thumb}</div>
              <input type='hidden' name='{$k}[image]' id='{$ikey}' value='" . esc_attr($img) . "'>
              <button type='button' class='button ev-media-btn' data-target='{$ikey}'>Choose Image</button>"
              . ( $img ? "<button type='button' class='button ev-remove-img' data-target='{$ikey}'>Remove</button>" : '' ) .
              "</div>";
        echo "</div>"; // grid

        echo "<div class='ev-field'><label>Speaker Bio</label>
              <textarea name='{$k}[bio]' rows='3'>" . esc_textarea($item['bio'] ?? '') . "</textarea></div>";

        echo "<div class='ev-grid ev-grid--3'>";
        echo "<div class='ev-field'><label>LinkedIn URL</label>
              <input type='url' name='{$k}[linkedin]' value='" . esc_attr($item['linkedin'] ?? '') . "' placeholder='https://linkedin.com/in/...'></div>";
        echo "<div class='ev-field'><label>Facebook URL</label>
              <input type='url' name='{$k}[facebook]' value='" . esc_attr($item['facebook'] ?? '') . "' placeholder='https://facebook.com/...'></div>";
        echo "<div class='ev-field'><label>Twitter / X URL</label>
              <input type='url' name='{$k}[twitter]' value='" . esc_attr($item['twitter'] ?? '') . "' placeholder='https://x.com/...'></div>";
        echo "</div>";
    } );
    echo "</div>";
}

/* ── Gallery & Files ─────────────────────────────────────── */
function ev_render_gallery( $post ) {
    $pid = $post->ID;
    echo "<div class='ev-metabox'>";

    /* Gallery images — uses ev_gallery_ids[] array inputs (one per image) */
    $gallery_ids = get_post_meta( $pid, 'ev_gallery', true );
    if ( ! is_array( $gallery_ids ) ) $gallery_ids = [];
    $gallery_ids = array_values( array_filter( array_map( 'absint', $gallery_ids ) ) );

    echo "<div class='ev-field'>";
    echo "<label>Event Gallery Images</label>";
    echo "<div class='ev-gallery-preview' id='ev_gallery_preview'>";
    foreach ( $gallery_ids as $gid ) {
        echo "<div class='ev-gallery-item' data-id='" . esc_attr( $gid ) . "'>";
        echo wp_get_attachment_image( $gid, 'thumbnail' );
        // Individual hidden input per image — avoids comma-string issues
        echo "<input type='hidden' name='ev_gallery_ids[]' value='" . esc_attr( $gid ) . "'>";
        echo "<button type='button' class='ev-gallery-remove'>✕</button>";
        echo "</div>";
    }
    echo "</div>";
    echo "<button type='button' class='button button-primary ev-gallery-add'>+ Add Gallery Images</button>";
    echo "</div>";

    echo "<div class='ev-grid ev-grid--2' style='margin-top:24px;'>";

    /* Brochure PDF */
    $brochure_id  = get_post_meta( $pid, 'ev_brochure', true );
    $brochure_url = $brochure_id ? wp_get_attachment_url( $brochure_id ) : '';
    $brochure_name = $brochure_id ? basename( get_attached_file( $brochure_id ) ) : '';
    echo "<div class='ev-field ev-field--image'>
            <label>Event Brochure PDF</label>"
          . ( $brochure_name ? "<p class='ev-file-name'>📎 " . esc_html($brochure_name) . "</p>" : '' ) .
          "<input type='hidden' name='ev_brochure' id='ev_brochure' value='" . esc_attr($brochure_id) . "'>
           <button type='button' class='button ev-media-btn' data-target='ev_brochure' data-type='application'>Upload Brochure PDF</button>"
          . ( $brochure_id ? "<button type='button' class='button ev-remove-img' data-target='ev_brochure'>Remove</button>" : '' ) .
          "</div>";

    /* Presentation Files */
    $pres_id   = get_post_meta( $pid, 'ev_presentation', true );
    $pres_url  = $pres_id ? wp_get_attachment_url( $pres_id ) : '';
    $pres_name = $pres_id ? basename( get_attached_file( $pres_id ) ) : '';
    echo "<div class='ev-field ev-field--image'>
            <label>Event Presentation Files</label>"
          . ( $pres_name ? "<p class='ev-file-name'>📎 " . esc_html($pres_name) . "</p>" : '' ) .
          "<input type='hidden' name='ev_presentation' id='ev_presentation' value='" . esc_attr($pres_id) . "'>
           <button type='button' class='button ev-media-btn' data-target='ev_presentation' data-type='application'>Upload Presentation</button>"
          . ( $pres_id ? "<button type='button' class='button ev-remove-img' data-target='ev_presentation'>Remove</button>" : '' ) .
          "</div>";

    echo "</div>";
    echo "</div>";
}


/* ============================================================
   5. SAVE META
   ============================================================ */

add_action( 'save_post_event', 'ev_save_meta', 10, 2 );

function ev_save_meta( $post_id, $post ) {
    if ( ! isset( $_POST['ev_nonce'] ) )                             return;
    if ( ! wp_verify_nonce( $_POST['ev_nonce'], 'ev_save_meta' ) )  return;
    if ( defined('DOING_AUTOSAVE') && DOING_AUTOSAVE )              return;
    if ( ! current_user_can( 'edit_post', $post_id ) )              return;

    /* ── Scalar text fields ─────────────────────────────── */
    $text_fields = [
        'ev_subtitle', 'ev_category', 'ev_duration', 'ev_status',
        'ev_location', 'ev_ticket_price', 'ev_reg_title', 'ev_reg_btn_text',
        'ev_reg_shortcode',
    ];
    foreach ( $text_fields as $f ) {
        if ( isset($_POST[$f]) ) update_post_meta( $post_id, $f, sanitize_text_field($_POST[$f]) );
    }

    /* ── URL fields ─────────────────────────────────────── */
    $url_fields = [ 'ev_map_url', 'ev_video_url', 'ev_reg_url' ];
    foreach ( $url_fields as $f ) {
        if ( isset($_POST[$f]) ) update_post_meta( $post_id, $f, esc_url_raw($_POST[$f]) );
    }

    /* ── Textarea fields ─────────────────────────────────── */
    $textarea_fields = [ 'ev_short_description', 'ev_reg_description' ];
    foreach ( $textarea_fields as $f ) {
        if ( isset($_POST[$f]) ) update_post_meta( $post_id, $f, wp_kses_post($_POST[$f]) );
    }

    /* ── Date / Time ────────────────────────────────────── */
    $date_fields = [ 'ev_start_date', 'ev_end_date', 'ev_reg_deadline' ];
    foreach ( $date_fields as $f ) {
        if ( isset($_POST[$f]) ) update_post_meta( $post_id, $f, sanitize_text_field($_POST[$f]) );
    }
    if ( isset($_POST['ev_time']) ) update_post_meta( $post_id, 'ev_time', sanitize_text_field($_POST['ev_time']) );

    /* ── Number fields ───────────────────────────────────── */
    $num_fields = [ 'ev_expected_attendees', 'ev_total_speakers', 'ev_total_sessions', 'ev_cme_credit_hours' ];
    foreach ( $num_fields as $f ) {
        if ( isset($_POST[$f]) ) update_post_meta( $post_id, $f, absint($_POST[$f]) );
    }

    /* ── Image / file attachment IDs ─────────────────────── */
    $img_fields = [ 'ev_hero_image', 'ev_banner_image', 'ev_brochure', 'ev_presentation' ];
    foreach ( $img_fields as $f ) {
        if ( isset($_POST[$f]) ) update_post_meta( $post_id, $f, absint($_POST[$f]) );
    }

    /* ── Gallery — uses ev_gallery_ids[] array (one input per image) ── */
    // Each image is a separate hidden input: name="ev_gallery_ids[]"
    // This avoids ALL comma-string stripping issues entirely
    if ( isset( $_POST['ev_gallery_ids'] ) && is_array( $_POST['ev_gallery_ids'] ) ) {
        $gallery_ids_clean = array_values(
            array_filter( array_map( 'absint', $_POST['ev_gallery_ids'] ) )
        );
        update_post_meta( $post_id, 'ev_gallery', $gallery_ids_clean );
    } else {
        // No images submitted (all removed)
        update_post_meta( $post_id, 'ev_gallery', [] );
    }

    /* ── Agenda repeater ─────────────────────────────────── */
    if ( ! empty($_POST['ev_agenda']) && is_array($_POST['ev_agenda']) ) {
        $agenda = [];
        foreach ( $_POST['ev_agenda'] as $row ) {
            $agenda[] = [
                'day_title'           => sanitize_text_field( $row['day_title']           ?? '' ),
                'agenda_date'         => sanitize_text_field( $row['agenda_date']         ?? '' ),
                'session_time'        => sanitize_text_field( $row['session_time']        ?? '' ),
                'session_title'       => sanitize_text_field( $row['session_title']       ?? '' ),
                'session_description' => sanitize_textarea_field( $row['session_description'] ?? '' ),
                'session_speaker'     => sanitize_text_field( $row['session_speaker']     ?? '' ),
                'session_location'    => sanitize_text_field( $row['session_location']    ?? '' ),
            ];
        }
        update_post_meta( $post_id, 'ev_agenda', $agenda );
    } else {
        delete_post_meta( $post_id, 'ev_agenda' );
    }

    /* ── Speakers repeater ───────────────────────────────── */
    if ( ! empty($_POST['ev_speakers']) && is_array($_POST['ev_speakers']) ) {
        $speakers = [];
        foreach ( $_POST['ev_speakers'] as $row ) {
            $speakers[] = [
                'name'           => sanitize_text_field( $row['name']           ?? '' ),
                'designation'    => sanitize_text_field( $row['designation']    ?? '' ),
                'organization'   => sanitize_text_field( $row['organization']   ?? '' ),
                'specialization' => sanitize_text_field( $row['specialization'] ?? '' ),
                'image'          => absint( $row['image'] ?? 0 ),
                'bio'            => sanitize_textarea_field( $row['bio']        ?? '' ),
                'linkedin'       => esc_url_raw( $row['linkedin']               ?? '' ),
                'facebook'       => esc_url_raw( $row['facebook']               ?? '' ),
                'twitter'        => esc_url_raw( $row['twitter']                ?? '' ),
            ];
        }
        update_post_meta( $post_id, 'ev_speakers', $speakers );
    } else {
        delete_post_meta( $post_id, 'ev_speakers' );
    }
}


/* ============================================================
   6. ADMIN ASSETS (CSS + JS)
   ============================================================ */

add_action( 'admin_enqueue_scripts', 'ev_admin_assets' );

function ev_admin_assets( $hook ) {
    global $post_type;
    if ( ! in_array($hook, ['post.php','post-new.php']) || $post_type !== 'event' ) return;

    wp_enqueue_media();

    /* ── CSS ─────────────────────────────────────────────── */
    wp_add_inline_style( 'wp-admin', '
/* Events CPT Admin UI */
.ev-metabox { padding: 8px 4px 4px; }

.ev-grid { display: grid; gap: 16px; margin-bottom: 16px; }
.ev-grid--2 { grid-template-columns: 1fr 1fr; }
.ev-grid--3 { grid-template-columns: 1fr 1fr 1fr; }
.ev-grid--4 { grid-template-columns: 1fr 1fr 1fr 1fr; }
@media(max-width:900px){ .ev-grid--3,.ev-grid--4{ grid-template-columns:1fr 1fr; } }
@media(max-width:600px){ .ev-grid--2,.ev-grid--3,.ev-grid--4{ grid-template-columns:1fr; } }

.ev-field { display:flex; flex-direction:column; gap:5px; margin-bottom:14px; }
.ev-field label { font-weight:600; font-size:11.5px; text-transform:uppercase; letter-spacing:.5px; color:#1d2327; }

.ev-field input[type=text],
.ev-field input[type=url],
.ev-field input[type=number],
.ev-field input[type=date],
.ev-field input[type=time],
.ev-field select,
.ev-field textarea {
  width:100%; box-sizing:border-box;
  border:1px solid #c3c4c7; border-radius:4px;
  padding:8px 10px; font-size:13px; line-height:1.5;
  color:#1d2327; background:#fff;
  transition:border-color .15s,box-shadow .15s;
}
.ev-field input:focus,.ev-field select:focus,.ev-field textarea:focus {
  border-color:#2271b1; outline:none; box-shadow:0 0 0 1px #2271b1;
}
.ev-field textarea { resize:vertical; min-height:70px; }

.ev-field--image .ev-img-preview { margin-bottom:8px; min-height:4px; }
.ev-field--image .ev-img-preview img { max-width:130px; height:80px; object-fit:cover; border-radius:4px; border:1px solid #ddd; display:block; }
.ev-file-name { margin:0 0 8px; font-size:12px; color:#50575e; }

/* Gallery preview */
.ev-gallery-preview { display:flex; flex-wrap:wrap; gap:10px; margin-bottom:12px; min-height:8px; }
.ev-gallery-item { position:relative; }
.ev-gallery-item img { width:80px; height:80px; object-fit:cover; border-radius:4px; border:1px solid #ddd; display:block; }
.ev-gallery-remove { position:absolute; top:-6px; right:-6px; width:20px; height:20px; border-radius:50%; background:#d63638; color:#fff; border:none; cursor:pointer; font-size:11px; line-height:20px; text-align:center; padding:0; }

/* Repeater */
.ev-repeater { margin-top:4px; }
.ev-rep-items { display:flex; flex-direction:column; gap:12px; margin-bottom:14px; }
.ev-rep-row { border:1px solid #c3c4c7; border-radius:6px; background:#f9f9f9; overflow:hidden; }
.ev-rep-header { display:flex; align-items:center; justify-content:space-between; padding:10px 14px; background:#f0f0f1; border-bottom:1px solid #c3c4c7; cursor:pointer; user-select:none; }
.ev-rep-title { font-weight:600; font-size:13px; color:#1d2327; }
.ev-rep-actions { display:flex; gap:8px; align-items:center; }
.ev-rep-toggle { background:none; border:none; font-size:16px; cursor:pointer; color:#50575e; padding:0 4px; line-height:1; }
.ev-rep-remove { background:none; border:1px solid #d63638; color:#d63638; font-size:12px; border-radius:3px; padding:3px 8px; cursor:pointer; }
.ev-rep-remove:hover { background:#d63638; color:#fff; }
.ev-rep-body { padding:16px; }
.ev-rep-body.ev-collapsed { display:none; }
.ev-rep-add { background:#2271b1!important; color:#fff!important; border-color:#2271b1!important; padding:6px 18px!important; border-radius:4px!important; font-size:13px!important; cursor:pointer!important; }
.ev-rep-add:hover { background:#135e96!important; border-color:#135e96!important; }
' );

    /* ── JS ──────────────────────────────────────────────── */

    /* Build row templates for each repeater — passed to JS */
    $tpls = [
        'ev_agenda' => "
          <div class='ev-grid ev-grid--2'>
            <div class='ev-field'><label>Day Title</label>
              <input type='text' name='{{ID}}[{{IDX}}][day_title]' value='' placeholder='e.g. Day 1'></div>
            <div class='ev-field'><label>Agenda Date</label>
              <input type='date' name='{{ID}}[{{IDX}}][agenda_date]' value=''></div>
          </div>
          <div class='ev-grid ev-grid--2'>
            <div class='ev-field'><label>Session Time</label>
              <input type='text' name='{{ID}}[{{IDX}}][session_time]' value='' placeholder='e.g. 09:00 – 10:00 AM'></div>
            <div class='ev-field'><label>Session Location</label>
              <input type='text' name='{{ID}}[{{IDX}}][session_location]' value='' placeholder='e.g. Hall A'></div>
          </div>
          <div class='ev-field'><label>Session Title</label>
            <input type='text' name='{{ID}}[{{IDX}}][session_title]' value='' placeholder='e.g. Keynote: Future of AI'></div>
          <div class='ev-field'><label>Session Description</label>
            <textarea name='{{ID}}[{{IDX}}][session_description]' rows='2'></textarea></div>
          <div class='ev-field'><label>Session Speaker</label>
            <input type='text' name='{{ID}}[{{IDX}}][session_speaker]' value='' placeholder='e.g. Dr. John Smith'></div>",

        'ev_speakers' => "
          <div class='ev-grid ev-grid--2'>
            <div>
              <div class='ev-field'><label>Speaker Name</label>
                <input type='text' name='{{ID}}[{{IDX}}][name]' value='' placeholder='Dr. Jane Smith'></div>
              <div class='ev-field'><label>Designation</label>
                <input type='text' name='{{ID}}[{{IDX}}][designation]' value='' placeholder='e.g. Cardiologist'></div>
              <div class='ev-field'><label>Organization</label>
                <input type='text' name='{{ID}}[{{IDX}}][organization]' value='' placeholder='e.g. Bangkok Hospital'></div>
              <div class='ev-field'><label>Specialization</label>
                <input type='text' name='{{ID}}[{{IDX}}][specialization]' value='' placeholder='e.g. Interventional Cardiology'></div>
            </div>
            <div class='ev-field ev-field--image'><label>Speaker Image</label>
              <div class='ev-img-preview'></div>
              <input type='hidden' name='{{ID}}[{{IDX}}][image]' id='{{ID}}_{{IDX}}_image' value=''>
              <button type='button' class='button ev-media-btn' data-target='{{ID}}_{{IDX}}_image'>Choose Image</button>
            </div>
          </div>
          <div class='ev-field'><label>Speaker Bio</label>
            <textarea name='{{ID}}[{{IDX}}][bio]' rows='3'></textarea></div>
          <div class='ev-grid ev-grid--3'>
            <div class='ev-field'><label>LinkedIn URL</label>
              <input type='url' name='{{ID}}[{{IDX}}][linkedin]' value='' placeholder='https://linkedin.com/in/...'></div>
            <div class='ev-field'><label>Facebook URL</label>
              <input type='url' name='{{ID}}[{{IDX}}][facebook]' value='' placeholder='https://facebook.com/...'></div>
            <div class='ev-field'><label>Twitter / X URL</label>
              <input type='url' name='{{ID}}[{{IDX}}][twitter]' value='' placeholder='https://x.com/...'></div>
          </div>",
    ];

    /* Clean whitespace */
    $clean = [];
    foreach ( $tpls as $k => $t ) {
        $clean[$k] = preg_replace('/\s+/', ' ', trim($t));
    }
    wp_localize_script( 'jquery', 'evRepTpls', $clean );

    wp_add_inline_script( 'jquery', '
(function($){
  "use strict";

  /* ── Media picker ────────────────────────────── */
  $(document).on("click", ".ev-media-btn", function(e){
    e.preventDefault();
    var btn    = $(this);
    var target = btn.data("target");
    var type   = btn.data("type") || "image";

    var frame = wp.media({
      title   : "Select / Upload",
      button  : { text: "Use this" },
      library : { type: type },
      multiple: false
    });

    frame.on("select", function(){
      var att    = frame.state().get("selection").first().toJSON();
      var $input = $("#" + target);
      $input.val(att.id);

      var $field   = btn.closest(".ev-field--image");
      var $preview = $field.find(".ev-img-preview");

      if (type === "image") {
        var url = (att.sizes && att.sizes.thumbnail) ? att.sizes.thumbnail.url : att.url;
        $preview.html("<img src=\"" + url + "\">");
      } else {
        $preview.html("<p class=\"ev-file-name\">&#128206; " + att.filename + "</p>");
      }

      if (!$field.find(".ev-remove-img").length) {
        btn.after("<button type=\"button\" class=\"button ev-remove-img\" data-target=\"" + target + "\">Remove</button>");
      }
    });
    frame.open();
  });

  /* ── Remove image / file ─────────────────────── */
  $(document).on("click", ".ev-remove-img", function(e){
    e.preventDefault();
    var target = $(this).data("target");
    $("#" + target).val("");
    $(this).closest(".ev-field--image").find(".ev-img-preview").html("");
    $(this).remove();
  });

  /* ── Gallery multi-select (individual hidden inputs per image) ── */
  $(document).on("click", ".ev-gallery-add", function(e){
    e.preventDefault();
    var frame = wp.media({ title:"Add Gallery Images", button:{ text:"Add to Gallery" }, multiple:true });
    frame.on("select", function(){
      var selection = frame.state().get("selection");
      selection.each(function(att){
        att = att.toJSON();
        var id  = String(att.id);
        var url = (att.sizes && att.sizes.thumbnail) ? att.sizes.thumbnail.url : att.url;

        // Skip duplicates
        if ( $("#ev_gallery_preview").find("[data-id=\"" + id + "\"]").length ) return;

        // Append preview item + individual hidden input
        $("#ev_gallery_preview").append(
          "<div class=\"ev-gallery-item\" data-id=\"" + id + "\">" +
            "<img src=\"" + url + "\" style=\"width:80px;height:80px;object-fit:cover;border-radius:4px;\">" +
            "<input type=\"hidden\" name=\"ev_gallery_ids[]\" value=\"" + id + "\">" +
            "<button type=\"button\" class=\"ev-gallery-remove\">\u2715</button>" +
          "</div>"
        );
      });
    });
    frame.open();
  });

  $(document).on("click", ".ev-gallery-remove", function(){
    $(this).closest(".ev-gallery-item").remove();
    // The hidden input is inside the item div — removed automatically
  });

  /* ── Repeater: collapse / expand ─────────────── */
  $(document).on("click", ".ev-rep-header", function(e){
    if ($(e.target).closest(".ev-rep-remove").length) return;
    var $body   = $(this).closest(".ev-rep-row").find(".ev-rep-body");
    var $toggle = $(this).find(".ev-rep-toggle");
    $body.toggleClass("ev-collapsed");
    $toggle.text($body.hasClass("ev-collapsed") ? "\u25b8" : "\u25be");
  });

  /* ── Repeater: remove row ─────────────────────── */
  $(document).on("click", ".ev-rep-remove", function(e){
    e.stopPropagation();
    if (!confirm("Remove this item?")) return;
    var $rep = $(this).closest(".ev-repeater");
    $(this).closest(".ev-rep-row").remove();
    evReindex($rep);
  });

  /* ── Repeater: add row (template-based) ─────────── */
  $(document).on("click", ".ev-rep-add", function(){
    var id    = $(this).data("rep");
    var label = $(this).data("label");
    var $list = $(this).closest(".ev-repeater").find(".ev-rep-items");
    var idx   = $list.children(".ev-rep-row").length;

    var tpl = (typeof evRepTpls !== "undefined") ? evRepTpls[id] : null;
    if (!tpl) { alert("Template missing: " + id); return; }

    var inner = tpl.split("{{ID}}").join(id).split("{{IDX}}").join(idx);

    var $row = $(
      "<div class=\"ev-rep-row\">" +
        "<div class=\"ev-rep-header\">" +
          "<span class=\"ev-rep-title\">" + label + " " + (idx+1) + "</span>" +
          "<div class=\"ev-rep-actions\">" +
            "<button type=\"button\" class=\"ev-rep-toggle\">\u25be</button>" +
            "<button type=\"button\" class=\"ev-rep-remove\">\u2715 Remove</button>" +
          "</div>" +
        "</div>" +
        "<div class=\"ev-rep-body\">" + inner + "</div>" +
      "</div>"
    );
    $list.append($row);
    $("html,body").animate({ scrollTop: $row.offset().top - 80 }, 300);
  });

  function evReindex($rep) {
    var label = $rep.find(".ev-rep-add").data("label");
    var id    = $rep.find(".ev-rep-add").data("rep");
    $rep.find(".ev-rep-row").each(function(i){
      $(this).find(".ev-rep-title").text(label + " " + (i+1));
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
' );
}

/* ============================================================
   END OF EVENTS CPT CODE
   ============================================================ */
/* ============================================================
   END OF EVENTS CPT CODE
   ============================================================ */



































?>