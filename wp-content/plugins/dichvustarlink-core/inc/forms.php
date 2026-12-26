<?php
defined('ABSPATH') || exit;

function dvsl_form_kind($form) {
    if (!$form) {
        return '';
    }
    foreach (['quick', 'plan', 'contact'] as $kind) {
        if ((int) dvsl_setting('form_' . $kind) === (int) $form->id()) {
            return $kind;
        }
    }
    return '';
}

function dvsl_current_plan($id, $provider = 0) {
    if (!dvsl_plan_is_open($id, $provider)) {
        return null;
    }
    $terms = get_the_terms($id, 'dvsl_provider');
    if (!is_array($terms) || count($terms) !== 1) {
        return null;
    }
    return ['id' => (int) $id, 'name' => get_the_title($id), 'provider' => reset($terms)];
}

add_filter('wpcf7_form_hidden_fields', function ($fields) {
    $form = WPCF7_ContactForm::get_current();
    $kind = dvsl_form_kind($form);
    if (!$kind) {
        return $fields;
    }
    $fields['dvsl-context'] = (string) absint(get_queried_object_id());
    if ($kind === 'plan') {
        $id = $GLOBALS['dvsl_form_plan_id'] ?? 0;
        $plan = dvsl_current_plan($id);
        if ($plan) {
            $fields['dvsl-selected-plan'] = (string) $plan['id'];
            $fields['dvsl-selected-provider'] = (string) $plan['provider']->term_id;
        }
    }
    return $fields;
});

add_filter('wpcf7_posted_data', function ($data) {
    $kind = dvsl_form_kind(WPCF7_ContactForm::get_current());
    if (!$kind) {
        return $data;
    }
    $phone = $data['phone'] ?? '';
    if (is_string($phone)) {
        $data['phone'] = dvsl_normalize_phone($phone) ?: $phone;
    }
    $context = isset($data['dvsl-context']) && is_scalar($data['dvsl-context']) ? absint($data['dvsl-context']) : 0;
    $url = $context && get_post_status($context) === 'publish' ? get_permalink($context) : home_url('/');
    $data['source'] = strtok((string) $url, '?') ?: home_url('/');
    if ($kind === 'plan') {
        $id = isset($data['dvsl-selected-plan']) && is_scalar($data['dvsl-selected-plan']) ? absint($data['dvsl-selected-plan']) : 0;
        $provider = isset($data['dvsl-selected-provider']) && is_scalar($data['dvsl-selected-provider']) ? absint($data['dvsl-selected-provider']) : 0;
        $plan = $provider ? dvsl_current_plan($id, $provider) : null;
        $data['plan-id'] = $plan ? (string) $plan['id'] : '';
        $data['plan-name'] = $plan ? $plan['name'] : '';
        $data['provider'] = $plan ? $plan['provider']->name : '';
    }
    return $data;
});

add_filter('wpcf7_validate', function ($result, $tags) {
    $kind = dvsl_form_kind(WPCF7_ContactForm::get_current());
    if (!$kind) {
        return $result;
    }
    $submission = WPCF7_Submission::get_instance();
    foreach ($tags as $tag) {
        if ($tag->name !== 'phone') {
            continue;
        }
        $phone = $submission->get_posted_data('phone');
        if (!is_string($phone) || !dvsl_normalize_phone($phone)) {
            $result->invalidate($tag, 'Nhập số điện thoại Việt Nam dạng 0 hoặc +84.');
        } elseif ($kind === 'plan' && !$submission->get_posted_data('plan-id')) {
            $result->invalidate($tag, 'Gói cước đã thay đổi hoặc ngừng mở. Vui lòng chọn lại gói.');
        }
    }
    return $result;
}, 20, 2);

add_filter('wpcf7_spam', function ($spam, $submission) {
    if (!$spam && dvsl_form_kind(WPCF7_ContactForm::get_current())) {
        return !empty($submission->get_posted_data('dvsl-website'));
    }
    return $spam;
}, 20, 2);

add_shortcode('dvsl_privacy', function () {
    $id = (int) dvsl_setting('privacy');
    if (!$id) {
        $id = (int) get_option('wp_page_for_privacy_policy');
    }
    $url = $id && get_post_status($id) === 'publish' ? get_permalink($id) : '';
    return '<span class="form-privacy">Thông tin được dùng để liên hệ về yêu cầu của bạn.'
        . ($url ? ' <a href="' . esc_url($url) . '">Chính sách riêng tư</a>' : '') . '</span>';
});

add_filter('wpcf7_form_elements', function ($html) {
    // Expand only the project placeholder after CF7 renders its own tags.
    return dvsl_form_kind(WPCF7_ContactForm::get_current())
        ? str_replace('{{dvsl_privacy}}', do_shortcode('[dvsl_privacy]'), $html) : $html;
});

add_filter('wpcf7_autop_or_not', function ($enabled, $options) {
    if (($options['for'] ?? '') !== 'mail' && dvsl_form_kind(WPCF7_ContactForm::get_current())) {
        return false;
    }
    return $enabled;
}, 10, 2);

add_filter('wpcf7_form_title_attr', function ($title) {
    $kind = dvsl_form_kind(WPCF7_ContactForm::get_current());
    return $title ?: (['quick' => 'Tư vấn nhanh', 'plan' => 'Tư vấn gói cước', 'contact' => 'Liên hệ tư vấn'][$kind] ?? '');
});
