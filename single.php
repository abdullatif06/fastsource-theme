<?php
/**
 * Single Post Template
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>

<main id="main-content">
    <div class="container" style="padding: 80px 0;">
        <?php
        while (have_posts()) :
            the_post();
        ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <?php if (has_post_thumbnail()) : ?>
                    <div style="margin-bottom: 32px; border-radius: 12px; overflow: hidden; max-width: 100%; height: auto;">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>

                <h1><?php the_title(); ?></h1>

                <div style="color: var(--muted); font-size: 14px; margin-bottom: 32px;">
                    <?php
                    printf(
                        esc_html__('By %s on %s', 'fastsource'),
                        esc_html(get_the_author()),
                        esc_html(get_the_date())
                    );
                    ?>
                </div>

                <div class="entry-content" style="max-width: 800px; line-height: 1.8;">
                    <?php
                    the_content();
                    wp_link_pages(array(
                        'before' => '<div class="page-links">' . esc_html__('Pages:', 'fastsource'),
                        'after' => '</div>',
                    ));
                    ?>
                </div>
            </article>

            <?php
            if (comments_open() || get_comments_number()) :
                comments_template();
            endif;
            ?>
        <?php
        endwhile;
        ?>
    </div>
</main>

<?php get_footer(); ?>
