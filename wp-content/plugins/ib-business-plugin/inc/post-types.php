<?php
/**
 * Custom Post Types for IB Business Plugin
 *
 * @package IB_Business
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Services Custom Post Type
 */
function ib_business_register_services_post_type() {
    $labels = array(
        'name'                  => _x('Services', 'Post type general name', 'ib-business'),
        'singular_name'         => _x('Service', 'Post type singular name', 'ib-business'),
        'menu_name'             => _x('Services', 'Admin Menu text', 'ib-business'),
        'name_admin_bar'        => _x('Service', 'Add New on Toolbar', 'ib-business'),
        'add_new'               => __('Add New', 'ib-business'),
        'add_new_item'          => __('Add New Service', 'ib-business'),
        'new_item'              => __('New Service', 'ib-business'),
        'edit_item'             => __('Edit Service', 'ib-business'),
        'view_item'             => __('View Service', 'ib-business'),
        'all_items'             => __('All Services', 'ib-business'),
        'search_items'          => __('Search Services', 'ib-business'),
        'parent_item_colon'     => __('Parent Services:', 'ib-business'),
        'not_found'             => __('No services found.', 'ib-business'),
        'not_found_in_trash'    => __('No services found in Trash.', 'ib-business'),
        'featured_image'        => _x('Service Featured Image', 'Overrides the "Featured Image" phrase', 'ib-business'),
        'set_featured_image'    => _x('Set service image', 'Overrides the "Set featured image" phrase', 'ib-business'),
        'remove_featured_image' => _x('Remove service image', 'Overrides the "Remove featured image" phrase', 'ib-business'),
        'use_featured_image'    => _x('Use as service image', 'Overrides the "Use as featured image" phrase', 'ib-business'),
        'archives'              => _x('Service archives', 'The post type archive label', 'ib-business'),
        'insert_into_item'      => _x('Insert into service', 'Overrides the "Insert into post" phrase', 'ib-business'),
        'uploaded_to_this_item' => _x('Uploaded to this service', 'Overrides the "Uploaded to this post" phrase', 'ib-business'),
        'filter_items_list'     => _x('Filter services list', 'Screen reader text for the filter links', 'ib-business'),
        'items_list_navigation' => _x('Services list navigation', 'Screen reader text for the pagination', 'ib-business'),
        'items_list'            => _x('Services list', 'Screen reader text for the items list', 'ib-business'),
    );

    $args = array(
        'labels'             => $labels,
        'description'        => __('Business services offered by the company.', 'ib-business'),
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'services'),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 20,
        'menu_icon'          => 'dashicons-portfolio',
        'supports'           => array('title', 'editor', 'excerpt', 'thumbnail', 'custom-fields'),
        'show_in_rest'       => true,
        'rest_base'          => 'services',
        'rest_controller_class' => 'WP_REST_Posts_Controller',
    );

    register_post_type('services', $args);
}
add_action('init', 'ib_business_register_services_post_type');

/**
 * Add custom meta boxes for services
 */
function ib_business_add_service_meta_boxes() {
    add_meta_box(
        'service-details',
        __('Service Details', 'ib-business'),
        'ib_business_service_details_callback',
        'services',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'ib_business_add_service_meta_boxes');

/**
 * Service details meta box callback
 */
function ib_business_service_details_callback($post) {
    // Add nonce for security
    wp_nonce_field('ib_business_service_meta_box', 'ib_business_service_meta_box_nonce');

    // Get current values
    $service_price = get_post_meta($post->ID, '_service_price', true);
    $service_duration = get_post_meta($post->ID, '_service_duration', true);
    $service_icon = get_post_meta($post->ID, '_service_icon', true);
    $service_features = get_post_meta($post->ID, '_service_features', true);
    $service_contact_form = get_post_meta($post->ID, '_service_contact_form', true);

    echo '<table class="form-table">';
    
    // Service Price
    echo '<tr>';
    echo '<th scope="row"><label for="service_price">' . __('Service Price', 'ib-business') . '</label></th>';
    echo '<td><input type="text" id="service_price" name="service_price" value="' . esc_attr($service_price) . '" class="regular-text" placeholder="' . __('e.g., Rp 1,000,000', 'ib-business') . '" /></td>';
    echo '</tr>';
    
    // Service Duration
    echo '<tr>';
    echo '<th scope="row"><label for="service_duration">' . __('Service Duration', 'ib-business') . '</label></th>';
    echo '<td><input type="text" id="service_duration" name="service_duration" value="' . esc_attr($service_duration) . '" class="regular-text" placeholder="' . __('e.g., 2-4 weeks', 'ib-business') . '" /></td>';
    echo '</tr>';
    
    // Service Icon
    echo '<tr>';
    echo '<th scope="row"><label for="service_icon">' . __('Service Icon (Font Awesome class)', 'ib-business') . '</label></th>';
    echo '<td><input type="text" id="service_icon" name="service_icon" value="' . esc_attr($service_icon) . '" class="regular-text" placeholder="' . __('e.g., fas fa-cog', 'ib-business') . '" /></td>';
    echo '</tr>';
    
    // Service Features
    echo '<tr>';
    echo '<th scope="row"><label for="service_features">' . __('Service Features (one per line)', 'ib-business') . '</label></th>';
    echo '<td><textarea id="service_features" name="service_features" rows="5" cols="50" class="large-text">' . esc_textarea($service_features) . '</textarea></td>';
    echo '</tr>';
    
    // Contact Form Shortcode
    echo '<tr>';
    echo '<th scope="row"><label for="service_contact_form">' . __('Contact Form Shortcode', 'ib-business') . '</label></th>';
    echo '<td><input type="text" id="service_contact_form" name="service_contact_form" value="' . esc_attr($service_contact_form) . '" class="regular-text" placeholder="' . __('[contact-form-7 id="123"]', 'ib-business') . '" /></td>';
    echo '</tr>';
    
    echo '</table>';
}

/**
 * Save service meta box data
 */
function ib_business_save_service_meta_box_data($post_id) {
    // Check if nonce is valid
    if (!isset($_POST['ib_business_service_meta_box_nonce'])) {
        return;
    }

    if (!wp_verify_nonce($_POST['ib_business_service_meta_box_nonce'], 'ib_business_service_meta_box')) {
        return;
    }

    // Check if user has permissions to save data
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Check if not an autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Save meta fields
    $fields = array(
        'service_price',
        'service_duration',
        'service_icon',
        'service_features',
        'service_contact_form'
    );

    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
        }
    }
}
add_action('save_post', 'ib_business_save_service_meta_box_data');

/**
 * Add custom columns to services admin list
 */
function ib_business_services_columns($columns) {
    $new_columns = array();
    
    foreach ($columns as $key => $value) {
        $new_columns[$key] = $value;
        
        if ($key === 'title') {
            $new_columns['service_price'] = __('Price', 'ib-business');
            $new_columns['service_duration'] = __('Duration', 'ib-business');
        }
    }
    
    return $new_columns;
}
add_filter('manage_services_posts_columns', 'ib_business_services_columns');

/**
 * Populate custom columns data
 */
function ib_business_services_custom_columns($column, $post_id) {
    switch ($column) {
        case 'service_price':
            $price = get_post_meta($post_id, '_service_price', true);
            echo $price ? esc_html($price) : '—';
            break;
            
        case 'service_duration':
            $duration = get_post_meta($post_id, '_service_duration', true);
            echo $duration ? esc_html($duration) : '—';
            break;
    }
}
add_action('manage_services_posts_custom_column', 'ib_business_services_custom_columns', 10, 2);
