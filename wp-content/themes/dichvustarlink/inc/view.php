<?php
defined('ABSPATH') || exit;

function dvsl_asset($path) {
    return get_theme_file_uri('assets/' . $path);
}

function dvsl_option($field) {
    return function_exists('dvsl_setting') ? dvsl_setting($field) : '';
}

function dvsl_consult_link_attrs($fallback, $focus_form = false) {
    $zalo = esc_url(dvsl_option('zalo'), ['https']);
    if ($zalo) {
        echo 'href="' . $zalo . '" target="_blank" rel="noopener noreferrer"';
        return;
    }
    echo 'href="' . esc_url($fallback) . '"' . ($focus_form ? ' data-focus-form' : '');
}

function dvsl_brand() {
    return dvsl_option('brand') ?: (get_bloginfo('name') ?: 'Starlink Việt Nam');
}

function dvsl_page($slug) {
    // Keep provider lookups working after the public Saigontel URL changes.
    if ($slug === 'lap-mang-fpt') {
        $page = get_page_by_path('starlink-saigontel');
        if ($page) return $page;
    }
    return get_page_by_path($slug);
}

function dvsl_page_link($slug, $fallback = '') {
    $page = dvsl_page($slug);
    return $page && $page->post_status === 'publish' ? get_permalink($page) : ($fallback ?: home_url('/'));
}

function dvsl_routes() {
    return [
        'lap-mang-viettel' => 'Internet Viettel',
        'lap-mang-fpt' => 'Internet FPT',
    ];
}

function dvsl_meta($key, $id = 0) {
    return get_post_meta($id ?: get_the_ID(), $key, true);
}

function dvsl_icon($name, $class = '') {
    $paths = [
        'wifi' => '<path d="M3 8a15 15 0 0 1 18 0M6 12a10 10 0 0 1 12 0m-9 4a5 5 0 0 1 6 0"/><circle cx="12" cy="20" r="1"/>',
        'arrow' => '<path d="M4 12h15m-6-6 6 6-6 6"/>',
        'chevron' => '<path d="m6 9 6 6 6-6"/>',
        'search' => '<circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4 4"/>',
        'phone' => '<path d="M6 3h4l2 5-3 2a12 12 0 0 0 5 5l2-3 5 2v4a3 3 0 0 1-3 3C9 21 3 15 3 6a3 3 0 0 1 3-3Z"/>',
        'check' => '<path d="m5 12 4 4L19 6"/>',
        'pin' => '<path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/>',
        'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'chat' => '<path d="M5 17 3 21l6-2h8a4 4 0 0 0 4-4V7a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v7a4 4 0 0 0 2 3Z"/><path d="M8 9h8m-8 4h5"/>',
        'bolt' => '<path d="m13 2-9 12h7l-1 8 10-12h-7z"/>',
        'book' => '<path d="M12 5c-3-2-6-2-9-1v15c3-1 6-1 9 1 3-2 6-2 9-1V4c-3-1-6-1-9 1zm0 0v15"/>',
    ];
    return '<svg aria-hidden="true" class="icon ' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">' . ($paths[$name] ?? '') . '</svg>';
}

function dvsl_image($id, $fallback, $alt, $hero = false, $options = []) {
    $priority = $options['fetchpriority'] ?? 'high';
    if ($id && wp_attachment_is_image($id)) {
        $sizes = $hero ? '(max-width: 760px) 92vw, 575px' : '(max-width: 560px) 90vw, (max-width: 900px) 46vw, 390px';
        $attr = ['sizes' => $options['sizes'] ?? $sizes];
        if (!get_post_meta($id, '_wp_attachment_image_alt', true)) {
            $attr['alt'] = $alt;
        }
        if ($hero) {
            $attr['fetchpriority'] = $priority;
            $attr['loading'] = 'eager';
        }
        return wp_get_attachment_image($id, $hero ? 'large' : 'dvsl_tile', false, $attr);
    }
    if ($fallback) {
        $filename = pathinfo($fallback, PATHINFO_EXTENSION) ? $fallback : $fallback . '.jpg';
        return sprintf('<img src="%s" alt="%s" width="1000" height="667" %s decoding="async">',
            esc_url(dvsl_asset('images/' . $filename)), esc_attr($alt),
            $hero ? 'fetchpriority="' . esc_attr($priority) . '"' : 'loading="lazy"');
    }
    return '<div class="image-placeholder" aria-hidden="true">' . dvsl_icon('book') . '</div>';
}

function dvsl_provider_url($term, $anchor = '') {
    $slug = $term instanceof WP_Term ? $term->slug : (string) $term;
    return dvsl_page_link('lap-mang-' . $slug, dvsl_page_link('lien-he')) . $anchor;
}

function dvsl_get_plans($provider, $extra = []) {
    if (!$provider || !function_exists('dvsl_active_clause')) {
        return [];
    }
    return get_posts(array_merge([
        'post_type' => 'dvsl_plan', 'post_status' => 'publish', 'has_password' => false, 'posts_per_page' => -1,
        'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC'], 'meta_query' => [dvsl_active_clause()],
        'tax_query' => [['taxonomy' => 'dvsl_provider', 'field' => 'term_id', 'terms' => [(int) $provider]]],
    ], $extra));
}

