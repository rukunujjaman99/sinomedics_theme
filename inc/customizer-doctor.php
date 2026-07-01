<?php





// Register Doctor Post Type
// Register Doctor CPT
// Register Doctor CPT


function register_doctor_cpt() {

    $labels = [
        'name'               => 'Doctors',
        'singular_name'      => 'Doctor',
        'menu_name'          => 'Doctors',
        'name_admin_bar'     => 'Doctor',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Doctor',
        'edit_item'          => 'Edit Doctor',
        'new_item'           => 'New Doctor',
        'view_item'          => 'View Doctor',
        'all_items'          => 'All Doctors',
        'search_items'       => 'Search Doctors',
        'not_found'          => 'No doctors found.',
        'not_found_in_trash' => 'No doctors found in trash.'
    ];

    $args = [
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-businessperson',
        'supports'           => ['title', 'editor', 'thumbnail' ]
       
    ];

    register_post_type('doctor', $args);
}
add_action('init', 'register_doctor_cpt');


/*------------------------------------
| ADD META BOX
------------------------------------*/
function add_doctor_meta_boxes() {
    add_meta_box(
        'doctor_details',
        'Doctor Details',
        'render_doctor_meta_box',
        'doctor',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'add_doctor_meta_boxes');


/*------------------------------------
| RENDER META BOX
------------------------------------*/
function render_doctor_meta_box($post) {

    wp_nonce_field('save_doctor_meta', 'doctor_meta_nonce');

    // Get Fields
    $specialty   = get_post_meta($post->ID, 'specialty', true);
    $hospital    = get_post_meta($post->ID, 'hospital', true);
    $language    = get_post_meta($post->ID, 'language', true);
    $shortdesc   = get_post_meta($post->ID, 'short_description', true);
    $treatments  = get_post_meta($post->ID, 'treatments_services', true);
    $experience  = get_post_meta($post->ID, 'experience', true);
    $rating      = get_post_meta($post->ID, 'rating', true);
    $education   = get_post_meta($post->ID, 'education', true);
    ?>

    <p>
        <label>Specialty:</label><br>
        <input type="text"  name="specialty" value="<?php echo esc_attr($specialty); ?>" class="widefat">
    </p>

    <p>
        <label>Hospital:</label><br>
        <input type="text" name="hospital" value="<?php echo esc_attr($hospital); ?>" class="widefat">
    </p>

    <p>
        <label>Language:</label><br>
        <input type="text" name="language" value="<?php echo esc_attr($language); ?>" class="widefat">
    </p>
         <p>
        <label>Experience:</label><br>
        <input type="text" name="experience" value="<?php echo esc_attr($experience); ?>" class="widefat">
    </p>


    <p>
        <label>Short Description:</label><br>
        <textarea name="short_description" class="widefat"><?php echo esc_textarea($shortdesc); ?></textarea>
    </p>

    <!-- TREATMENTS REPEATER -->
    <p><strong>Treatments & Services:</strong></p>

    <div id="treatment-repeater">
        <?php
        $treatments = is_array($treatments) ? $treatments : [''];

        foreach ($treatments as $t) { ?>
            <div class="treatment-row" style="margin-bottom:10px;">
                <input type="text" name="treatments_services[]" value="<?php echo esc_attr($t); ?>" style="width:80%;" />
                <button type="button" class="button remove-row">Remove</button>
            </div>
        <?php } ?>
    </div>

    <button type="button" class="button" id="add-treatment">+ Add Treatment</button>


    <!-- EDUCATION REPEATER -->
    <p><strong>Education:</strong></p>

    <table class="widefat" id="education-table">
        <thead>
            <tr>
                <th width="20%">Year</th>
                <th width="30%">Degree</th>
                <th width="30%">University</th>
                <th width="20%">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $education = is_array($education) ? $education : [['year'=>'','degree'=>'','university'=>'']];

            foreach ($education as $edu) { ?>
                <tr>
                    <td><input type="text" name="education[year][]" value="<?php echo esc_attr($edu['year']); ?>" class="widefat"></td>
                    <td><input type="text" name="education[degree][]" value="<?php echo esc_attr($edu['degree']); ?>" class="widefat"></td>
                    <td><input type="text" name="education[university][]" value="<?php echo esc_attr($edu['university']); ?>" class="widefat"></td>
                    <td><button type="button" class="button remove-education-row">Remove</button></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <p><button type="button" class="button" id="add-education-row">+ Add Education</button></p>


    <!-- JS -->
    <script>
    document.addEventListener("DOMContentLoaded", function () {

        /* Treatments */
        const treatContainer = document.getElementById("treatment-repeater");
        document.getElementById("add-treatment").addEventListener("click", function () {
            let row = document.createElement("div");
            row.classList.add("treatment-row");
            row.style.marginBottom = "10px";
            row.innerHTML = `
                <input type="text" name="treatments_services[]" style="width:80%;" />
                <button type="button" class="button remove-row">Remove</button>
            `;
            treatContainer.appendChild(row);
        });
        treatContainer.addEventListener("click", function (e) {
            if (e.target.classList.contains("remove-row")) e.target.closest(".treatment-row").remove();
        });


        /* Education */
        const eduBody = document.querySelector("#education-table tbody");
        document.getElementById("add-education-row").addEventListener("click", function () {
            let row = document.createElement("tr");
            row.innerHTML = `
                <td><input type="text" name="education[year][]" class="widefat"></td>
                <td><input type="text" name="education[degree][]" class="widefat"></td>
                <td><input type="text" name="education[university][]" class="widefat"></td>
                <td><button type="button" class="button remove-education-row">Remove</button></td>
            `;
            eduBody.appendChild(row);
        });

        eduBody.addEventListener("click", function (e) {
            if (e.target.classList.contains("remove-education-row")) e.target.closest("tr").remove();
        });

    });
    </script>

    <?php
}


/*------------------------------------
| SAVE META BOX
------------------------------------*/
function save_doctor_meta($post_id) {

    if (!isset($_POST['doctor_meta_nonce']) || !wp_verify_nonce($_POST['doctor_meta_nonce'], 'save_doctor_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    // Simple fields
    $fields = ['specialty','hospital','language','short_description','experience','rating'];

    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
        }
    }

    /* SAVE TREATMENTS */
    if (!empty($_POST['treatments_services'])) {
        $clean_treat = array_map('sanitize_text_field', $_POST['treatments_services']);
        update_post_meta($post_id, 'treatments_services', $clean_treat);
    } else {
        delete_post_meta($post_id, 'treatments_services');
    }

    /* SAVE EDUCATION */
    if (isset($_POST['education'])) {

        $years = $_POST['education']['year'];
        $degrees = $_POST['education']['degree'];
        $universities = $_POST['education']['university'];

        $education_data = [];

        for ($i = 0; $i < count($years); $i++) {

            if (empty($years[$i]) && empty($degrees[$i]) && empty($universities[$i])) {
                continue;
            }

            $education_data[] = [
                'year'       => sanitize_text_field($years[$i]),
                'degree'     => sanitize_text_field($degrees[$i]),
                'university' => sanitize_text_field($universities[$i]),
            ];
        }

        update_post_meta($post_id, 'education', $education_data);

    } else {
        delete_post_meta($post_id, 'education');
    }
}
add_action('save_post', 'save_doctor_meta');











































?>