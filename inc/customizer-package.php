<?php
/**
 * ============================================================
 *  PACKAGE — Custom Post Type + Metaboxes
 *  Single file — paste into functions.php or use as plugin.
 *
 *  Plugin Name:  Packages CPT
 *  Version:      1.0.0
 *  Author:       USUN Group
 * ============================================================
 */

if ( ! defined( 'ABSPATH' ) ) exit;


/* ============================================================
   1. REGISTER CUSTOM POST TYPE
   ============================================================ */

add_action( 'init', 'pkg_register_post_type' );

/* Flush rewrite rules on activation/theme-switch so CPT URLs resolve */
add_action( 'after_switch_theme', function() {
    pkg_register_post_type();
    flush_rewrite_rules();
} );
register_activation_hook( __FILE__, function() {
    pkg_register_post_type();
    flush_rewrite_rules();
} );

function pkg_register_post_type() {
    register_post_type( 'package', [
        'labels' => [
            'name'               => 'Packages',
            'singular_name'      => 'Package',
            'menu_name'          => 'Packages',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New Package',
            'edit_item'          => 'Edit Package',
            'view_item'          => 'View Package',
            'all_items'          => 'All Packages',
            'search_items'       => 'Search Packages',
            'not_found'          => 'No packages found.',
            'not_found_in_trash' => 'No packages found in Trash.',
            'featured_image'     => 'Package Image',
            'set_featured_image' => 'Set Package Image',
        ],
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => [ 'slug' => 'packages' ],
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-clipboard',
        'supports'           => [ 'title', 'thumbnail', 'excerpt', 'revisions' ],
        'show_in_rest'       => true,
    ] );
}


/* ============================================================
   2. REGISTER METABOXES
   ============================================================ */

add_action( 'add_meta_boxes', 'pkg_register_metaboxes' );

function pkg_register_metaboxes() {
    $boxes = [
        [ 'pkg_basic',    '📋 Package Details',        'pkg_render_basic',    'high'    ],
        [ 'pkg_included', '✅ Package Included',        'pkg_render_included', 'default' ],
        [ 'pkg_excluded', '❌ Package Excluded',        'pkg_render_excluded', 'default' ],
        [ 'pkg_files',    '📎 Package Files & Downloads', 'pkg_render_files', 'default' ],
    ];
    foreach ( $boxes as $b ) {
        add_meta_box( $b[0], $b[1], $b[2], 'package', 'normal', $b[3] );
    }
}


/* ============================================================
   3. FIELD HELPERS
   ============================================================ */

function pkg_nonce() {
    wp_nonce_field( 'pkg_save_meta', 'pkg_nonce' );
}

function pkg_text( $pid, $key, $label, $placeholder = '' ) {
    $v = esc_attr( get_post_meta( $pid, $key, true ) );
    echo "
    <div class='pkg-field'>
        <label for='{$key}'>{$label}</label>
        <input type='text' id='{$key}' name='{$key}' value='{$v}' placeholder='" . esc_attr( $placeholder ) . "'>
    </div>";
}

function pkg_textarea( $pid, $key, $label, $rows = 3, $placeholder = '' ) {
    $v = esc_textarea( get_post_meta( $pid, $key, true ) );
    echo "
    <div class='pkg-field'>
        <label for='{$key}'>{$label}</label>
        <textarea id='{$key}' name='{$key}' rows='{$rows}' placeholder='" . esc_attr( $placeholder ) . "'>{$v}</textarea>
    </div>";
}

function pkg_date( $pid, $key, $label ) {
    $v = esc_attr( get_post_meta( $pid, $key, true ) );
    echo "
    <div class='pkg-field'>
        <label for='{$key}'>{$label}</label>
        <input type='date' id='{$key}' name='{$key}' value='{$v}'>
    </div>";
}


/* ============================================================
   4. REPEATER ROW BUILDERS  (return HTML string for JS templates)
   ============================================================ */

