<?php
defined('ABSPATH') || exit;
require __DIR__ . '/form-definitions.php';

function dvsl_seed_post($type, $slug, $title, $properties = [], $meta = []) {
    $existing = get_page_by_path($slug, OBJECT, [$type]);
    if ($existing) {
        return !empty(get_post_meta($existing->ID, '_dvsl_sample', true)) ? $existing->ID : 0;
    }
    $trashed = get_posts([
        'post_type' => $type, 'post_status' => 'trash', 'meta_key' => '_wp_desired_post_slug',
        'meta_value' => $slug, 'fields' => 'ids', 'posts_per_page' => 1,
    ]);
    if ($trashed) {
        return 0;
    }
    $id = wp_insert_post(array_merge([
        'post_type' => $type, 'post_name' => $slug, 'post_title' => $title, 'post_status' => 'publish',
        'meta_input' => array_merge(['_dvsl_sample' => '1'], $meta),
    ], $properties), true);
    if (is_wp_error($id)) {
        WP_CLI::error($id->get_error_message());
    }
    return $id;
}

function dvsl_seed_term($taxonomy, $slug, $name) {
    $term = get_term_by('slug', $slug, $taxonomy);
    $result = $term ? ['term_id' => $term->term_id] : wp_insert_term($name, $taxonomy, ['slug' => $slug]);
    if (is_wp_error($result)) WP_CLI::error($result->get_error_message());
    return (int) $result['term_id'];
}

function dvsl_seed_meta($id, $group, $fields) {
    if (!$id) return;
    foreach ($fields as $name => $value) {
        if (!metadata_exists('post', $id, $name)) {
            update_field("field_dvsl_{$group}_{$name}", $value, $id);
        }
    }
}

function dvsl_seed_image($key, $alt, $path) {
    $slug = 'dvsl-demo-' . $key;
    $query = ['post_type' => 'attachment', 'post_status' => 'inherit', 'posts_per_page' => 1, 'fields' => 'ids'];
    $existing = get_posts($query + ['meta_key' => '_dvsl_seed_asset', 'meta_value' => $key]);
    if (!$existing) {
        // Existing seed images can acquire a page as their parent when ACF links them.
        $existing = get_posts($query + ['name' => $slug]);
    }
    if ($existing) return (int) $existing[0];
    if (!is_readable($path)) {
        WP_CLI::warning("Thiếu ảnh: $key");
        return 0;
    }
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $temporary = wp_tempnam(basename($path));
    if (!$temporary || !copy($path, $temporary)) {
        WP_CLI::warning("Không thể chuẩn bị ảnh: $key");
        return 0;
    }
    $id = media_handle_sideload(['name' => $slug . '.' . pathinfo($path, PATHINFO_EXTENSION), 'tmp_name' => $temporary], 0, $alt, [
        'post_name' => $slug, 'meta_input' => ['_dvsl_seed_asset' => $key],
    ]);
    if (is_wp_error($id)) {
        if (is_file($temporary)) unlink($temporary);
        WP_CLI::warning($id->get_error_message());
        return 0;
    }
    update_post_meta($id, '_wp_attachment_image_alt', $alt);
    update_post_meta($id, '_dvsl_sample', '1');
    return $id;
}

