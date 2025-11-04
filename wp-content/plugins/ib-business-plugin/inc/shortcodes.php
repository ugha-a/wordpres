<?php
/**
 * Shortcodes for IB Business Plugin
 *
 * @package IB_Business
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Services shortcode [ib_services]
 */
function ib_business_services_shortcode($atts) {
    // Parse shortcode attributes
    $atts = shortcode_atts(array(
        'cols' => '3',
        'limit' => '6',
        'order' => 'DESC',
        'orderby' => 'date',
        'category' => '',
        'ids' => '',
        'show_excerpt' => 'true',
        'show_price' => 'true',
        'show_button' => 'true',
        'button_text' => __('Learn More', 'ib-business'),
        'class' => '',
    ), $atts, 'ib_services');

    // Sanitize attributes
    $cols = absint($atts['cols']);
    $limit = absint($atts['limit']);
    $order = in_array(strtoupper($atts['order']), array('ASC', 'DESC')) ? strtoupper($atts['order']) : 'DESC';
    $orderby = sanitize_text_field($atts['orderby']);
    $category = sanitize_text_field($atts['category']);
    $ids = sanitize_text_field($atts['ids']);
    $show_excerpt = filter_var($atts['show_excerpt'], FILTER_VALIDATE_BOOLEAN);
    $show_price = filter_var($atts['show_price'], FILTER_VALIDATE_BOOLEAN);
    $show_button = filter_var($atts['show_button'], FILTER_VALIDATE_BOOLEAN);
    $button_text = sanitize_text_field($atts['button_text']);
    $class = sanitize_html_class($atts['class']);

    // Build query arguments
    $args = array(
        'post_type' => 'services',
        'post_status' => 'publish',
        'posts_per_page' => $limit,
        'order' => $order,
        'orderby' => $orderby,
    );

    // Add category filter
    if (!empty($category)) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'service-category',
                'field'    => 'slug',
                'terms'    => $category,
            ),
        );
    }

    // Add specific IDs filter
    if (!empty($ids)) {
        $ids_array = array_map('absint', explode(',', $ids));
        $args['post__in'] = $ids_array;
        $args['orderby'] = 'post__in';
    }

    // Execute query
    $services_query = new WP_Query($args);

    if (!$services_query->have_posts()) {
        return '<p>' . __('No services found.', 'ib-business') . '</p>';
    }

    // Start output buffering
    ob_start();

    // Generate unique ID for this shortcode instance
    $unique_id = 'ib-services-' . uniqid();

    // Output HTML
    echo '<div id="' . esc_attr($unique_id) . '" class="ib-services-grid ' . esc_attr($class) . '" data-cols="' . esc_attr($cols) . '">';

    while ($services_query->have_posts()) {
        $services_query->the_post();
        
        // Get service meta data
        $service_price = get_post_meta(get_the_ID(), '_service_price', true);
        $service_duration = get_post_meta(get_the_ID(), '_service_duration', true);
        $service_icon = get_post_meta(get_the_ID(), '_service_icon', true);
        $service_features = get_post_meta(get_the_ID(), '_service_features', true);

        // Get service categories
        $categories = get_the_terms(get_the_ID(), 'service-category');
        $category_class = '';
        $category_name = '';
        if ($categories && !is_wp_error($categories)) {
            $category = $categories[0];
            $category_class = 'category-' . $category->slug;
            $category_name = $category->name;
        }

        echo '<div class="ib-service-card ' . esc_attr($category_class) . '">';
        
        // Service icon
        if (!empty($service_icon)) {
            echo '<div class="service-icon">';
            echo '<i class="' . esc_attr($service_icon) . '"></i>';
            echo '</div>';
        }

        // Featured image
        if (has_post_thumbnail()) {
            echo '<div class="service-image">';
            echo '<a href="' . esc_url(get_permalink()) . '">';
            the_post_thumbnail('medium', array('alt' => get_the_title()));
            echo '</a>';
            echo '</div>';
        }

        echo '<div class="service-content">';
        
        // Category
        if (!empty($category_name)) {
            echo '<div class="service-category">' . esc_html($category_name) . '</div>';
        }

        // Title
        echo '<h3 class="service-title">';
        echo '<a href="' . esc_url(get_permalink()) . '">' . get_the_title() . '</a>';
        echo '</h3>';

        // Excerpt
        if ($show_excerpt) {
            echo '<div class="service-excerpt">';
            if (has_excerpt()) {
                the_excerpt();
            } else {
                echo wp_trim_words(get_the_content(), 25, '...');
            }
            echo '</div>';
        }

        // Service details
        echo '<div class="service-details">';
        
        if (!empty($service_price) && $show_price) {
            echo '<div class="service-price">';
            echo '<span class="price-label">' . __('Price:', 'ib-business') . '</span> ';
            echo '<span class="price-value">' . esc_html($service_price) . '</span>';
            echo '</div>';
        }

        if (!empty($service_duration)) {
            echo '<div class="service-duration">';
            echo '<span class="duration-label">' . __('Duration:', 'ib-business') . '</span> ';
            echo '<span class="duration-value">' . esc_html($service_duration) . '</span>';
            echo '</div>';
        }

        echo '</div>'; // .service-details

        // Service features (if available)
        if (!empty($service_features)) {
            $features = explode("\n", $service_features);
            if (count($features) > 0) {
                echo '<ul class="service-features">';
                foreach ($features as $feature) {
                    $feature = trim($feature);
                    if (!empty($feature)) {
                        echo '<li>' . esc_html($feature) . '</li>';
                    }
                }
                echo '</ul>';
            }
        }

        // Button
        if ($show_button) {
            echo '<div class="service-button">';
            echo '<a href="' . esc_url(get_permalink()) . '" class="btn btn-primary">';
            echo esc_html($button_text);
            echo '</a>';
            echo '</div>';
        }

        echo '</div>'; // .service-content
        echo '</div>'; // .ib-service-card
    }

    echo '</div>'; // .ib-services-grid

    // Reset post data
    wp_reset_postdata();

    // Add inline CSS for grid layout
    echo '<style>
    #' . esc_attr($unique_id) . ' {
        display: grid;
        gap: 2rem;
        margin-bottom: 2rem;
    }
    
    #' . esc_attr($unique_id) . '[data-cols="1"] { grid-template-columns: 1fr; }
    #' . esc_attr($unique_id) . '[data-cols="2"] { grid-template-columns: repeat(2, 1fr); }
    #' . esc_attr($unique_id) . '[data-cols="3"] { grid-template-columns: repeat(3, 1fr); }
    #' . esc_attr($unique_id) . '[data-cols="4"] { grid-template-columns: repeat(4, 1fr); }
    
    .ib-service-card {
        background: #fff;
        border-radius: 8px;
        padding: 2rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        text-align: center;
    }
    
    .ib-service-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }
    
    .service-icon {
        font-size: 3rem;
        color: #0A53B3;
        margin-bottom: 1rem;
    }
    
    .service-image {
        margin-bottom: 1rem;
    }
    
    .service-image img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 6px;
    }
    
    .service-category {
        font-size: 0.9rem;
        color: #E4A11B;
        font-weight: 600;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .service-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 1rem;
        color: #0A53B3;
    }
    
    .service-title a {
        color: inherit;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .service-title a:hover {
        color: #1976D2;
    }
    
    .service-excerpt {
        color: #666;
        margin-bottom: 1rem;
        line-height: 1.6;
    }
    
    .service-details {
        margin-bottom: 1rem;
        font-size: 0.9rem;
    }
    
    .service-price,
    .service-duration {
        margin-bottom: 0.5rem;
    }
    
    .price-label,
    .duration-label {
        font-weight: 600;
        color: #333;
    }
    
    .price-value {
        color: #E4A11B;
        font-weight: 600;
    }
    
    .service-features {
        list-style: none;
        padding: 0;
        margin-bottom: 1.5rem;
        text-align: left;
    }
    
    .service-features li {
        padding: 0.25rem 0;
        position: relative;
        padding-left: 1.5rem;
    }
    
    .service-features li:before {
        content: "✓";
        position: absolute;
        left: 0;
        color: #28a745;
        font-weight: bold;
    }
    
    .service-button .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.75rem 1.5rem;
        background: #0A53B3;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .service-button .btn:hover {
        background: #1976D2;
        transform: translateY(-2px);
    }
    
    @media (max-width: 768px) {
        #' . esc_attr($unique_id) . '[data-cols="2"],
        #' . esc_attr($unique_id) . '[data-cols="3"],
        #' . esc_attr($unique_id) . '[data-cols="4"] {
            grid-template-columns: 1fr;
        }
        
        .ib-service-card {
            padding: 1.5rem;
        }
    }
    </style>';

    return ob_get_clean();
}
add_shortcode('ib_services', 'ib_business_services_shortcode');

