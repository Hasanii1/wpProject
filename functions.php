<?php
/**
 * Theme Functions
 * @package Tourism Explorer
 */

// Add theme support
add_theme_support('post-thumbnails');
add_theme_support('title-tag');
add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));

// Register primary menu
register_nav_menus(array(
    'primary' => __('Primary Menu', 'tourism-explorer'),
));

// Enqueue styles and scripts
function tourism_explorer_enqueue_assets() {
    // Main stylesheet
    wp_enqueue_style('main-style', get_stylesheet_uri(), array(), '1.0', 'all');
    
    // Custom scripts
    wp_enqueue_script('main-script', get_template_directory_uri() . '/js/main.js', array(), '1.0', true);
}
add_action('wp_enqueue_scripts', 'tourism_explorer_enqueue_assets');

// Custom excerpt length
function tourism_explorer_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'tourism_explorer_excerpt_length');

// Customize excerpt more
function tourism_explorer_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'tourism_explorer_excerpt_more');
