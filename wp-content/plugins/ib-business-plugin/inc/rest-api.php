<?php
/**
 * REST API endpoints for IB Business Plugin
 *
 * @package IB_Business
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register REST API routes
 */
function ib_business_register_rest_routes() {
    register_rest_route('ib/v1', '/services', array(
        'methods' => 'GET',
        'callback' => 'ib_business_get_services',
        'permission_callback' => '__return_true',
        'args' => array(
            'per_page' => array(
                'description' => __('Maximum number of items to be returned in result set.', 'ib-business'),
                'type' => 'integer',
                'default' => 10,
                'minimum' => 1,
                'maximum' => 100,
            ),
            'page' => array(
                'description' => __('Current page of the collection.', 'ib-business'),
                'type' => 'integer',
                'default' => 1,
                'minimum' => 1,
            ),
            'order' => array(
                'description' => __('Order sort attribute ascending or descending.', 'ib-business'),
                'type' => 'string',
                'default' => 'desc',
                'enum' => array('asc', 'desc'),
            ),
            'orderby' => array(
                'description' => __('Sort collection by attribute.', 'ib-business'),
                'type' => 'string',
                'default' => 'date',
                'enum' => array('date', 'title', 'menu_order'),
            ),
            'category' => array(
                'description' => __('Limit result set to services assigned to specific categories.', 'ib-business'),
                'type' => 'array',
                'items' => array(
                    'type' => 'integer',
                ),
            ),
            'search' => array(
                'description' => __('Limit results to those matching a string.', 'ib-business'),
                'type' => 'string',
            ),
        ),
    ));

    register_rest_route('ib/v1', '/services/(?P<id>\d+)', array(
        'methods' => 'GET',
        'callback' => 'ib_business_get_service',
        'permission_callback' => '__return_true',
        'args' => array(
            'id' => array(
                'description' => __('Unique identifier for the service.', 'ib-business'),
                'type' => 'integer',
            ),
        ),
    ));

    register_rest_route('ib/v1', '/service-categories', array(
        'methods' => 'GET',
        'callback' => 'ib_business_get_service_categories',
        'permission_callback' => '__return_true',
        'args' => array(
            'hide_empty' => array(
                'description' => __('Whether to hide categories not assigned to any services.', 'ib-business'),
                'type' => 'boolean',
                'default' => false,
            ),
        ),
    ));

    register_rest_route('ib/v1', '/contact', array(
        'methods' => 'POST',
        'callback' => 'ib_business_contact_submission',
        'permission_callback' => '__return_true',
        'args' => array(
            'name' => array(
                'description' => __('Contact name.', 'ib-business'),
                'type' => 'string',
                'required' => true,
                'sanitize_callback' => 'sanitize_text_field',
                'validate_callback' => function($param) {
                    return !empty($param);
                }
            ),
            'email' => array(
                'description' => __('Contact email.', 'ib-business'),
                'type' => 'string',
                'format' => 'email',
                'required' => true,
                'sanitize_callback' => 'sanitize_email',
                'validate_callback' => function($param) {
                    return is_email($param);
                }
            ),
            'message' => array(
                'description' => __('Contact message.', 'ib-business'),
                'type' => 'string',
                'required' => true,
                'sanitize_callback' => 'sanitize_textarea_field',
                'validate_callback' => function($param) {
                    return !empty($param);
                }
            ),
            'service_id' => array(
                'description' => __('Related service ID.', 'ib-business'),
                'type' => 'integer',
                'sanitize_callback' => 'absint',
            ),
        ),
    ));
}
add_action('rest_api_init', 'ib_business_register_rest_routes');

/**
 * Get services endpoint
 */
