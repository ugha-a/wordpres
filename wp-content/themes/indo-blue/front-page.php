<?php
/**
 * The front page template file
 *
 * @package IndoBlue
 */

get_header();
?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">

        <!-- Hero Section -->
        <section class="hero-section">
            <div class="container">
                <div class="hero-content">
                    <h1 class="hero-title">
                        <?php echo esc_html(get_theme_mod('indo_blue_hero_title', 'Solusi Bisnis Terdepan Indonesia')); ?>
                    </h1>
                    <p class="hero-subtitle">
                        <?php echo esc_html(get_theme_mod('indo_blue_hero_subtitle', 'Kami menyediakan layanan bisnis berkualitas tinggi dengan sentuhan budaya Indonesia')); ?>
                    </p>
                    <a href="<?php echo esc_url(get_theme_mod('indo_blue_hero_button_url', '#contact')); ?>" class="btn btn-primary">
                        <?php echo esc_html(get_theme_mod('indo_blue_hero_button_text', 'Mulai Sekarang')); ?>
                    </a>
                </div>
            </div>
        </section>

        <!-- Services Section -->
        <section class="services-section" id="services">
            <div class="container">
                <h2 class="section-title"><?php esc_html_e('Layanan Kami', 'indo-blue'); ?></h2>
                <div class="services-grid">
                    <?php echo do_shortcode('[ib_services cols=3 limit=6]'); ?>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section class="about-section" id="about">
            <div class="container">
                <div class="grid grid-cols-2">
                    <div class="about-content">
                        <h2><?php esc_html_e('Tentang Kami', 'indo-blue'); ?></h2>
                        <p><?php esc_html_e('Kami adalah perusahaan bisnis yang mengintegrasikan nilai-nilai budaya Indonesia dengan teknologi modern untuk memberikan solusi terbaik bagi klien kami.', 'indo-blue'); ?></p>
                        <p><?php esc_html_e('Dengan pengalaman lebih dari 10 tahun, kami telah membantu ratusan perusahaan mencapai tujuan bisnis mereka.', 'indo-blue'); ?></p>
                        <ul class="about-features">
                            <li><?php esc_html_e('✓ Berpengalaman lebih dari 10 tahun', 'indo-blue'); ?></li>
                            <li><?php esc_html_e('✓ Tim profesional bersertifikat', 'indo-blue'); ?></li>
                            <li><?php esc_html_e('✓ Layanan 24/7', 'indo-blue'); ?></li>
                            <li><?php esc_html_e('✓ Jaminan kepuasan pelanggan', 'indo-blue'); ?></li>
                        </ul>
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('about'))); ?>" class="btn">
                            <?php esc_html_e('Pelajari Lebih Lanjut', 'indo-blue'); ?>
                        </a>
                    </div>
                    <div class="about-image">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/about-us.jpg'); ?>" 
                             alt="<?php esc_attr_e('About Us', 'indo-blue'); ?>" 
                             loading="lazy">
                    </div>
                </div>
            </div>
        </section>

        <!-- Blog Preview Section -->
        <section class="blog-preview-section">
            <div class="container">
                <h2 class="section-title"><?php esc_html_e('Artikel Terbaru', 'indo-blue'); ?></h2>
                <div class="grid grid-cols-3">
                    <?php
                    $recent_posts = new WP_Query(array(
                        'posts_per_page' => 3,
                        'post_status' => 'publish'
                    ));
                    
                    if ($recent_posts->have_posts()) :
                        while ($recent_posts->have_posts()) : $recent_posts->the_post();
                            ?>
                            <article class="card post-preview">
                                <?php if (has_post_thumbnail()) : ?>
                                    <div class="post-thumbnail">
                                        <a href="<?php echo esc_url(get_permalink()); ?>">
                                            <?php the_post_thumbnail('indo-blue-thumbnail'); ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                                <div class="post-content">
                                    <h3 class="card-title">
                                        <a href="<?php echo esc_url(get_permalink()); ?>">
                                            <?php the_title(); ?>
                                        </a>
                                    </h3>
                                    <div class="post-meta">
                                        <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                            <?php echo esc_html(get_the_date()); ?>
                                        </time>
                                    </div>
                                    <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 20)); ?></p>
                                    <a href="<?php echo esc_url(get_permalink()); ?>" class="read-more">
                                        <?php esc_html_e('Baca Selengkapnya', 'indo-blue'); ?>
                                    </a>
                                </div>
                            </article>
                            <?php
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>
                <div class="text-center" style="margin-top: 2rem;">
                    <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="btn">
                        <?php esc_html_e('Lihat Semua Artikel', 'indo-blue'); ?>
                    </a>
                </div>
            </div>
        </section>

        <!-- Contact CTA Section -->
        <section class="contact-cta-section" id="contact">
            <div class="container">
                <div class="cta-content">
                    <h2><?php esc_html_e('Siap Memulai Proyek Anda?', 'indo-blue'); ?></h2>
                    <p><?php esc_html_e('Hubungi kami hari ini untuk konsultasi gratis dan dapatkan solusi terbaik untuk bisnis Anda.', 'indo-blue'); ?></p>
                    <div class="cta-buttons">
                        <a href="tel:+622112345678" class="btn btn-primary">
                            <?php esc_html_e('Hubungi Sekarang', 'indo-blue'); ?>
                        </a>
                        <a href="mailto:info@indobusiness.co.id" class="btn">
                            <?php esc_html_e('Kirim Email', 'indo-blue'); ?>
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </main><!-- #main -->
</div><!-- #primary -->

<style>
/* Additional styles for front page */
.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    margin-top: 2rem;
}

.about-section {
    padding: 4rem 0;
    background: var(--neutral-gray);
}

.about-features {
    list-style: none;
    margin: 1.5rem 0;
}

.about-features li {
    padding: 0.5rem 0;
    color: var(--dark-gray);
}

.about-image img {
    width: 100%;
    height: auto;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.blog-preview-section {
    padding: 4rem 0;
}

.post-preview .post-thumbnail img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 8px 8px 0 0;
}

.post-content {
    padding: 1.5rem;
}

.post-meta {
    color: #666;
    font-size: 0.9rem;
    margin-bottom: 1rem;
}

.contact-cta-section {
    background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
    color: var(--white);
    padding: 4rem 0;
    text-align: center;
}

.cta-content h2 {
    color: var(--white);
    margin-bottom: 1rem;
}

.cta-content p {
    font-size: 1.1rem;
    margin-bottom: 2rem;
    opacity: 0.9;
}

.cta-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

.read-more {
    color: var(--primary-blue);
    font-weight: 600;
    text-decoration: none;
    transition: color 0.3s ease;
}

.read-more:hover {
    color: var(--secondary-blue);
}

.text-center {
    text-align: center;
}

@media (max-width: 768px) {
    .hero-title {
        font-size: 2rem;
    }
    
    .grid-cols-2,
    .grid-cols-3 {
        grid-template-columns: 1fr;
    }
    
    .cta-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .services-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php
get_footer();
