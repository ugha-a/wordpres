<?php
/**
 * Widgets for IB Business Plugin
 *
 * @package IB_Business
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Contact Widget Class
 */
class IB_Contact_Widget extends WP_Widget {

    /**
     * Constructor
     */
    public function __construct() {
        parent::__construct(
            'ib_contact_widget',
            __('IB Contact Info', 'ib-business'),
            array(
                'description' => __('Display contact information with phone, email, and address.', 'ib-business'),
                'classname' => 'ib-contact-widget',
            )
        );
    }

    /**
     * Frontend display of widget
     */
    public function widget($args, $instance) {
        echo $args['before_widget'];

        $title = !empty($instance['title']) ? $instance['title'] : '';
        $title = apply_filters('widget_title', $title, $instance, $this->id_base);

        if (!empty($title)) {
            echo $args['before_title'] . $title . $args['after_title'];
        }

        // Get widget options
        $show_phone = !empty($instance['show_phone']) ? $instance['show_phone'] : true;
        $show_email = !empty($instance['show_email']) ? $instance['show_email'] : true;
        $show_address = !empty($instance['show_address']) ? $instance['show_address'] : true;
        $custom_phone = !empty($instance['custom_phone']) ? $instance['custom_phone'] : '';
        $custom_email = !empty($instance['custom_email']) ? $instance['custom_email'] : '';
        $custom_address = !empty($instance['custom_address']) ? $instance['custom_address'] : '';

        // Get default values from plugin settings
        $default_phone = get_option('ib_business_contact_phone', '+62 21 1234 5678');
        $default_email = get_option('ib_business_contact_email', get_option('admin_email'));
        $default_address = get_option('ib_business_business_address', 'Jakarta, Indonesia');

        // Use custom values if provided, otherwise use defaults
        $phone = !empty($custom_phone) ? $custom_phone : $default_phone;
        $email = !empty($custom_email) ? $custom_email : $default_email;
        $address = !empty($custom_address) ? $custom_address : $default_address;

        echo '<div class="ib-contact-widget-content">';

        if ($show_phone && !empty($phone)) {
            echo '<div class="contact-item phone">';
            echo '<i class="fas fa-phone"></i> ';
            echo '<a href="tel:' . esc_attr(str_replace(' ', '', $phone)) . '">' . esc_html($phone) . '</a>';
            echo '</div>';
        }

        if ($show_email && !empty($email)) {
            echo '<div class="contact-item email">';
            echo '<i class="fas fa-envelope"></i> ';
            echo '<a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a>';
            echo '</div>';
        }

        if ($show_address && !empty($address)) {
            echo '<div class="contact-item address">';
            echo '<i class="fas fa-map-marker-alt"></i> ';
            echo '<span>' . esc_html($address) . '</span>';
            echo '</div>';
        }

        echo '</div>';

        echo $args['after_widget'];
    }

    /**
     * Backend widget form
     */
    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Contact Us', 'ib-business');
        $show_phone = isset($instance['show_phone']) ? (bool) $instance['show_phone'] : true;
        $show_email = isset($instance['show_email']) ? (bool) $instance['show_email'] : true;
        $show_address = isset($instance['show_address']) ? (bool) $instance['show_address'] : true;
        $custom_phone = !empty($instance['custom_phone']) ? $instance['custom_phone'] : '';
        $custom_email = !empty($instance['custom_email']) ? $instance['custom_email'] : '';
        $custom_address = !empty($instance['custom_address']) ? $instance['custom_address'] : '';

        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php _e('Title:', 'ib-business'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>

        <p>
            <strong><?php _e('Display Options:', 'ib-business'); ?></strong>
        </p>

        <p>
            <input class="checkbox" type="checkbox" <?php checked($show_phone); ?> id="<?php echo esc_attr($this->get_field_id('show_phone')); ?>" name="<?php echo esc_attr($this->get_field_name('show_phone')); ?>" />
            <label for="<?php echo esc_attr($this->get_field_id('show_phone')); ?>"><?php _e('Show Phone', 'ib-business'); ?></label>
        </p>

        <p>
            <input class="checkbox" type="checkbox" <?php checked($show_email); ?> id="<?php echo esc_attr($this->get_field_id('show_email')); ?>" name="<?php echo esc_attr($this->get_field_name('show_email')); ?>" />
            <label for="<?php echo esc_attr($this->get_field_id('show_email')); ?>"><?php _e('Show Email', 'ib-business'); ?></label>
        </p>

        <p>
            <input class="checkbox" type="checkbox" <?php checked($show_address); ?> id="<?php echo esc_attr($this->get_field_id('show_address')); ?>" name="<?php echo esc_attr($this->get_field_name('show_address')); ?>" />
            <label for="<?php echo esc_attr($this->get_field_id('show_address')); ?>"><?php _e('Show Address', 'ib-business'); ?></label>
        </p>

        <p>
            <strong><?php _e('Custom Values (leave empty to use plugin defaults):', 'ib-business'); ?></strong>
        </p>

        <p>
            <label for="<?php echo esc_attr($this->get_field_id('custom_phone')); ?>"><?php _e('Custom Phone:', 'ib-business'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('custom_phone')); ?>" name="<?php echo esc_attr($this->get_field_name('custom_phone')); ?>" type="text" value="<?php echo esc_attr($custom_phone); ?>">
        </p>

        <p>
            <label for="<?php echo esc_attr($this->get_field_id('custom_email')); ?>"><?php _e('Custom Email:', 'ib-business'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('custom_email')); ?>" name="<?php echo esc_attr($this->get_field_name('custom_email')); ?>" type="email" value="<?php echo esc_attr($custom_email); ?>">
        </p>

        <p>
            <label for="<?php echo esc_attr($this->get_field_id('custom_address')); ?>"><?php _e('Custom Address:', 'ib-business'); ?></label>
            <textarea class="widefat" id="<?php echo esc_attr($this->get_field_id('custom_address')); ?>" name="<?php echo esc_attr($this->get_field_name('custom_address')); ?>" rows="3"><?php echo esc_textarea($custom_address); ?></textarea>
        </p>
        <?php
    }