function ib_business_get_services($request) {
    $per_page = $request->get_param('per_page');
    $page = $request->get_param('page');
    $order = $request->get_param('order');
    $orderby = $request->get_param('orderby');
    $category = $request->get_param('category');
    $search = $request->get_param('search');

    $args = array(
        'post_type' => 'services',
        'post_status' => 'publish',
        'posts_per_page' => $per_page,
        'paged' => $page,
        'order' => strtoupper($order),
        'orderby' => $orderby,
    );

    if (!empty($category)) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'service-category',
                'field'    => 'term_id',
                'terms'    => $category,
            ),
        );
    }

    if (!empty($search)) {
        $args['s'] = $search;
    }

    $services_query = new WP_Query($args);
    $services = array();

    if ($services_query->have_posts()) {
        while ($services_query->have_posts()) {
            $services_query->the_post();
            
            $service_data = array(
                'id' => get_the_ID(),
                'title' => get_the_title(),
                'content' => get_the_content(),
                'excerpt' => get_the_excerpt(),
                'featured_image' => get_the_post_thumbnail_url(get_the_ID(), 'large'),
                'permalink' => get_permalink(),
                'date' => get_the_date('c'),
                'modified' => get_the_modified_date('c'),
                'price' => get_post_meta(get_the_ID(), '_service_price', true),
                'duration' => get_post_meta(get_the_ID(), '_service_duration', true),
                'icon' => get_post_meta(get_the_ID(), '_service_icon', true),
                'features' => get_post_meta(get_the_ID(), '_service_features', true),
                'categories' => array(),
                'tags' => array(),
            );

            // Get categories
            $categories = get_the_terms(get_the_ID(), 'service-category');
            if ($categories && !is_wp_error($categories)) {
                foreach ($categories as $category) {
                    $service_data['categories'][] = array(
                        'id' => $category->term_id,
                        'name' => $category->name,
                        'slug' => $category->slug,
                        'icon' => get_term_meta($category->term_id, 'category_icon', true),
                        'color' => get_term_meta($category->term_id, 'category_color', true),
                    );
                }
            }

            // Get tags
            $tags = get_the_terms(get_the_ID(), 'service-tag');
            if ($tags && !is_wp_error($tags)) {
                foreach ($tags as $tag) {
                    $service_data['tags'][] = array(
                        'id' => $tag->term_id,
                        'name' => $tag->name,
                        'slug' => $tag->slug,
                    );
                }
            }

            $services[] = $service_data;
        }
        wp_reset_postdata();
    }

    // Add pagination headers
    $total_posts = $services_query->found_posts;
    $max_pages = ceil($total_posts / $per_page);

    $response = rest_ensure_response($services);
    $response->header('X-WP-Total', $total_posts);
    $response->header('X-WP-TotalPages', $max_pages);

    return $response;
}

/**
 * Get single service endpoint
 */
function ib_business_get_service($request) {
    $id = $request->get_param('id');
    $service = get_post($id);

    if (!$service || $service->post_type !== 'services' || $service->post_status !== 'publish') {
        return new WP_Error('service_not_found', __('Service not found.', 'ib-business'), array('status' => 404));
    }

    $service_data = array(
        'id' => $service->ID,
        'title' => $service->post_title,
        'content' => apply_filters('the_content', $service->post_content),
        'excerpt' => $service->post_excerpt,
        'featured_image' => get_the_post_thumbnail_url($service->ID, 'large'),
        'permalink' => get_permalink($service->ID),
        'date' => get_the_date('c', $service->ID),
        'modified' => get_the_modified_date('c', $service->ID),
        'price' => get_post_meta($service->ID, '_service_price', true),
        'duration' => get_post_meta($service->ID, '_service_duration', true),
        'icon' => get_post_meta($service->ID, '_service_icon', true),
        'features' => get_post_meta($service->ID, '_service_features', true),
        'contact_form' => get_post_meta($service->ID, '_service_contact_form', true),
        'categories' => array(),
        'tags' => array(),
    );

    // Get categories
    $categories = get_the_terms($service->ID, 'service-category');
    if ($categories && !is_wp_error($categories)) {
        foreach ($categories as $category) {
            $service_data['categories'][] = array(
                'id' => $category->term_id,
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
                'icon' => get_term_meta($category->term_id, 'category_icon', true),
                'color' => get_term_meta($category->term_id, 'category_color', true),
                'short_description' => get_term_meta($category->term_id, 'category_description_short', true),
            );
        }
    }

    // Get tags
    $tags = get_the_terms($service->ID, 'service-tag');
    if ($tags && !is_wp_error($tags)) {
        foreach ($tags as $tag) {
            $service_data['tags'][] = array(
                'id' => $tag->term_id,
                'name' => $tag->name,
                'slug' => $tag->slug,
                'description' => $tag->description,
            );
        }
    }

    return rest_ensure_response($service_data);
}

