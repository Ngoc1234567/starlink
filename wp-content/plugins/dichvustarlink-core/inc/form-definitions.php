<?php
defined('ABSPATH') || exit;

function dvsl_form_definitions() {
    $phone = '<label> Số điện thoại <span aria-hidden="true">*</span>[tel* phone autocomplete:tel placeholder "VD 0912 345 678"]</label>';
    $region = '<label> Khu vực lắp đặt <span aria-hidden="true">*</span>[text* region autocomplete:address-level2 maxlength:150 placeholder "Quận/huyện, tỉnh/thành"]</label>';
    $name = '<label> Tên cá nhân hoặc doanh nghiệp [text customer-name autocomplete:name maxlength:150 placeholder "Họ tên hoặc tên doanh nghiệp"]</label>';
    $extra = '<span hidden aria-hidden="true">[text dvsl-website tabindex:-1 autocomplete:off]</span>[hidden source]';
    $submit = '<div class="form-submit">{{dvsl_privacy}}[submit class:button class:button-primary "Đăng ký tư vấn"]</div>';
    return [
        'quick' => [
            'title' => 'Tư vấn nhanh',
            'form' => '<div class="quick-fields">' . $phone . $extra . $submit . '</div>',
            'subject' => '[dichvustarlink] Tư vấn nhanh',
            'body' => "Điện thoại: [phone]\nNguồn: [source]",
        ],
        'plan' => [
            'title' => 'Tư vấn gói cước',
            'form' => '<div class="form-grid">' . $phone . $region . $name . '</div>'
                . $extra . '[hidden provider][hidden plan-id][hidden plan-name]' . $submit,
            'subject' => '[dichvustarlink] Yêu cầu tư vấn – [provider] – [plan-name]',
            'body' => "Điện thoại: [phone]\nKhu vực: [region]\nTên: [customer-name]\nNhà mạng: [provider]\nMã gói: [plan-id]\nGói cước: [plan-name]\nNguồn: [source]",
        ],
        'contact' => [
            'title' => 'Liên hệ tư vấn',
            'form' => '<div class="form-grid">' . $phone . $region . $name
                . '<label> Địa chỉ lắp đặt [text installation-address autocomplete:street-address maxlength:240]</label></div>'
                . '<label> Nhu cầu [textarea needs maxlength:1200 placeholder "Bạn muốn tư vấn về dịch vụ nào?"]</label>' . $extra . $submit,
            'subject' => '[dichvustarlink] Liên hệ tư vấn',
            'body' => "Điện thoại: [phone]\nKhu vực: [region]\nTên: [customer-name]\nĐịa chỉ: [installation-address]\nNhu cầu: [needs]\nNguồn: [source]",
        ],
    ];
}

function dvsl_form_messages() {
    return [
        'mail_sent_ok' => 'Đã gửi yêu cầu tư vấn. Cảm ơn bạn!',
        'mail_sent_ng' => 'Chưa gửi được yêu cầu. Vui lòng thử lại hoặc dùng kênh hỗ trợ bên dưới.',
        'validation_error' => 'Kiểm tra lại những trường được đánh dấu.',
        'spam' => 'Yêu cầu chưa được gửi. Vui lòng thử lại hoặc dùng kênh hỗ trợ.',
        'invalid_required' => 'Vui lòng điền trường này.',
        'invalid_tel' => 'Nhập số điện thoại Việt Nam dạng 0 hoặc +84.',
        'invalid_too_long' => 'Nội dung vượt độ dài cho phép.',
    ];
}