    /**
     * Sanitize widget form values as they are saved
     */
    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? sanitize_text_field($new_instance['title']) : '';
        $instance['show_phone'] = !empty($new_instance['show_phone']) ? 1 : 0;
        $instance['show_email'] = !empty($new_instance['show_email']) ? 1 : 0;
        $instance['show_address'] = !empty($new_instance['show_address']) ? 1 : 0;
        $instance['custom_phone'] = (!empty($new_instance['custom_phone'])) ? sanitize_text_field($new_instance['custom_phone']) : '';
        $instance['custom_email'] = (!empty($new_instance['custom_email'])) ? sanitize_email($new_instance['custom_email']) : '';
        $instance['custom_address'] = (!empty($new_instance['custom_address'])) ? sanitize_textarea_field($new_instance['custom_address']) : '';

        return $instance;
    }
}

/**
 * Services Widget Class
 */
class IB_Services_Widget extends WP_Widget {

    /**
     * Constructor
     */
    public function __construct() {
        parent::__construct(
            'ib_services_widget',
            __('IB Recent Services', 'ib-business'),
            array(
                'description' => __('Display recent services in sidebar.', 'ib-business'),
                'classname' => 'ib-services-widget',
            )
        );
    }

    /**
     * Frontend display of widget
     */
    public function widget($args, $instance) {
        echo $args['before_widget'];

        $title = !empty($instance['title']) ? $instance['title'] : '';
        $title = apply_filters('widget_title', $title, $instance, $this->id_base);

        if (!empty($title)) {
            echo $args['before_title'] . $title . $args['after_title'];
        }

        $number = !empty($instance['number']) ? absint($instance['number']) : 5;
        $show_thumbnail = !empty($instance['show_thumbnail']) ? $instance['show_thumbnail'] : true;
        $category = !empty($instance['category']) ? $instance['category'] : '';

        // Query services
        $query_args = array(
            'post_type' => 'services',
            'posts_per_page' => $number,
            'post_status' => 'publish',
            'orderby' => 'date',
            'order' => 'DESC'
        );

        if (!empty($category)) {
            $query_args['tax_query'] = array(
                array(
                    'taxonomy' => 'service-category',
                    'field'    => 'slug',
                    'terms'    => $category,
                ),
            );
        }

        $services = new WP_Query($query_args);

        if ($services->have_posts()) {
            echo '<ul class="ib-services-widget-list">';

            while ($services->have_posts()) {
                $services->the_post();
                echo '<li class="service-item">';

                if ($show_thumbnail && has_post_thumbnail()) {
                    echo '<div class="service-thumbnail">';
                    echo '<a href="' . esc_url(get_permalink()) . '">';
                    the_post_thumbnail('thumbnail');
                    echo '</a>';
                    echo '</div>';
                }

                echo '<div class="service-info">';
                echo '<h4 class="service-title">';
                echo '<a href="' . esc_url(get_permalink()) . '">' . get_the_title() . '</a>';
                echo '</h4>';

                $price = get_post_meta(get_the_ID(), '_service_price', true);
                if (!empty($price)) {
                    echo '<div class="service-price">' . esc_html($price) . '</div>';
                }

                echo '</div>';
                echo '</li>';
            }

            echo '</ul>';
            wp_reset_postdata();
        } else {
            echo '<p>' . __('No services found.', 'ib-business') . '</p>';
        }

        echo $args['after_widget'];
    }

