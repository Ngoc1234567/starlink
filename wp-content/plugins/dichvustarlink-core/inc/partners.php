<?php
defined('ABSPATH') || exit;

function dvsl_import_sample_partners($home) {
    if (!$home || get_post_type($home) !== 'page') {
        return new WP_Error('dvsl_partner_home', 'Chọn trang chủ tĩnh trước khi nạp đối tác.');
    }
    if (metadata_exists('post', $home, 'partner_ids')) return true;
    if (!function_exists('update_field')) {
        return new WP_Error('dvsl_partner_acf', 'Kích hoạt ACF trước khi nạp đối tác.');
    }
    $ids = [];
    foreach (['orbita' => 'ORBITA', 'novalink' => 'novalink', 'blueport' => 'BLUEPORT', 'aeronet' => 'AERONET', 'seawave' => 'seawave', 'vectora' => 'VECTORA'] as $slug => $name) {
        $path = get_theme_file_path('assets/images/partners/' . $slug . '.svg');
        if (!is_readable($path)) {
            return new WP_Error('dvsl_partner_asset', 'Thiếu logo mẫu. Cập nhật theme dichvustarlink rồi thử lại.');
        }
        $partner = get_page_by_path($slug, OBJECT, 'dvsl_partner');
        if ($partner && !get_post_meta($partner->ID, '_dvsl_sample', true)) continue;
        $partner_id = $partner ? $partner->ID : wp_insert_post([
            'post_type' => 'dvsl_partner', 'post_name' => $slug, 'post_title' => $name,
            'post_status' => 'publish', 'meta_input' => ['_dvsl_sample' => '1'],
        ], true);
        if (is_wp_error($partner_id)) return $partner_id;
        if (!metadata_exists('post', $partner_id, 'logo')) {
            // Only bundled, trusted SVGs are imported. Normal SVG uploads remain disabled.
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
            if ($upload['error']) return new WP_Error('dvsl_partner_upload', $upload['error']);
            $logo = wp_insert_attachment([
                'post_title' => $name, 'post_mime_type' => 'image/svg+xml', 'post_status' => 'inherit',
            ], $upload['file'], $partner_id, true);
            if (is_wp_error($logo)) {
                wp_delete_file($upload['file']);
                return $logo;
            }
            wp_update_attachment_metadata($logo, ['width' => 260, 'height' => 80]);
            update_post_meta($logo, '_wp_attachment_image_alt', $name);
            update_field('field_dvsl_partner_logo', $logo, $partner_id);
        }
        $ids[] = $partner_id;
    }
    if (!$ids) return new WP_Error('dvsl_partner_empty', 'Chưa có đối tác mẫu để nạp.');
    foreach (['partners_enabled' => 1, 'partners_title' => 'Đối tác', 'partner_ids' => $ids] as $key => $value) {
        if (!metadata_exists('post', $home, $key)) update_field('field_dvsl_home_' . $key, $value, $home);
    }
    return true;
}

// Bootstrap once on an administrator visit after deploying the theme and Core.
add_action('admin_init', function () {
    if (!current_user_can('manage_options') || get_option('dvsl_partners_bootstrapped')) return;
    if (get_option('show_on_front') !== 'page' || !function_exists('update_field')) return;
    if (get_stylesheet() !== 'dichvustarlink') return;
    $result = dvsl_import_sample_partners((int) get_option('page_on_front'));
    if (is_wp_error($result)) {
        add_action('admin_notices', static function () use ($result) {
            echo '<div class="notice notice-error"><p>' . esc_html($result->get_error_message()) . '</p></div>';
        });
        return;
    }
    update_option('dvsl_partners_bootstrapped', 1, false);
});