function dvsl_seed_partners($home) {
    if (!$home || metadata_exists('post', $home, 'partner_ids')) return;
    if (!in_array(wp_get_environment_type(), ['local', 'development', 'staging'], true)) {
        WP_CLI::error('Chỉ tạo đối tác mẫu trên local, development hoặc staging.');
    }
    $ids = [];
    foreach (['orbita' => 'ORBITA', 'novalink' => 'novalink', 'blueport' => 'BLUEPORT', 'aeronet' => 'AERONET', 'seawave' => 'seawave', 'vectora' => 'VECTORA'] as $slug => $name) {
        $partner = dvsl_seed_post('dvsl_partner', $slug, $name);
        if (!$partner) continue;
        if (!metadata_exists('post', $partner, 'logo')) {
            $path = get_theme_file_path('assets/images/partners/' . $slug . '.svg');
            if (!is_readable($path)) continue;
            // Import only the trusted, bundled SVGs; do not enable SVG uploads globally.
            $allow_svg = static function ($mimes) {
                $mimes['svg'] = 'image/svg+xml';
                return $mimes;
            };
            add_filter('upload_mimes', $allow_svg);
            try {
                $upload = wp_upload_bits('dvsl-partner-' . $slug . '.svg', null, file_get_contents($path));
            } finally {
                remove_filter('upload_mimes', $allow_svg);
            }
            if ($upload['error']) WP_CLI::error($upload['error']);
            $logo = wp_insert_attachment([
                'post_title' => $name, 'post_mime_type' => 'image/svg+xml',
                'post_status' => 'inherit',
            ], $upload['file'], $partner, true);
            if (is_wp_error($logo)) WP_CLI::error($logo->get_error_message());
            wp_update_attachment_metadata($logo, ['width' => 260, 'height' => 80]);
            update_post_meta($logo, '_wp_attachment_image_alt', $name);
            update_field('field_dvsl_partner_logo', $logo, $partner);
        }
        $ids[] = $partner;
    }
    dvsl_seed_meta($home, 'home', ['partners_enabled' => 1, 'partners_title' => 'Đối tác', 'partner_ids' => $ids]);
}

function dvsl_seed_form($kind, $definition, $from, $to) {
    $title = 'dichvustarlink • ' . $definition['title'];
    $forms = get_posts([
        'post_type' => 'wpcf7_contact_form', 'post_status' => 'any', 'posts_per_page' => 1,
        'meta_key' => '_dvsl_seed_form', 'meta_value' => $kind,
    ]);
    if ($forms) return $forms[0]->ID;
    $existing = get_posts(['post_type' => 'wpcf7_contact_form', 'title' => $title, 'posts_per_page' => 1]);
    if ($existing) return 0;
    $form = WPCF7_ContactForm::get_template(['locale' => 'vi']);
    $form->set_title($title);
    $props = $form->get_properties();
    $props['form'] = $definition['form'];
    $props['mail'] = array_merge($props['mail'], [
        'recipient' => $to, 'sender' => 'dichvustarlink <' . $from . '>',
        'subject' => $definition['subject'], 'body' => $definition['body'],
        'additional_headers' => '', 'attachments' => '', 'use_html' => false, 'exclude_blank' => true,
    ]);
    $props['mail_2']['active'] = false;
    $props['messages'] = array_merge($props['messages'], dvsl_form_messages());
    $props['additional_settings'] = 'do_not_store: true';
    $form->set_properties($props);
    $id = $form->save();
    if (!$id) WP_CLI::error("Không tạo được form $kind.");
    update_post_meta($id, '_dvsl_seed_form', $kind);
    return $id;
}

function dvsl_seed_menu($pages, $ports) {
    $locations = get_nav_menu_locations();
    if (!empty($locations['primary'])) return;
    $menu = wp_get_nav_menu_object('Điều hướng dichvustarlink');
    if ($menu) return;
    $menu_id = wp_create_nav_menu('Điều hướng dichvustarlink');
    if (is_wp_error($menu_id)) WP_CLI::error($menu_id->get_error_message());
    foreach ($pages as $slug => $id) {
        if (!$id) continue;
        $item = wp_update_nav_menu_item($menu_id, 0, [
            'menu-item-object-id' => $id, 'menu-item-object' => 'page',
            'menu-item-type' => 'post_type', 'menu-item-status' => 'publish',
        ]);
        if (is_wp_error($item)) WP_CLI::error($item->get_error_message());
        foreach ($ports[$slug] ?? [] as $type => $title) {
            wp_update_nav_menu_item($menu_id, 0, [
                'menu-item-parent-id' => $item, 'menu-item-title' => $title,
                'menu-item-url' => get_permalink($id) . '#nhom-' . $type, 'menu-item-status' => 'publish',
            ]);
        }
    }
    $locations['primary'] = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);
}

