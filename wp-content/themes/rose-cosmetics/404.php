<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Rose_Cosmetics
 */

get_header();
?>

<main id="primary" class="site-main error-404-page">
    <div class="container">
        <div class="error-404-content">
            
            <div class="error-illustration">
                <div class="error-number">404</div>
                <div class="error-flowers">
                    <span class="flower">🌹</span>
                    <span class="flower">🌸</span>
                    <span class="flower">💐</span>
                </div>
            </div>
            
            <div class="error-text">
                <h1 class="error-title">
                    <?php esc_html_e('Halaman Tidak Ditemukan', 'rose-cosmetics'); ?>
                </h1>
                
                <p class="error-message">
                    <?php esc_html_e('Maaf, halaman yang Anda cari tidak dapat ditemukan. Mungkin halaman tersebut telah dipindahkan, dihapus, atau Anda memasukkan alamat yang salah.', 'rose-cosmetics'); ?>
                </p>
                
                <div class="error-suggestions">
                    <h3><?php esc_html_e('Apa yang bisa Anda lakukan?', 'rose-cosmetics'); ?></h3>
                    <ul>
                        <li>
                            <i class="fas fa-home"></i>
                            <span><?php esc_html_e('Kembali ke halaman utama', 'rose-cosmetics'); ?></span>
                        </li>
                        <li>
                            <i class="fas fa-search"></i>
                            <span><?php esc_html_e('Coba gunakan kotak pencarian di bawah', 'rose-cosmetics'); ?></span>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <span><?php esc_html_e('Hubungi kami jika masalah berlanjut', 'rose-cosmetics'); ?></span>
                        </li>
                    </ul>
                </div>
            </div>
            
        </div>
        
        <!-- Search Form -->
        <div class="error-search">
            <h3><?php esc_html_e('Cari Produk Kecantikan', 'rose-cosmetics'); ?></h3>
            <?php get_search_form(); ?>
        </div>
        
        <!-- Popular Products -->
        <div class="error-popular-products">
            <h3><?php esc_html_e('Produk Populer', 'rose-cosmetics'); ?></h3>
            <div class="products-grid">
                <?php
                $popular_products = new WP_Query(array(
                    'post_type' => 'product',
                    'posts_per_page' => 4,
                    'meta_key' => '_popular_product',
                    'meta_value' => 'yes',
                    'orderby' => 'rand'
                ));
                
                if (!$popular_products->have_posts()) {
                    $popular_products = new WP_Query(array(
                        'post_type' => 'product',
                        'posts_per_page' => 4,
                        'orderby' => 'rand'
                    ));
                }
                
                if ($popular_products->have_posts()) :
                    while ($popular_products->have_posts()) : $popular_products->the_post();
                ?>
                        <div class="product-card">
                            <div class="product-image">
                                <?php if (has_post_thumbnail()) : ?>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('product-thumbnail'); ?>
                                    </a>
                                <?php else : ?>
                                    <a href="<?php the_permalink(); ?>">
                                        <div class="product-placeholder">
                                            <span class="product-emoji">💄</span>
                                        </div>
                                    </a>
                                <?php endif; ?>
                            </div>
                            
                            <div class="product-info">
                                <h4 class="product-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h4>
                                <div class="product-price">
                                    <?php echo rose_cosmetics_get_product_price(get_the_ID()); ?>
                                </div>
                            </div>
                        </div>
                <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    // Show sample products if no products exist
                    for ($i = 1; $i <= 4; $i++) :
                ?>
                        <div class="product-card">
                            <div class="product-image">
                                <div class="product-placeholder">
                                    <span class="product-emoji"><?php echo ['💄', '🧴', '💋', '✨'][$i-1]; ?></span>
                                </div>
                            </div>
                            
                            <div class="product-info">
                                <h4 class="product-title">
                                    <a href="#"><?php echo ['Rose Glow Serum', 'Pink Blush Palette', 'Lipstick Matte', 'Highlighter Shimmer'][$i-1]; ?></a>
                                </h4>
                                <div class="product-price">
                                    <span class="regular-price">Rp <?php echo number_format([150000, 225000, 89000, 175000][$i-1], 0, ',', '.'); ?></span>
                                </div>
                            </div>
                        </div>
                <?php endfor; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Navigation Links -->
        <div class="error-navigation">
            <div class="nav-links">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="nav-link home-link">
                    <i class="fas fa-home"></i>
                    <?php esc_html_e('Beranda', 'rose-cosmetics'); ?>
                </a>
                
                <a href="<?php echo esc_url(home_url('/products/')); ?>" class="nav-link products-link">
                    <i class="fas fa-spa"></i>
                    <?php esc_html_e('Semua Produk', 'rose-cosmetics'); ?>
                </a>
                
                <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="nav-link contact-link">
                    <i class="fas fa-envelope"></i>
                    <?php esc_html_e('Hubungi Kami', 'rose-cosmetics'); ?>
                </a>
                
                <a href="<?php echo esc_url(home_url('/about/')); ?>" class="nav-link about-link">
                    <i class="fas fa-info-circle"></i>
                    <?php esc_html_e('Tentang Kami', 'rose-cosmetics'); ?>
                </a>
            </div>
        </div>
        
    </div>
