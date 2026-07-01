<?php
if ( ! defined( 'ABSPATH' ) ) exit;

require get_template_directory() . '/inc/customizer-about.php';
require get_template_directory() . '/inc/customizer-contact.php';
require get_template_directory() . '/inc/customizer-doctor.php';
require get_template_directory() . '/inc/customizer-hospital.php';
require get_template_directory() . '/inc/customizer-package.php';

require get_template_directory() . '/inc/pkg-registrations.php';
require get_template_directory() . '/inc/customizer-appointment.php';
require get_template_directory() . '/inc/doctor-appointment.php';
require get_template_directory() . '/inc/service-cpt.php';
require get_template_directory() . '/inc/service_query.php';


require get_template_directory() . '/inc/customizer-event.php';
require get_template_directory() . '/inc/customizer-patient-stories.php';
require get_template_directory() . '/inc/customizer-footer.php';

function sinomedics_enqueue_assets() {

    /* =====================
       GOOGLE FONTS
    ====================== */
    wp_enqueue_style(
        'google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Outfit:wght@100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap',
        [],
        null
    );
	
	   wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
        [],
        '6.4.0'
    );


    /* =====================
       BOOTSTRAP CSS
    ====================== */
    wp_enqueue_style(
        'bootstrap-css',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css',
        [],
        '5.3.0'
    );

    /* =====================
       AOS CSS
    ====================== */
    wp_enqueue_style(
        'aos-css',
        'https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css',
        [],
        '2.3.4'
    );

    /* =====================
       SWIPER CSS
    ====================== */
    wp_enqueue_style(
        'swiper-css',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
        [],
        '11.0.0'
    );

    /* =====================
       BOOTSTRAP ICONS
    ====================== */
    wp_enqueue_style(
        'bootstrap-icons',
        'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css',
        [],
        '1.11.3'
    );

    /* =====================
       MAIN STYLE
    ====================== */
    wp_enqueue_style(
        'theme-style',
        get_template_directory_uri() . '/assets/css/style.css',
        [],
        file_exists(get_template_directory() . '/assets/css/style.css')
            ? filemtime(get_template_directory() . '/assets/css/style.css')
            : null
    );

    /* =====================
       BOOTSTRAP JS
    ====================== */
    wp_enqueue_script(
        'bootstrap-js',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js',
        [],
        '5.3.0',
        true
    );

    /* =====================
       AOS JS
    ====================== */
    wp_enqueue_script(
        'aos-js',
        'https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js',
        [],
        '2.3.4',
        true
    );
// 	fontawesome js
	  wp_enqueue_script(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js',
        [],
        '6.4.0',
        true
    );
    wp_enqueue_script(
        'swiper-js',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
        array(),
        null,
        true
    );
	

    /* =====================
       MAIN JS
    ====================== */
    wp_enqueue_script(
        'theme-main-js',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        file_exists(get_template_directory() . '/assets/js/main.js')
            ? filemtime(get_template_directory() . '/assets/js/main.js')
            : null,
        true
    );

    /* =====================
       CHATBOT JS
    ====================== */
    wp_enqueue_script(
        'chatbot-js',
        get_template_directory_uri() . '/assets/js/chatbot.js',
        [],
        file_exists(get_template_directory() . '/assets/js/chatbot.js')
            ? filemtime(get_template_directory() . '/assets/js/chatbot.js')
            : null,
        true
    );
}

add_action('wp_enqueue_scripts', 'sinomedics_enqueue_assets');



function sinomedics_setup_theme() {
    // Add support for dynamic title tags
    add_theme_support('title-tag');

    // Add support for post thumbnails (featured images)
    add_theme_support('post-thumbnails');

    // logo support
    add_theme_support('custom-logo', [
        'height' => 60,
        'width' => 200,
        'flex-height' => true,
        'flex-width' => true,
    ]);

   

}

/*
|--------------------------------------------------------------------------
| Register Menus
|--------------------------------------------------------------------------
*/

function sinomedics_register_menus() {

    register_nav_menus(array(

        'primary_menu' => __('Primary Menu', 'sinomedics'),

        'mobile_menu'  => __('Mobile Menu', 'sinomedics')

    ));

}

add_action('after_setup_theme', 'sinomedics_register_menus');

add_action('after_setup_theme', 'sinomedics_setup_theme');

// footer customizer
function sinomedics_footer_customizer($wp_customize) {

    /* =========================
       MAIN PANEL
    ========================= */
    $wp_customize->add_panel('footer_panel', [
        'title'    => __('Footer Section', 'sinomedics'),
        'priority' => 130,
    ]);

    /* =========================
       BRAND SECTION
    ========================= */
    $wp_customize->add_section('footer_brand_section', [
        'title' => __('Brand Info', 'sinomedics'),
        'panel' => 'footer_panel',
    ]);

    $wp_customize->add_setting('footer_brand_name');
    $wp_customize->add_control('footer_brand_name', [
        'label' => 'Brand Name',
        'section' => 'footer_brand_section',
        'type' => 'text',
    ]);

    $wp_customize->add_setting('footer_brand_sub');
    $wp_customize->add_control('footer_brand_sub', [
        'label' => 'Brand Subtitle',
        'section' => 'footer_brand_section',
        'type' => 'text',
    ]);

    $wp_customize->add_setting('footer_description');
    $wp_customize->add_control('footer_description', [
        'label' => 'Description',
        'section' => 'footer_brand_section',
        'type' => 'textarea',
    ]);


    /* =========================
       SERVICES MENU
    ========================= */
    $wp_customize->add_section('footer_services_section', [
        'title' => __('Services Links', 'sinomedics'),
        'panel' => 'footer_panel',
    ]);

    for ($i = 1; $i <= 6; $i++) {
        $wp_customize->add_setting("footer_service_$i");
        $wp_customize->add_control("footer_service_$i", [
            'label' => "Service $i (URL|Text)",
            'section' => 'footer_services_section',
            'type' => 'text',
        ]);
    }


    /* =========================
       EXPLORE MENU
    ========================= */
    $wp_customize->add_section('footer_explore_section', [
        'title' => __('Explore Links', 'sinomedics'),
        'panel' => 'footer_panel',
    ]);

    for ($i = 1; $i <= 6; $i++) {
        $wp_customize->add_setting("footer_explore_$i");
        $wp_customize->add_control("footer_explore_$i", [
            'label' => "Explore $i (URL|Text)",
            'section' => 'footer_explore_section',
            'type' => 'text',
        ]);
    }


    /* =========================
       SOCIAL LINKS
    ========================= */
    $wp_customize->add_section('footer_social_section', [
        'title' => __('Social Links', 'sinomedics'),
        'panel' => 'footer_panel',
    ]);

    $socials = ['facebook', 'twitter', 'linkedin', 'whatsapp', 'youtube'];

    foreach ($socials as $social) {
        $wp_customize->add_setting("footer_social_$social");
        $wp_customize->add_control("footer_social_$social", [
            'label' => ucfirst($social) . ' URL',
            'section' => 'footer_social_section',
            'type' => 'text',
        ]);
    }


    /* =========================
       CONTACT
    ========================= */
    $wp_customize->add_section('footer_contact_section', [
        'title' => __('Contact Info', 'sinomedics'),
        'panel' => 'footer_panel',
    ]);

    $wp_customize->add_setting('footer_address');
    $wp_customize->add_control('footer_address', [
        'label' => 'Address',
        'section' => 'footer_contact_section',
        'type' => 'textarea',
    ]);

    $wp_customize->add_setting('footer_phone');
    $wp_customize->add_control('footer_phone', [
        'label' => 'Phone',
        'section' => 'footer_contact_section',
        'type' => 'textarea',
    ]);

    $wp_customize->add_setting('footer_email');
    $wp_customize->add_control('footer_email', [
        'label' => 'Email',
        'section' => 'footer_contact_section',
        'type' => 'textarea',
    ]);

    $wp_customize->add_setting('footer_whatsapp');
    $wp_customize->add_control('footer_whatsapp', [
        'label' => 'WhatsApp',
        'section' => 'footer_contact_section',
        'type' => 'text',
    ]);


    /* =========================
       COPYRIGHT
    ========================= */
    $wp_customize->add_section('footer_bottom_section', [
        'title' => __('Bottom', 'sinomedics'),
        'panel' => 'footer_panel',
    ]);

    $wp_customize->add_setting('footer_copyright');
    $wp_customize->add_control('footer_copyright', [
        'label' => 'Copyright Text',
        'section' => 'footer_bottom_section',
        'type' => 'text',
    ]);
}

add_action('customize_register', 'sinomedics_footer_customizer');


// hero section customizer


