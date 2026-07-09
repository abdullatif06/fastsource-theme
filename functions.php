<?php
/**
 * Fastsource Theme Functions
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme Setup
 */
function fastsource_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'script',
        'style',
    ));

    // Register menu
    register_nav_menus(array(
        'primary' => esc_html__('Primary Menu', 'fastsource'),
        'footer' => esc_html__('Footer Menu', 'fastsource'),
    ));
}
add_action('after_setup_theme', 'fastsource_setup');

/**
 * Enqueue Styles and Scripts
 */
function fastsource_enqueue_assets() {
    // Fonts
    wp_enqueue_style('fastsource-fonts', 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap', array(), null);

    // Main stylesheet
    wp_enqueue_style('fastsource-style', get_stylesheet_uri(), array(), filemtime(get_stylesheet_directory() . '/style.css'));

    // Main script
    wp_enqueue_script('fastsource-main', get_template_directory_uri() . '/js/main.js', array(), filemtime(get_template_directory() . '/js/main.js'), true);

    // Localize script
    wp_localize_script('fastsource-main', 'fastsourceData', array(
        'templateUrl' => get_template_directory_uri(),
        'siteUrl' => site_url(),
    ));
}
add_action('wp_enqueue_scripts', 'fastsource_enqueue_assets');

/**
 * Body Classes
 */
function fastsource_body_class($classes) {
    if (is_singular('page') && get_page_template_slug() === 'templates/landing.php') {
        $classes[] = 'landing-page';
    }
    return $classes;
}
add_filter('body_class', 'fastsource_body_class');

/**
 * Custom Logo
 */
add_theme_support('custom-logo', array(
    'height' => 40,
    'width' => 40,
    'flex-width' => true,
    'flex-height' => true,
));

/**
 * Enable Classic Editor Support for ACF
 */
add_filter('use_block_editor_for_post_type', function($use_block_editor, $post_type) {
    if ($post_type === 'page') {
        return false;
    }
    return $use_block_editor;
}, 10, 2);

/**
 * Load ACF Fields
 */
if (file_exists(get_template_directory() . '/acf-fields.php')) {
    include_once(get_template_directory() . '/acf-fields.php');
}

/**
 * Remove Admin Bar from Front End
 */
if (!is_admin()) {
    show_admin_bar(false);
}