function dvsl_plan_price($id) {
    $value = dvsl_meta('monthly_price', $id);
    return $value !== '' && is_numeric($value) && (float) $value >= 0
        ? number_format_i18n((float) $value, floor((float) $value) === (float) $value ? 0 : 2) . ' ₫' : '';
}

function dvsl_list($text) {
    $items = array_filter(array_map('trim', preg_split('/\R/', (string) $text)), 'strlen');
    if (!$items) {
        return;
    }
    echo '<ul class="tick-list">';
    foreach ($items as $item) {
        echo '<li>' . dvsl_icon('check') . '<span>' . esc_html($item) . '</span></li>';
    }
    echo '</ul>';
}

function dvsl_coverage($text) {
    $rows = function_exists('dvsl_coverage_rows') ? dvsl_coverage_rows($text) : [];
    if (!$rows) {
        echo '<p class="muted">Gửi khu vực lắp đặt để được kiểm tra khả năng phục vụ.</p>';
        return;
    }
    echo '<ul class="coverage-list">';
    foreach ($rows as [$label, $url]) {
        echo '<li>' . dvsl_icon('pin') . ($url ? '<a href="' . esc_url($url) . '">' . esc_html($label) . '</a>' : esc_html($label)) . '</li>';
    }
    echo '</ul>';
}

function dvsl_contact_channels($show_empty = false, array $excluded_icons = []) {
    $contacts = [
        ['phone', dvsl_option('hotline'), 'tel:' . dvsl_option('hotline')],
        ['mail', dvsl_option('email'), 'mailto:' . dvsl_option('email')],
        ['chat', dvsl_option('zalo') ? 'Nhắn qua Zalo' : '', dvsl_option('zalo')],
        ['pin', dvsl_option('address'), ''],
        ['clock', dvsl_option('hours'), ''],
    ];
    $contacts = array_filter($contacts, static function ($contact) use ($excluded_icons) {
        return $contact[1] !== '' && !in_array($contact[0], $excluded_icons, true);
    });
    if (!$contacts) {
        if ($show_empty) {
            echo '<p class="muted">Thông tin liên hệ đang được cập nhật.</p>';
        }
        return;
    }
    echo '<ul class="contact-list">';
    foreach ($contacts as [$icon, $label, $url]) {
        echo '<li>' . dvsl_icon($icon);
        if ($icon === 'chat') {
            echo '<a ';
            dvsl_consult_link_attrs(dvsl_page_link('lien-he'));
            echo '>' . esc_html($label) . '</a>';
        } else {
            echo $url ? '<a href="' . esc_url($url) . '">' . esc_html($label) . '</a>' : esc_html($label);
        }
        echo '</li>';
    }
    echo '</ul>';
}

function dvsl_form($kind, $id = 0) {
    $form_id = absint(dvsl_option('form_' . $kind));
    if (!$form_id || !class_exists('WPCF7_ContactForm') || !WPCF7_ContactForm::get_instance($form_id)) {
        echo '<p class="muted">Biểu mẫu tư vấn hiện chưa khả dụng.</p>';
        dvsl_contact_channels(true);
        return;
    }
    $GLOBALS['dvsl_form_plan_id'] = $id;
    echo do_shortcode('[contact-form-7 id="' . $form_id . '"]');
    unset($GLOBALS['dvsl_form_plan_id']);
    echo '<div class="form-support" hidden>';
    dvsl_contact_channels(true);
    echo '</div>';
}

function dvsl_privacy_link() {
    $id = (int) dvsl_option('privacy') ?: (int) get_option('wp_page_for_privacy_policy');
    return $id && get_post_status($id) === 'publish' ? get_permalink($id) : '';
}

function dvsl_breadcrumb($label, $middle = []) {
    echo '<nav class="breadcrumb wrap" aria-label="Đường dẫn"><a href="' . esc_url(home_url('/')) . '">Trang chủ</a>';
    foreach ($middle as [$name, $url]) {
        echo '<span aria-hidden="true">/</span><a href="' . esc_url($url) . '">' . esc_html($name) . '</a>';
    }
    echo '<span aria-hidden="true">/</span><span aria-current="page">' . esc_html($label) . '</span></nav>';
}

function dvsl_site_categories() {
    return ['internet-wifi', 'tin-tuc', 'camera', 'truyen-hinh'];
}

function dvsl_article_content() {
    $html = apply_filters('the_content', get_the_content());
    $headings = [];
    $number = 0;
    $html = preg_replace_callback('~<h([23])\b([^>]*)>(.*?)</h\1>~is', function ($match) use (&$headings, &$number) {
        $number++;
        $id = 'muc-' . $number;
        $attrs = $match[2];
        if (preg_match('~\bid=(["\'])(.*?)\1~i', $attrs, $existing)) {
            $id = html_entity_decode($existing[2], ENT_QUOTES, 'UTF-8');
        } else {
            $attrs .= ' id="' . $id . '"';
        }
        $headings[] = [$id, wp_strip_all_tags($match[3])];
        return '<h' . $match[1] . $attrs . '>' . $match[3] . '</h' . $match[1] . '>';
    }, $html);
    if (count($headings) > 2) {
        echo '<nav class="toc" aria-label="Mục lục"><strong>Mục lục</strong><ol>';
        foreach ($headings as [$id, $label]) {
            echo '<li><a href="#' . esc_attr(rawurlencode($id)) . '">' . esc_html($label) . '</a></li>';
        }
        echo '</ol></nav>';
    }
    echo $html;
}
