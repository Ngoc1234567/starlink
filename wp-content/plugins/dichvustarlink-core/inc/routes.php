<?php
defined('ABSPATH') || exit;

function dvsl_knowledge_slugs() {
    return ['internet-wifi', 'tin-tuc', 'camera', 'truyen-hinh'];
}

function dvsl_register_knowledge_routes() {
    $slugs = implode('|', dvsl_knowledge_slugs());
    add_rewrite_rule("^kien-thuc/($slugs)/page/([1-9][0-9]*)/?$", 'index.php?category_name=$matches[1]&paged=$matches[2]', 'top');
    add_rewrite_rule("^kien-thuc/($slugs)/?$", 'index.php?category_name=$matches[1]', 'top');
}
add_action('init', 'dvsl_register_knowledge_routes');

add_filter('term_link', function ($link, $term, $taxonomy) {
    if ($taxonomy === 'category' && in_array($term->slug, dvsl_knowledge_slugs(), true) && get_option('permalink_structure')) {
        return home_url(user_trailingslashit('/kien-thuc/' . $term->slug, 'category'));
    }
    return $link;
}, 10, 3);

add_action('init', function () {
    if (get_option('dvsl_routes_revision') !== '1') {
        flush_rewrite_rules(false);
        update_option('dvsl_routes_revision', '1');
    }
}, 99);

add_action('template_redirect', function () {
    if (!is_tax('dvsl_provider', 'vnpt')) {
        return;
    }
    $page = get_page_by_path('lap-mang-vnpt');
    if ($page && $page->post_status === 'publish') {
        wp_safe_redirect(get_permalink($page), 301);
        exit;
    }
});

function dvsl_request_key($key) {
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_key(wp_unslash($_GET[$key])) : '';
}

function dvsl_filter_catalog(WP_Query $query) {
    $query->set('post_type', 'dvsl_plan');
    $query->set('posts_per_page', 9);
    $query->set('has_password', false);
    $meta = $query->get('meta_query') ?: [];
    $meta[] = dvsl_active_clause();
    if (get_option('dvsl_subpages_imported')) $meta[] = dvsl_catalog_sample_clause();
    $taxes = $query->get('tax_query') ?: [];
    foreach (['nha-mang' => 'dvsl_provider', 'loai' => 'dvsl_plan_type'] as $parameter => $taxonomy) {
        $value = dvsl_request_key($parameter);
        if ($value && !$query->is_tax($taxonomy)) {
            $taxes[] = ['taxonomy' => $taxonomy, 'field' => 'slug', 'terms' => [$value]];
        }
    }
    $query->set('tax_query', $taxes);
    $order = dvsl_request_key('sap-xep');
    $orderby = ['menu_order' => 'ASC', 'title' => 'ASC'];
    if (in_array($order, ['gia-tang', 'gia-giam', 'toc-do'], true)) {
        $key = $order === 'toc-do' ? 'download_mbps' : 'monthly_price';
        $meta[] = [
            'relation' => 'OR',
            'dvsl_sort' => ['key' => $key, 'compare' => 'EXISTS', 'type' => 'NUMERIC'],
            ['key' => $key, 'compare' => 'NOT EXISTS'],
        ];
        $orderby = ['dvsl_sort' => $order === 'gia-tang' ? 'ASC' : 'DESC', 'title' => 'ASC'];
    }
    $query->set('orderby', $orderby);
    $query->set('meta_query', $meta);
}

function dvsl_catalog_sample_clause() {
    return [
        'relation' => 'OR',
        ['key' => '_dvsl_route', 'compare' => 'EXISTS'],
        ['key' => '_dvsl_sample', 'compare' => 'NOT EXISTS'],
    ];
}

function dvsl_area_provider($id) {
    $id = absint($id);
    if (get_post_type($id) !== 'dvsl_area' || get_post_status($id) !== 'publish' || post_password_required($id)) {
        return '';
    }
    $parents = get_post_ancestors($id);
    $root = $parents ? get_post(end($parents)) : get_post($id);
    if (!$root || $root->post_status !== 'publish') {
        return '';
    }
    return in_array($root->post_name, ['viettel', 'fpt', 'vnpt'], true) ? $root->post_name : '';
}

function dvsl_request_area($provider_slug = '') {
    $id = isset($_GET['khu-vuc']) && is_scalar($_GET['khu-vuc']) ? absint($_GET['khu-vuc']) : 0;
    $slug = $id ? dvsl_area_provider($id) : '';
    return $slug && (!$provider_slug || $provider_slug === $slug) ? $id : 0;
}

add_filter('wp_nav_menu_objects', function ($items) {
    return array_filter($items, static function ($item) {
        return !get_post_meta($item->ID, '_dvsl_retired_fragment', true);
    });
});
