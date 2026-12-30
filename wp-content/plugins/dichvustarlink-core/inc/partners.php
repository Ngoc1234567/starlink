<?php
defined('ABSPATH') || exit;

function dvsl_import_sample_partners($home, $fill_empty = false) {
    if (!$home || get_post_type($home) !== 'page') {
        return new WP_Error('dvsl_partner_home', 'Chọn trang chủ tĩnh trước khi nạp đối tác.');
    }
    if (metadata_exists('post', $home, 'partner_ids')
        && (!$fill_empty || get_post_meta($home, 'partner_ids', true))) return true;
    if (!function_exists('update_field')) {
        return new WP_Error('dvsl_partner_acf', 'Kích hoạt ACF trước khi nạp đối tác.');
    }
    $ids = [];
    foreach (['orbita' => 'ORBITA', 'novalink' => 'novalink', 'blueport' => 'BLUEPORT', 'aeronet' => 'AERONET', 'seawave' => 'seawave', 'vectora' => 'VECTORA'] as $slug => $name) {
        $path = get_theme_file_path('assets/images/partners/' . $slug . '.png');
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
            $upload = wp_upload_bits('dvsl-partner-' . $slug . '.png', null, file_get_contents($path));
            if ($upload['error']) return new WP_Error('dvsl_partner_upload', $upload['error']);
            $logo = wp_insert_attachment([
                'post_title' => $name, 'post_mime_type' => 'image/png', 'post_status' => 'inherit',
            ], $upload['file'], $partner_id, true);
            if (is_wp_error($logo)) {
                wp_delete_file($upload['file']);
                return $logo;
            }
            require_once ABSPATH . 'wp-admin/includes/image.php';
            wp_update_attachment_metadata($logo, wp_generate_attachment_metadata($logo, $upload['file']));
            update_post_meta($logo, '_wp_attachment_image_alt', $name);
            update_field('field_dvsl_partner_logo', $logo, $partner_id);
        }
        $ids[] = $partner_id;
    }
    if (!$ids) return new WP_Error('dvsl_partner_empty', 'Chưa có đối tác mẫu để nạp.');
    foreach (['partners_enabled' => 1, 'partners_title' => 'Đối tác', 'partner_ids' => $ids] as $key => $value) {
        if (!metadata_exists('post', $home, $key) || ($fill_empty && in_array($key, ['partners_enabled', 'partner_ids'], true))) {
            update_field('field_dvsl_home_' . $key, $value, $home);
        }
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

add_action('admin_notices', function () {
    $screen = get_current_screen();
    if (!$screen || $screen->id !== 'edit-dvsl_partner' || !current_user_can('manage_options')) return;
    $error = get_transient('dvsl_partner_import_error_' . get_current_user_id());
    if ($error) {
        delete_transient('dvsl_partner_import_error_' . get_current_user_id());
        echo '<div class="notice notice-error"><p>' . esc_html($error) . '</p></div>';
    } elseif (isset($_GET['dvsl_partner_import']) && $_GET['dvsl_partner_import'] === 'success') {
        echo '<div class="notice notice-success"><p>Đã nạp đối tác mẫu nếu danh sách trống. Danh sách đã chọn trước đó được giữ nguyên.</p></div>';
    }
    ?>
    <div class="notice notice-info">
        <p>Nạp 6 đối tác và logo mẫu vào Trang chủ nếu danh sách đang trống.</p>
        <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
            <input type="hidden" name="action" value="dvsl_import_partners">
            <?php wp_nonce_field('dvsl_import_partners'); ?>
            <?php submit_button('Nạp đối tác mẫu', 'secondary', 'submit', false); ?>
            <p>Sau khi nạp, có thể đổi logo và thứ tự tại Trang chủ. Nếu website có cache, xóa cache để xem thay đổi.</p>
        </form>
    </div>
    <?php
});

add_action('admin_post_dvsl_import_partners', function () {
    if (!current_user_can('manage_options')) wp_die('Bạn không có quyền nạp đối tác.', '', ['response' => 403]);
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') wp_die('Yêu cầu không hợp lệ.', '', ['response' => 405]);
    check_admin_referer('dvsl_import_partners');
    if (get_option('show_on_front') !== 'page') {
        $result = new WP_Error('dvsl_partner_home', 'Vào Cài đặt → Đọc và chọn Trang chủ tĩnh trước.');
    } else {
        $result = dvsl_import_sample_partners((int) get_option('page_on_front'), true);
    }
    if (is_wp_error($result)) {
        set_transient('dvsl_partner_import_error_' . get_current_user_id(), $result->get_error_message(), MINUTE_IN_SECONDS);
    } else {
        update_option('dvsl_partners_bootstrapped', 1, false);
    }
    wp_safe_redirect(add_query_arg([
        'post_type' => 'dvsl_partner',
        'dvsl_partner_import' => is_wp_error($result) ? 'error' : 'success',
    ], admin_url('edit.php')));
    exit;
});