/**
 * Get service categories endpoint
 */
function ib_business_get_service_categories($request) {
    $hide_empty = $request->get_param('hide_empty');

    $terms = get_terms(array(
        'taxonomy' => 'service-category',
        'hide_empty' => $hide_empty,
    ));

    if (is_wp_error($terms)) {
        return new WP_Error('terms_error', __('Could not retrieve categories.', 'ib-business'), array('status' => 500));
    }

    $categories = array();
    foreach ($terms as $term) {
        $categories[] = array(
            'id' => $term->term_id,
            'name' => $term->name,
            'slug' => $term->slug,
            'description' => $term->description,
            'count' => $term->count,
            'icon' => get_term_meta($term->term_id, 'category_icon', true),
            'color' => get_term_meta($term->term_id, 'category_color', true),
            'short_description' => get_term_meta($term->term_id, 'category_description_short', true),
        );
    }

    return rest_ensure_response($categories);
}

/**
 * Contact form submission endpoint
 */
function ib_business_contact_submission($request) {
    $name = $request->get_param('name');
    $email = $request->get_param('email');
    $message = $request->get_param('message');
    $service_id = $request->get_param('service_id');

    // Verify nonce for security (if provided)
    $nonce = $request->get_header('X-WP-Nonce');
    if (!empty($nonce) && !wp_verify_nonce($nonce, 'wp_rest')) {
        return new WP_Error('invalid_nonce', __('Invalid security token.', 'ib-business'), array('status' => 403));
    }

    // Additional validation
    if (strlen($name) < 2) {
        return new WP_Error('invalid_name', __('Name must be at least 2 characters long.', 'ib-business'), array('status' => 400));
    }

    if (strlen($message) < 10) {
        return new WP_Error('invalid_message', __('Message must be at least 10 characters long.', 'ib-business'), array('status' => 400));
    }

    // Prepare email content
    $to = get_option('ib_business_contact_email', get_option('admin_email'));
    $subject = sprintf(__('New Contact Form Submission from %s', 'ib-business'), get_bloginfo('name'));
    
    $email_content = sprintf(
        __("New contact form submission:\n\nName: %s\nEmail: %s\nMessage:\n%s\n\n", 'ib-business'),
        $name,
        $email,
        $message
    );

    if (!empty($service_id)) {
        $service = get_post($service_id);
        if ($service && $service->post_type === 'services') {
            $email_content .= sprintf(__("Related Service: %s\n", 'ib-business'), $service->post_title);
        }
    }

    $email_content .= sprintf(__("Sent from: %s\n", 'ib-business'), home_url());

    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $name . ' <' . $email . '>',
    );

    // Send email
    $sent = wp_mail($to, $subject, $email_content, $headers);

    if (!$sent) {
        return new WP_Error('email_failed', __('Failed to send email. Please try again later.', 'ib-business'), array('status' => 500));
    }

    // Save to database for tracking (optional)
    global $wpdb;
    $table_name = $wpdb->prefix . 'ib_business_contacts';
    
    // Create table if it doesn't exist
    $wpdb->query($wpdb->prepare("
        CREATE TABLE IF NOT EXISTS %s (
            id int(11) NOT NULL AUTO_INCREMENT,
            name varchar(255) NOT NULL,
            email varchar(255) NOT NULL,
            message text NOT NULL,
            service_id int(11) DEFAULT NULL,
            submitted_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) %s
    ", $table_name, $wpdb->get_charset_collate()));

    // Insert contact submission
    $wpdb->insert(
        $table_name,
        array(
            'name' => $name,
            'email' => $email,
            'message' => $message,
            'service_id' => $service_id,
        ),
        array('%s', '%s', '%s', '%d')
    );

    return rest_ensure_response(array(
        'success' => true,
        'message' => __('Thank you for your message. We will get back to you soon!', 'ib-business'),
    ));
}