/* Included / Excluded row — both share same structure */
function pkg_item_row( $meta_key, $i, $item ) {
    $img_id    = absint( $item['img_id'] ?? 0 );
    $item_title = esc_attr( $item['title'] ?? '' );
    $thumb_url  = $img_id ? esc_url( wp_get_attachment_image_url( $img_id, 'thumbnail' ) ) : '';
    $ikey       = "{$meta_key}_{$i}_img";

    echo "
    <div class='pkg-rep-row' data-index='{$i}'>
        <div class='pkg-rep-header'>
            <span class='pkg-rep-title'>Item " . ( $i + 1 ) . "</span>
            <div class='pkg-rep-actions'>
                <button type='button' class='pkg-rep-toggle'>▾</button>
                <button type='button' class='pkg-rep-remove'>✕ Remove</button>
            </div>
        </div>
        <div class='pkg-rep-body'>
            <div class='pkg-grid pkg-grid--2'>

                <!-- Image -->
                <div class='pkg-field pkg-field--image'>
                    <label>Image / Icon</label>
                    <div class='pkg-img-preview'>" . ( $thumb_url ? "<img src='{$thumb_url}' alt=''>" : '' ) . "</div>
                    <input type='hidden'
                           name='{$meta_key}[{$i}][img_id]'
                           id='{$ikey}'
                           value='" . esc_attr( $img_id ) . "'>
                    <button type='button' class='button pkg-media-btn' data-target='{$ikey}'>
                        " . ( $img_id ? 'Change Image' : 'Choose Image' ) . "
                    </button>
                    " . ( $img_id ? "<button type='button' class='button pkg-remove-img' data-target='{$ikey}'>Remove</button>" : '' ) . "
                </div>

                <!-- Title -->
                <div class='pkg-field'>
                    <label>Title</label>
                    <input type='text'
                           name='{$meta_key}[{$i}][title]'
                           value='{$item_title}'
                           placeholder='e.g. Accommodation Included'>
                </div>

            </div>
        </div>
    </div>";
}


/* ============================================================
   5. METABOX RENDERERS
   ============================================================ */

/* ── Package Details ──────────────────────────────────────── */
function pkg_render_basic( $post ) {
    pkg_nonce();
    $pid = $post->ID;

    echo "<div class='pkg-metabox'>";

    /* Row 1: Subtitle + Hospital Name */
    echo "<div class='pkg-grid pkg-grid--2'>";
    pkg_text( $pid, 'pkg_subtitle',      'Subtitle',      'e.g. Premium Heart Care Package' );
    pkg_text( $pid, 'pkg_hospital_name', 'Hospital Name', 'e.g. Bangkok Hospital' );
    echo "</div>";

    /* Row 2: Short Description */
    pkg_textarea( $pid, 'pkg_short_description', 'Short Description', 3, 'Brief summary of this package…' );

    /* Row 3: Start Date + End Date + Price */
    echo "<div class='pkg-grid pkg-grid--3'>";
    pkg_date( $pid, 'pkg_start_date', 'Start Date' );
    pkg_date( $pid, 'pkg_end_date',   'End Date'   );
    pkg_text( $pid, 'pkg_price',      'Package Price', 'e.g. $1,299 / THB 45,000 / Free' );
    echo "</div>";

    echo "</div>"; // .pkg-metabox
}

/* ── Package Included Repeater ────────────────────────────── */
function pkg_render_included( $post ) {
    $pid   = $post->ID;
    $items = get_post_meta( $pid, 'pkg_included', true );
    if ( ! is_array( $items ) ) $items = [];

    echo "<div class='pkg-metabox'>";
    echo "<p class='description' style='margin-bottom:12px;color:#6b7280;'>Add what's included in this package — image/icon + title per item.</p>";
    echo "<div class='pkg-rep-items' id='pkg_included_items'>";
    foreach ( $items as $i => $item ) {
        pkg_item_row( 'pkg_included', $i, $item );
    }
    echo "</div>";
    echo "<button type='button' class='button button-primary pkg-rep-add'
            data-rep='pkg_included'
            data-label='Included Item'>+ Add Included Item</button>";
    echo "</div>";
}