function sinomedics_hero_section_customizer($wp_customize)
{

    $wp_customize->add_section('sinomedics_hero_section', array(
        'title'       => __('Hero Section', 'sinomedics'),
        'priority'    => 20,
    ));

    /*
    |--------------------------------------------------------------------------
    | Badge
    |--------------------------------------------------------------------------
    */

    $wp_customize->add_setting('hero_badge_text', array(
        'default' => 'Trusted by 15,000+ Patients from 40+ Countries',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('hero_badge_text', array(
        'label' => 'Badge Text',
        'section' => 'sinomedics_hero_section',
        'type' => 'text',
    ));

    /*
    |--------------------------------------------------------------------------
    | Hero Title
    |--------------------------------------------------------------------------
    */

    $wp_customize->add_setting('hero_title_line1', array(
        'default' => 'World-Class',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('hero_title_line1', array(
        'label' => 'Title Line 1',
        'section' => 'sinomedics_hero_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('hero_title_accent', array(
        'default' => 'Medical Care',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('hero_title_accent', array(
        'label' => 'Accent Title',
        'section' => 'sinomedics_hero_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('hero_title_line2', array(
        'default' => 'in China, Simplified',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('hero_title_line2', array(
        'label' => 'Title Line 2',
        'section' => 'sinomedics_hero_section',
        'type' => 'text',
    ));

    /*
    |--------------------------------------------------------------------------
    | Description
    |--------------------------------------------------------------------------
    */

    $wp_customize->add_setting('hero_description', array(
        'default' => 'SinoMedics connects you with leading Chinese hospitals and specialists — from consultation to recovery. Expert guidance, full coordination, peace of mind.',
        'sanitize_callback' => 'wp_kses_post',
    ));

    $wp_customize->add_control('hero_description', array(
        'label' => 'Description',
        'section' => 'sinomedics_hero_section',
        'type' => 'textarea',
    ));

    /*
    |--------------------------------------------------------------------------
    | Button 1
    |--------------------------------------------------------------------------
    */

    $wp_customize->add_setting('hero_btn1_text', array(
        'default' => 'Book Free Consultation',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('hero_btn1_text', array(
        'label' => 'Primary Button Text',
        'section' => 'sinomedics_hero_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('hero_btn1_url', array(
        'default' => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control('hero_btn1_url', array(
        'label' => 'Primary Button URL',
        'section' => 'sinomedics_hero_section',
        'type' => 'url',
    ));

    /*
    |--------------------------------------------------------------------------
    | Button 2
    |--------------------------------------------------------------------------
    */

    $wp_customize->add_setting('hero_btn2_text', array(
        'default' => 'Explore Hospitals',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('hero_btn2_text', array(
        'label' => 'Secondary Button Text',
        'section' => 'sinomedics_hero_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('hero_btn2_url', array(
        'default' => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control('hero_btn2_url', array(
        'label' => 'Secondary Button URL',
        'section' => 'sinomedics_hero_section',
        'type' => 'url',
    ));

    /*
    |--------------------------------------------------------------------------
    | Stats 1
    |--------------------------------------------------------------------------
    */

    for ($i = 1; $i <= 4; $i++) {

        $wp_customize->add_setting("hero_stat_number_$i", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));

        $wp_customize->add_control("hero_stat_number_$i", array(
            'label' => "Stat {$i} Number",
            'section' => 'sinomedics_hero_section',
            'type' => 'text',
        ));

        $wp_customize->add_setting("hero_stat_label_$i", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));

        $wp_customize->add_control("hero_stat_label_$i", array(
            'label' => "Stat {$i} Label",
            'section' => 'sinomedics_hero_section',
            'type' => 'text',
        ));
    }

}

add_action('customize_register', 'sinomedics_hero_section_customizer');





function sinomedics_topbar_customizer($wp_customize){

    $wp_customize->add_section('sinomedics_topbar_section', array(
        'title'    => __('Header Topbar', 'sinomedics'),
        'priority' => 10,
    ));

    /*
    ==========================
    Contact Information
    ==========================
    */

    $fields = array(

        'topbar_phone' => array(
            'label'   => 'Phone Number',
            'default' => '+880 123 456 7890'
        ),

        'topbar_email' => array(
            'label'   => 'Email Address',
            'default' => 'info@sinomedics.com'
        ),

        'topbar_location_text' => array(
            'label'   => 'Location Text',
            'default' => 'Dhaka, Bangladesh'
        ),

        'topbar_location_url' => array(
            'label'   => 'Location URL',
            'default' => 'https://maps.google.com'
        ),

        'topbar_whatsapp_url' => array(
            'label'   => 'WhatsApp URL',
            'default' => 'https://wa.me/8801234567890'
        ),

        'topbar_facebook_url' => array(
            'label'   => 'Facebook URL',
            'default' => 'https://facebook.com'
        ),

        'topbar_instagram_url' => array(
            'label'   => 'Instagram URL',
            'default' => 'https://instagram.com'
        ),
        'topbar_youtube_url' => array(
            'label'   => 'YouTube URL',
            'default' => 'https://youtube.com'
        ),

    );

    foreach($fields as $setting => $field){

        $wp_customize->add_setting($setting, array(
            'default' => $field['default'],
            'sanitize_callback' => 'sanitize_text_field'
        ));

        $wp_customize->add_control($setting, array(
            'label'   => $field['label'],
            'section' => 'sinomedics_topbar_section',
            'type'    => 'text'
        ));

    }

}
add_action('customize_register', 'sinomedics_topbar_customizer');



add_action('customize_register', 'sinomedics_services_header_customizer');

// services section header customizer

function sinomedics_services_header_customizer($wp_customize){

    $wp_customize->add_section('sinomedics_services_section', array(
        'title'       => __('Services Section', 'sinomedics'),
        'priority'    => 30,
        'description' => __('Manage Services Section Header', 'sinomedics'),
    ));

    /*
    |--------------------------------------------------------------------------
    | Section Label
    |--------------------------------------------------------------------------
    */

    $wp_customize->add_setting('services_section_label', array(
        'default'           => 'Our Services',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('services_section_label', array(
        'label'   => __('Section Label', 'sinomedics'),
        'section' => 'sinomedics_services_section',
        'type'    => 'text',
    ));

    /*
    |--------------------------------------------------------------------------
    | Section Title
    |--------------------------------------------------------------------------
    */

    $wp_customize->add_setting('services_section_title', array(
        'default'           => 'Everything You Need for<br>Medical Travel to China',
        'sanitize_callback' => 'wp_kses_post',
    ));

    $wp_customize->add_control('services_section_title', array(
        'label'   => __('Section Title', 'sinomedics'),
        'section' => 'sinomedics_services_section',
        'type'    => 'textarea',
    ));

    /*
    |--------------------------------------------------------------------------
    | Section Description
    |--------------------------------------------------------------------------
    */

    $wp_customize->add_setting('services_section_description', array(
        'default'           => 'From first consultation to post-treatment recovery, we handle every detail of your medical journey.',
        'sanitize_callback' => 'wp_kses_post',
    ));

    $wp_customize->add_control('services_section_description', array(
        'label'   => __('Section Description', 'sinomedics'),
        'section' => 'sinomedics_services_section',
        'type'    => 'textarea',
    ));

    // Button Text
    $wp_customize->add_setting('services_button_text', array(
        'default' => 'View All Services',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('services_button_text', array(
        'label'   => 'Button Text',
        'section' => 'sinomedics_services_section',
        'type'    => 'text',
    ));

    // Button URL
    $wp_customize->add_setting('services_button_url', array(
        'default' => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control('services_button_url', array(
        'label'   => 'Button URL',
        'section' => 'sinomedics_services_section',
        'type'    => 'url',
    ));


}



// inquiry form customizer


function sim_create_patient_inquiry_table(){

    global $wpdb;

    $table_name = $wpdb->prefix . 'patient_inquiries';

    $charset_collate = $wpdb->get_charset_collate();

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    $sql = "CREATE TABLE {$table_name} (

        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,

        name varchar(255) NOT NULL,

        phone varchar(100) NOT NULL,

        email varchar(255) DEFAULT NULL,

        medical_details longtext NOT NULL,

        status varchar(50) DEFAULT 'New',

        created_at datetime NOT NULL,

        PRIMARY KEY (id)

    ) {$charset_collate};";

    dbDelta($sql);

}
add_action('after_switch_theme', 'sim_create_patient_inquiry_table');


add_action('init', 'sim_save_patient_inquiry');

function sim_save_patient_inquiry(){


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    return;
}

if (!isset($_POST['patient_inquiry_submit'])) {
    return;
}

if (
    !isset($_POST['patient_inquiry_nonce']) ||
    !wp_verify_nonce(
        $_POST['patient_inquiry_nonce'],
        'patient_inquiry_action'
    )
){
    wp_die('Security verification failed.');
}

global $wpdb;

$table = $wpdb->prefix . 'patient_inquiries';

$result = $wpdb->insert(
    $table,
    array(
        'name'            => sanitize_text_field($_POST['name']),
        'phone'           => sanitize_text_field($_POST['phone']),
        'email'           => sanitize_email($_POST['email']),
        'medical_details' => sanitize_textarea_field($_POST['medical_details']),
        'status'          => 'New',
        'created_at'      => current_time('mysql')
    ),
    array(
        '%s',
        '%s',
        '%s',
        '%s',
        '%s',
        '%s'
    )
);

if ($result === false) {

    wp_die(
        'Database Error: ' . $wpdb->last_error
    );
}

wp_redirect(
    add_query_arg(
        'inquiry',
        'success',
        wp_get_referer()
    )
);

exit;


}


add_action('admin_menu', 'sim_patient_inquiry_menu');

function sim_patient_inquiry_menu(){


add_menu_page(
    'Patient Inquiries',
    'Patient Inquiries',
    'manage_options',
    'patient-inquiries',
    'sim_patient_inquiry_page',
    'dashicons-groups',
    25
);


}



add_action('admin_init', 'sim_delete_inquiry');

function sim_delete_inquiry(){


if (
    !isset($_GET['page']) ||
    $_GET['page'] !== 'patient-inquiries'
){
    return;
}

if (!isset($_GET['delete'])) {
    return;
}

global $wpdb;

$table = $wpdb->prefix . 'patient_inquiries';

$wpdb->delete(
    $table,
    array(
        'id' => intval($_GET['delete'])
    ),
    array('%d')
);

wp_redirect(
    admin_url('admin.php?page=patient-inquiries')
);

exit;


}



function sim_patient_inquiry_page(){


global $wpdb;

$table = $wpdb->prefix . 'patient_inquiries';

if(isset($_GET['view'])){

    $id = intval($_GET['view']);

    $row = $wpdb->get_row(
        $wpdb->prepare(
            "SELECT * FROM {$table} WHERE id=%d",
            $id
        )
    );

    if(!$row){
        echo '<div class="wrap"><h1>Inquiry Not Found</h1></div>';
        return;
    }

    ?>

    <div class="wrap">

        <h1>Patient Inquiry #<?php echo esc_html($row->id); ?></h1>

        <table class="widefat striped">

            <tr>
                <th width="200">Name</th>
                <td><?php echo esc_html($row->name); ?></td>
            </tr>

            <tr>
                <th>Phone</th>
                <td><?php echo esc_html($row->phone); ?></td>
            </tr>

            <tr>
                <th>Email</th>
                <td><?php echo esc_html($row->email); ?></td>
            </tr>
            
            <tr>
                <th>Medical Details</th>
                <td><?php echo nl2br(esc_html($row->medical_details)); ?></td>
            </tr>

            <tr>
                <th>Status</th>
                <td><?php echo esc_html($row->status); ?></td>
            </tr>

            <tr>
                <th>Date</th>
                <td><?php echo esc_html($row->created_at); ?></td>
            </tr>


        </table>

    </div>

    <?php

    return;
}

$results = $wpdb->get_results(
    "SELECT * FROM {$table} ORDER BY id DESC"
);

?>

<div class="wrap">

    <h1>Patient Inquiries</h1>

    <table class="wp-list-table widefat striped">

        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Medical Details</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

        <?php if($results): ?>

            <?php foreach($results as $row): ?>

                <tr>

                    <td><?php echo esc_html($row->id); ?></td>

                    <td><?php echo esc_html($row->name); ?></td>

                    <td><?php echo esc_html($row->phone); ?></td>

                    <td><?php echo esc_html($row->email); ?></td>

                    <td><?php echo esc_html(wp_trim_words($row->medical_details, 10, '...')); ?></td>

                    <td><?php echo esc_html($row->status); ?></td>

                    <td><?php echo esc_html($row->created_at); ?></td>

                    <td>

                        <a href="?page=patient-inquiries&view=<?php echo $row->id; ?>">
                            View
                        </a>

                        |

                        <a href="?page=patient-inquiries&delete=<?php echo $row->id; ?>"
                           onclick="return confirm('Delete inquiry?');">
                            Delete
                        </a>

                    </td>

                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="7">No inquiries found.</td>
            </tr>

        <?php endif; ?>

        </tbody>

    </table>

</div>

<?php


}


// service custom post type


add_action('init', 'sinomedics_register_services');
function sinomedics_register_services(){
register_post_type('service', array(
'labels' => array(
'name' => 'Services',
'singular_name' => 'Service',
'add_new' => 'Add Service',
'add_new_item' => 'Add New Service',
'edit_item' => 'Edit Service',
'all_items' => 'All Services',
),
'public' => true,
'menu_icon' => 'dashicons-heart',
'menu_position'=> 21,
'supports' => array(
'title',
'editor',
'thumbnail'
),
'has_archive' => true,
'rewrite' => array(
'slug' => 'services'
),

));
}

add_action('add_meta_boxes', 'sinomedics_service_metabox');
function sinomedics_service_metabox(){

add_meta_box(
 'service_details',
 'Service Details',
 'sinomedics_service_metabox_callback',
 'service',
 'normal',
 'high'
);

}
function sinomedics_service_metabox_callback($post){
wp_nonce_field(
'service_meta_nonce',
'service_meta_nonce'
);
$icon = get_post_meta($post->ID,'service_icon',true);
$image = get_post_meta($post->ID,'service_image',true);
$short_desc = get_post_meta($post->ID,'service_short_desc',true);
$btn_text = get_post_meta($post->ID,'service_btn_text',true);
$btn_link = get_post_meta($post->ID,'service_btn_link',true);
?>
<p> <label><strong>Service Icon</strong></label><br> <input type="text" name="service_icon"
value="<?php echo esc_attr($icon); ?>" style="width:100%;" placeholder=" or bi bi-heart-pulse"> </p>
<p> <label><strong>Service Image URL</strong></label><br> <input type="text" name="service_image"
value="<?php echo esc_attr($image); ?>" style="width:100%;"> </p>
<p> <label><strong>Short Description</strong></label><br> <textarea name="service_short_desc"
rows="5" style="width:100%;"><?php echo esc_textarea($short_desc); ?></textarea> </p>
<p> <label><strong>Button Text</strong></label><br> <input type="text" name="service_btn_text"
value="<?php echo esc_attr($btn_text); ?>" style="width:100%;" placeholder="Learn More"> </p>
<p> <label><strong>Button Link</strong></label><br> <input type="url" name="service_btn_link"
value="<?php echo esc_attr($btn_link); ?>" style="width:100%;"> </p>
<?php }



add_action('save_post_service','sinomedics_save_service_meta');

function sinomedics_save_service_meta($post_id){
if(
 !isset($_POST['service_meta_nonce']) ||
 !wp_verify_nonce(
 $_POST['service_meta_nonce'],
 'service_meta_nonce'
 )
){
 return;
}
update_post_meta(
 $post_id,
 'service_icon',
 sanitize_text_field($_POST['service_icon'])
);
update_post_meta(
 $post_id,
 'service_image',
 esc_url_raw($_POST['service_image'])
);
update_post_meta(
 $post_id,
 'service_short_desc',
 sanitize_textarea_field($_POST['service_short_desc'])
);
update_post_meta(
 $post_id,
 'service_btn_text',
 sanitize_text_field($_POST['service_btn_text'])
);
update_post_meta(
 $post_id,
 'service_btn_link',
 esc_url_raw($_POST['service_btn_link'])
);
} 


/*
|--------------------------------------------------------------------------
| Doctor Header Section Customizer
|--------------------------------------------------------------------------
*/

add_action('customize_register', 'sinomedics_doctor_header_customizer');

function sinomedics_doctor_header_customizer($wp_customize){

    $wp_customize->add_section('doctor_header_section', array(
        'title'       => __('Doctor Header Section', 'sinomedics'),
        'priority'    => 40,
    ));

    /*
    |--------------------------------------------------------------------------
    | Section Label
    |--------------------------------------------------------------------------
    */

    $wp_customize->add_setting('doctor_header_label', array(
        'default'           => 'Our Specialists',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('doctor_header_label', array(
        'label'   => 'Section Label',
        'section' => 'doctor_header_section',
        'type'    => 'text',
    ));

    /*
    |--------------------------------------------------------------------------
    | Section Title
    |--------------------------------------------------------------------------
    */

    $wp_customize->add_setting('doctor_header_title', array(
        'default'           => 'Meet China\'s Leading<br>Medical Specialists',
        'sanitize_callback' => 'wp_kses_post',
    ));

    $wp_customize->add_control('doctor_header_title', array(
        'label'   => 'Section Title',
        'section' => 'doctor_header_section',
        'type'    => 'textarea',
    ));

    /*
    |--------------------------------------------------------------------------
    | Button Text
    |--------------------------------------------------------------------------
    */

    $wp_customize->add_setting('doctor_header_btn_text', array(
        'default'           => 'All Doctors',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('doctor_header_btn_text', array(
        'label'   => 'Button Text',
        'section' => 'doctor_header_section',
        'type'    => 'text',
    ));

    /*
    |--------------------------------------------------------------------------
    | Button URL
    |--------------------------------------------------------------------------
    */

    $wp_customize->add_setting('doctor_header_btn_url', array(
        'default'           => '/doctors',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control('doctor_header_btn_url', array(
        'label'   => 'Button URL',
        'section' => 'doctor_header_section',
        'type'    => 'url',
    ));

}




/*
|--------------------------------------------------------------------------
| Why SinoMedics Section
|--------------------------------------------------------------------------
*/

add_action('customize_register', 'sinomedics_why_section_customizer');

function sinomedics_why_section_customizer($wp_customize){

    $wp_customize->add_section('why_sinomedics_section', array(
        'title'    => __('Why SinoMedics Section', 'sinomedics'),
        'priority' => 50,
    ));

    /*
    |--------------------------------------------------------------------------
    | Left Image
    |--------------------------------------------------------------------------
    */

    $wp_customize->add_setting('why_image');

    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'why_image',
            array(
                'label'   => 'Section Image',
                'section' => 'why_sinomedics_section',
            )
        )
    );

    /*
    |--------------------------------------------------------------------------
    | Visual Title
    |--------------------------------------------------------------------------
    */

    $wp_customize->add_setting('why_visual_title', array(
        'default' => 'Premier Chinese Healthcare',
        'sanitize_callback' => 'sanitize_text_field'
    ));

    $wp_customize->add_control('why_visual_title', array(
        'label'   => 'Visual Title',
        'section' => 'why_sinomedics_section',
        'type'    => 'text'
    ));

    /*
    |--------------------------------------------------------------------------
    | Visual Subtitle
    |--------------------------------------------------------------------------
    */

    $wp_customize->add_setting('why_visual_subtitle', array(
        'default' => '200+ Accredited Hospitals',
        'sanitize_callback' => 'sanitize_text_field'
    ));

    $wp_customize->add_control('why_visual_subtitle', array(
        'label'   => 'Visual Subtitle',
        'section' => 'why_sinomedics_section',
        'type'    => 'text'
    ));

    /*
    |--------------------------------------------------------------------------
    | Badge 1
    |--------------------------------------------------------------------------
    */

    $wp_customize->add_setting('why_badge1_number', array(
        'default' => '15K+',
        'sanitize_callback' => 'sanitize_text_field'
    ));

    $wp_customize->add_setting('why_badge1_label', array(
        'default' => 'Patients Treated',
        'sanitize_callback' => 'sanitize_text_field'
    ));

    $wp_customize->add_control('why_badge1_number', array(
        'label'   => 'Badge 1 Number',
        'section' => 'why_sinomedics_section'
    ));

    $wp_customize->add_control('why_badge1_label', array(
        'label'   => 'Badge 1 Label',
        'section' => 'why_sinomedics_section'
    ));

    /*
    |--------------------------------------------------------------------------
    | Badge 2
    |--------------------------------------------------------------------------
    */

    $wp_customize->add_setting('why_badge2_number', array(
        'default' => '98%',
        'sanitize_callback' => 'sanitize_text_field'
    ));

    $wp_customize->add_setting('why_badge2_label', array(
        'default' => 'Satisfaction Rate',
        'sanitize_callback' => 'sanitize_text_field'
    ));

    $wp_customize->add_control('why_badge2_number', array(
        'label'   => 'Badge 2 Number',
        'section' => 'why_sinomedics_section'
    ));

    $wp_customize->add_control('why_badge2_label', array(
        'label'   => 'Badge 2 Label',
        'section' => 'why_sinomedics_section'
    ));

    /*
    |--------------------------------------------------------------------------
    | Section Header
    |--------------------------------------------------------------------------
    */

    $wp_customize->add_setting('why_section_label', array(
        'default' => 'Why SinoMedics',
        'sanitize_callback' => 'sanitize_text_field'
    ));

    $wp_customize->add_setting('why_section_title', array(
        'default' => 'The Bridge Between You and<br>World-Class Chinese Medicine',
        'sanitize_callback' => 'wp_kses_post'
    ));

    $wp_customize->add_setting('why_section_desc', array(
        'default' => "China's medical system is among the world's most advanced — but navigating it alone is challenging.",
        'sanitize_callback' => 'wp_kses_post'
    ));

    $wp_customize->add_control('why_section_label', array(
        'label'   => 'Section Label',
        'section' => 'why_sinomedics_section'
    ));

    $wp_customize->add_control('why_section_title', array(
        'label'   => 'Section Title',
        'section' => 'why_sinomedics_section',
        'type'    => 'textarea'
    ));

    $wp_customize->add_control('why_section_desc', array(
        'label'   => 'Section Description',
        'section' => 'why_sinomedics_section',
        'type'    => 'textarea'
    ));
    
    
    /*
|--------------------------------------------------------------------------
| WHY FEATURES (1-3)
|--------------------------------------------------------------------------
*/

for ($i = 1; $i <= 3; $i++) {

    // Icon
    $wp_customize->add_setting("why_feature{$i}_icon", array(
        'default' => 'bi bi-shield-check',
        'sanitize_callback' => 'sanitize_text_field'
    ));

    $wp_customize->add_control("why_feature{$i}_icon", array(
        'label'   => "Feature {$i} Icon",
        'section' => 'why_sinomedics_section',
        'type'    => 'text'
    ));

    // Title
    $wp_customize->add_setting("why_feature{$i}_title", array(
        'default' => "Feature {$i} Title",
        'sanitize_callback' => 'sanitize_text_field'
    ));

    $wp_customize->add_control("why_feature{$i}_title", array(
        'label'   => "Feature {$i} Title",
        'section' => 'why_sinomedics_section',
        'type'    => 'text'
    ));

    // Description
    $wp_customize->add_setting("why_feature{$i}_desc", array(
        'default' => "Feature {$i} Description",
        'sanitize_callback' => 'sanitize_textarea_field'
    ));

    $wp_customize->add_control("why_feature{$i}_desc", array(
        'label'   => "Feature {$i} Description",
        'section' => 'why_sinomedics_section',
        'type'    => 'textarea'
    ));
}

}



/*
|--------------------------------------------------------------------------
| Header Appointment Button
|--------------------------------------------------------------------------
*/

add_action('customize_register', 'sinomedics_header_cta_customizer');

function sinomedics_header_cta_customizer($wp_customize){

    $wp_customize->add_section('header_cta_section', array(
        'title'    => __('Header CTA Button', 'sinomedics'),
        'priority' => 20,
    ));

    // Button Text
    $wp_customize->add_setting('header_cta_text', array(
        'default'           => 'Book Appointment',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('header_cta_text', array(
        'label'   => 'Button Text',
        'section' => 'header_cta_section',
        'type'    => 'text',
    ));

    // Button URL
    $wp_customize->add_setting('header_cta_url', array(
        'default'           => '/appointment',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control('header_cta_url', array(
        'label'   => 'Button URL',
        'section' => 'header_cta_section',
        'type'    => 'url',
    ));

    // Button Icon Class
    $wp_customize->add_setting('header_cta_icon', array(
        'default'           => 'bi bi-calendar2-check',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('header_cta_icon', array(
        'label'   => 'Bootstrap Icon Class',
        'section' => 'header_cta_section',
        'type'    => 'text',
    ));
}


// contact page Customizer


/*
|--------------------------------------------------------------------------
| Contact Methods Section
|--------------------------------------------------------------------------
*/

add_action('customize_register', 'sinomedics_contact_methods_customizer');

function sinomedics_contact_methods_customizer($wp_customize){

    $wp_customize->add_section('contact_methods_section', array(
        'title'    => 'Contact Methods Section',
        'priority' => 80,
    ));

    for($i=1; $i<=4; $i++){

        $wp_customize->add_setting("contact_card_{$i}_icon",[
            'sanitize_callback'=>'sanitize_text_field'
        ]);

        $wp_customize->add_control("contact_card_{$i}_icon",[
            'label'=>"Card {$i} Icon Class",
            'section'=>'contact_methods_section',
            'type'=>'text'
        ]);

        $wp_customize->add_setting("contact_card_{$i}_title",[
            'sanitize_callback'=>'sanitize_text_field'
        ]);

        $wp_customize->add_control("contact_card_{$i}_title",[
            'label'=>"Card {$i} Title",
            'section'=>'contact_methods_section',
            'type'=>'text'
        ]);

        $wp_customize->add_setting("contact_card_{$i}_desc",[
            'sanitize_callback'=>'sanitize_textarea_field'
        ]);

        $wp_customize->add_control("contact_card_{$i}_desc",[
            'label'=>"Card {$i} Description",
            'section'=>'contact_methods_section',
            'type'=>'textarea'
        ]);

        $wp_customize->add_setting("contact_card_{$i}_text",[
            'sanitize_callback'=>'sanitize_text_field'
        ]);

        $wp_customize->add_control("contact_card_{$i}_text",[
            'label'=>"Card {$i} Link Text",
            'section'=>'contact_methods_section',
            'type'=>'text'
        ]);

        $wp_customize->add_setting("contact_card_{$i}_url",[
            'sanitize_callback'=>'esc_url_raw'
        ]);

        $wp_customize->add_control("contact_card_{$i}_url",[
            'label'=>"Card {$i} Link URL",
            'section'=>'contact_methods_section',
            'type'=>'url'
        ]);
    }

    $wp_customize->add_setting('contact_chat_status',[
        'default'=>'Available Now',
        'sanitize_callback'=>'sanitize_text_field'
    ]);

    $wp_customize->add_control('contact_chat_status',[
        'label'=>'Live Chat Status',
        'section'=>'contact_methods_section',
        'type'=>'text'
    ]);
}

register_activation_hook(__FILE__, 'sim_create_contact_table');

function sim_create_contact_table(){

    global $wpdb;

    $table = $wpdb->prefix . 'contact_inquiries';

    $charset = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table (

        id BIGINT(20) NOT NULL AUTO_INCREMENT,

        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        phone VARCHAR(100),
        country VARCHAR(255),
        enquiry_type VARCHAR(255),
        medical_details LONGTEXT,
        status VARCHAR(50) DEFAULT 'New',
        created_at DATETIME NOT NULL,

        PRIMARY KEY (id)

    ) $charset;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    dbDelta($sql);
}

/*--------------------------------------------------------------
# SAVE CONTACT FORM
--------------------------------------------------------------*/

add_action('init', 'sim_save_contact_form');

function sim_save_contact_form(){

    if (!isset($_POST['sim_contact_submit'])) {
        return;
    }

    if (
        !isset($_POST['sim_contact_nonce']) ||
        !wp_verify_nonce(
            $_POST['sim_contact_nonce'],
            'sim_contact_action'
        )
    ) {
        return;
    }

    global $wpdb;

    $table = $wpdb->prefix . 'contact_inquiries';

    $wpdb->insert(
        $table,
        array(

            'name' => sanitize_text_field($_POST['name']),
            'email' => sanitize_email($_POST['email']),
            'phone' => sanitize_text_field($_POST['phone']),
            'country' => sanitize_text_field($_POST['country']),
            'enquiry_type' => sanitize_text_field($_POST['enquiryType']),
            'medical_details' => sanitize_textarea_field($_POST['medical_details']),
            'status' => 'New',
            'created_at' => current_time('mysql')

        )
    );

    wp_redirect(
        add_query_arg(
            'contact',
            'success',
            wp_get_referer()
        )
    );

    exit;
}

/*--------------------------------------------------------------
# ADMIN MENU
--------------------------------------------------------------*/

add_action('admin_menu', 'sim_contact_menu');

function sim_contact_menu(){

    add_menu_page(
        'Contact Inquiries',
        'Contact Inquiries',
        'manage_options',
        'contact-inquiries',
        'sim_contact_admin_page',
        'dashicons-email',
        26
    );
}

/*--------------------------------------------------------------
# DELETE
--------------------------------------------------------------*/

add_action('admin_init', 'sim_delete_contact');

function sim_delete_contact(){

    if(
        !isset($_GET['page']) ||
        $_GET['page'] !== 'contact-inquiries'
    ){
        return;
    }

    if(!isset($_GET['delete'])){
        return;
    }

    global $wpdb;

    $table = $wpdb->prefix . 'contact_inquiries';

    $wpdb->delete(
        $table,
        array(
            'id' => intval($_GET['delete'])
        )
    );

    wp_redirect(
        admin_url(
            'admin.php?page=contact-inquiries'
        )
    );

    exit;
}

/*--------------------------------------------------------------
# ADMIN PAGE
--------------------------------------------------------------*/

function sim_contact_admin_page(){

    global $wpdb;

    $table = $wpdb->prefix . 'contact_inquiries';

    /* VIEW SINGLE */

    if(isset($_GET['view'])){

        $id = intval($_GET['view']);

        $row = $wpdb->get_row(
            $wpdb->prepare(
                "SELECT * FROM $table WHERE id=%d",
                $id
            )
        );

        ?>

        <div class="wrap">

            <h1>Inquiry Details</h1>

            <table class="widefat striped">

                <tr>
                    <th width="250">Name</th>
                    <td><?php echo esc_html($row->name); ?></td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td><?php echo esc_html($row->email); ?></td>
                </tr>

                <tr>
                    <th>Phone</th>
                    <td><?php echo esc_html($row->phone); ?></td>
                </tr>

                <tr>
                    <th>Country</th>
                    <td><?php echo esc_html($row->country); ?></td>
                </tr>

                <tr>
                    <th>Enquiry Type</th>
                    <td><?php echo esc_html($row->enquiry_type); ?></td>
                </tr>

                <tr>
                    <th>Medical Details</th>
                    <td><?php echo nl2br(esc_html($row->medical_details)); ?></td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td><?php echo esc_html($row->status); ?></td>
                </tr>

                <tr>
                    <th>Date</th>
                    <td><?php echo esc_html($row->created_at); ?></td>
                </tr>

            </table>

            <br>

            <a href="<?php echo admin_url('admin.php?page=contact-inquiries'); ?>" class="button button-primary">
                Back
            </a>

        </div>

        <?php

        return;
    }

    $results = $wpdb->get_results(
        "SELECT * FROM $table ORDER BY id DESC"
    );

    ?>

    <div class="wrap">

        <h1>Contact Inquiries</h1>

        <table class="wp-list-table widefat striped">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Country</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

            <?php if($results): ?>

                <?php foreach($results as $row): ?>

                    <tr>

                        <td><?php echo $row->id; ?></td>

                        <td><?php echo esc_html($row->name); ?></td>

                        <td><?php echo esc_html($row->email); ?></td>

                        <td><?php echo esc_html($row->phone); ?></td>

                        <td><?php echo esc_html($row->country); ?></td>

                        <td><?php echo esc_html($row->enquiry_type); ?></td>

                        <td><?php echo esc_html($row->created_at); ?></td>

                        <td>

                            <a href="?page=contact-inquiries&view=<?php echo $row->id; ?>">
                                View
                            </a>

                            |

                            <a href="?page=contact-inquiries&delete=<?php echo $row->id; ?>"
                               onclick="return confirm('Delete this inquiry?');">
                                Delete
                            </a>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="8">No inquiries found.</td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

    <?php
}



/*=================================================
ABOUT STORY SECTION CUSTOMIZER
=================================================*/
add_action('customize_register', function($wp_customize){

    $wp_customize->add_section('sim_story_section', [
        'title'    => __('About Story Section', 'sinomedics'),
        'priority' => 40,
    ]);

    // Badge Text
    $wp_customize->add_setting('story_badge', [
        'default' => 'OUR STORY'
    ]);

    $wp_customize->add_control('story_badge', [
        'label'   => 'Badge Text',
        'section' => 'sim_story_section',
        'type'    => 'text'
    ]);

    // Title
    $wp_customize->add_setting('story_title', [
        'default' => 'A Legacy of'
    ]);

    $wp_customize->add_control('story_title', [
        'label'   => 'Title',
        'section' => 'sim_story_section',
        'type'    => 'text'
    ]);

    // Highlight Text
    $wp_customize->add_setting('story_highlight', [
        'default' => 'Trusted'
    ]);

    $wp_customize->add_control('story_highlight', [
        'label'   => 'Highlight Text',
        'section' => 'sim_story_section',
        'type'    => 'text'
    ]);

    // Title Last
    $wp_customize->add_setting('story_title_last', [
        'default' => 'Healthcare Bridging'
    ]);

    $wp_customize->add_control('story_title_last', [
        'label'   => 'Title Last Text',
        'section' => 'sim_story_section',
        'type'    => 'text'
    ]);

    // Main Image
    $wp_customize->add_setting('story_image');

    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'story_image',
            [
                'label'   => 'Story Image',
                'section' => 'sim_story_section'
            ]
        )
    );

    // Years Number
    $wp_customize->add_setting('story_years_number', [
        'default' => '15+'
    ]);

    $wp_customize->add_control('story_years_number', [
        'label'   => 'Years Number',
        'section' => 'sim_story_section',
        'type'    => 'text'
    ]);

    // Years Label
    $wp_customize->add_setting('story_years_label', [
        'default' => 'Years of Excellence'
    ]);

    $wp_customize->add_control('story_years_label', [
        'label'   => 'Years Label',
        'section' => 'sim_story_section',
        'type'    => 'text'
    ]);

    // Paragraph 1
    $wp_customize->add_setting('story_text_1');

    $wp_customize->add_control('story_text_1', [
        'label'   => 'Story Paragraph 1',
        'section' => 'sim_story_section',
        'type'    => 'textarea'
    ]);

    // Paragraph 2
    $wp_customize->add_setting('story_text_2');

    $wp_customize->add_control('story_text_2', [
        'label'   => 'Story Paragraph 2',
        'section' => 'sim_story_section',
        'type'    => 'textarea'
    ]);

    /*-----------------------------
    STATS 1
    -----------------------------*/
    $stats = [
        1 => 'Countries Served',
        2 => 'Team Members',
        3 => 'Patients Helped',
        4 => 'Success Rate'
    ];

    foreach($stats as $i => $label){

        $wp_customize->add_setting("story_stat_{$i}_number");

        $wp_customize->add_control(
            "story_stat_{$i}_number",
            [
                'label'   => "Stat {$i} Number",
                'section' => 'sim_story_section',
                'type'    => 'text'
            ]
        );

        $wp_customize->add_setting("story_stat_{$i}_label",[
            'default'=>$label
        ]);

        $wp_customize->add_control(
            "story_stat_{$i}_label",
            [
                'label'   => "Stat {$i} Label",
                'section' => 'sim_story_section',
                'type'    => 'text'
            ]
        );
    }

});




// appointment


/*
==================================================
CREATE TABLE
==================================================
*/

register_activation_hook(__FILE__, 'sim_create_appointment_table');

function sim_create_appointment_table() {

    global $wpdb;

    $table = $wpdb->prefix . 'appointment_requests';

    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS $table (

        id BIGINT(20) NOT NULL AUTO_INCREMENT,

        full_name VARCHAR(255) NOT NULL,

        email VARCHAR(255) NOT NULL,

        phone VARCHAR(100),

        country VARCHAR(100),

        enquiry_type VARCHAR(150),

        communication_type VARCHAR(150),

        medical_details LONGTEXT,

        created_at DATETIME NOT NULL,

        PRIMARY KEY (id)

    ) $charset_collate;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    dbDelta($sql);
}

/*
==================================================
AUTO CREATE TABLE FOR THEME
==================================================
*/

add_action('init', function(){

    global $wpdb;

    $table = $wpdb->prefix . 'appointment_requests';

    if($wpdb->get_var("SHOW TABLES LIKE '$table'") != $table){

        sim_create_appointment_table();

    }

});

/*
==================================================
SAVE FORM
==================================================
*/

add_action('init','sim_save_appointment');

function sim_save_appointment(){

    if(!isset($_POST['sim_appointment_submit'])){
        return;
    }

    if(
        !isset($_POST['sim_appointment_nonce']) ||
        !wp_verify_nonce(
            $_POST['sim_appointment_nonce'],
            'sim_appointment_action'
        )
    ){
        wp_die('Security check failed');
    }

    global $wpdb;

    $table = $wpdb->prefix.'appointment_requests';

    $insert = $wpdb->insert(
        $table,
        array(

            'full_name' => sanitize_text_field($_POST['full_name']),

            'email' => sanitize_email($_POST['email']),

            'phone' => sanitize_text_field($_POST['phone']),

            'country' => sanitize_text_field($_POST['country']),

            'enquiry_type' => sanitize_text_field($_POST['enquiry_type']),

            'communication_type' => sanitize_text_field($_POST['communication_type']),

            'medical_details' => sanitize_textarea_field($_POST['medical_details']),

            'created_at' => current_time('mysql')

        )
    );

    if($insert){

        wp_redirect(
            add_query_arg(
                'appointment',
                'success',
                wp_get_referer()
            )
        );

        exit;
    }
}

/*
==================================================
ADMIN MENU
==================================================
*/

add_action('admin_menu','sim_appointment_menu');

function sim_appointment_menu(){

    add_menu_page(

        'Appointment Requests',

        'Appointments',

        'manage_options',

        'sim-appointments',

        'sim_appointment_page',

        'dashicons-calendar-alt',

        25

    );

}

/*
==================================================
DELETE
==================================================
*/

add_action('admin_init','sim_delete_appointment');

function sim_delete_appointment(){

    if(
        isset($_GET['page']) &&
        $_GET['page'] == 'sim-appointments' &&
        isset($_GET['delete'])
    ){

        global $wpdb;

        $table = $wpdb->prefix.'appointment_requests';

        $wpdb->delete(
            $table,
            array(
                'id'=>intval($_GET['delete'])
            )
        );

        wp_redirect(admin_url('admin.php?page=sim-appointments'));

        exit;
    }
}

/*
==================================================
ADMIN PAGE
==================================================
*/

function sim_appointment_page(){

    global $wpdb;

    $table = $wpdb->prefix.'appointment_requests';

    /*
    ======================
    SINGLE VIEW
    ======================
    */

    if(isset($_GET['view'])){

        $id = intval($_GET['view']);

        $row = $wpdb->get_row(
            $wpdb->prepare(
                "SELECT * FROM $table WHERE id=%d",
                $id
            )
        );

        ?>
        <div class="wrap">

            <h1>Appointment Details</h1>

            <table class="widefat striped">

                <tr>
                    <th width="220">Full Name</th>
                    <td><?php echo esc_html($row->full_name); ?></td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td><?php echo esc_html($row->email); ?></td>
                </tr>

                <tr>
                    <th>Phone</th>
                    <td><?php echo esc_html($row->phone); ?></td>
                </tr>

                <tr>
                    <th>Country</th>
                    <td><?php echo esc_html($row->country); ?></td>
                </tr>

                <tr>
                    <th>Enquiry Type</th>
                    <td><?php echo esc_html($row->enquiry_type); ?></td>
                </tr>

                <tr>
                    <th>Communication Type</th>
                    <td><?php echo esc_html($row->communication_type); ?></td>
                </tr>

                <tr>
                    <th>Medical Details</th>
                    <td><?php echo nl2br(esc_html($row->medical_details)); ?></td>
                </tr>

                <tr>
                    <th>Date</th>
                    <td><?php echo esc_html($row->created_at); ?></td>
                </tr>

            </table>

            <br>

            <a href="<?php echo admin_url('admin.php?page=sim-appointments'); ?>" class="button button-primary">
                Back
            </a>

        </div>
        <?php

        return;
    }

    /*
    ======================
    LIST VIEW
    ======================
    */

    $rows = $wpdb->get_results(
        "SELECT * FROM $table ORDER BY id DESC"
    );

    ?>

    <div class="wrap">

        <h1>Appointment Requests</h1>

        <table class="wp-list-table widefat striped">

            <thead>

            <tr>

                <th>ID</th>

                <th>Name</th>

                <th>Email</th>

                <th>Phone</th>

                <th>Country</th>

                <th>Date</th>

                <th>Action</th>

            </tr>

            </thead>

            <tbody>

            <?php if($rows): ?>

                <?php foreach($rows as $row): ?>

                <tr>

                    <td><?php echo $row->id; ?></td>

                    <td><?php echo esc_html($row->full_name); ?></td>

                    <td><?php echo esc_html($row->email); ?></td>

                    <td><?php echo esc_html($row->phone); ?></td>

                    <td><?php echo esc_html($row->country); ?></td>

                    <td><?php echo esc_html($row->created_at); ?></td>

                    <td>

                        <a href="?page=sim-appointments&view=<?php echo $row->id; ?>">
                            View
                        </a>

                        |

                        <a href="?page=sim-appointments&delete=<?php echo $row->id; ?>"
                           onclick="return confirm('Delete Appointment?');">
                            Delete
                        </a>

                    </td>

                </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7">No Appointment Found</td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

    <?php
}













/*=====================================
TESTIMONIAL CPT
=====================================*/
function sinomedics_testimonial_cpt() {

    $labels = array(
        'name'               => 'Testimonials',
        'singular_name'      => 'Testimonial',
        'add_new'            => 'Add Testimonial',
        'add_new_item'       => 'Add New Testimonial',
        'edit_item'          => 'Edit Testimonial',
        'new_item'           => 'New Testimonial',
        'all_items'          => 'All Testimonials',
        'menu_name'          => 'Testimonials'
    );

    register_post_type('testimonial', array(
        'labels' => $labels,
        'public' => true,
        'menu_icon' => 'dashicons-format-quote',
        'supports' => array('title'),
        'show_in_rest' => true,
        'has_archive' => false,
        'rewrite' => array('slug' => 'testimonial')
    ));
}
add_action('init', 'sinomedics_testimonial_cpt');




/*=====================================
TESTIMONIAL META BOX
=====================================*/
function testimonial_meta_box() {

    add_meta_box(
        'testimonial_details',
        'Testimonial Details',
        'render_testimonial_meta_box',
        'testimonial',
        'normal',
        'high'
    );

}
add_action('add_meta_boxes', 'testimonial_meta_box');





function render_testimonial_meta_box($post){

wp_nonce_field(
'testimonial_nonce_action',
'testimonial_nonce'
);

$patient_name = get_post_meta($post->ID,'patient_name',true);
$location = get_post_meta($post->ID,'location',true);
$treatment = get_post_meta($post->ID,'treatment',true);
$rating = get_post_meta($post->ID,'rating',true);
$testimonial_text = get_post_meta($post->ID,'testimonial_text',true);
?>

<p>
<label><strong>Patient Name</strong></label>
<input type="text"
name="patient_name"
class="widefat"
value="<?php echo esc_attr($patient_name); ?>">
</p>

<p>
<label><strong>Location</strong></label>
<input type="text"
name="location"
class="widefat"
placeholder="Dhaka, Bangladesh"
value="<?php echo esc_attr($location); ?>">
</p>

<p>
<label><strong>Company</strong></label>
<input type="text"
name="treatment"
class="widefat"
placeholder="Working Company & position "
value="<?php echo esc_attr($treatment); ?>">
</p>

<p>
<label><strong>Rating</strong></label>

<select name="rating" class="widefat">
<?php for($i=1;$i<=5;$i++): ?>
<option value="<?php echo $i; ?>"
<?php selected($rating,$i); ?>>
<?php echo $i; ?> Star
</option>
<?php endfor; ?>
</select>

</p>

<p>
<label><strong>Testimonial Content</strong></label>

<textarea
name="testimonial_text"
rows="6"
class="widefat"><?php echo esc_textarea($testimonial_text); ?></textarea>

</p>

<?php
}

          /*=====================================
SAVE TESTIMONIAL META
=====================================*/
function save_testimonial_meta($post_id){

if(
!isset($_POST['testimonial_nonce']) ||
!wp_verify_nonce(
$_POST['testimonial_nonce'],
'testimonial_nonce_action'
)
){
return;
}

if(
defined('DOING_AUTOSAVE')
&& DOING_AUTOSAVE
){
return;
}

if(
!current_user_can(
'edit_post',
$post_id
)
){
return;
}

$fields = array(
'patient_name',
'location',
'treatment',
'rating',
'testimonial_text'
);

foreach($fields as $field){

if(isset($_POST[$field])){

update_post_meta(
$post_id,
$field,
sanitize_text_field($_POST[$field])
);

}

}

}
add_action(
'save_post',
'save_testimonial_meta'
);


function sinomedics_ai_chatbot_customizer($wp_customize){

    $wp_customize->add_section(
        'sinomedics_ai_chatbot',
        array(
            'title'    => 'AI Chatbot Settings',
            'priority' => 30,
        )
    );

    // Enable Chatbot
    $wp_customize->add_setting(
        'ai_chatbot_enable',
        array(
            'default' => 1,
            'sanitize_callback' => 'absint'
        )
    );

    $wp_customize->add_control(
        'ai_chatbot_enable',
        array(
            'label'   => 'Enable Chatbot',
            'section' => 'sinomedics_ai_chatbot',
            'type'    => 'checkbox'
        )
    );

    // Title
    $wp_customize->add_setting(
        'ai_chat_title',
        array(
            'default' => 'SinoMed AI Assistant'
        )
    );

    $wp_customize->add_control(
        'ai_chat_title',
        array(
            'label'   => 'Chatbot Title',
            'section' => 'sinomedics_ai_chatbot',
            'type'    => 'text'
        )
    );

    // Status
    $wp_customize->add_setting(
        'ai_chat_status',
        array(
            'default' => '● Online Now'
        )
    );

    $wp_customize->add_control(
        'ai_chat_status',
        array(
            'label'   => 'Status Text',
            'section' => 'sinomedics_ai_chatbot',
            'type'    => 'text'
        )
    );

    // Welcome Message
    $wp_customize->add_setting(
        'ai_welcome_message'
    );

    $wp_customize->add_control(
        'ai_welcome_message',
        array(
            'label'   => 'Welcome Message',
            'section' => 'sinomedics_ai_chatbot',
            'type'    => 'textarea'
        )
    );

}
add_action(
'customize_register',
'sinomedics_ai_chatbot_customizer'
);




add_action('admin_menu', function(){

    add_menu_page(
        'AI Chatbot',
        'AI Chatbot',
        'manage_options',
        'ai-chatbot',
        'render_ai_chatbot_page',
        'dashicons-format-chat',
        30
    );

});

function render_ai_chatbot_page(){

$qa = get_option('ai_chatbot_qa', []);

?>

<div class="wrap">

<h1>AI Chatbot Q&A</h1>

<form method="post">

<?php wp_nonce_field('save_ai_chatbot'); ?>

<table class="widefat" id="qa-table">

<thead>
<tr>
<th>Question</th>
<th>Answer</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php

if(!empty($qa)) :

foreach($qa as $item) :

?>

<tr>

<td>
<input type="text"
name="qa[question][]"
class="widefat"
value="<?php echo esc_attr($item['question']); ?>">
</td>

<td>
<textarea
name="qa[answer][]"
class="widefat"><?php echo esc_textarea($item['answer']); ?></textarea>
</td>

<td>
<button type="button"
class="button remove-row">
Remove
</button>
</td>

</tr>

<?php
endforeach;
endif;
?>

</tbody>

</table>

<p>
<button type="button"
class="button button-primary"
id="add-row">
Add Q&A
</button>
</p>

<p>
<input type="submit"
name="save_ai_chatbot"
class="button button-primary"
value="Save Settings">
</p>

</form>

</div>

<script>

document.getElementById('add-row').addEventListener('click',function(){

let row = `
<tr>

<td>
<input type="text"
name="qa[question][]"
class="widefat">
</td>

<td>
<textarea
name="qa[answer][]"
class="widefat"></textarea>
</td>

<td>
<button type="button"
class="button remove-row">
Remove
</button>
</td>

</tr>
`;

document
.querySelector('#qa-table tbody')
.insertAdjacentHTML('beforeend',row);

});

document.addEventListener('click',function(e){

if(e.target.classList.contains('remove-row')){
e.target.closest('tr').remove();
}

});

</script>

<?php

if(isset($_POST['save_ai_chatbot'])){

if(
wp_verify_nonce(
$_POST['_wpnonce'],
'save_ai_chatbot'
)
){

$questions = $_POST['qa']['question'];
$answers = $_POST['qa']['answer'];

$data = [];

for($i=0;$i<count($questions);$i++){

if(empty($questions[$i])) continue;

$data[] = [

'question' => sanitize_text_field($questions[$i]),

'answer' => sanitize_textarea_field($answers[$i])

];

}

update_option(
'ai_chatbot_qa',
$data
);

echo '<div class="updated"><p>Saved</p></div>';

}

}

}





/*=====================================
MISSION & VISION SETTINGS
=====================================*/

function sinomedics_mission_vision_customizer($wp_customize){

    $wp_customize->add_section(
        'mission_vision_section',
        array(
            'title'    => 'Mission & Vision Section',
            'priority' => 30,
        )
    );

    /* Section Badge */

    $wp_customize->add_setting('mv_badge_text',[
        'default' => 'OUR PURPOSE'
    ]);

    $wp_customize->add_control(
        'mv_badge_text',
        array(
            'label'   => 'Badge Text',
            'section' => 'mission_vision_section',
            'type'    => 'text'
        )
    );

    /* Section Title */

    $wp_customize->add_setting('mv_title',[
        'default' => 'Mission & Vision'
    ]);

    $wp_customize->add_control(
        'mv_title',
        array(
            'label'   => 'Section Title',
            'section' => 'mission_vision_section',
            'type'    => 'text'
        )
    );

    /* Mission */

    $wp_customize->add_setting('mission_title',[
        'default' => 'Our Mission'
    ]);

    $wp_customize->add_control(
        'mission_title',
        array(
            'label'   => 'Mission Title',
            'section' => 'mission_vision_section',
            'type'    => 'text'
        )
    );

    $wp_customize->add_setting('mission_description');

    $wp_customize->add_control(
        'mission_description',
        array(
            'label'   => 'Mission Description',
            'section' => 'mission_vision_section',
            'type'    => 'textarea'
        )
    );

    /* Vision */

    $wp_customize->add_setting('vision_title',[
        'default' => 'Our Vision'
    ]);

    $wp_customize->add_control(
        'vision_title',
        array(
            'label'   => 'Vision Title',
            'section' => 'mission_vision_section',
            'type'    => 'text'
        )
    );

    $wp_customize->add_setting('vision_description');

    $wp_customize->add_control(
        'vision_description',
        array(
            'label'   => 'Vision Description',
            'section' => 'mission_vision_section',
            'type'    => 'textarea'
        )
    );

}
add_action(
'customize_register',
'sinomedics_mission_vision_customizer'
);












/*=====================================
CTA SECTION SETTINGS
=====================================*/
function sinomedics_cta_customizer($wp_customize){

    $wp_customize->add_section(
        'sinomedics_cta_section',
        array(
            'title'    => 'CTA Section',
            'priority' => 35,
        )
    );

    // Title
    $wp_customize->add_setting('cta_title',[
        'default' => 'Ready to Begin Your Medical Journey to China?'
    ]);

    $wp_customize->add_control(
        'cta_title',
        array(
            'label'   => 'CTA Title',
            'section' => 'sinomedics_cta_section',
            'type'    => 'textarea'
        )
    );

    // Subtitle
    $wp_customize->add_setting('cta_subtitle');

    $wp_customize->add_control(
        'cta_subtitle',
        array(
            'label'   => 'CTA Subtitle',
            'section' => 'sinomedics_cta_section',
            'type'    => 'textarea'
        )
    );

    // Button 1
    $wp_customize->add_setting('cta_btn1_text');
    $wp_customize->add_setting('cta_btn1_link');

    $wp_customize->add_control('cta_btn1_text',[
        'label'=>'Button 1 Text',
        'section'=>'sinomedics_cta_section',
        'type'=>'text'
    ]);

    $wp_customize->add_control('cta_btn1_link',[
        'label'=>'Button 1 Link',
        'section'=>'sinomedics_cta_section',
        'type'=>'url'
    ]);

    // Button 2
    $wp_customize->add_setting('cta_btn2_text');
    $wp_customize->add_setting('cta_btn2_link');

    $wp_customize->add_control('cta_btn2_text',[
        'label'=>'Button 2 Text',
        'section'=>'sinomedics_cta_section',
        'type'=>'text'
    ]);

    $wp_customize->add_control('cta_btn2_link',[
        'label'=>'Button 2 Link',
        'section'=>'sinomedics_cta_section',
        'type'=>'text'
    ]);

    // Stat 1
    $wp_customize->add_setting('cta_stat1_icon',['default'=>'🌏']);
    $wp_customize->add_setting('cta_stat1_number',['default'=>'40+']);
    $wp_customize->add_setting('cta_stat1_label',['default'=>'Countries']);

    // Stat 2
    $wp_customize->add_setting('cta_stat2_icon',['default'=>'💰']);
    $wp_customize->add_setting('cta_stat2_number',['default'=>'60%']);
    $wp_customize->add_setting('cta_stat2_label',['default'=>'Cost Savings']);

    // Stat 3
    $wp_customize->add_setting('cta_stat3_icon',['default'=>'⚡']);
    $wp_customize->add_setting('cta_stat3_number',['default'=>'48hrs']);
    $wp_customize->add_setting('cta_stat3_label',['default'=>'Fast Booking']);

    // Stat 4
    $wp_customize->add_setting('cta_stat4_icon',['default'=>'🛡️']);
    $wp_customize->add_setting('cta_stat4_number',['default'=>'24/7']);
    $wp_customize->add_setting('cta_stat4_label',['default'=>'Support']);

    for($i=1;$i<=4;$i++){

        $wp_customize->add_control("cta_stat{$i}_icon",[
            'label'=>"Stat {$i} Icon",
            'section'=>'sinomedics_cta_section',
            'type'=>'text'
        ]);

        $wp_customize->add_control("cta_stat{$i}_number",[
            'label'=>"Stat {$i} Number",
            'section'=>'sinomedics_cta_section',
            'type'=>'text'
        ]);

        $wp_customize->add_control("cta_stat{$i}_label",[
            'label'=>"Stat {$i} Label",
            'section'=>'sinomedics_cta_section',
            'type'=>'text'
        ]);
    }

}
add_action(
'customize_register',
'sinomedics_cta_customizer'
);

















/**
 * ============================================================
 *  PATIENT STORIES — Custom Post Type + Metaboxes
 *  Paste this entire file into your theme's functions.php
 *  or drop it as a standalone plugin.
 *
 *  Plugin Name:  Patient Stories
 *  Description:  CPT + full metabox suite (repeaters included)
 *  Version:      2.0.0
 *  Author:       USUN Group — usundigital.com / usun.ai
 * ============================================================
 */




/* ============================================================
   END OF PATIENT STORIES CODE
   ============================================================ */







/**
 * ============================================================
 *  EVENT — Custom Post Type + All Metaboxes
 *  Single file — paste into functions.php OR use as a plugin.
 *
 *  Plugin Name:  Events CPT
 *  Description:  Event post type with full metabox suite
 *  Version:      1.0.0
 *  Author:       USUN Group
 * ============================================================
 */



/**
 * ============================================================
 *  EVENT — Custom Post Type + All Metaboxes
 *  Single file — paste into functions.php OR use as a plugin.
 *
 *  Plugin Name:  Events CPT
 *  Description:  Event post type with full metabox suite
 *  Version:      1.0.0
 *  Author:       USUN Group
 * ============================================================
 */



/* ============================================================
   1. REGISTER CUSTOM POST TYPE
   ============================================================ */





/**
 * ============================================================
 *  EVENT — Custom Post Type + All Metaboxes
 *  Single file — paste into functions.php OR use as a plugin.
 *
 *  Plugin Name:  Events CPT
 *  Description:  Event post type with full metabox suite
 *  Version:      1.0.0
 *  Author:       USUN Group
 * ============================================================
 */



/* ============================================================
   1. REGISTER CUSTOM POST TYPE
   ============================================================ */

/**
 * ============================================================
 *  EVENT — Custom Post Type + All Metaboxes
 *  Single file — paste into functions.php OR use as a plugin.
 *
 *  Plugin Name:  Events CPT
 *  Description:  Event post type with full metabox suite
 *  Version:      1.0.0
 *  Author:       USUN Group
 * ============================================================
 */





/* ============================================================
   END OF EVENTS CPT CODE
   ============================================================ */



function sinomedics_about_why_choose_customizer($wp_customize){

    // Section
    $wp_customize->add_section('about_why_choose_section', array(
        'title'    => __('About - Why Choose Section', 'sinomedics'),
        'priority' => 30,
    ));

    // Badge
    $wp_customize->add_setting('why_choose_badge', array(
        'default' => 'WHY SINOMEDICS',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('why_choose_badge', array(
        'label'   => 'Badge Text',
        'section' => 'about_why_choose_section',
        'type'    => 'text',
    ));

    // Title
    $wp_customize->add_setting('why_choose_title', array(
        'default' => 'Why Patients',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('why_choose_title', array(
        'label'   => 'Title',
        'section' => 'about_why_choose_section',
        'type'    => 'text',
    ));

    // Highlight
    $wp_customize->add_setting('why_choose_highlight', array(
        'default' => 'Choose Us',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('why_choose_highlight', array(
        'label'   => 'Highlight Text',
        'section' => 'about_why_choose_section',
        'type'    => 'text',
    ));

    // Cards
    for($i=1; $i<=4; $i++){

        // Icon
        $wp_customize->add_setting("why_choose_icon_$i", array(
            'default' => 'fas fa-star',
            'sanitize_callback' => 'sanitize_text_field',
        ));

        $wp_customize->add_control("why_choose_icon_$i", array(
            'label'   => "Card {$i} Icon (Font Awesome Class)",
            'section' => 'about_why_choose_section',
            'type'    => 'text',
        ));

        // Title
        $wp_customize->add_setting("why_choose_card_title_$i", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));

        $wp_customize->add_control("why_choose_card_title_$i", array(
            'label'   => "Card {$i} Title",
            'section' => 'about_why_choose_section',
            'type'    => 'text',
        ));

        // Description
        $wp_customize->add_setting("why_choose_card_desc_$i", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_textarea_field',
        ));

        $wp_customize->add_control("why_choose_card_desc_$i", array(
            'label'   => "Card {$i} Description",
            'section' => 'about_why_choose_section',
            'type'    => 'textarea',
        ));
    }

}
add_action('customize_register','sinomedics_about_why_choose_customizer');



/**
 * SinoMedics Theme Customizer
 */

function sinomedics_customize_register($wp_customize){

    /*
    ===========================================================
    THEME PANEL
    ===========================================================
    */

    $wp_customize->add_panel('sinomedics_theme_options', array(
        'title'       => __('SinoMedics Theme Options', 'sinomedics'),
        'priority'    => 10,
        'description' => __('Manage website content', 'sinomedics'),
    ));

    /*
    ===========================================================
    ABOUT HERO SECTION
    ===========================================================
    */

    $wp_customize->add_section('about_hero_section', array(
        'title'    => __('About Hero Section', 'sinomedics'),
        'panel'    => 'sinomedics_theme_options',
    ));

    $wp_customize->add_setting('about_hero_title', array(
        'default' => 'About',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('about_hero_title', array(
        'label'   => __('Hero Title','sinomedics'),
        'section' => 'about_hero_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('about_hero_highlight', array(
        'default' => 'Sinomedics',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('about_hero_highlight', array(
        'label'   => __('Highlight Text','sinomedics'),
        'section' => 'about_hero_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('about_hero_subtitle', array(
        'default' => "China's leading bridge between international patients and world-class healthcare since 2009.",
        'sanitize_callback' => 'sanitize_textarea_field',
    ));

    $wp_customize->add_control('about_hero_subtitle', array(
        'label'   => __('Subtitle','sinomedics'),
        'section' => 'about_hero_section',
        'type'    => 'textarea',
    ));



    /*
    ===========================================================
    PATIENT STORIES HERO
    ===========================================================
    */

    $wp_customize->add_section('patient_stories_hero_section', array(
        'title' => __('Patient Stories Hero Section','sinomedics'),
        'panel' => 'sinomedics_theme_options',
    ));

    $wp_customize->add_setting('patient_stories_hero_title', array(
        'default' => 'Patient Success',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('patient_stories_hero_title', array(
        'label' => __('Hero Title','sinomedics'),
        'section' => 'patient_stories_hero_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('patient_stories_hero_highlight', array(
        'default' => 'Stories',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('patient_stories_hero_highlight', array(
        'label' => __('Highlight Text','sinomedics'),
        'section' => 'patient_stories_hero_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('patient_stories_hero_subtitle', array(
        'default' => 'Inspiring tales of transformation and healing. Real patients sharing their journey to better health through world-class medical care at Sinomedics.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));

    $wp_customize->add_control('patient_stories_hero_subtitle', array(
        'label' => __('Hero Subtitle','sinomedics'),
        'section' => 'patient_stories_hero_section',
        'type' => 'textarea',
    ));



    /*
    ===========================================================
    CONTACT HERO
    ===========================================================
    */

    $wp_customize->add_section('contact_hero_section', array(
        'title' => __('Contact Hero Section','sinomedics'),
        'panel' => 'sinomedics_theme_options',
    ));

    $wp_customize->add_setting('contact_hero_title', array(
        'default' => 'Get in',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('contact_hero_title', array(
        'label' => __('Hero Title','sinomedics'),
        'section' => 'contact_hero_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('contact_hero_highlight', array(
        'default' => 'Touch',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('contact_hero_highlight', array(
        'label' => __('Highlight Text','sinomedics'),
        'section' => 'contact_hero_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting('contact_hero_description', array(
        'default' => "We're here 24/7. Whether you have a medical question, need a consultation, or just want to learn more—reach out in whichever way suits you best.",
        'sanitize_callback' => 'sanitize_textarea_field',
    ));

    $wp_customize->add_control('contact_hero_description', array(
        'label' => __('Hero Description','sinomedics'),
        'section' => 'contact_hero_section',
        'type' => 'textarea',
    ));

}

add_action('customize_register', 'sinomedics_customize_register');




























?>
























