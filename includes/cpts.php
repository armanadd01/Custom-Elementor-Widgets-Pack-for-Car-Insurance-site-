<?php
/**
 * Register Custom Post Types and Meta Boxes for AHN Custom Elements Pack
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Testimonial CPT
 */
function ahn_register_testimonials_cpt() {
    $labels = [
        'name'                  => _x('Testimonials', 'Post Type General Name', 'ahn-custom-elementor-widgets-pack'),
        'singular_name'         => _x('Testimonial', 'Post Type Singular Name', 'ahn-custom-elementor-widgets-pack'),
        'menu_name'             => __('Testimonials', 'ahn-custom-elementor-widgets-pack'),
        'all_items'             => __('All Testimonials', 'ahn-custom-elementor-widgets-pack'),
        'add_new_item'          => __('Add New Testimonial', 'ahn-custom-elementor-widgets-pack'),
        'add_new'               => __('Add New', 'ahn-custom-elementor-widgets-pack'),
        'featured_image'        => __('Client Photo', 'ahn-custom-elementor-widgets-pack'),
        'set_featured_image'    => __('Set client photo', 'ahn-custom-elementor-widgets-pack'),
    ];
    $args = [
        'label'                 => __('Testimonial', 'ahn-custom-elementor-widgets-pack'),
        'labels'                => $labels,
        'supports'              => ['title', 'editor', 'thumbnail', 'custom-fields'],
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 25,
        'menu_icon'             => 'dashicons-testimonial',
        'show_in_rest'          => true,
        'exclude_from_search'   => true,
    ];
    register_post_type('testimonial', $args);
}
add_action('init', 'ahn_register_testimonials_cpt', 0);

/**
 * Add Meta Box for Testimonial Details
 */
function ahn_testimonial_add_meta_boxes() {
    add_meta_box(
        'testimonial_details',
        __('Testimonial Details', 'ahn-custom-elementor-widgets-pack'),
        'ahn_testimonial_meta_box_callback',
        'testimonial',
        'side',
        'high'
    );
}
add_action('add_meta_boxes', 'ahn_testimonial_add_meta_boxes');

function ahn_testimonial_meta_box_callback($post) {
    // Add nonce for security
    wp_nonce_field('ahn_testimonial_save_meta', 'ahn_testimonial_meta_nonce');

    // Get current values
    $profession = get_post_meta($post->ID, 'profession', true);
    $company = get_post_meta($post->ID, 'company', true);
    $location = get_post_meta($post->ID, 'location', true);
    $rating = get_post_meta($post->ID, 'rating', true) ?: 5;
    ?>
    <div class="ahn-meta-box">
        <style>
            .ahn-meta-field { margin-bottom: 15px; }
            .ahn-meta-field label { display: block; font-weight: bold; margin-bottom: 5px; }
            .ahn-meta-field input { width: 100%; padding: 8px; }
            .ahn-meta-field select { width: 100%; padding: 8px; }
        </style>
        
        <div class="ahn-meta-field">
            <label for="profession">Client Profession / Designation</label>
            <input type="text" id="profession" name="profession" value="<?php echo esc_attr($profession); ?>" placeholder="e.g. Travel Blogger, Digital Nomad">
        </div>

        <div class="ahn-meta-field">
            <label for="company">Company Name (Optional)</label>
            <input type="text" id="company" name="company" value="<?php echo esc_attr($company); ?>" placeholder="e.g. Google, Forbes">
        </div>

        <div class="ahn-meta-field">
            <label for="location">Client Location (Optional)</label>
            <input type="text" id="location" name="location" value="<?php echo esc_attr($location); ?>" placeholder="e.g. Austin, TX">
        </div>

        <div class="ahn-meta-field">
            <label for="rating">Star Rating</label>
            <select id="rating" name="rating">
                <?php for($i=5; $i>=1; $i--) : ?>
                    <option value="<?php echo $i; ?>" <?php selected($rating, $i); ?>><?php echo $i; ?> Stars</option>
                <?php endfor; ?>
            </select>
        </div>
    </div>
    <?php
}

/**
 * Save Meta Box Data
 */
function ahn_testimonial_save_meta($post_id) {
    if (!isset($_POST['ahn_testimonial_meta_nonce']) || !wp_verify_nonce($_POST['ahn_testimonial_meta_nonce'], 'ahn_testimonial_save_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $fields = ['profession', 'company', 'location', 'rating'];
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
}
add_action('save_post', 'ahn_testimonial_save_meta');