/**
 * Contact info shortcode [ib_contact]
 */
function ib_business_contact_shortcode($atts) {
    $atts = shortcode_atts(array(
        'show_email' => 'true',
        'show_phone' => 'true',
        'show_address' => 'true',
        'style' => 'default',
        'class' => '',
    ), $atts, 'ib_contact');

    $show_email = filter_var($atts['show_email'], FILTER_VALIDATE_BOOLEAN);
    $show_phone = filter_var($atts['show_phone'], FILTER_VALIDATE_BOOLEAN);
    $show_address = filter_var($atts['show_address'], FILTER_VALIDATE_BOOLEAN);
    $style = sanitize_text_field($atts['style']);
    $class = sanitize_html_class($atts['class']);

    // Get contact information from plugin options
    $email = get_option('ib_business_contact_email', get_option('admin_email'));
    $phone = get_option('ib_business_contact_phone', '+62 21 1234 5678');
    $address = get_option('ib_business_business_address', 'Jakarta, Indonesia');

    ob_start();

    echo '<div class="ib-contact-info ' . esc_attr($style) . ' ' . esc_attr($class) . '">';

    if ($show_email && !empty($email)) {
        echo '<div class="contact-item contact-email">';
        echo '<i class="fas fa-envelope"></i> ';
        echo '<a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a>';
        echo '</div>';
    }

    if ($show_phone && !empty($phone)) {
        echo '<div class="contact-item contact-phone">';
        echo '<i class="fas fa-phone"></i> ';
        echo '<a href="tel:' . esc_attr(str_replace(' ', '', $phone)) . '">' . esc_html($phone) . '</a>';
        echo '</div>';
    }

    if ($show_address && !empty($address)) {
        echo '<div class="contact-item contact-address">';
        echo '<i class="fas fa-map-marker-alt"></i> ';
        echo esc_html($address);
        echo '</div>';
    }

    echo '</div>';

    // Add CSS for contact info
    echo '<style>
    .ib-contact-info {
        margin: 1rem 0;
    }
    
    .contact-item {
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .contact-item i {
        color: #0A53B3;
        width: 20px;
    }
    
    .contact-item a {
        color: #0A53B3;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .contact-item a:hover {
        color: #1976D2;
    }
    
    .ib-contact-info.inline .contact-item {
        display: inline-flex;
        margin-right: 2rem;
        margin-bottom: 0;
    }
    
    .ib-contact-info.cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }
    
    .ib-contact-info.cards .contact-item {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 6px;
        text-align: center;
        flex-direction: column;
        gap: 0.5rem;
    }
    </style>';

    return ob_get_clean();
}
add_shortcode('ib_contact', 'ib_business_contact_shortcode');
