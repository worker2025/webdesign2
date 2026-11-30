<?php
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');            // عنوان تب را وردپرس می‌سازد
    add_theme_support('post-thumbnails');
    register_nav_menus(['primary' => 'منوی اصلی']);
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('kafe-style', get_stylesheet_uri(), [], wp_get_theme()->get('Version'));
});