    /**
     * Backend widget form
     */
    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Recent Services', 'ib-business');
        $number = !empty($instance['number']) ? absint($instance['number']) : 5;
        $show_thumbnail = isset($instance['show_thumbnail']) ? (bool) $instance['show_thumbnail'] : true;
        $category = !empty($instance['category']) ? $instance['category'] : '';

        // Get service categories
        $categories = get_terms(array(
            'taxonomy' => 'service-category',
            'hide_empty' => false,
        ));

        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php _e('Title:', 'ib-business'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>

        <p>
            <label for="<?php echo esc_attr($this->get_field_id('number')); ?>"><?php _e('Number of services to show:', 'ib-business'); ?></label>
            <input class="tiny-text" id="<?php echo esc_attr($this->get_field_id('number')); ?>" name="<?php echo esc_attr($this->get_field_name('number')); ?>" type="number" step="1" min="1" value="<?php echo esc_attr($number); ?>" size="3">
        </p>

        <p>
            <input class="checkbox" type="checkbox" <?php checked($show_thumbnail); ?> id="<?php echo esc_attr($this->get_field_id('show_thumbnail')); ?>" name="<?php echo esc_attr($this->get_field_name('show_thumbnail')); ?>" />
            <label for="<?php echo esc_attr($this->get_field_id('show_thumbnail')); ?>"><?php _e('Show thumbnail', 'ib-business'); ?></label>
        </p>

        <p>
            <label for="<?php echo esc_attr($this->get_field_id('category')); ?>"><?php _e('Category:', 'ib-business'); ?></label>
            <select class="widefat" id="<?php echo esc_attr($this->get_field_id('category')); ?>" name="<?php echo esc_attr($this->get_field_name('category')); ?>">
                <option value=""><?php _e('All Categories', 'ib-business'); ?></option>
                <?php if (!empty($categories)) : ?>
                    <?php foreach ($categories as $cat) : ?>
                        <option value="<?php echo esc_attr($cat->slug); ?>" <?php selected($category, $cat->slug); ?>>
                            <?php echo esc_html($cat->name); ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </p>
        <?php
    }

    /**
     * Sanitize widget form values as they are saved
     */
    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? sanitize_text_field($new_instance['title']) : '';
        $instance['number'] = (!empty($new_instance['number'])) ? absint($new_instance['number']) : 5;
        $instance['show_thumbnail'] = !empty($new_instance['show_thumbnail']) ? 1 : 0;
        $instance['category'] = (!empty($new_instance['category'])) ? sanitize_text_field($new_instance['category']) : '';

        return $instance;
    }
}

/**
 * Register widgets
 */
function ib_business_register_widgets() {
    register_widget('IB_Contact_Widget');
    register_widget('IB_Services_Widget');
}
add_action('widgets_init', 'ib_business_register_widgets');

/**
 * Enqueue widget styles
 */
function ib_business_widget_styles() {
    if (is_active_widget(false, false, 'ib_contact_widget') || is_active_widget(false, false, 'ib_services_widget')) {
        ?>
        <style>
        /* Contact Widget Styles */
        .ib-contact-widget-content .contact-item {
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .ib-contact-widget-content .contact-item i {
            color: #0A53B3;
            width: 18px;
            font-size: 0.9rem;
        }
        
        .ib-contact-widget-content .contact-item a {
            color: #333;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .ib-contact-widget-content .contact-item a:hover {
            color: #0A53B3;
        }
        
        /* Services Widget Styles */
        .ib-services-widget-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .ib-services-widget-list .service-item {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }
        
        .ib-services-widget-list .service-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .ib-services-widget-list .service-thumbnail {
            flex-shrink: 0;
        }
        
        .ib-services-widget-list .service-thumbnail img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
        }
        
        .ib-services-widget-list .service-info {
            flex: 1;
        }
        
        .ib-services-widget-list .service-title {
            margin: 0 0 0.25rem 0;
            font-size: 0.9rem;
            line-height: 1.3;
        }
        
        .ib-services-widget-list .service-title a {
            color: #333;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .ib-services-widget-list .service-title a:hover {
            color: #0A53B3;
        }
        
        .ib-services-widget-list .service-price {
            font-size: 0.8rem;
            color: #E4A11B;
            font-weight: 600;
        }
        </style>
        <?php
    }
}
add_action('wp_head', 'ib_business_widget_styles');
