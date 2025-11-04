<?php
/**
 * Custom Taxonomies for IB Business Plugin
 *
 * @package IB_Business
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Service Category Taxonomy
 */
function ib_business_register_service_category_taxonomy() {
    $labels = array(
        'name'                       => _x('Service Categories', 'Taxonomy General Name', 'ib-business'),
        'singular_name'              => _x('Service Category', 'Taxonomy Singular Name', 'ib-business'),
        'menu_name'                  => __('Service Categories', 'ib-business'),
        'all_items'                  => __('All Service Categories', 'ib-business'),
        'parent_item'                => __('Parent Service Category', 'ib-business'),
        'parent_item_colon'          => __('Parent Service Category:', 'ib-business'),
        'new_item_name'              => __('New Service Category Name', 'ib-business'),
        'add_new_item'               => __('Add New Service Category', 'ib-business'),
        'edit_item'                  => __('Edit Service Category', 'ib-business'),
        'update_item'                => __('Update Service Category', 'ib-business'),
        'view_item'                  => __('View Service Category', 'ib-business'),
        'separate_items_with_commas' => __('Separate service categories with commas', 'ib-business'),
        'add_or_remove_items'        => __('Add or remove service categories', 'ib-business'),
        'choose_from_most_used'      => __('Choose from the most used', 'ib-business'),
        'popular_items'              => __('Popular Service Categories', 'ib-business'),
        'search_items'               => __('Search Service Categories', 'ib-business'),
        'not_found'                  => __('Not Found', 'ib-business'),
        'no_terms'                   => __('No service categories', 'ib-business'),
        'items_list'                 => __('Service categories list', 'ib-business'),
        'items_list_navigation'      => __('Service categories list navigation', 'ib-business'),
    );

    $args = array(
        'labels'                     => $labels,
        'hierarchical'               => true,
        'public'                     => true,
        'show_ui'                    => true,
        'show_admin_column'          => true,
        'show_in_nav_menus'          => true,
        'show_tagcloud'              => false,
        'rewrite'                    => array('slug' => 'service-category'),
        'show_in_rest'               => true,
        'rest_base'                  => 'service-categories',
        'rest_controller_class'      => 'WP_REST_Terms_Controller',
    );

    register_taxonomy('service-category', array('services'), $args);
}
add_action('init', 'ib_business_register_service_category_taxonomy', 0);

/**
 * Register Service Tags Taxonomy
 */
function ib_business_register_service_tags_taxonomy() {
    $labels = array(
        'name'                       => _x('Service Tags', 'Taxonomy General Name', 'ib-business'),
        'singular_name'              => _x('Service Tag', 'Taxonomy Singular Name', 'ib-business'),
        'menu_name'                  => __('Service Tags', 'ib-business'),
        'all_items'                  => __('All Service Tags', 'ib-business'),
        'new_item_name'              => __('New Service Tag Name', 'ib-business'),
        'add_new_item'               => __('Add New Service Tag', 'ib-business'),
        'edit_item'                  => __('Edit Service Tag', 'ib-business'),
        'update_item'                => __('Update Service Tag', 'ib-business'),
        'view_item'                  => __('View Service Tag', 'ib-business'),
        'separate_items_with_commas' => __('Separate service tags with commas', 'ib-business'),
        'add_or_remove_items'        => __('Add or remove service tags', 'ib-business'),
        'choose_from_most_used'      => __('Choose from the most used', 'ib-business'),
        'popular_items'              => __('Popular Service Tags', 'ib-business'),
        'search_items'               => __('Search Service Tags', 'ib-business'),
        'not_found'                  => __('Not Found', 'ib-business'),
        'no_terms'                   => __('No service tags', 'ib-business'),
        'items_list'                 => __('Service tags list', 'ib-business'),
        'items_list_navigation'      => __('Service tags list navigation', 'ib-business'),
    );

    $args = array(
        'labels'                     => $labels,
        'hierarchical'               => false,
        'public'                     => true,
        'show_ui'                    => true,
        'show_admin_column'          => true,
        'show_in_nav_menus'          => true,
        'show_tagcloud'              => true,
        'rewrite'                    => array('slug' => 'service-tag'),
        'show_in_rest'               => true,
        'rest_base'                  => 'service-tags',
        'rest_controller_class'      => 'WP_REST_Terms_Controller',
    );

    register_taxonomy('service-tag', array('services'), $args);
}
add_action('init', 'ib_business_register_service_tags_taxonomy', 0);

/**
 * Add custom fields to service category
 */