/* ── Package Excluded Repeater ────────────────────────────── */
function pkg_render_excluded( $post ) {
    $pid   = $post->ID;
    $items = get_post_meta( $pid, 'pkg_excluded', true );
    if ( ! is_array( $items ) ) $items = [];

    echo "<div class='pkg-metabox'>";
    echo "<p class='description' style='margin-bottom:12px;color:#6b7280;'>Add what's NOT included in this package — image/icon + title per item.</p>";
    echo "<div class='pkg-rep-items' id='pkg_excluded_items'>";
    foreach ( $items as $i => $item ) {
        pkg_item_row( 'pkg_excluded', $i, $item );
    }
    echo "</div>";
    echo "<button type='button' class='button button-primary pkg-rep-add'
            data-rep='pkg_excluded'
            data-label='Excluded Item'>+ Add Excluded Item</button>";
    echo "</div>";
}


/* ── Package Files Repeater ───────────────────────────────── */
function pkg_render_files( $post ) {
    $pid   = $post->ID;
    $items = get_post_meta( $pid, 'pkg_files', true );
    if ( ! is_array( $items ) ) $items = [];

    echo "<div class='pkg-metabox'>";
    echo "<p class='description' style='margin-bottom:12px;color:#6b7280;'>Upload files patients can download — brochures, price lists, consent forms, etc.</p>";
    echo "<div class='pkg-rep-items' id='pkg_files_items'>";

    foreach ( $items as $i => $item ) {
        $file_id   = absint( $item['file_id'] ?? 0 );
        $label     = esc_attr( $item['label'] ?? '' );
        $file_url  = $file_id ? wp_get_attachment_url( $file_id ) : '';
        $file_name = $file_url ? esc_html( basename( $file_url ) ) : '';
        $fkey      = "pkg_files_{$i}_file";

        echo "
        <div class='pkg-rep-row' data-index='{$i}'>
            <div class='pkg-rep-header'>
                <span class='pkg-rep-title'>File " . ( $i + 1 ) . "</span>
                <div class='pkg-rep-actions'>
                    <button type='button' class='pkg-rep-toggle'>▾</button>
                    <button type='button' class='pkg-rep-remove'>✕ Remove</button>
                </div>
            </div>
            <div class='pkg-rep-body'>
                <div class='pkg-grid pkg-grid--2'>

                    <!-- Download Label -->
                    <div class='pkg-field'>
                        <label>Download Label</label>
                        <input type='text'
                               name='pkg_files[{$i}][label]'
                               value='{$label}'
                               placeholder='e.g. Package Brochure PDF'>
                    </div>

                    <!-- File Upload -->
                    <div class='pkg-field pkg-field--file'>
                        <label>File</label>
                        <div class='pkg-file-preview' id='{$fkey}_preview'>"
                        . ( $file_name ? "<p class='pkg-file-name'>&#128206; {$file_name}</p>" : '' ) .
                        "</div>
                        <input type='hidden'
                               name='pkg_files[{$i}][file_id]'
                               id='{$fkey}'
                               value='" . esc_attr( $file_id ) . "'>
                        <div style='display:flex;gap:8px;align-items:center;flex-wrap:wrap;'>
                            <button type='button' class='button pkg-file-btn' data-target='{$fkey}'>
                                " . ( $file_id ? '&#128196; Change File' : '&#8613; Upload File' ) . "
                            </button>"
                        . ( $file_id ? "<button type='button' class='button pkg-remove-file' data-target='{$fkey}'>Remove</button>" : '' ) .
                        "</div>
                    </div>

                </div>
            </div>
        </div>";
    }

    echo "</div>"; // .pkg-rep-items
    echo "<button type='button' class='button button-primary pkg-rep-add'
            data-rep='pkg_files'
            data-label='File'>+ Add File</button>";
    echo "</div>"; // .pkg-metabox
}


/* ============================================================
   6. SAVE META
   ============================================================ */

add_action( 'save_post_package', 'pkg_save_meta', 10, 2 );

