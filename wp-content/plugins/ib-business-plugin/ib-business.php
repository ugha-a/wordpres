<?php
/**
 * Plugin Name: IB Business Plugin
 * Plugin URI: https://indobusiness.co.id
 * Description: Custom plugin for Indonesia Business theme providing services management, shortcodes, and widgets.
 * Version: 1.0.0
 * Author: Indonesia Business Team
 * Author URI: https://indobusiness.co.id
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ib-business
 * Domain Path: /languages
 * Requires at least: 6.0
 * Tested up to: 6.4
 * Requires PHP: 8.1
 * Network: false
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('IB_BUSINESS_VERSION', '1.0.0');
define('IB_BUSINESS_PLUGIN_URL', plugin_dir_url(__FILE__));
define('IB_BUSINESS_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('IB_BUSINESS_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * Main plugin class
 */
class IB_Business_Plugin {
    
    /**
     * Plugin instance
     */
    private static $instance = null;
    
    /**
     * Get plugin instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct() {
        add_action('init', array($this, 'init'));
        add_action('plugins_loaded', array($this, 'load_textdomain'));
        
        // Activation and deactivation hooks
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
    }
    
    /**
     * Initialize plugin
     */
    public function init() {
        // Include required files
        $this->includes();
        
        // Initialize components
        $this->init_hooks();
    }
    
    /**
     * Include required files
     */
    private function includes() {
        require_once IB_BUSINESS_PLUGIN_PATH . 'inc/post-types.php';
        require_once IB_BUSINESS_PLUGIN_PATH . 'inc/taxonomies.php';
        require_once IB_BUSINESS_PLUGIN_PATH . 'inc/shortcodes.php';
        require_once IB_BUSINESS_PLUGIN_PATH . 'inc/widgets.php';
        require_once IB_BUSINESS_PLUGIN_PATH . 'inc/rest-api.php';
        require_once IB_BUSINESS_PLUGIN_PATH . 'inc/admin.php';
    }
    
    /**
     * Initialize hooks
     */
    private function init_hooks() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('admin_enqueue_scripts', array($this, 'admin_enqueue_scripts'));
    }
    
    /**
     * Load plugin textdomain
     */
    public function load_textdomain() {
        load_plugin_textdomain(
            'ib-business',
            false,
            dirname(IB_BUSINESS_PLUGIN_BASENAME) . '/languages'
        );
    }
    
    /**
     * Enqueue frontend scripts and styles
     */
    public function enqueue_scripts() {
        wp_enqueue_style(
            'ib-business-style',
            IB_BUSINESS_PLUGIN_URL . 'assets/css/ib-business.css',
            array(),
            IB_BUSINESS_VERSION
        );
        
        wp_enqueue_script(
            'ib-business-script',
            IB_BUSINESS_PLUGIN_URL . 'assets/js/ib-business.js',
            array('jquery'),
            IB_BUSINESS_VERSION,
            true
        );
        
        // Localize script for AJAX
        wp_localize_script('ib-business-script', 'ib_business_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('ib_business_nonce'),
        ));
    }
    
    /**
     * Enqueue admin scripts and styles
     */
    public function admin_enqueue_scripts($hook) {
        global $post_type;
        
        if ('services' === $post_type) {
            wp_enqueue_style(
                'ib-business-admin-style',
                IB_BUSINESS_PLUGIN_URL . 'assets/css/admin.css',
                array(),
                IB_BUSINESS_VERSION
            );
            
            wp_enqueue_script(
                'ib-business-admin-script',
                IB_BUSINESS_PLUGIN_URL . 'assets/js/admin.js',
                array('jquery'),
                IB_BUSINESS_VERSION,
                true
            );
        }
    }
    
    /**
     * Plugin activation
     */
    public function activate() {
        // Create custom post types and taxonomies
        $this->init();
        
        // Flush rewrite rules
        flush_rewrite_rules();
        
        // Create database tables if needed
        $this->create_tables();
        
        // Set default options
        $this->set_default_options();
        
        // Add admin notice
        add_option('ib_business_activated', true);
    }
    
    /**
     * Plugin deactivation
     */
    public function deactivate() {
        // Flush rewrite rules
        flush_rewrite_rules();
        
        // Clean up scheduled events
        wp_clear_scheduled_hook('ib_business_daily_cleanup');
    }
    
    /**
     * Create database tables
     */
    private function create_tables() {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'ib_business_stats';
        
        $charset_collate = $wpdb->get_charset_collate();
        
        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            service_id bigint(20) NOT NULL,
            view_count bigint(20) DEFAULT 0,
            inquiry_count bigint(20) DEFAULT 0,
            last_viewed datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY service_id (service_id)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
    
    /**
     * Set default plugin options
     */
    private function set_default_options() {
        $default_options = array(
            'services_per_page' => 6,
            'show_service_excerpt' => true,
            'enable_service_icons' => true,
            'contact_email' => get_option('admin_email'),
            'contact_phone' => '+62 21 1234 5678',
            'business_address' => 'Jakarta, Indonesia',
        );
        
        foreach ($default_options as $option => $value) {
            if (!get_option('ib_business_' . $option)) {
                add_option('ib_business_' . $option, $value);
            }
        }
    }
}

// Initialize plugin
function ib_business_init() {
    return IB_Business_Plugin::get_instance();
}

// Hook into plugins_loaded to ensure WordPress is fully loaded
add_action('plugins_loaded', 'ib_business_init');

// Admin notice on activation
add_action('admin_notices', function() {
    if (get_option('ib_business_activated')) {
        echo '<div class="notice notice-success is-dismissible">';
        echo '<p><strong>' . esc_html__('IB Business Plugin activated successfully!', 'ib-business') . '</strong></p>';
        echo '<p>' . esc_html__('You can now create services and use the [ib_services] shortcode.', 'ib-business') . '</p>';
        echo '</div>';
        delete_option('ib_business_activated');
    }
});
