<?php
/**
 * Rose Cosmetics Theme Functions
 * 
 * @package Rose_Cosmetics
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Setup Theme
 */
function rose_cosmetics_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    add_theme_support('custom-logo');
    add_theme_support('customize-selective-refresh-widgets');
    
    // Add image sizes for products
    add_image_size('product-thumbnail', 300, 300, true);
    add_image_size('product-large', 600, 600, true);
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => esc_html__('Primary Menu', 'rose-cosmetics'),
        'footer' => esc_html__('Footer Menu', 'rose-cosmetics'),
    ));
}
add_action('after_setup_theme', 'rose_cosmetics_setup');

/**
 * Enqueue scripts and styles
 */
function rose_cosmetics_scripts() {
    // Main stylesheet
    wp_enqueue_style('rose-cosmetics-style', get_stylesheet_uri(), array(), '1.0.0');
    
    // Google Fonts
    wp_enqueue_style('rose-cosmetics-fonts', 'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Open+Sans:wght@300;400;500;600&display=swap', array(), null);
    
    // Font Awesome for icons
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css', array(), '6.0.0');
    
    // Main JavaScript
    wp_enqueue_script('rose-cosmetics-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0.0', true);
    
    // Localize script for AJAX
    wp_localize_script('rose-cosmetics-main', 'rose_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('rose_cosmetics_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'rose_cosmetics_scripts');

/**
 * Register Widget Areas
 */
function rose_cosmetics_widgets_init() {
    register_sidebar(array(
        'name'          => esc_html__('Sidebar', 'rose-cosmetics'),
        'id'            => 'sidebar-1',
        'description'   => esc_html__('Add widgets here.', 'rose-cosmetics'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => esc_html__('Footer Widget Area 1', 'rose-cosmetics'),
        'id'            => 'footer-1',
        'description'   => esc_html__('Footer widget area 1', 'rose-cosmetics'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));
    
    register_sidebar(array(
        'name'          => esc_html__('Footer Widget Area 2', 'rose-cosmetics'),
        'id'            => 'footer-2',
        'description'   => esc_html__('Footer widget area 2', 'rose-cosmetics'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));
    
    register_sidebar(array(
        'name'          => esc_html__('Footer Widget Area 3', 'rose-cosmetics'),
        'id'            => 'footer-3',
        'description'   => esc_html__('Footer widget area 3', 'rose-cosmetics'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'rose_cosmetics_widgets_init');

/**
 * Custom post type for Products
 */
function rose_cosmetics_create_product_post_type() {
    register_post_type('product',
        array(
            'labels' => array(
                'name' => __('Products', 'rose-cosmetics'),
                'singular_name' => __('Product', 'rose-cosmetics'),
                'add_new' => __('Add New Product', 'rose-cosmetics'),
                'add_new_item' => __('Add New Product', 'rose-cosmetics'),
                'edit_item' => __('Edit Product', 'rose-cosmetics'),
                'new_item' => __('New Product', 'rose-cosmetics'),
                'view_item' => __('View Product', 'rose-cosmetics'),
                'search_items' => __('Search Products', 'rose-cosmetics'),
                'not_found' => __('No products found', 'rose-cosmetics'),
                'not_found_in_trash' => __('No products found in trash', 'rose-cosmetics'),
            ),
            'public' => true,
            'has_archive' => true,
            'menu_icon' => 'dashicons-store',
            'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
            'rewrite' => array('slug' => 'products'),
            'show_in_rest' => true,
        )
    );
    
    // Register product categories
    register_taxonomy('product_category', 'product', array(
        'hierarchical' => true,
        'labels' => array(
            'name' => __('Product Categories', 'rose-cosmetics'),
            'singular_name' => __('Product Category', 'rose-cosmetics'),
        ),
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'product-category'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'rose_cosmetics_create_product_post_type');

/**
 * Add custom meta boxes for products
 */
function rose_cosmetics_add_product_meta_boxes() {
    add_meta_box(
        'product-details',
        __('Product Details', 'rose-cosmetics'),
        'rose_cosmetics_product_details_callback',
        'product',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'rose_cosmetics_add_product_meta_boxes');

/**
 * Product meta box callback
 */
function rose_cosmetics_product_details_callback($post) {
    wp_nonce_field('rose_cosmetics_save_product_meta', 'rose_cosmetics_product_meta_nonce');
    
    $price = get_post_meta($post->ID, '_product_price', true);
    $sale_price = get_post_meta($post->ID, '_product_sale_price', true);
    $ingredients = get_post_meta($post->ID, '_product_ingredients', true);
    $how_to_use = get_post_meta($post->ID, '_product_how_to_use', true);
    $skin_type = get_post_meta($post->ID, '_product_skin_type', true);
    
    echo '<table class="form-table">';
    echo '<tr>';
    echo '<th><label for="product_price">' . __('Price', 'rose-cosmetics') . '</label></th>';
    echo '<td><input type="text" id="product_price" name="product_price" value="' . esc_attr($price) . '" placeholder="99000" /></td>';
    echo '</tr>';
    echo '<tr>';
    echo '<th><label for="product_sale_price">' . __('Sale Price', 'rose-cosmetics') . '</label></th>';
    echo '<td><input type="text" id="product_sale_price" name="product_sale_price" value="' . esc_attr($sale_price) . '" placeholder="79000" /></td>';
    echo '</tr>';
    echo '<tr>';
    echo '<th><label for="product_skin_type">' . __('Skin Type', 'rose-cosmetics') . '</label></th>';
    echo '<td>';
    echo '<select id="product_skin_type" name="product_skin_type">';
    echo '<option value="">' . __('Select Skin Type', 'rose-cosmetics') . '</option>';
    echo '<option value="all" ' . selected($skin_type, 'all', false) . '>' . __('All Skin Types', 'rose-cosmetics') . '</option>';
    echo '<option value="dry" ' . selected($skin_type, 'dry', false) . '>' . __('Dry Skin', 'rose-cosmetics') . '</option>';
    echo '<option value="oily" ' . selected($skin_type, 'oily', false) . '>' . __('Oily Skin', 'rose-cosmetics') . '</option>';
    echo '<option value="combination" ' . selected($skin_type, 'combination', false) . '>' . __('Combination Skin', 'rose-cosmetics') . '</option>';
    echo '<option value="sensitive" ' . selected($skin_type, 'sensitive', false) . '>' . __('Sensitive Skin', 'rose-cosmetics') . '</option>';
    echo '</select>';
    echo '</td>';
    echo '</tr>';
    echo '<tr>';
    echo '<th><label for="product_ingredients">' . __('Key Ingredients', 'rose-cosmetics') . '</label></th>';
    echo '<td><textarea id="product_ingredients" name="product_ingredients" rows="3" cols="50" placeholder="Rose extract, Vitamin C, Hyaluronic acid...">' . esc_textarea($ingredients) . '</textarea></td>';
    echo '</tr>';
    echo '<tr>';
    echo '<th><label for="product_how_to_use">' . __('How to Use', 'rose-cosmetics') . '</label></th>';
    echo '<td><textarea id="product_how_to_use" name="product_how_to_use" rows="3" cols="50" placeholder="Apply to clean face morning and evening...">' . esc_textarea($how_to_use) . '</textarea></td>';
    echo '</tr>';
    echo '</table>';
}

/**
 * Save product meta data
 */
function rose_cosmetics_save_product_meta($post_id) {
    if (!isset($_POST['rose_cosmetics_product_meta_nonce']) || !wp_verify_nonce($_POST['rose_cosmetics_product_meta_nonce'], 'rose_cosmetics_save_product_meta')) {
        return;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    if (isset($_POST['product_price'])) {
        update_post_meta($post_id, '_product_price', sanitize_text_field($_POST['product_price']));
    }
    
    if (isset($_POST['product_sale_price'])) {
        update_post_meta($post_id, '_product_sale_price', sanitize_text_field($_POST['product_sale_price']));
    }
    
    if (isset($_POST['product_ingredients'])) {
        update_post_meta($post_id, '_product_ingredients', sanitize_textarea_field($_POST['product_ingredients']));
    }
    
    if (isset($_POST['product_how_to_use'])) {
        update_post_meta($post_id, '_product_how_to_use', sanitize_textarea_field($_POST['product_how_to_use']));
    }
    
    if (isset($_POST['product_skin_type'])) {
        update_post_meta($post_id, '_product_skin_type', sanitize_text_field($_POST['product_skin_type']));
    }
}
add_action('save_post', 'rose_cosmetics_save_product_meta');

/**
 * Customizer settings
 */
function rose_cosmetics_customize_register($wp_customize) {
    // Hero Section
    $wp_customize->add_section('hero_section', array(
        'title' => __('Hero Section', 'rose-cosmetics'),
        'priority' => 30,
    ));
    
    $wp_customize->add_setting('hero_title', array(
        'default' => __('Rose Beauty Collection', 'rose-cosmetics'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('hero_title', array(
        'label' => __('Hero Title', 'rose-cosmetics'),
        'section' => 'hero_section',
        'type' => 'text',
    ));
    
    $wp_customize->add_setting('hero_subtitle', array(
        'default' => __('Temukan kecantikan alami dengan koleksi kosmetik premium kami', 'rose-cosmetics'),
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    
    $wp_customize->add_control('hero_subtitle', array(
        'label' => __('Hero Subtitle', 'rose-cosmetics'),
        'section' => 'hero_section',
        'type' => 'textarea',
    ));
    
    $wp_customize->add_setting('hero_button_text', array(
        'default' => __('Jelajahi Koleksi', 'rose-cosmetics'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('hero_button_text', array(
        'label' => __('Hero Button Text', 'rose-cosmetics'),
        'section' => 'hero_section',
        'type' => 'text',
    ));
    
    $wp_customize->add_setting('hero_button_url', array(
        'default' => '#products',
        'sanitize_callback' => 'esc_url_raw',
    ));
    
    $wp_customize->add_control('hero_button_url', array(
        'label' => __('Hero Button URL', 'rose-cosmetics'),
        'section' => 'hero_section',
        'type' => 'url',
    ));
}
add_action('customize_register', 'rose_cosmetics_customize_register');

/**
 * Get product price with formatting
 */
function rose_cosmetics_get_product_price($product_id) {
    $price = get_post_meta($product_id, '_product_price', true);
    $sale_price = get_post_meta($product_id, '_product_sale_price', true);
    
    if ($sale_price && $sale_price < $price) {
        return '<span class="sale-price">Rp ' . number_format($sale_price, 0, ',', '.') . '</span> <span class="original-price">Rp ' . number_format($price, 0, ',', '.') . '</span>';
    } elseif ($price) {
        return '<span class="regular-price">Rp ' . number_format($price, 0, ',', '.') . '</span>';
    }
    
    return '<span class="price-contact">Hubungi untuk harga</span>';
}

/**
 * Custom excerpt length
 */
function rose_cosmetics_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'rose_cosmetics_excerpt_length');

/**
 * Custom excerpt more
 */
function rose_cosmetics_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'rose_cosmetics_excerpt_more');

/**
 * Add custom CSS classes to body
 */
function rose_cosmetics_body_classes($classes) {
    if (is_front_page()) {
        $classes[] = 'home-page';
    }
    
    if (is_post_type_archive('product') || is_tax('product_category')) {
        $classes[] = 'products-page';
    }
    
    return $classes;
}
add_filter('body_class', 'rose_cosmetics_body_classes');
?>
