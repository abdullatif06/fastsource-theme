<?php
/**
 * Header Template
 */
if (!defined('ABSPATH')) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header>
        <div class="container">
            <div class="header-inner">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                    <?php
                    if (has_custom_logo()) {
                        the_custom_logo();
                    }
                    ?>
                    <span><?php bloginfo('name'); ?></span>
                </a>

                <nav class="primary-nav">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'fallback_cb' => 'wp_page_menu',
                        'depth' => 2,
                    ));
                    ?>
                </nav>

                <a href="#cta" class="cta-button">Get Started</a>
            </div>
        </div>
    </header>
