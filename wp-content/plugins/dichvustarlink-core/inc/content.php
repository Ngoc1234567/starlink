<?php
defined('ABSPATH') || exit;

function dvsl_register_content() {
    register_post_type('dvsl_plan', [
        'labels' => ['name' => 'Gói cước', 'singular_name' => 'Gói cước', 'add_new_item' => 'Thêm gói cước'],
        'public' => true, 'show_in_rest' => true, 'menu_icon' => 'dashicons-networking',
        'has_archive' => 'goi-cuoc',
        'rewrite' => ['slug' => 'goi-cuoc', 'with_front' => false],
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'page-attributes'],
    ]);
    register_post_type('dvsl_service', [
        'labels' => ['name' => 'Giải pháp', 'singular_name' => 'Giải pháp', 'add_new_item' => 'Thêm giải pháp'],
        'public' => false, 'show_ui' => true, 'show_in_rest' => true, 'menu_icon' => 'dashicons-lightbulb',
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'page-attributes'],
    ]);
    register_post_type('dvsl_partner', [
        'labels' => ['name' => 'Đối tác', 'singular_name' => 'Đối tác', 'add_new_item' => 'Thêm đối tác'],
        'public' => false, 'show_ui' => true, 'show_in_rest' => true, 'menu_icon' => 'dashicons-groups',
        'supports' => ['title', 'page-attributes'],
    ]);
    register_post_type('dvsl_area', [
        'labels' => ['name' => 'Khu vực', 'singular_name' => 'Khu vực'],
        'public' => true, 'hierarchical' => true, 'show_in_rest' => true, 'menu_icon' => 'dashicons-location-alt',
        'rewrite' => ['slug' => 'lap-mang', 'with_front' => false],
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'page-attributes'],
    ]);
    foreach (['dvsl_provider' => ['Nhà mạng', 'danh-muc-goi-cuoc'], 'dvsl_plan_type' => ['Nhóm gói', 'loai-goi']] as $key => [$label, $slug]) {
        register_taxonomy($key, ['dvsl_plan'], [
            'label' => $label, 'hierarchical' => true, 'public' => true, 'show_ui' => true,
            'show_in_rest' => true, 'show_admin_column' => true,
            'rewrite' => ['slug' => $slug, 'with_front' => false],
        ]);
    }
}
add_action('init', 'dvsl_register_content');

function dvsl_active_clause() {
    return ['key' => 'is_active', 'value' => '1'];
}

function dvsl_plan_is_open($id, $provider = 0) {
    return $id && get_post_type($id) === 'dvsl_plan' && get_post_status($id) === 'publish'
        && !post_password_required($id) && (string) get_post_meta($id, 'is_active', true) === '1'
        && (!$provider || has_term($provider, 'dvsl_provider', $id));
}

add_action('pre_get_posts', function (WP_Query $query) {
    if (is_admin() || !$query->is_main_query()) {
        return;
    }
    if ($query->is_search()) {
        $query->set('post_type', ['post', 'dvsl_plan', 'dvsl_area']);
        // Ordinary posts do not have plan metadata.
        $query->set('dvsl_search_open_plans', true);
    } elseif ($query->is_singular() && $query->get('post_type') === 'dvsl_plan') {
        $meta = $query->get('meta_query') ?: [];
        $meta[] = ['relation' => 'OR', dvsl_active_clause(), ['key' => '_dvsl_route', 'compare' => 'EXISTS']];
        $query->set('meta_query', $meta);
    } elseif ($query->is_post_type_archive('dvsl_plan') || $query->is_tax(['dvsl_provider', 'dvsl_plan_type'])) {
        dvsl_filter_catalog($query);
    } elseif ($query->is_category(dvsl_knowledge_slugs())) {
        $query->set('posts_per_page', 12);
        $query->set('orderby', ['date' => 'DESC', 'ID' => 'DESC']);
    } elseif ($query->get('post_type') === 'dvsl_plan') {
        $meta = $query->get('meta_query') ?: [];
        $meta[] = dvsl_active_clause();
        $query->set('meta_query', $meta);
    }
});
add_filter('posts_where', function ($where, WP_Query $query) {
    if (!$query->get('dvsl_search_open_plans')) {
        return $where;
    }
    global $wpdb;
    return $where . " AND ({$wpdb->posts}.post_type <> 'dvsl_plan' OR EXISTS (
        SELECT 1 FROM {$wpdb->postmeta} AS dvsl_open WHERE dvsl_open.post_id = {$wpdb->posts}.ID
        AND dvsl_open.meta_key = 'is_active' AND dvsl_open.meta_value = '1'))";
}, 10, 2);

add_filter('wp_sitemaps_posts_query_args', function ($args, $post_type) {
    if ($post_type === 'dvsl_plan') {
        $args['meta_query'][] = dvsl_active_clause();
    }
    return $args;
}, 10, 2);

add_filter('rest_dvsl_plan_query', function ($args, $request) {
    if ($request->get_param('context') !== 'edit') {
        $args['meta_query'][] = dvsl_active_clause();
        $args['has_password'] = false;
    }
    return $args;
}, 10, 2);

add_filter('rest_request_before_callbacks', function ($response, $handler, $request) {
    if (in_array($request->get_method(), ['GET', 'HEAD'], true)
        && preg_match('~^/wp/v2/dvsl_plan/(\d+)$~D', $request->get_route(), $match)
        && !current_user_can('edit_post', (int) $match[1])
        && !dvsl_plan_is_open((int) $match[1])) {
        return new WP_Error('dvsl_plan_unavailable', 'Gói cước hiện không mở tư vấn.', ['status' => 404]);
    }
    return $response;
}, 10, 3);

function dvsl_coverage_rows($text) {
    $rows = [];
    foreach (preg_split('/\R/', (string) $text, -1, PREG_SPLIT_NO_EMPTY) as $line) {
        [$label, $url] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');
        if ($label !== '') {
            $rows[] = [sanitize_text_field($label), esc_url_raw($url, ['http', 'https'])];
        }
    }
    return $rows;
}
