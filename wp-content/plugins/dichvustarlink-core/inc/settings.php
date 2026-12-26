<?php
defined('ABSPATH') || exit;

function dvsl_settings_fields() {
    return [
        'brand' => 'Tên thương hiệu', 'hotline' => 'Hotline', 'zalo' => 'URL Zalo',
        'email' => 'Email công khai', 'address' => 'Địa chỉ', 'hours' => 'Giờ hỗ trợ',
        'privacy' => 'Trang chính sách riêng tư',
        'form_quick' => 'Form nhanh', 'form_plan' => 'Form tư vấn gói', 'form_contact' => 'Form liên hệ',
    ];
}

function dvsl_normalize_phone($value) {
    $digits = preg_replace('/[\s().-]+/u', '', trim((string) $value));
    return is_string($digits) && preg_match('/^(?:0|\+84)([1-9][0-9]{8,9})$/D', $digits, $matches)
        ? '0' . $matches[1] : '';
}

function dvsl_settings_sanitize($input) {
    $clean = [];
    foreach (dvsl_settings_fields() as $key => $label) {
        $value = isset($input[$key]) && is_scalar($input[$key]) ? $input[$key] : '';
        if (strpos($key, 'form_') === 0 || $key === 'privacy') {
            $id = absint($value);
            $clean[$key] = get_post_type($id) === ($key === 'privacy' ? 'page' : 'wpcf7_contact_form') ? $id : 0;
        } elseif ($key === 'hotline') {
            $clean[$key] = dvsl_normalize_phone($value);
            if ($value !== '' && !$clean[$key]) {
                add_settings_error('dvsl_settings', 'dvsl_phone', 'Hotline cần là số Việt Nam dạng 0 hoặc +84.');
            }
        } elseif ($key === 'zalo') {
            $url = esc_url_raw($value, ['https']);
            $clean[$key] = in_array(wp_parse_url($url, PHP_URL_HOST), ['zalo.me', 'oa.zalo.me'], true) ? $url : '';
        } elseif ($key === 'email') {
            $clean[$key] = sanitize_email($value);
        } else {
            $clean[$key] = sanitize_text_field($value);
        }
    }
    return $clean;
}

function dvsl_setting($key) {
    $options = (array) get_option('dvsl_settings', []);
    return $options[$key] ?? '';
}

add_action('admin_menu', function () {
    add_options_page('dichvustarlink', 'dichvustarlink', 'manage_options', 'dvsl-settings', function () {
        if (!current_user_can('manage_options')) {
            return;
        }
        ?><div class="wrap"><h1>dichvustarlink</h1><form action="options.php" method="post"><?php
        settings_fields('dvsl_settings');
        do_settings_sections('dvsl-settings');
        submit_button();
        ?></form></div><?php
    });
});

add_action('admin_init', function () {
    register_setting('dvsl_settings', 'dvsl_settings', ['type' => 'array', 'sanitize_callback' => 'dvsl_settings_sanitize']);
    add_settings_section('dvsl_contact', 'Liên hệ và biểu mẫu', '__return_false', 'dvsl-settings');
    foreach (dvsl_settings_fields() as $key => $label) {
        add_settings_field($key, $label, function () use ($key) {
            $value = dvsl_setting($key);
            $name = "dvsl_settings[$key]";
            if (strpos($key, 'form_') === 0 || $key === 'privacy') {
                $posts = get_posts([
                    'post_type' => $key === 'privacy' ? 'page' : 'wpcf7_contact_form',
                    'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC',
                ]);
                printf('<select id="%1$s" name="%2$s"><option value="0">— Chọn —</option>', esc_attr($key), esc_attr($name));
                foreach ($posts as $post) {
                    printf('<option value="%d" %s>%s</option>', $post->ID, selected($value, $post->ID, false), esc_html($post->post_title));
                }
                echo '</select>';
                return;
            }
            printf('<input class="regular-text" id="%s" name="%s" value="%s" type="%s">',
                esc_attr($key), esc_attr($name), esc_attr($value), esc_attr(['email' => 'email', 'zalo' => 'url', 'hotline' => 'tel'][$key] ?? 'text'));
        }, 'dvsl-settings', 'dvsl_contact', ['label_for' => $key]);
    }
});

add_action('admin_notices', function () {
    if (!current_user_can('manage_options')) {
        return;
    }
    $missing = [];
    if (!function_exists('acf_add_local_field_group')) {
        $missing[] = 'Advanced Custom Fields';
    }
    if (!class_exists('WPCF7_ContactForm')) {
        $missing[] = 'Contact Form 7';
    }
    if ($missing) {
        printf('<div class="notice notice-warning"><p>dichvustarlink cần kích hoạt %s để quản lý trường và biểu mẫu đầy đủ.</p></div>',
            esc_html(implode(', ', $missing)));
    }
});
