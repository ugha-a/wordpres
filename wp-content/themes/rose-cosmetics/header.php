<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    
    <!-- Preload fonts for better performance -->
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Open+Sans:wght@300;400;500;600&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
    
    <!-- Meta tags for SEO and social sharing -->
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <meta name="keywords" content="kosmetik, skincare, makeup, kecantikan, produk kecantikan, perawatan wajah">
    <meta name="author" content="Rose Beauty Studio">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo esc_url(home_url('/')); ?>">
    <meta property="og:title" content="<?php wp_title('|', true, 'right'); bloginfo('name'); ?>">
    <meta property="og:description" content="<?php bloginfo('description'); ?>">
    <meta property="og:image" content="<?php echo get_template_directory_uri(); ?>/assets/images/og-image.jpg">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?php echo esc_url(home_url('/')); ?>">
    <meta property="twitter:title" content="<?php wp_title('|', true, 'right'); bloginfo('name'); ?>">
    <meta property="twitter:description" content="<?php bloginfo('description'); ?>">
    <meta property="twitter:image" content="<?php echo get_template_directory_uri(); ?>/assets/images/og-image.jpg">
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'rose-cosmetics'); ?></a>

    <header id="masthead" class="site-header">
        <div class="header-container">
            <div class="site-branding">
                <?php
                if (has_custom_logo()) {
                    the_custom_logo();
                } else {
                    ?>
                    <h1 class="site-title">
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo" rel="home">
                            <?php bloginfo('name'); ?>
                        </a>
                    </h1>
                    <?php
                    $description = get_bloginfo('description', 'display');
                    if ($description || is_customize_preview()) {
                        ?>
                        <p class="site-description"><?php echo $description; ?></p>
                        <?php
                    }
                }
                ?>
            </div><!-- .site-branding -->

            <nav id="site-navigation" class="main-navigation">
                <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                    <span class="hamburger">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                    <span class="menu-text"><?php esc_html_e('Menu', 'rose-cosmetics'); ?></span>
                </button>
                
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'menu_id'        => 'primary-menu',
                    'container'      => false,
                    'fallback_cb'    => 'rose_cosmetics_fallback_menu',
                ));
                ?>
                
                <div class="header-actions">
                    <!-- Search Icon -->
                    <button class="search-toggle" aria-label="<?php esc_attr_e('Open search', 'rose-cosmetics'); ?>">
                        <i class="fas fa-search"></i>
                    </button>
                    
                    <!-- Shopping Cart Icon (if WooCommerce is active) -->
                    <?php if (class_exists('WooCommerce')) : ?>
                        <a href="<?php echo esc_url(wc_get_cart_url()); ?>" class="cart-icon">
                            <i class="fas fa-shopping-bag"></i>
                            <span class="cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
                        </a>
                    <?php endif; ?>
                    
                    <!-- Contact/Phone Button -->
                    <a href="tel:+6281234567890" class="contact-button btn-secondary">
                        <i class="fas fa-phone"></i>
                        <span class="contact-text"><?php esc_html_e('Hubungi Kami', 'rose-cosmetics'); ?></span>
                    </a>
                </div>
            </nav><!-- #site-navigation -->
        </div><!-- .header-container -->
        
        <!-- Mobile Search Form -->
        <div class="mobile-search-form" style="display: none;">
            <div class="search-container">
                <?php get_search_form(); ?>
                <button class="search-close" aria-label="<?php esc_attr_e('Close search', 'rose-cosmetics'); ?>">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        
        <!-- Mobile Menu Overlay -->
        <div class="mobile-menu-overlay"></div>
    </header><!-- #masthead -->

    <div id="content" class="site-content">

<?php
/**
 * Fallback menu for when no menu is assigned
 */
function rose_cosmetics_fallback_menu() {
    echo '<ul id="primary-menu" class="menu">';
    echo '<li><a href="' . esc_url(home_url('/')) . '">' . esc_html__('Home', 'rose-cosmetics') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/products/')) . '">' . esc_html__('Products', 'rose-cosmetics') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/about/')) . '">' . esc_html__('About', 'rose-cosmetics') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/contact/')) . '">' . esc_html__('Contact', 'rose-cosmetics') . '</a></li>';
    echo '</ul>';
}
?>
