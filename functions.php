<?php
// Theme Supports
add_theme_support('title-tag');
add_theme_support('post-thumbnails');
add_theme_support('custom-logo');
add_theme_support('html5', array('search-form', 'comment-form', 'gallery', 'caption'));

// Register Menu
function wp_advanced_menus() {
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'wp-advanced')
    ));
}
add_action('after_setup_theme', 'wp_advanced_menus');

// Enqueue CSS & JS
function wp_advanced_scripts() {
    wp_enqueue_style('main-style', get_stylesheet_uri(), array(), '2.0');
    wp_enqueue_script('main-js', get_template_directory_uri() . '/js/main.js', array('jquery'), '1.0', true);
}
add_action('wp_enqueue_scripts', 'wp_advanced_scripts');