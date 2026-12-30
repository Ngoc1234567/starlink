<?php
defined('ABSPATH') || exit;
require __DIR__ . '/inc/view.php';
require __DIR__ . '/inc/subpages.php';

add_action('template_redirect', function () {
    global $wp;
    if (trim($wp->request, '/') !== 'lap-mang-fpt') return;
    $page = get_page_by_path('starlink-saigontel');
    if ($page && $page->post_status === 'publish') {
        wp_safe_redirect(get_permalink($page), 301);
        exit;
    }
});

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', ['flex-width' => true, 'flex-height' => true]);
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('responsive-embeds');
    add_theme_support('editor-styles');
    add_editor_style('assets/editor.css');
    register_nav_menus(['primary' => 'Điều hướng chính']);
    add_image_size('dvsl_tile', 640, 400, true);
});

add_action('wp_enqueue_scripts', function () {
    $theme = wp_get_theme();
    wp_enqueue_style('dvsl-style', get_stylesheet_uri(), [], $theme->get('Version'));
    wp_enqueue_style('dvsl-layout', dvsl_asset('site.css'), ['dvsl-style'], (string) filemtime(get_theme_file_path('assets/site.css')));
    wp_enqueue_script('dvsl-ui', dvsl_asset('site.js'), [], (string) filemtime(get_theme_file_path('assets/site.js')), ['strategy' => 'defer', 'in_footer' => true]);
});

add_filter('nav_menu_link_attributes', function ($atts, $item) {
    if (in_array('current-menu-item', (array) $item->classes, true)) {
        $atts['aria-current'] = 'page';
    }
    return $atts;
}, 10, 2);