function pkg_save_meta( $post_id, $post ) {
    if ( ! isset( $_POST['pkg_nonce'] ) )                              return;
    if ( ! wp_verify_nonce( $_POST['pkg_nonce'], 'pkg_save_meta' ) )  return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )              return;
    if ( ! current_user_can( 'edit_post', $post_id ) )                return;

    /* ── Text fields ─────────────────────────────────────── */
    $text_fields = [
        'pkg_subtitle',
        'pkg_hospital_name',
        'pkg_price',
        'pkg_start_date',
        'pkg_end_date',
    ];
    foreach ( $text_fields as $f ) {
        if ( isset( $_POST[ $f ] ) ) {
            update_post_meta( $post_id, $f, sanitize_text_field( $_POST[ $f ] ) );
        }
    }

    /* ── Textarea ────────────────────────────────────────── */
    if ( isset( $_POST['pkg_short_description'] ) ) {
        update_post_meta( $post_id, 'pkg_short_description', sanitize_textarea_field( $_POST['pkg_short_description'] ) );
    }

    /* ── Included repeater ───────────────────────────────── */
    if ( ! empty( $_POST['pkg_included'] ) && is_array( $_POST['pkg_included'] ) ) {
        $clean = [];
        foreach ( $_POST['pkg_included'] as $row ) {
            $img_id = absint( $row['img_id'] ?? 0 );
            $title  = sanitize_text_field( $row['title'] ?? '' );
            if ( $img_id || $title ) {
                $clean[] = [ 'img_id' => $img_id, 'title' => $title ];
            }
        }
        update_post_meta( $post_id, 'pkg_included', $clean );
    } else {
        delete_post_meta( $post_id, 'pkg_included' );
    }

    /* ── Excluded repeater ───────────────────────────────── */
    if ( ! empty( $_POST['pkg_excluded'] ) && is_array( $_POST['pkg_excluded'] ) ) {
        $clean = [];
        foreach ( $_POST['pkg_excluded'] as $row ) {
            $img_id = absint( $row['img_id'] ?? 0 );
            $title  = sanitize_text_field( $row['title'] ?? '' );
            if ( $img_id || $title ) {
                $clean[] = [ 'img_id' => $img_id, 'title' => $title ];
            }
        }
        update_post_meta( $post_id, 'pkg_excluded', $clean );
    } else {
        delete_post_meta( $post_id, 'pkg_excluded' );
    }

    /* ── Files repeater ──────────────────────────────────── */
    if ( ! empty( $_POST['pkg_files'] ) && is_array( $_POST['pkg_files'] ) ) {
        $clean = [];
        foreach ( $_POST['pkg_files'] as $row ) {
            $file_id = absint( $row['file_id'] ?? 0 );
            $label   = sanitize_text_field( $row['label'] ?? '' );
            if ( $file_id || $label ) {
                $clean[] = [ 'file_id' => $file_id, 'label' => $label ];
            }
        }
        update_post_meta( $post_id, 'pkg_files', $clean );
    } else {
        delete_post_meta( $post_id, 'pkg_files' );
    }
}


/* ============================================================
   7. ADMIN ASSETS
   ============================================================ */

add_action( 'admin_enqueue_scripts', 'pkg_admin_assets' );

