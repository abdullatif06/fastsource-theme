<?php
/**
 * Page Template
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
                <h1><?php the_title(); ?></h1>
                <div class="entry-content" style="margin-top: 32px; max-width: 800px;">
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
        endwhile;
        ?>
    </div>
</main>

<?php get_footer(); ?>
