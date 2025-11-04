<?php
/**
 * Admin functionality for IB Business Plugin
 *
 * @package IB_Business
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add admin menu pages
 */
function ib_business_admin_menu() {
    add_options_page(
        __('IB Business Settings', 'ib-business'),
        __('IB Business', 'ib-business'),
        'manage_options',
        'ib-business-settings',
        'ib_business_settings_page'
    );
}
add_action('admin_menu', 'ib_business_admin_menu');

/**
 * Settings page content
 */
function ib_business_settings_page() {
    if (isset($_POST['submit'])) {
        // Handle form submission
        if (wp_verify_nonce($_POST['ib_business_nonce'], 'ib_business_settings')) {
            $options = array(
                'services_per_page',
                'show_service_excerpt',
                'enable_service_icons',
                'contact_email',
                'contact_phone',
                'business_address',
            );

            foreach ($options as $option) {
                if (isset($_POST[$option])) {
                    $value = $_POST[$option];
                    
                    // Sanitize based on option type
                    switch ($option) {
                        case 'services_per_page':
                            $value = absint($value);
                            break;
                        case 'show_service_excerpt':
                        case 'enable_service_icons':
                            $value = (bool) $value;
                            break;
                        case 'contact_email':
                            $value = sanitize_email($value);
                            break;
                        default:
                            $value = sanitize_text_field($value);
                            break;
                    }
                    
                    update_option('ib_business_' . $option, $value);
                }
            }

            echo '<div class="notice notice-success is-dismissible"><p>' . __('Settings saved!', 'ib-business') . '</p></div>';
        }
    }

    // Get current values
    $services_per_page = get_option('ib_business_services_per_page', 6);
    $show_service_excerpt = get_option('ib_business_show_service_excerpt', true);
    $enable_service_icons = get_option('ib_business_enable_service_icons', true);
    $contact_email = get_option('ib_business_contact_email', get_option('admin_email'));
    $contact_phone = get_option('ib_business_contact_phone', '+62 21 1234 5678');
    $business_address = get_option('ib_business_business_address', 'Jakarta, Indonesia');
    ?>
    
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        
        <form method="post" action="">
            <?php wp_nonce_field('ib_business_settings', 'ib_business_nonce'); ?>
            
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="services_per_page"><?php _e('Services Per Page', 'ib-business'); ?></label>
                    </th>
                    <td>
                        <input type="number" id="services_per_page" name="services_per_page" value="<?php echo esc_attr($services_per_page); ?>" min="1" max="50" class="small-text" />
                        <p class="description"><?php _e('Number of services to display per page in archives.', 'ib-business'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php _e('Service Display Options', 'ib-business'); ?></th>
                    <td>
                        <fieldset>
                            <label>
                                <input type="checkbox" name="show_service_excerpt" value="1" <?php checked($show_service_excerpt); ?> />
                                <?php _e('Show service excerpt in listings', 'ib-business'); ?>
                            </label>
                            <br />
                            <label>
                                <input type="checkbox" name="enable_service_icons" value="1" <?php checked($enable_service_icons); ?> />
                                <?php _e('Enable service icons', 'ib-business'); ?>
                            </label>
                        </fieldset>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="contact_email"><?php _e('Contact Email', 'ib-business'); ?></label>
                    </th>
                    <td>
                        <input type="email" id="contact_email" name="contact_email" value="<?php echo esc_attr($contact_email); ?>" class="regular-text" />
                        <p class="description"><?php _e('Email address for contact forms and widget.', 'ib-business'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="contact_phone"><?php _e('Contact Phone', 'ib-business'); ?></label>
                    </th>
                    <td>
                        <input type="text" id="contact_phone" name="contact_phone" value="<?php echo esc_attr($contact_phone); ?>" class="regular-text" />
                        <p class="description"><?php _e('Phone number for contact widget and shortcodes.', 'ib-business'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="business_address"><?php _e('Business Address', 'ib-business'); ?></label>
                    </th>
                    <td>
                        <textarea id="business_address" name="business_address" rows="3" class="large-text"><?php echo esc_textarea($business_address); ?></textarea>
                        <p class="description"><?php _e('Business address for contact widget and shortcodes.', 'ib-business'); ?></p>
                    </td>
                </tr>
            </table>
            
            <?php submit_button(); ?>
        </form>
        
        <h2><?php _e('Shortcodes', 'ib-business'); ?></h2>
        <div class="card">
            <h3><?php _e('Available Shortcodes', 'ib-business'); ?></h3>
            <p><strong>[ib_services]</strong> - <?php _e('Display services grid', 'ib-business'); ?></p>
            <p><?php _e('Attributes:', 'ib-business'); ?></p>
            <ul>
                <li><code>cols</code> - <?php _e('Number of columns (1-4, default: 3)', 'ib-business'); ?></li>
                <li><code>limit</code> - <?php _e('Number of services to show (default: 6)', 'ib-business'); ?></li>
                <li><code>order</code> - <?php _e('Order direction (ASC/DESC, default: DESC)', 'ib-business'); ?></li>
                <li><code>category</code> - <?php _e('Category slug to filter by', 'ib-business'); ?></li>
                <li><code>show_excerpt</code> - <?php _e('Show excerpt (true/false, default: true)', 'ib-business'); ?></li>
                <li><code>show_price</code> - <?php _e('Show price (true/false, default: true)', 'ib-business'); ?></li>
            </ul>
            
            <p><strong>[ib_contact]</strong> - <?php _e('Display contact information', 'ib-business'); ?></p>
            <p><?php _e('Attributes:', 'ib-business'); ?></p>
            <ul>
                <li><code>show_email</code> - <?php _e('Show email (true/false, default: true)', 'ib-business'); ?></li>
                <li><code>show_phone</code> - <?php _e('Show phone (true/false, default: true)', 'ib-business'); ?></li>
                <li><code>show_address</code> - <?php _e('Show address (true/false, default: true)', 'ib-business'); ?></li>
                <li><code>style</code> - <?php _e('Display style (default/inline/cards)', 'ib-business'); ?></li>
            </ul>
        </div>
        
        <h2><?php _e('REST API Endpoints', 'ib-business'); ?></h2>
        <div class="card">
            <h3><?php _e('Available Endpoints', 'ib-business'); ?></h3>
            <p><strong>GET /wp-json/ib/v1/services</strong> - <?php _e('Get all services', 'ib-business'); ?></p>
            <p><strong>GET /wp-json/ib/v1/services/{id}</strong> - <?php _e('Get single service', 'ib-business'); ?></p>
            <p><strong>GET /wp-json/ib/v1/service-categories</strong> - <?php _e('Get service categories', 'ib-business'); ?></p>
            <p><strong>POST /wp-json/ib/v1/contact</strong> - <?php _e('Submit contact form', 'ib-business'); ?></p>
        </div>
    </div>
    <?php
}

/**
 * Add service statistics meta box to dashboard
 */
function ib_business_dashboard_widgets() {
    wp_add_dashboard_widget(
        'ib_business_stats',
        __('IB Business Statistics', 'ib-business'),
        'ib_business_dashboard_stats_widget'
    );
}
add_action('wp_dashboard_setup', 'ib_business_dashboard_widgets');

/**
 * Dashboard statistics widget content
 */
function ib_business_dashboard_stats_widget() {
    // Get services count
    $services_count = wp_count_posts('services');
    $published_services = $services_count->publish ?? 0;
    $draft_services = $services_count->draft ?? 0;

    // Get categories count
    $categories_count = wp_count_terms(array(
        'taxonomy' => 'service-category',
        'hide_empty' => false,
    ));

    // Get recent contact submissions count (if table exists)
    global $wpdb;
    $contacts_table = $wpdb->prefix . 'ib_business_contacts';
    $recent_contacts = 0;
    
    if ($wpdb->get_var("SHOW TABLES LIKE '$contacts_table'") == $contacts_table) {
        $recent_contacts = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT COUNT(*) FROM $contacts_table WHERE submitted_at > %s",
                date('Y-m-d H:i:s', strtotime('-30 days'))
            )
        );
    }

    ?>
    <div class="ib-business-stats">
        <div class="stat-item">
            <span class="stat-number"><?php echo esc_html($published_services); ?></span>
            <span class="stat-label"><?php _e('Published Services', 'ib-business'); ?></span>
        </div>
        
        <?php if ($draft_services > 0) : ?>
        <div class="stat-item">
            <span class="stat-number"><?php echo esc_html($draft_services); ?></span>
            <span class="stat-label"><?php _e('Draft Services', 'ib-business'); ?></span>
        </div>
        <?php endif; ?>
        
        <div class="stat-item">
            <span class="stat-number"><?php echo esc_html($categories_count); ?></span>
            <span class="stat-label"><?php _e('Service Categories', 'ib-business'); ?></span>
        </div>
        
        <div class="stat-item">
            <span class="stat-number"><?php echo esc_html($recent_contacts); ?></span>
            <span class="stat-label"><?php _e('Recent Contacts (30 days)', 'ib-business'); ?></span>
        </div>
    </div>
    
    <div class="ib-business-quick-links">
        <a href="<?php echo admin_url('post-new.php?post_type=services'); ?>" class="button button-primary">
            <?php _e('Add New Service', 'ib-business'); ?>
        </a>
        <a href="<?php echo admin_url('edit.php?post_type=services'); ?>" class="button">
            <?php _e('Manage Services', 'ib-business'); ?>
        </a>
        <a href="<?php echo admin_url('options-general.php?page=ib-business-settings'); ?>" class="button">
            <?php _e('Plugin Settings', 'ib-business'); ?>
        </a>
    </div>
    
    <style>
    .ib-business-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
        gap: 1rem;
        margin-bottom: 1rem;
    }
    
    .stat-item {
        text-align: center;
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 4px;
    }
    
    .stat-number {
        display: block;
        font-size: 2rem;
        font-weight: bold;
        color: #0A53B3;
    }
    
    .stat-label {
        display: block;
        font-size: 0.9rem;
        color: #666;
        margin-top: 0.5rem;
    }
    
    .ib-business-quick-links {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    
    .ib-business-quick-links .button {
        flex: 1;
        text-align: center;
        min-width: 120px;
    }
    </style>
    <?php
}

/**
 * Add help tab to services post type
 */
function ib_business_add_help_tab() {
    $screen = get_current_screen();
    
    if ($screen->post_type === 'services') {
        $screen->add_help_tab(array(
            'id' => 'ib_business_help',
            'title' => __('IB Business Help', 'ib-business'),
            'content' => sprintf(
                '<h3>%s</h3>
                <p>%s</p>
                <h4>%s</h4>
                <ul>
                    <li>%s</li>
                    <li>%s</li>
                    <li>%s</li>
                    <li>%s</li>
                </ul>
                <h4>%s</h4>
                <p>%s</p>',
                __('Creating Services', 'ib-business'),
                __('Services are the core content type for showcasing your business offerings.', 'ib-business'),
                __('Service Fields:', 'ib-business'),
                __('Price: Set the service pricing (e.g., Rp 1,000,000)', 'ib-business'),
                __('Duration: Specify how long the service takes (e.g., 2-4 weeks)', 'ib-business'),
                __('Icon: Use Font Awesome classes for visual icons (e.g., fas fa-cog)', 'ib-business'),
                __('Features: List key features, one per line', 'ib-business'),
                __('Categories and Tags:', 'ib-business'),
                __('Organize services using categories and tags for better navigation and filtering.', 'ib-business')
            ),
        ));
    }
}
add_action('admin_head', 'ib_business_add_help_tab');
