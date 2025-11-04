<?php
/**
 * The main template file
 *
 * @package IndoBlue
 */

get_header();
?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">

        <?php if (is_home() && !is_front_page()) : ?>
            <header>
                <h1 class="page-title screen-reader-text"><?php single_post_title(); ?></h1>
            </header>
        <?php endif; ?>

        <?php if (have_posts()) : ?>

            <div class="posts-container">
                <?php
                /* Start the Loop */
                while (have_posts()) :
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
                        <header class="entry-header">
                            <?php
                            if (is_singular()) :
                                the_title('<h1 class="entry-title">', '</h1>');
                            else :
                                the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h2>');
                            endif;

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
                            if (is_singular()) {
                                the_content();
                            } else {
                                the_excerpt();
                                ?>
                                <p><a href="<?php echo esc_url(get_permalink()); ?>" class="read-more">
                                    <?php esc_html_e('Baca Selengkapnya', 'indo-blue'); ?>
                                </a></p>
                                <?php
                            }

                            wp_link_pages(array(
                                'before' => '<div class="page-links">' . esc_html__('Pages:', 'indo-blue'),
                                'after'  => '</div>',
                            ));
                            ?>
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

                the_posts_navigation();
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
                    <?php
                    if (is_home() && current_user_can('publish_posts')) :
                        printf(
                            '<p>' . wp_kses(
                                __('Ready to publish your first post? <a href="%1$s">Get started here</a>.', 'indo-blue'),
                                array(
                                    'a' => array(
                                        'href' => array(),
                                    ),
                                )
                            ) . '</p>',
                            esc_url(admin_url('post-new.php'))
                        );
                    elseif (is_search()) :
                        ?>
                        <p><?php esc_html_e('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'indo-blue'); ?></p>
                        <?php
                        get_search_form();
                    else :
                        ?>
                        <p><?php esc_html_e('It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'indo-blue'); ?></p>
                        <?php
                        get_search_form();
                    endif;
                    ?>
                </div><!-- .page-content -->
            </section><!-- .no-results -->
        <?php
        endif;
        ?>

    </main><!-- #main -->
</div><!-- #primary -->

<?php
get_sidebar();
get_footer();