function ib_business_add_service_category_fields($term) {
    ?>
    <div class="form-field term-group">
        <label for="category-icon"><?php _e('Category Icon', 'ib-business'); ?></label>
        <input type="text" id="category-icon" name="category_icon" placeholder="<?php _e('e.g., fas fa-cog', 'ib-business'); ?>" />
        <p class="description"><?php _e('Font Awesome icon class for this category.', 'ib-business'); ?></p>
    </div>
    
    <div class="form-field term-group">
        <label for="category-color"><?php _e('Category Color', 'ib-business'); ?></label>
        <input type="color" id="category-color" name="category_color" value="#0A53B3" />
        <p class="description"><?php _e('Theme color for this category.', 'ib-business'); ?></p>
    </div>
    
    <div class="form-field term-group">
        <label for="category-description-short"><?php _e('Short Description', 'ib-business'); ?></label>
        <textarea id="category-description-short" name="category_description_short" rows="3" cols="50"></textarea>
        <p class="description"><?php _e('Brief description for category cards.', 'ib-business'); ?></p>
    </div>
    <?php
}
add_action('service-category_add_form_fields', 'ib_business_add_service_category_fields', 10, 2);

/**
 * Edit service category fields
 */
function ib_business_edit_service_category_fields($term) {
    $category_icon = get_term_meta($term->term_id, 'category_icon', true);
    $category_color = get_term_meta($term->term_id, 'category_color', true);
    $category_description_short = get_term_meta($term->term_id, 'category_description_short', true);
    ?>
    <tr class="form-field term-group-wrap">
        <th scope="row">
            <label for="category-icon"><?php _e('Category Icon', 'ib-business'); ?></label>
        </th>
        <td>
            <input type="text" id="category-icon" name="category_icon" value="<?php echo esc_attr($category_icon); ?>" placeholder="<?php _e('e.g., fas fa-cog', 'ib-business'); ?>" />
            <p class="description"><?php _e('Font Awesome icon class for this category.', 'ib-business'); ?></p>
        </td>
    </tr>
    
    <tr class="form-field term-group-wrap">
        <th scope="row">
            <label for="category-color"><?php _e('Category Color', 'ib-business'); ?></label>
        </th>
        <td>
            <input type="color" id="category-color" name="category_color" value="<?php echo esc_attr($category_color ?: '#0A53B3'); ?>" />
            <p class="description"><?php _e('Theme color for this category.', 'ib-business'); ?></p>
        </td>
    </tr>
    
    <tr class="form-field term-group-wrap">
        <th scope="row">
            <label for="category-description-short"><?php _e('Short Description', 'ib-business'); ?></label>
        </th>
        <td>
            <textarea id="category-description-short" name="category_description_short" rows="3" cols="50"><?php echo esc_textarea($category_description_short); ?></textarea>
            <p class="description"><?php _e('Brief description for category cards.', 'ib-business'); ?></p>
        </td>
    </tr>
    <?php
}
add_action('service-category_edit_form_fields', 'ib_business_edit_service_category_fields', 10, 2);

/**
 * Save service category custom fields
 */
function ib_business_save_service_category_fields($term_id) {
    if (isset($_POST['category_icon'])) {
        update_term_meta($term_id, 'category_icon', sanitize_text_field($_POST['category_icon']));
    }
    
    if (isset($_POST['category_color'])) {
        update_term_meta($term_id, 'category_color', sanitize_hex_color($_POST['category_color']));
    }
    
    if (isset($_POST['category_description_short'])) {
        update_term_meta($term_id, 'category_description_short', sanitize_textarea_field($_POST['category_description_short']));
    }
}
add_action('edited_service-category', 'ib_business_save_service_category_fields', 10, 2);
add_action('create_service-category', 'ib_business_save_service_category_fields', 10, 2);

/**
 * Add custom columns to service category admin
 */
function ib_business_service_category_columns($columns) {
    $columns['icon'] = __('Icon', 'ib-business');
    $columns['color'] = __('Color', 'ib-business');
    return $columns;
}
add_filter('manage_edit-service-category_columns', 'ib_business_service_category_columns');

/**
 * Populate custom columns for service category
 */
function ib_business_service_category_custom_columns($out, $column, $term_id) {
    switch ($column) {
        case 'icon':
            $icon = get_term_meta($term_id, 'category_icon', true);
            if ($icon) {
                echo '<i class="' . esc_attr($icon) . '"></i> ' . esc_html($icon);
            } else {
                echo '—';
            }
            break;
            
        case 'color':
            $color = get_term_meta($term_id, 'category_color', true);
            if ($color) {
                echo '<span style="display: inline-block; width: 20px; height: 20px; background-color: ' . esc_attr($color) . '; border-radius: 3px; vertical-align: middle; margin-right: 5px;"></span>';
                echo esc_html($color);
            } else {
                echo '—';
            }
            break;
    }
    return $out;
}
add_filter('manage_service-category_custom_column', 'ib_business_service_category_custom_columns', 10, 3);
