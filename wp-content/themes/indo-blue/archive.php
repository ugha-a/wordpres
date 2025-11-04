<?php
/**
 * The template for displaying archive pages
 *
 * @package IndoBlue
 */

get_header();
?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">

        <?php if (have_posts()) : ?>

            <header class="page-header">
                <?php
                the_archive_title('<h1 class="page-title">', '</h1>');
                the_archive_description('<div class="archive-description">', '</div>');
                ?>
            </header><!-- .page-header -->

            <div class="posts-container">
                <?php
                /* Start the Loop */
                while (have_posts()) :
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
                        <header class="entry-header">
                            <?php
                            the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h2>');

                            if ('post' === get_post_type()) :
                                ?>
                                <div class="entry-meta">
                                    <?php
                                    if (function_exists('indo_blue_posted_on')) {
                                        indo_blue_posted_on();
                                    }
                                    ?>
                                </div><!-- .entry-meta -->
                            <?php endif; ?>
                        </header><!-- .entry-header -->

                        <?php if (has_post_thumbnail()) : ?>
                            <div class="post-thumbnail">
                                <a href="<?php echo esc_url(get_permalink()); ?>">
                                    <?php the_post_thumbnail('indo-blue-featured'); ?>
                                </a>
                            </div>
                        <?php endif; ?>

                        <div class="entry-content">
                            <?php
                            the_excerpt();
                            ?>
                            <p><a href="<?php echo esc_url(get_permalink()); ?>" class="read-more">
                                <?php esc_html_e('Baca Selengkapnya', 'indo-blue'); ?>
                            </a></p>
                        </div><!-- .entry-content -->

                        <footer class="entry-footer">
                            <?php
                            $categories_list = get_the_category_list(esc_html__(', ', 'indo-blue'));
                            if ($categories_list) {
                                printf('<span class="cat-links">' . esc_html__('Posted in %1$s', 'indo-blue') . '</span>', $categories_list);
                            }

                            $tags_list = get_the_tag_list('', esc_html_x(', ', 'list item separator', 'indo-blue'));
                            if ($tags_list) {
                                printf('<span class="tags-links">' . esc_html__('Tagged %1$s', 'indo-blue') . '</span>', $tags_list);
                            }
                            ?>
                        </footer><!-- .entry-footer -->
                    </article><!-- #post-<?php the_ID(); ?> -->
                    <?php
                endwhile;

                the_posts_navigation(array(
                    'prev_text' => esc_html__('&larr; Older posts', 'indo-blue'),
                    'next_text' => esc_html__('Newer posts &rarr;', 'indo-blue'),
                ));
                ?>
            </div><!-- .posts-container -->

        <?php
        else :
            ?>
            <section class="no-results not-found">
                <header class="page-header">
                    <h1 class="page-title"><?php esc_html_e('Nothing here', 'indo-blue'); ?></h1>
                </header><!-- .page-header -->

                <div class="page-content">
                    <p><?php esc_html_e('It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'indo-blue'); ?></p>
                    <?php get_search_form(); ?>
                </div><!-- .page-content -->
            </section><!-- .no-results -->
        <?php
        endif;
        ?>

    </main><!-- #main -->
</div><!-- #primary -->

<style>
/* Archive specific styles */
.page-header {
    text-align: center;
    margin-bottom: 3rem;
    padding: 2rem 0;
    background: var(--light-blue);
}

.page-title {
    color: var(--primary-blue);
    margin-bottom: 1rem;
}

.archive-description {
    color: var(--dark-gray);
    font-size: 1.1rem;
}

.posts-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 2rem;
    margin-bottom: 3rem;
}

.post-card {
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.post-card:hover {
    transform: translateY(-5px);
}

.post-card .post-thumbnail {
    margin: 0;
}

.post-card .post-thumbnail img {
    width: 100%;
    height: 250px;
    object-fit: cover;
}

.post-card .entry-header,
.post-card .entry-content,
.post-card .entry-footer {
    padding: 0 1.5rem;
}

.post-card .entry-header {
    padding-top: 1.5rem;
}

.post-card .entry-footer {
    padding-bottom: 1.5rem;
}

.entry-meta {
    color: #666;
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
}

.cat-links,
.tags-links {
    display: block;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

.cat-links a,
.tags-links a {
    color: var(--primary-blue);
    text-decoration: none;
}

.cat-links a:hover,
.tags-links a:hover {
    color: var(--secondary-blue);
}

@media (max-width: 768px) {
    .posts-container {
        grid-template-columns: 1fr;
    }
}
</style>

<?php
get_sidebar();
get_footer();
