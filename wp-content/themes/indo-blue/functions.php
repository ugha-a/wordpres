<?php
/**
 * IndoBlue Theme Functions
 * 
 * @package IndoBlue
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme setup
 */
function indo_blue_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ));
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('wp-block-styles');
    add_theme_support('align-wide');
    add_theme_support('editor-styles');
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => esc_html__('Primary Menu', 'indo-blue'),
        'footer' => esc_html__('Footer Menu', 'indo-blue'),
    ));
    
    // Set content width
    $GLOBALS['content_width'] = 1200;
}
add_action('after_setup_theme', 'indo_blue_setup');

/**
 * Enqueue scripts and styles
 */
function indo_blue_scripts() {
    // Theme styles
    wp_enqueue_style('indo-blue-style', get_stylesheet_uri(), array(), '1.0.0');
    
    // Google Fonts
    wp_enqueue_style('indo-blue-fonts', 
        'https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Roboto:wght@300;400;500&display=swap',
        array(), null
    );
    
    // Check if dist files exist (built by Vite)
    $css_file = get_template_directory() . '/dist/main.css';
    $js_file = get_template_directory() . '/dist/main.js';
    
    if (file_exists($css_file)) {
        wp_enqueue_style('indo-blue-main', 
            get_template_directory_uri() . '/dist/main.css', 
            array('indo-blue-style'), 
            filemtime($css_file)
        );
    }
    
    if (file_exists($js_file)) {
        wp_enqueue_script('indo-blue-main', 
            get_template_directory_uri() . '/dist/main.js', 
            array(), 
            filemtime($js_file), 
            true
        );
    }
    
    // Comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'indo_blue_scripts');

/**
 * Register widget areas
 */
function indo_blue_widgets_init() {
    register_sidebar(array(
        'name'          => esc_html__('Sidebar', 'indo-blue'),
        'id'            => 'sidebar-1',
        'description'   => esc_html__('Add widgets here.', 'indo-blue'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => esc_html__('Footer 1', 'indo-blue'),
        'id'            => 'footer-1',
        'description'   => esc_html__('Footer widget area 1.', 'indo-blue'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));
    
    register_sidebar(array(
        'name'          => esc_html__('Footer 2', 'indo-blue'),
        'id'            => 'footer-2',
        'description'   => esc_html__('Footer widget area 2.', 'indo-blue'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));
    
    register_sidebar(array(
        'name'          => esc_html__('Footer 3', 'indo-blue'),
        'id'            => 'footer-3',
        'description'   => esc_html__('Footer widget area 3.', 'indo-blue'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'indo_blue_widgets_init');

/**
 * Custom logo setup
 */
function indo_blue_custom_logo_setup() {
    $defaults = array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
        'header-text' => array('site-title', 'site-description'),
    );
    add_theme_support('custom-logo', $defaults);
}
add_action('after_setup_theme', 'indo_blue_custom_logo_setup');

/**
 * Add custom classes to body
 */
function indo_blue_body_classes($classes) {
    if (!is_singular()) {
        $classes[] = 'hfeed';
    }
    
    if (!has_nav_menu('primary')) {
        $classes[] = 'no-primary-menu';
    }
    
    return $classes;
}
add_filter('body_class', 'indo_blue_body_classes');

/**
 * Customize excerpt length
 */
function indo_blue_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'indo_blue_excerpt_length');

/**
 * Customize excerpt more text
 */
function indo_blue_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'indo_blue_excerpt_more');

/**
 * Add custom image sizes
 */
function indo_blue_image_sizes() {
    add_image_size('indo-blue-featured', 800, 450, true);
    add_image_size('indo-blue-thumbnail', 400, 300, true);
    add_image_size('indo-blue-small', 200, 150, true);
}
add_action('after_setup_theme', 'indo_blue_image_sizes');

/**
 * Enqueue block editor styles
 */
function indo_blue_block_editor_styles() {
    wp_enqueue_style('indo-blue-block-editor-style', 
        get_template_directory_uri() . '/assets/css/editor-style.css',
        array(),
        '1.0.0'
    );
}
add_action('enqueue_block_editor_assets', 'indo_blue_block_editor_styles');

/**
 * Add theme customizer options
 */
function indo_blue_customize_register($wp_customize) {
    // Hero Section
    $wp_customize->add_section('indo_blue_hero', array(
        'title'    => esc_html__('Hero Section', 'indo-blue'),
        'priority' => 120,
    ));
    
    // Hero Title
    $wp_customize->add_setting('indo_blue_hero_title', array(
        'default'           => esc_html__('Solusi Bisnis Terdepan Indonesia', 'indo-blue'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('indo_blue_hero_title', array(
        'label'   => esc_html__('Hero Title', 'indo-blue'),
        'section' => 'indo_blue_hero',
        'type'    => 'text',
    ));
    
    // Hero Subtitle
    $wp_customize->add_setting('indo_blue_hero_subtitle', array(
        'default'           => esc_html__('Kami menyediakan layanan bisnis berkualitas tinggi dengan sentuhan budaya Indonesia', 'indo-blue'),
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    
    $wp_customize->add_control('indo_blue_hero_subtitle', array(
        'label'   => esc_html__('Hero Subtitle', 'indo-blue'),
        'section' => 'indo_blue_hero',
        'type'    => 'textarea',
    ));
    
    // Hero Button Text
    $wp_customize->add_setting('indo_blue_hero_button_text', array(
        'default'           => esc_html__('Mulai Sekarang', 'indo-blue'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('indo_blue_hero_button_text', array(
        'label'   => esc_html__('Hero Button Text', 'indo-blue'),
        'section' => 'indo_blue_hero',
        'type'    => 'text',
    ));
    
    // Hero Button URL
    $wp_customize->add_setting('indo_blue_hero_button_url', array(
        'default'           => '#contact',
        'sanitize_callback' => 'esc_url_raw',
    ));
    
    $wp_customize->add_control('indo_blue_hero_button_url', array(
        'label'   => esc_html__('Hero Button URL', 'indo-blue'),
        'section' => 'indo_blue_hero',
        'type'    => 'url',
    ));
}
add_action('customize_register', 'indo_blue_customize_register');

/**
 * Template tags and helper functions
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Load template tags file
 */
if (!file_exists(get_template_directory() . '/inc/template-tags.php')) {
    // Create inline template tags if file doesn't exist
    if (!function_exists('indo_blue_posted_on')) {
        function indo_blue_posted_on() {
            $time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
            
            $time_string = sprintf($time_string,
                esc_attr(get_the_date(DATE_W3C)),
                esc_html(get_the_date())
            );
            
            $posted_on = sprintf(
                esc_html_x('Posted on %s', 'post date', 'indo-blue'),
                '<a href="' . esc_url(get_permalink()) . '" rel="bookmark">' . $time_string . '</a>'
            );
            
            echo '<span class="posted-on">' . $posted_on . '</span>';
        }
    }
}

/**
 * Security enhancements
 */
function indo_blue_security() {
    // Remove WordPress version from head
    remove_action('wp_head', 'wp_generator');
    
    // Remove unnecessary head links
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'wp_shortlink_wp_head');
}
add_action('init', 'indo_blue_security');

/**
 * Performance optimizations
 */
function indo_blue_performance() {
    // Remove emoji scripts
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('admin_print_styles', 'print_emoji_styles');
}
add_action('init', 'indo_blue_performance');