function pkg_admin_assets( $hook ) {
    global $post_type;
    if ( ! in_array( $hook, [ 'post.php', 'post-new.php' ] ) || $post_type !== 'package' ) return;

    wp_enqueue_media();

    /* ── CSS ──────────────────────────────────────────────── */
    wp_add_inline_style( 'wp-admin', '
/* Package CPT Admin UI */
.pkg-metabox { padding: 8px 4px 4px; }

.pkg-grid { display: grid; gap: 16px; margin-bottom: 16px; }
.pkg-grid--2 { grid-template-columns: 1fr 1fr; }
.pkg-grid--3 { grid-template-columns: 1fr 1fr 1fr; }
@media(max-width:900px){ .pkg-grid--2,.pkg-grid--3{ grid-template-columns:1fr 1fr; } }
@media(max-width:600px){ .pkg-grid--2,.pkg-grid--3{ grid-template-columns:1fr; } }

/* Field */
.pkg-field { display:flex; flex-direction:column; gap:5px; margin-bottom:14px; }
.pkg-field label {
    font-weight:700; font-size:11px; text-transform:uppercase;
    letter-spacing:.6px; color:#1d2327;
}
.pkg-field input[type=text],
.pkg-field input[type=date],
.pkg-field select,
.pkg-field textarea {
    width:100%; box-sizing:border-box;
    border:1px solid #c3c4c7; border-radius:4px;
    padding:9px 11px; font-size:13px; line-height:1.5;
    color:#1d2327; background:#fff;
    transition:border-color .15s, box-shadow .15s;
}
.pkg-field input:focus,
.pkg-field select:focus,
.pkg-field textarea:focus {
    border-color:#2271b1; outline:none;
    box-shadow:0 0 0 1px #2271b1;
}
.pkg-field textarea { resize:vertical; min-height:80px; }

/* Image field */
.pkg-field--image { gap:8px; }
.pkg-img-preview { min-height:4px; margin-bottom:4px; }
.pkg-img-preview img {
    width:80px; height:80px; object-fit:cover;
    border-radius:6px; border:1px solid #ddd; display:block;
}

/* Repeater */
.pkg-rep-items { display:flex; flex-direction:column; gap:10px; margin-bottom:14px; }

.pkg-rep-row {
    border:1px solid #c3c4c7; border-radius:6px;
    background:#f9f9f9; overflow:hidden;
}
.pkg-rep-header {
    display:flex; align-items:center; justify-content:space-between;
    padding:10px 14px; background:#f0f0f1;
    border-bottom:1px solid #c3c4c7;
    cursor:pointer; user-select:none;
}
.pkg-rep-title { font-weight:700; font-size:13px; color:#1d2327; }
.pkg-rep-actions { display:flex; gap:8px; align-items:center; }
.pkg-rep-toggle {
    background:none; border:none; font-size:16px;
    cursor:pointer; color:#50575e; padding:0 4px; line-height:1;
}
.pkg-rep-remove {
    background:none; border:1px solid #d63638;
    color:#d63638; font-size:12px; border-radius:3px;
    padding:3px 8px; cursor:pointer;
}
.pkg-rep-remove:hover { background:#d63638; color:#fff; }
.pkg-rep-body { padding:16px; }
.pkg-rep-body.pkg-collapsed { display:none; }

/* File field */
.pkg-field--file { gap:8px; }
.pkg-file-preview { min-height:4px; }
.pkg-file-name {
    margin:0 0 6px; font-size:12px; color:#1d6fa4;
    font-weight:600; display:flex; align-items:center; gap:4px;
}
button.pkg-file-btn.button {
    background:#f0f6fc !important; border-color:#2271b1 !important;
    color:#2271b1 !important; font-size:12px !important;
}
button.pkg-file-btn.button:hover {
    background:#2271b1 !important; color:#fff !important;
}
button.pkg-remove-file.button {
    background:none !important; border-color:#d63638 !important;
    color:#d63638 !important; font-size:12px !important;
}
button.pkg-remove-file.button:hover { background:#d63638 !important; color:#fff !important; }

/* Add button */
.pkg-rep-add {
    background:#2271b1 !important; color:#fff !important;
    border-color:#2271b1 !important;
    padding:7px 18px !important; border-radius:4px !important;
    font-size:13px !important; cursor:pointer !important;
}
.pkg-rep-add:hover { background:#135e96 !important; border-color:#135e96 !important; }
' );

    /* ── JS Templates (passed to JS for new rows) ─────────── */
    $tpls = [
        'pkg_included' => pkg_row_template( 'pkg_included' ),
        'pkg_excluded' => pkg_row_template( 'pkg_excluded' ),
        'pkg_files'    => pkg_file_row_template(),
    ];

    // Minify whitespace so it's safe inside a JS string
    $clean = [];
    foreach ( $tpls as $k => $t ) {
        $clean[ $k ] = preg_replace( '/\s+/', ' ', trim( $t ) );
    }
    wp_localize_script( 'jquery', 'pkgRepTpls', $clean );

    /* ── JS ───────────────────────────────────────────────── */
    wp_add_inline_script( 'jquery', '
(function($){
  "use strict";

  /* ── Media picker ────────────────────────────── */
  $(document).on("click", ".pkg-media-btn", function(e){
    e.preventDefault();
    var btn    = $(this);
    var target = btn.data("target");

    var frame = wp.media({
      title   : "Select Image",
      button  : { text: "Use this image" },
      library : { type: "image" },
      multiple: false
    });

    frame.on("select", function(){
      var att  = frame.state().get("selection").first().toJSON();
      var url  = (att.sizes && att.sizes.thumbnail) ? att.sizes.thumbnail.url : att.url;

      $("#" + target).val(att.id);
      btn.closest(".pkg-field--image")
         .find(".pkg-img-preview")
         .html("<img src=\\"" + url + "\\" alt=\\"\\">");
      btn.text("Change Image");

      if (!btn.siblings(".pkg-remove-img").length) {
        btn.after("<button type=\\"button\\" class=\\"button pkg-remove-img\\" data-target=\\"" + target + "\\">Remove</button>");
      }
    });
    frame.open();
  });

  /* ── File upload (PDF / any) ────────────────── */
  $(document).on("click", ".pkg-file-btn", function(e){
    e.preventDefault();
    var btn    = $(this);
    var target = btn.data("target");

    var frame = wp.media({
      title   : "Select File",
      button  : { text: "Use this file" },
      multiple: false
    });

    frame.on("select", function(){
      var att      = frame.state().get("selection").first().toJSON();
      var filename = att.filename || att.url.split("/").pop();

      $("#" + target).val(att.id);
      btn.closest(".pkg-field--file")
         .find(".pkg-file-preview")
         .html("<p class=\"pkg-file-name\">&#128206; " + filename + "</p>");
      btn.html("&#128196; Change File");

      if (!btn.siblings(".pkg-remove-file").length) {
        btn.after("<button type=\"button\" class=\"button pkg-remove-file\" data-target=\"" + target + "\">Remove</button>");
      }
    });
    frame.open();
  });

  /* ── Remove file ─────────────────────────────── */
  $(document).on("click", ".pkg-remove-file", function(e){
    e.preventDefault();
    var target = $(this).data("target");
    $("#" + target).val("");
    $(this).closest(".pkg-field--file").find(".pkg-file-preview").html("");
    $(this).prev(".pkg-file-btn").html("&#8613; Upload File");
    $(this).remove();
  });

  /* ── Remove image ────────────────────────────── */
  $(document).on("click", ".pkg-remove-img", function(e){
    e.preventDefault();
    var target = $(this).data("target");
    $("#" + target).val("");
    $(this).closest(".pkg-field--image").find(".pkg-img-preview").html("");
    $(this).prev(".pkg-media-btn").text("Choose Image");
    $(this).remove();
  });

  /* ── Toggle collapse ─────────────────────────── */
  $(document).on("click", ".pkg-rep-header", function(e){
    if ($(e.target).closest(".pkg-rep-remove").length) return;
    var $body   = $(this).closest(".pkg-rep-row").find(".pkg-rep-body");
    var $toggle = $(this).find(".pkg-rep-toggle");
    $body.toggleClass("pkg-collapsed");
    $toggle.text($body.hasClass("pkg-collapsed") ? "▸" : "▾");
  });

  /* ── Remove row ──────────────────────────────── */
  $(document).on("click", ".pkg-rep-remove", function(e){
    e.stopPropagation();
    if (!confirm("Remove this item?")) return;
    var $list = $(this).closest(".pkg-rep-items");
    $(this).closest(".pkg-rep-row").remove();
    pkgReindex($list);
  });

  /* ── Add row (template-based — works with 0 existing rows) ── */
  $(document).on("click", ".pkg-rep-add", function(){
    var rep   = $(this).data("rep");
    var label = $(this).data("label");
    var $list = $("#" + rep + "_items");
    var idx   = $list.children(".pkg-rep-row").length;

    var tpl = (typeof pkgRepTpls !== "undefined") ? pkgRepTpls[rep] : null;
    if (!tpl) { alert("Template missing: " + rep); return; }

    // Replace placeholders
    var inner = tpl.split("{{REP}}").join(rep).split("{{IDX}}").join(idx).split("{{NUM}}").join(idx + 1);

    $list.append(inner);
    $("html,body").animate({ scrollTop: $list.children(".pkg-rep-row").last().offset().top - 80 }, 250);
  });

  /* ── Re-index after remove ───────────────────── */
  function pkgReindex($list) {
    $list.children(".pkg-rep-row").each(function(i){
      $(this).find(".pkg-rep-title").text("Item " + (i + 1));
      $(this).find("[name]").each(function(){
        $(this).attr("name", $(this).attr("name").replace(/\[\d+\]/, "[" + i + "]"));
      });
      // Re-ID the hidden input and data-target buttons
      $(this).find("[id]").each(function(){
        var oldId = $(this).attr("id");
        var newId = oldId.replace(/_\d+_img$/, "_" + i + "_img");
        $(this).attr("id", newId);
      });
      $(this).find("[data-target]").each(function(){
        var t = $(this).attr("data-target");
        // Update both image and file targets
        t = t.replace(/_\d+_img$/, "_" + i + "_img");
        t = t.replace(/_\d+_file$/, "_" + i + "_file");
        $(this).attr("data-target", t);
      });
      // Re-ID file hidden inputs
      $(this).find("[id]").each(function(){
        var oldId = $(this).attr("id");
        var newId = oldId.replace(/_\d+_file$/, "_" + i + "_file");
        if (newId !== oldId) $(this).attr("id", newId);
      });
    });
  }

}(jQuery));
' );
}


/* ── Row HTML template for JS (placeholders: {{REP}}, {{IDX}}, {{NUM}}) ── */
function pkg_row_template( $rep ) {
    return "
    <div class='pkg-rep-row' data-index='{{IDX}}'>
        <div class='pkg-rep-header'>
            <span class='pkg-rep-title'>Item {{NUM}}</span>
            <div class='pkg-rep-actions'>
                <button type='button' class='pkg-rep-toggle'>▾</button>
                <button type='button' class='pkg-rep-remove'>✕ Remove</button>
            </div>
        </div>
        <div class='pkg-rep-body'>
            <div class='pkg-grid pkg-grid--2'>
                <div class='pkg-field pkg-field--image'>
                    <label>Image / Icon</label>
                    <div class='pkg-img-preview'></div>
                    <input type='hidden'
                           name='{{REP}}[{{IDX}}][img_id]'
                           id='{{REP}}_{{IDX}}_img'
                           value=''>
                    <button type='button' class='button pkg-media-btn'
                            data-target='{{REP}}_{{IDX}}_img'>Choose Image</button>
                </div>
                <div class='pkg-field'>
                    <label>Title</label>
                    <input type='text'
                           name='{{REP}}[{{IDX}}][title]'
                           value=''
                           placeholder='e.g. Accommodation Included'>
                </div>
            </div>
        </div>
    </div>";
}

/* ── File row HTML template ─────────────────────────────── */
function pkg_file_row_template() {
    return "
    <div class='pkg-rep-row' data-index='{{IDX}}'>
        <div class='pkg-rep-header'>
            <span class='pkg-rep-title'>File {{NUM}}</span>
            <div class='pkg-rep-actions'>
                <button type='button' class='pkg-rep-toggle'>▾</button>
                <button type='button' class='pkg-rep-remove'>✕ Remove</button>
            </div>
        </div>
        <div class='pkg-rep-body'>
            <div class='pkg-grid pkg-grid--2'>
                <div class='pkg-field'>
                    <label>Download Label</label>
                    <input type='text'
                           name='pkg_files[{{IDX}}][label]'
                           value=''
                           placeholder='e.g. Package Brochure PDF'>
                </div>
                <div class='pkg-field pkg-field--file'>
                    <label>File</label>
                    <div class='pkg-file-preview' id='pkg_files_{{IDX}}_file_preview'></div>
                    <input type='hidden'
                           name='pkg_files[{{IDX}}][file_id]'
                           id='pkg_files_{{IDX}}_file'
                           value=''>
                    <div style='display:flex;gap:8px;align-items:center;flex-wrap:wrap;'>
                        <button type='button' class='button pkg-file-btn'
                                data-target='pkg_files_{{IDX}}_file'>&#8613; Upload File</button>
                    </div>
                </div>
            </div>
        </div>
    </div>";
}


/* ============================================================
   8. AJAX — REGISTRATION FORM HANDLER
   ============================================================ */

add_action( 'wp_ajax_pkg_register',        'pkg_handle_registration' );
add_action( 'wp_ajax_nopriv_pkg_register', 'pkg_handle_registration' );

function pkg_handle_registration() {
    if ( ! isset($_POST['nonce']) || ! wp_verify_nonce($_POST['nonce'], 'pkg_register') ) {
        wp_send_json_error(['message' => 'Invalid request.']);
    }

    $first_name  = sanitize_text_field($_POST['first_name']  ?? '');
    $last_name   = sanitize_text_field($_POST['last_name']   ?? '');
    $email       = sanitize_email($_POST['email']            ?? '');
    $phone       = sanitize_text_field($_POST['phone']       ?? '');
    $nationality = sanitize_text_field($_POST['nationality'] ?? '');
    $travel_date = sanitize_text_field($_POST['travel_date'] ?? '');
    $patients    = sanitize_text_field($_POST['patients']    ?? '1');
    $message     = sanitize_textarea_field($_POST['message'] ?? '');
    $pkg_title   = sanitize_text_field($_POST['pkg_title']   ?? '');
    $pkg_id      = absint($_POST['pkg_id'] ?? 0);

    if ( ! $first_name || ! $email || ! $phone ) {
        wp_send_json_error(['message' => 'Required fields missing.']);
    }

    /* ── Email to admin ───────────────────────────────────── */
    $to      = get_option('admin_email');
    $subject = "New Package Registration: {$pkg_title}";
    $body    = "
Package: {$pkg_title} (ID: {$pkg_id})

--- Patient Details ---
Name:         {$first_name} {$last_name}
Email:        {$email}
Phone:        {$phone}
Nationality:  {$nationality}
Travel Date:  {$travel_date}
Patients:     {$patients}

--- Message ---
{$message}

Submitted: " . current_time('mysql') . "
";
    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        "Reply-To: {$first_name} {$last_name} <{$email}>",
    ];

    wp_mail($to, $subject, $body, $headers);

    /* ── Auto-reply to patient ────────────────────────────── */
    if ($email) {
        $reply_subject = "Your Registration for {$pkg_title} is Confirmed";
        $reply_body    = "Dear {$first_name},

Thank you for registering for the {$pkg_title} package.

We have received your enquiry and our team will contact you within 24 hours to discuss the details and next steps.

Your Registration Summary:
- Package: {$pkg_title}
- Travel Date: {$travel_date}
- Number of Patients: {$patients}

If you have any urgent questions, please do not hesitate to contact us.

Best regards,
" . get_bloginfo('name') . "
" . home_url();

        wp_mail($email, $reply_subject, $reply_body);
    }

    /* ── Save as post meta / custom table (optional) ─────── */
    // Saved as a log under the package post
    $registrations = get_post_meta($pkg_id, '_pkg_registrations', true);
    if (!is_array($registrations)) $registrations = [];
    $registrations[] = [
        'name'        => "{$first_name} {$last_name}",
        'email'       => $email,
        'phone'       => $phone,
        'nationality' => $nationality,
        'travel_date' => $travel_date,
        'patients'    => $patients,
        'message'     => $message,
        'submitted'   => current_time('mysql'),
    ];
    update_post_meta($pkg_id, '_pkg_registrations', $registrations);

    wp_send_json_success(['message' => 'Registration submitted successfully.']);
}


/* ============================================================
   END OF PACKAGE CPT CODE
   ============================================================ */
   
   
   
   ?>