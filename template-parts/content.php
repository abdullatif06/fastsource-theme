<?php
/**
 * Default Content Template
 */
if (!defined('ABSPATH')) {
    exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
    <div class="entry-meta" style="color: var(--muted); font-size: 14px; margin-bottom: 16px;">
        <?php
        printf(
            esc_html__('By %s on %s', 'fastsource'),
            esc_html(get_the_author()),
            esc_html(get_the_date())
        );
        ?>
    </div>
    <div class="entry-summary">
        <?php the_excerpt(); ?>
    </div>
    <a href="<?php the_permalink(); ?>" class="read-more" style="color: var(--accent); font-weight: 600; text-decoration: none;">
        <?php esc_html_e('Read more →', 'fastsource'); ?>
    </a>
</article>
