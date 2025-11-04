<?php
/**
 * The main template file
 *
 * @package Rose_Cosmetics
 */

get_header();
?>

<main id="primary" class="site-main">

    <?php if (is_front_page()) : ?>
        
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="hero-content fade-in-up">
                <h1 class="hero-title">
                    <?php echo get_theme_mod('hero_title', __('Rose Beauty Collection', 'rose-cosmetics')); ?>
                </h1>
                <p class="hero-subtitle">
                    <?php echo get_theme_mod('hero_subtitle', __('Temukan kecantikan alami dengan koleksi kosmetik premium kami yang diformulasikan khusus untuk kulit wanita Indonesia', 'rose-cosmetics')); ?>
                </p>
                <a href="<?php echo get_theme_mod('hero_button_url', '#products'); ?>" class="cta-button">
                    <?php echo get_theme_mod('hero_button_text', __('Jelajahi Koleksi', 'rose-cosmetics')); ?>
                </a>
            </div>
            
            <!-- Decorative elements -->
            <div class="hero-decoration">
                <div class="floating-rose">🌹</div>
                <div class="floating-sparkle">✨</div>
                <div class="floating-heart">💖</div>
            </div>
        </section>

        <!-- Featured Products Section -->
        <section id="products" class="products-section">
            <div class="container">
                <h2 class="section-title rose-pattern">
                    <?php esc_html_e('Produk Unggulan', 'rose-cosmetics'); ?>
                </h2>
                
                <div class="products-grid">
                    <?php
                    // Get featured products
                    $featured_products = new WP_Query(array(
                        'post_type' => 'product',
                        'posts_per_page' => 6,
                        'meta_query' => array(
                            array(
                                'key' => '_featured_product',
                                'value' => 'yes',
                                'compare' => '='
                            )
                        )
                    ));
                    
                    if (!$featured_products->have_posts()) {
                        // If no featured products, show latest products
                        $featured_products = new WP_Query(array(
                            'post_type' => 'product',
                            'posts_per_page' => 6,
                            'orderby' => 'date',
                            'order' => 'DESC'
                        ));
                    }
                    
                    if ($featured_products->have_posts()) :
                        while ($featured_products->have_posts()) : $featured_products->the_post();
                            ?>
                            <div class="product-card fade-in-up">
                                <div class="product-image">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('product-thumbnail'); ?>
                                    <?php else : ?>
                                        <div class="product-placeholder">
                                            <span class="product-emoji">💄</span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="product-overlay">
                                        <a href="<?php the_permalink(); ?>" class="quick-view-btn">
                                            <i class="fas fa-eye"></i>
                                            <?php esc_html_e('Lihat Detail', 'rose-cosmetics'); ?>
                                        </a>
                                    </div>
                                </div>
                                
                                <div class="product-info">
                                    <h3 class="product-title">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    </h3>
                                    
                                    <div class="product-price">
                                        <?php echo rose_cosmetics_get_product_price(get_the_ID()); ?>
                                    </div>
                                    
                                    <p class="product-description">
                                        <?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?>
                                    </p>
                                    
                                    <div class="product-meta">
                                        <?php
                                        $skin_type = get_post_meta(get_the_ID(), '_product_skin_type', true);
                                        if ($skin_type) :
                                        ?>
                                            <span class="skin-type-badge">
                                                <i class="fas fa-heart"></i>
                                                <?php
                                                $skin_types = array(
                                                    'all' => __('Semua Jenis Kulit', 'rose-cosmetics'),
                                                    'dry' => __('Kulit Kering', 'rose-cosmetics'),
                                                    'oily' => __('Kulit Berminyak', 'rose-cosmetics'),
                                                    'combination' => __('Kulit Kombinasi', 'rose-cosmetics'),
                                                    'sensitive' => __('Kulit Sensitif', 'rose-cosmetics')
                                                );
                                                echo $skin_types[$skin_type] ?? $skin_type;
                                                ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <button class="add-to-cart" data-product-id="<?php echo get_the_ID(); ?>">
                                        <i class="fas fa-shopping-bag"></i>
                                        <?php esc_html_e('Tambah ke Keranjang', 'rose-cosmetics'); ?>
                                    </button>
                                </div>
                            </div>
                            <?php
                        endwhile;
                        wp_reset_postdata();
                    else :
                        // Show sample products if no products exist
                        for ($i = 1; $i <= 6; $i++) :
                        ?>
                            <div class="product-card fade-in-up">
                                <div class="product-image">
                                    <div class="product-placeholder">
                                        <span class="product-emoji"><?php echo ['💄', '🧴', '💋', '✨', '🌸', '💖'][$i-1]; ?></span>
                                    </div>
                                </div>
                                
                                <div class="product-info">
                                    <h3 class="product-title">
                                        <?php echo ['Rose Glow Serum', 'Pink Blush Palette', 'Lipstick Matte Pink', 'Highlighter Shimmer', 'Face Mist Rose', 'Eye Shadow Romantic'][$i-1]; ?>
                                    </h3>
                                    
                                    <div class="product-price">
                                        <span class="regular-price">Rp <?php echo number_format([150000, 225000, 89000, 175000, 125000, 195000][$i-1], 0, ',', '.'); ?></span>
                                    </div>
                                    
                                    <p class="product-description">
                                        <?php echo ['Serum pencerahan dengan ekstrak mawar untuk kulit glowing alami', 'Palette blush dengan 4 warna pink yang cantik dan tahan lama', 'Lipstik matte dengan formula lembut dan warna pink yang menawan', 'Highlighter dengan shimmer halus untuk pipi yang bercahaya', 'Face mist dengan aroma mawar untuk kulit segar sepanjang hari', 'Eyeshadow palette dengan warna romantic untuk tampilan elegan'][$i-1]; ?>
                                    </p>
                                    
                                    <div class="product-meta">
                                        <span class="skin-type-badge">
                                            <i class="fas fa-heart"></i>
                                            <?php echo ['Semua Jenis Kulit', 'Kulit Kering', 'Kulit Berminyak', 'Kulit Kombinasi', 'Kulit Sensitif', 'Semua Jenis Kulit'][$i-1]; ?>
                                        </span>
                                    </div>
                                    
                                    <button class="add-to-cart" data-product-id="sample-<?php echo $i; ?>">
                                        <i class="fas fa-shopping-bag"></i>
                                        <?php esc_html_e('Tambah ke Keranjang', 'rose-cosmetics'); ?>
                                    </button>
                                </div>
                            </div>
                        <?php endfor; ?>
                    <?php endif; ?>
                </div>
                
                <div class="section-footer">
                    <a href="<?php echo esc_url(home_url('/products/')); ?>" class="btn-secondary">
                        <?php esc_html_e('Lihat Semua Produk', 'rose-cosmetics'); ?>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="features-section">
            <div class="container">
                <h2 class="section-title">
                    <?php esc_html_e('Mengapa Memilih Rose Beauty?', 'rose-cosmetics'); ?>
                </h2>
                
                <div class="features-grid">
                    <div class="feature-item fade-in-up">
                        <span class="feature-icon">🌹</span>
                        <h3 class="feature-title"><?php esc_html_e('Bahan Alami', 'rose-cosmetics'); ?></h3>
                        <p><?php esc_html_e('Diformulasikan dengan ekstrak mawar asli dan bahan-bahan alami pilihan untuk hasil terbaik.', 'rose-cosmetics'); ?></p>
                    </div>
                    
                    <div class="feature-item fade-in-up">
                        <span class="feature-icon">✨</span>
                        <h3 class="feature-title"><?php esc_html_e('Kualitas Premium', 'rose-cosmetics'); ?></h3>
                        <p><?php esc_html_e('Setiap produk telah melalui uji kualitas ketat untuk memastikan keamanan dan efektivitas.', 'rose-cosmetics'); ?></p>
                    </div>
                    
                    <div class="feature-item fade-in-up">
                        <span class="feature-icon">💖</span>
                        <h3 class="feature-title"><?php esc_html_e('Cocok untuk Kulit Indonesia', 'rose-cosmetics'); ?></h3>
                        <p><?php esc_html_e('Khusus dirancang untuk karakteristik kulit wanita Indonesia dengan iklim tropis.', 'rose-cosmetics'); ?></p>
                    </div>
                    
                    <div class="feature-item fade-in-up">
                        <span class="feature-icon">🚚</span>
                        <h3 class="feature-title"><?php esc_html_e('Pengiriman Cepat', 'rose-cosmetics'); ?></h3>
                        <p><?php esc_html_e('Gratis ongkir untuk pembelian di atas Rp 200.000 ke seluruh Indonesia.', 'rose-cosmetics'); ?></p>
                    </div>
                    
                    <div class="feature-item fade-in-up">
                        <span class="feature-icon">🏆</span>
                        <h3 class="feature-title"><?php esc_html_e('Award Winning', 'rose-cosmetics'); ?></h3>
                        <p><?php esc_html_e('Telah meraih berbagai penghargaan sebagai brand kosmetik terbaik 2024.', 'rose-cosmetics'); ?></p>
                    </div>
                    
                    <div class="feature-item fade-in-up">
                        <span class="feature-icon">💯</span>
                        <h3 class="feature-title"><?php esc_html_e('Jaminan Puas', 'rose-cosmetics'); ?></h3>
                        <p><?php esc_html_e('Garansi 100% uang kembali jika tidak puas dalam 30 hari pertama.', 'rose-cosmetics'); ?></p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section class="testimonials-section">
            <div class="container">
                <h2 class="section-title">
                    <?php esc_html_e('Apa Kata Mereka?', 'rose-cosmetics'); ?>
                </h2>
                
                <div class="testimonials-grid">
                    <div class="testimonial-item fade-in-up">
                        <div class="testimonial-content">
                            <div class="stars">★★★★★</div>
                            <p>"Produk Rose Beauty benar-benar mengubah hidup saya! Kulit jadi lebih glowing dan percaya diri meningkat. Packagingnya juga cantik banget!"</p>
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">👩‍🦰</div>
                            <div class="author-info">
                                <h4>Sarah Melinda</h4>
                                <span>Beauty Blogger</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="testimonial-item fade-in-up">
                        <div class="testimonial-content">
                            <div class="stars">★★★★★</div>
                            <p>"Sejak pakai Rose Glow Serum, banyak yang bilang kulit saya makin cerah. Formula alaminya cocok banget untuk kulit sensitif seperti saya."</p>
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">👩</div>
                            <div class="author-info">
                                <h4>Dinda Ayu</h4>
                                <span>Working Mom</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="testimonial-item fade-in-up">
                        <div class="testimonial-content">
                            <div class="stars">★★★★★</div>
                            <p>"Lipstik matte pink-nya tahan seharian! Ga transfer dan tetap nyaman di bibir. Warnanya juga natural banget, cocok untuk sehari-hari."</p>
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">👩‍💼</div>
                            <div class="author-info">
                                <h4>Rani Putri</h4>
                                <span>Content Creator</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    <?php else : ?>
        
        <!-- Blog/Archive Content -->
        <?php if (have_posts()) : ?>
            <div class="container">
                <div class="content-area">
                    <?php
                    while (have_posts()) :
                        the_post();
                        ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class('blog-post'); ?>>
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="post-thumbnail">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('large'); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                            
                            <div class="post-content">
                                <header class="entry-header">
                                    <h2 class="entry-title">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    </h2>
                                    
                                    <div class="entry-meta">
                                        <span class="post-date">
                                            <i class="fas fa-calendar"></i>
                                            <?php echo get_the_date(); ?>
                                        </span>
                                        <span class="post-author">
                                            <i class="fas fa-user"></i>
                                            <?php the_author(); ?>
                                        </span>
                                    </div>
                                </header>
                                
                                <div class="entry-summary">
                                    <?php the_excerpt(); ?>
                                </div>
                                
                                <footer class="entry-footer">
                                    <a href="<?php the_permalink(); ?>" class="read-more-btn">
                                        <?php esc_html_e('Baca Selengkapnya', 'rose-cosmetics'); ?>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </footer>
                            </div>
                        </article>
                        <?php
                    endwhile;
                    
                    // Pagination
                    the_posts_pagination(array(
                        'prev_text' => '<i class="fas fa-chevron-left"></i> ' . __('Previous', 'rose-cosmetics'),
                        'next_text' => __('Next', 'rose-cosmetics') . ' <i class="fas fa-chevron-right"></i>',
                    ));
                    ?>
                </div>
            </div>
            
        <?php else : ?>
            
            <div class="container">
                <div class="no-content">
                    <h2><?php esc_html_e('Tidak Ada Konten', 'rose-cosmetics'); ?></h2>
                    <p><?php esc_html_e('Maaf, tidak ada konten yang ditemukan.', 'rose-cosmetics'); ?></p>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="cta-button">
                        <?php esc_html_e('Kembali ke Beranda', 'rose-cosmetics'); ?>
                    </a>
                </div>
            </div>
            
        <?php endif; ?>
        
    <?php endif; ?>

</main><!-- #main -->

<?php
get_sidebar();
get_footer();
?>