</main>

<style>
/* 404 Error Page Styles */
.error-404-page {
    padding: 4rem 0;
    text-align: center;
}

.error-404-content {
    max-width: 800px;
    margin: 0 auto 4rem auto;
}

.error-illustration {
    margin-bottom: 3rem;
    position: relative;
}

.error-number {
    font-size: 8rem;
    font-weight: bold;
    background: var(--gradient-pink);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    line-height: 1;
    margin-bottom: 1rem;
}

.error-flowers {
    display: flex;
    justify-content: center;
    gap: 2rem;
    font-size: 3rem;
    opacity: 0.6;
}

.flower {
    animation: float 3s ease-in-out infinite;
}

.flower:nth-child(2) {
    animation-delay: 1s;
}

.flower:nth-child(3) {
    animation-delay: 2s;
}

.error-title {
    font-size: 2.5rem;
    color: var(--dark-pink);
    margin-bottom: 1.5rem;
}

.error-message {
    font-size: 1.1rem;
    color: var(--dark-gray);
    line-height: 1.6;
    margin-bottom: 2rem;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

.error-suggestions {
    text-align: left;
    max-width: 500px;
    margin: 0 auto;
    background: var(--light-pink);
    padding: 2rem;
    border-radius: 15px;
}

.error-suggestions h3 {
    color: var(--dark-pink);
    margin-bottom: 1rem;
    text-align: center;
}

.error-suggestions ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.error-suggestions li {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1rem;
    padding: 0.8rem;
    background: var(--white);
    border-radius: 10px;
}

.error-suggestions i {
    color: var(--primary-pink);
    font-size: 1.2rem;
    width: 20px;
    flex-shrink: 0;
}

.error-search {
    max-width: 500px;
    margin: 0 auto 4rem auto;
    background: var(--white);
    padding: 2rem;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
}

.error-search h3 {
    color: var(--dark-pink);
    margin-bottom: 1.5rem;
}

.error-popular-products {
    margin-bottom: 4rem;
}

.error-popular-products h3 {
    color: var(--dark-pink);
    margin-bottom: 2rem;
    font-size: 2rem;
}

.error-popular-products .products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
    max-width: 800px;
    margin: 0 auto;
}

.error-popular-products .product-card {
    background: var(--white);
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.error-popular-products .product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px var(--shadow-pink);
}

.error-popular-products .product-image {
    height: 150px;
}

.error-popular-products .product-placeholder {
    height: 100%;
    background: var(--gradient-soft);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
}

.error-popular-products .product-info {
    padding: 1rem;
}

.error-popular-products .product-title {
    font-size: 1rem;
    margin-bottom: 0.5rem;
}

.error-popular-products .product-title a {
    color: var(--dark-gray);
    text-decoration: none;
}

.error-popular-products .product-title a:hover {
    color: var(--primary-pink);
}

.error-navigation {
    max-width: 600px;
    margin: 0 auto;
}

.nav-links {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
    gap: 1rem;
}

.nav-link {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
    padding: 1.5rem 1rem;
    background: var(--white);
    border: 2px solid var(--rose-gold);
    border-radius: 15px;
    color: var(--dark-gray);
    text-decoration: none;
    transition: all 0.3s ease;
}

.nav-link:hover {
    background: var(--gradient-soft);
    border-color: var(--primary-pink);
    color: var(--dark-pink);
    transform: translateY(-3px);
}

.nav-link i {
    font-size: 1.5rem;
    color: var(--primary-pink);
}

/* Mobile responsiveness */
@media (max-width: 768px) {
    .error-number {
        font-size: 6rem;
    }
    
    .error-title {
        font-size: 2rem;
    }
    
    .error-flowers {
        gap: 1rem;
        font-size: 2rem;
    }
    
    .error-suggestions {
        text-align: left;
        padding: 1.5rem;
    }
    
    .nav-links {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .error-popular-products .products-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }
}

@media (max-width: 480px) {
    .error-number {
        font-size: 4rem;
    }
    
    .error-title {
        font-size: 1.5rem;
    }
    
    .nav-links {
        grid-template-columns: 1fr;
    }
    
    .error-popular-products .products-grid {
        grid-template-columns: 1fr;
    }
    
    .error-search,
    .error-suggestions {
        padding: 1rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add some interactive elements to the 404 page
    const flowers = document.querySelectorAll('.flower');
    
    flowers.forEach((flower, index) => {
        flower.addEventListener('click', function() {
            // Create floating animation on click
            this.style.animation = 'none';
            setTimeout(() => {
                this.style.animation = `float 3s ease-in-out infinite`;
                this.style.animationDelay = `${index}s`;
            }, 100);
        });
    });
    
    // Track 404 errors for analytics (if needed)
    if (typeof gtag !== 'undefined') {
        gtag('event', 'page_view', {
            page_title: '404 Error',
            page_location: window.location.href
        });
    }
});
</script>

<?php
get_footer();
?>