/**
 * Khởi tạo dữ liệu minh họa cho local hoặc staging.
 *
 * ## OPTIONS
 *
 * [--dry-run]
 * : Hiển thị phạm vi, không ghi dữ liệu.
 *
 * [--mail-to=<email>]
 * : Hộp thư thử của staging.
 *
 * [--mail-from=<email>]
 * : Địa chỉ đã được phép gửi của staging.
 */
function dvsl_seed_command($args, $flags) {
    if (!in_array(wp_get_environment_type(), ['local', 'development', 'staging'], true)) {
        WP_CLI::error('Chỉ chạy trên local, development hoặc staging.');
    }
    if (isset($flags['dry-run'])) {
        WP_CLI::success('Dự kiến tạo 5 trang, chính sách mẫu, 2 nhà mạng, 7 nhóm, 12 gói, 4 giải pháp, 13 bài, thư viện ảnh, menu và 3 form. Bản ghi có sẵn được giữ lại.');
        return;
    }
    if (!function_exists('update_field') || !class_exists('WPCF7_ContactForm')) {
        WP_CLI::error('Kích hoạt ACF và Contact Form 7 trước.');
    }
    if (get_stylesheet() !== 'dichvustarlink') {
        WP_CLI::error('Kích hoạt theme dichvustarlink trước.');
    }
    $staging = wp_get_environment_type() === 'staging';
    $from = sanitize_email($flags['mail-from'] ?? ($staging ? '' : 'wordpress@example.test'));
    $to = sanitize_email($flags['mail-to'] ?? ($staging ? '' : 'tu-van@example.test'));
    if (!$from || !$to) WP_CLI::error('Staging cần --mail-from và --mail-to.');
    $data = require __DIR__ . '/seed-content.php';
    $images = [];
    foreach ($data['images'] as $key => $alt) {
        $images[$key] = dvsl_seed_image($key, $alt, get_theme_file_path("assets/images/$key.jpg"));
    }
    $providers = [];
    $types = [];
    foreach ($data['providers'] as $slug => $provider) $providers[$slug] = dvsl_seed_term('dvsl_provider', $slug, $provider['name']);
    foreach ($data['types'] as $slug => $name) $types[$slug] = dvsl_seed_term('dvsl_plan_type', $slug, $name);

    $categories = [];
    foreach ($data['categories'] as $slug => $name) $categories[$slug] = dvsl_seed_term('category', $slug, $name);
    $articles = [];
    foreach ($data['articles'] as $index => [$slug, $title, $category, $image, $intro, $sections]) {
        $content = '<!-- wp:paragraph --><p>' . esc_html($intro) . '</p><!-- /wp:paragraph -->';
        foreach ($sections as [$heading, $paragraph]) {
            $content .= '<!-- wp:heading --><h2 class="wp-block-heading">' . esc_html($heading)
                . '</h2><!-- /wp:heading --><!-- wp:paragraph --><p>' . esc_html($paragraph) . '</p><!-- /wp:paragraph -->';
        }
        $articles[] = dvsl_seed_post('post', $slug, $title, [
            'post_excerpt' => $intro, 'post_content' => $content, 'post_category' => [$categories[$category]],
        ], ['_thumbnail_id' => $images[$image]]);
    }

    $services = [];
    foreach ($data['services'] as $index => [$image, $label, $type, $description, $benefits]) {
        $id = dvsl_seed_post('dvsl_service', 'giai-phap-' . $image, $label, [
            'post_excerpt' => $description, 'menu_order' => $index,
        ], ['_thumbnail_id' => $images[$image]]);
        dvsl_seed_meta($id, 'service', ['benefits' => $benefits, 'target_type' => $types[$type]]);
        $services[] = $id;
    }

    $pages = ['trang-chu' => dvsl_seed_post('page', 'trang-chu', 'Trang chủ')];
    $home = $pages['trang-chu'];
    if ($home && !(int) get_option('page_on_front') && get_option('show_on_front') === 'posts') {
        update_option('page_on_front', $home);
        update_option('show_on_front', 'page');
    }
    dvsl_seed_meta($home, 'home', [
        'hero_kicker' => 'TƯ VẤN INTERNET STARLINK',
        'hero_title' => 'Internet phù hợp, kết nối theo cách của bạn.',
        'hero_highlight' => 'kết nối theo cách của bạn.',
        'hero_description' => 'Khám phá Internet Starlink, so sánh giải pháp Wi-Fi và chọn gói phù hợp với chi phí và công việc.',
        'hero_background' => $images['background'],
        'featured_posts' => array_values(array_filter(array_slice($articles, 0, 4))),
        'service_ids' => array_values(array_filter($services)),
    ]);

    dvsl_seed_partners($home);
    $menu_groups = [];
    foreach ($data['providers'] as $slug => $provider) {
        $featured = [];
        $page_slug = 'lap-mang-' . $slug;
        foreach ($provider['plans'] as $index => [$type, $label, $equipment]) {
            $plan_id = dvsl_seed_post('dvsl_plan', $slug . '-' . $type . '-mau', $provider['name'] . ' ' . $label, [
                'menu_order' => $index,
            ]);
            if (!$plan_id) continue;
            if (!has_term('', 'dvsl_provider', $plan_id)) wp_set_object_terms($plan_id, [$providers[$slug]], 'dvsl_provider');
            if (!has_term('', 'dvsl_plan_type', $plan_id)) wp_set_object_terms($plan_id, [$types[$type]], 'dvsl_plan_type');
            dvsl_seed_meta($plan_id, 'plan', [
                'is_active' => 1, 'equipment' => $equipment,
                'conditions' => 'Gói minh họa. Giá, tốc độ và thiết bị thực tế cần được xác nhận trước khi đăng ký.',
            ]);
            $featured[] = $plan_id;
            $menu_groups[$page_slug][$type] = $data['types'][$type];
        }
        $id = dvsl_seed_post('page', $page_slug, 'Internet ' . $provider['name'], [
            'page_template' => 'page-provider.php', 'post_content' => $data['provider_content'],
        ]);
        dvsl_seed_meta($id, 'provider', [
            'provider_term' => $providers[$slug], 'hero_image' => $images[$slug], 'intro' => $provider['intro'],
            'featured_plans' => array_slice($featured, 0, 2),
        ]);
        $pages[$page_slug] = $id;
    }
    $pages['kien-thuc'] = dvsl_seed_post('page', 'kien-thuc', 'Kiến thức', ['page_template' => 'page-knowledge.php']);
    $pages['lien-he'] = dvsl_seed_post('page', 'lien-he', 'Liên hệ', ['page_template' => 'page-contact.php']);
    $privacy = dvsl_seed_post('page', 'chinh-sach-rieng-tu', 'Chính sách riêng tư', [
        'post_content' => '<!-- wp:paragraph --><p>Bản minh họa cho môi trường thử nghiệm. Biểu mẫu thu thập thông tin bạn nhập để phản hồi yêu cầu tư vấn. Chủ website cần cập nhật thông tin liên hệ, mục đích, thời gian lưu và quyền của người gửi trước khi công khai.</p><!-- /wp:paragraph -->',
    ]);
    $settings = (array) get_option('dvsl_settings', []);
    $settings += ['brand' => 'Starlink Việt Nam', 'privacy' => $privacy];
    foreach (dvsl_form_definitions() as $kind => $definition) {
        if (!array_key_exists('form_' . $kind, $settings)) {
            $settings['form_' . $kind] = dvsl_seed_form($kind, $definition, $from, $to);
        }
    }
    update_option('dvsl_settings', $settings);
    dvsl_seed_menu($pages, $menu_groups);
    flush_rewrite_rules(false);
    WP_CLI::success('Dữ liệu minh họa đã sẵn sàng.');
}
WP_CLI::add_command('dvsl seed', 'dvsl_seed_command');
