<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package IndoBlue
 */

get_header();
?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">

        <section class="error-404 not-found">
            <header class="page-header">
                <h1 class="page-title"><?php esc_html_e('Oops! That page can&rsquo;t be found.', 'indo-blue'); ?></h1>
            </header><!-- .page-header -->

            <div class="page-content">
                <div class="error-404-content">
                    <div class="error-image">
                        <svg width="200" height="200" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="100" cy="100" r="80" stroke="var(--primary-blue)" stroke-width="4" fill="var(--light-blue)"/>
                            <text x="100" y="110" text-anchor="middle" font-size="48" font-weight="bold" fill="var(--primary-blue)">404</text>
                        </svg>
                    </div>
                    
                    <div class="error-text">
                        <h2><?php esc_html_e('Halaman Tidak Ditemukan', 'indo-blue'); ?></h2>
                        <p><?php esc_html_e('Maaf, halaman yang Anda cari tidak dapat ditemukan. Mungkin halaman tersebut telah dipindahkan, dihapus, atau Anda salah mengetik alamatnya.', 'indo-blue'); ?></p>
                    </div>
                </div>

                <div class="error-404-search">
                    <h3><?php esc_html_e('Coba Pencarian:', 'indo-blue'); ?></h3>
                    <?php get_search_form(); ?>
                </div>

                <div class="error-404-links">
                    <h3><?php esc_html_e('Atau kunjungi halaman berikut:', 'indo-blue'); ?></h3>
                    <ul class="useful-links">
                        <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Beranda', 'indo-blue'); ?></a></li>
                        <?php
                        // Get recent posts
                        $recent_posts = wp_get_recent_posts(array(
                            'numberposts' => 5,
                            'post_status' => 'publish'
                        ));
                        
                        if ($recent_posts) :
                            ?>
                            <li class="recent-posts-section">
                                <strong><?php esc_html_e('Artikel Terbaru:', 'indo-blue'); ?></strong>
                                <ul>
                                    <?php foreach ($recent_posts as $post) : ?>
                                        <li>
                                            <a href="<?php echo esc_url(get_permalink($post['ID'])); ?>">
                                                <?php echo esc_html($post['post_title']); ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </li>
                            <?php
                            wp_reset_query();
                        endif;
                        ?>
                    </ul>
                </div>

                <div class="error-404-contact">
                    <div class="contact-cta">
                        <h3><?php esc_html_e('Butuh Bantuan?', 'indo-blue'); ?></h3>
                        <p><?php esc_html_e('Jika Anda yakin ini adalah kesalahan, silakan hubungi kami.', 'indo-blue'); ?></p>
                        <div class="contact-buttons">
                            <a href="mailto:info@indobusiness.co.id" class="btn">
                                <?php esc_html_e('Kirim Email', 'indo-blue'); ?>
                            </a>
                            <a href="tel:+622112345678" class="btn btn-primary">
                                <?php esc_html_e('Hubungi Kami', 'indo-blue'); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div><!-- .page-content -->
        </section><!-- .error-404 -->

    </main><!-- #main -->
</div><!-- #primary -->

<style>
/* 404 Page Styles */
.error-404 {
    text-align: center;
    padding: 4rem 0;
}

.error-404-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-bottom: 3rem;
}

.error-image {
    margin-bottom: 2rem;
}

.error-text h2 {
    color: var(--primary-blue);
    margin-bottom: 1rem;
}

.error-text p {
    max-width: 600px;
    margin: 0 auto 2rem;
    color: var(--dark-gray);
    line-height: 1.6;
}

.error-404-search {
    margin-bottom: 3rem;
    background: var(--light-blue);
    padding: 2rem;
    border-radius: 8px;
    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
}

.error-404-search h3 {
    color: var(--primary-blue);
    margin-bottom: 1rem;
}

.error-404-search form {
    display: flex;
    gap: 0.5rem;
}

.error-404-search input[type="search"] {
    flex: 1;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 4px;
}

.error-404-search input[type="submit"] {
    padding: 0.75rem 1.5rem;
    background: var(--primary-blue);
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background 0.3s ease;
}

.error-404-search input[type="submit"]:hover {
    background: var(--secondary-blue);
}

.error-404-links {
    margin-bottom: 3rem;
}

.error-404-links h3 {
    color: var(--primary-blue);
    margin-bottom: 1.5rem;
}

.useful-links {
    list-style: none;
    max-width: 400px;
    margin: 0 auto;
    text-align: left;
}

.useful-links > li {
    margin-bottom: 1rem;
}

.useful-links a {
    color: var(--primary-blue);
    text-decoration: none;
    font-weight: 500;
}

.useful-links a:hover {
    color: var(--secondary-blue);
}

.recent-posts-section ul {
    list-style: none;
    margin-top: 0.5rem;
    margin-left: 1rem;
}

.recent-posts-section ul li {
    margin-bottom: 0.5rem;
}

.error-404-contact {
    background: var(--neutral-gray);
    padding: 3rem;
    border-radius: 8px;
    margin-top: 2rem;
}

.contact-cta h3 {
    color: var(--primary-blue);
    margin-bottom: 1rem;
}

.contact-cta p {
    margin-bottom: 2rem;
    color: var(--dark-gray);
}

.contact-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

@media (max-width: 768px) {
    .error-404-content {
        padding: 0 1rem;
    }
    
    .error-image svg {
        width: 150px;
        height: 150px;
    }
    
    .error-404-search form {
        flex-direction: column;
    }
    
    .contact-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .error-404-contact {
        padding: 2rem 1rem;
    }
}

@media (max-width: 480px) {
    .error-404 {
        padding: 2rem 0;
    }
    
    .error-text h2 {
        font-size: 1.5rem;
    }
    
    .error-image svg {
        width: 120px;
        height: 120px;
    }
    
    .error-404-search,
    .error-404-contact {
        margin-left: 1rem;
        margin-right: 1rem;
    }
}
</style>

<?php
get_footer();
