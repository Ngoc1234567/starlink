<?php
defined('ABSPATH') || exit;

add_action('acf/init', function () {
    $groups = [
        'home' => ['Banner và nội dung trang chủ', 'page_type', 'front_page', [
            'hero_kicker' => ['Dòng giới thiệu', 'text'],
            'hero_title' => ['Tiêu đề banner', 'text'],
            'hero_highlight' => ['Cụm từ nhấn màu', 'text'],
            'hero_description' => ['Mô tả banner', 'textarea'],
            'hero_image' => ['Ảnh thiết bị', 'image', ['instructions' => 'Ảnh banner đầu tiên. Để trống để dùng ảnh phòng khách mặc định.']],
            'hero_slide_2' => ['Ảnh banner 2', 'image', ['instructions' => 'Để trống để dùng ảnh Wi-Fi Mesh mặc định.']],
            'hero_slide_3' => ['Ảnh banner 3', 'image', ['instructions' => 'Để trống để dùng ảnh góc làm việc mặc định.']],
            'hero_background' => ['Ảnh nền banner', 'image'],
            'featured_posts' => ['Bài nổi bật', 'relationship', ['post_type' => ['post'], 'max' => 4]],
            'service_ids' => ['Giải pháp hiển thị', 'relationship', ['post_type' => ['dvsl_service'], 'max' => 4]],
            'partners_enabled' => ['Hiển thị đối tác', 'true_false', ['ui' => 1, 'default_value' => 1]],
            'partners_title' => ['Tiêu đề mục đối tác', 'text', ['default_value' => 'Đối tác']],
            'partner_ids' => ['Đối tác hiển thị', 'relationship', ['post_type' => ['dvsl_partner'], 'instructions' => 'Tạo đối tác và tải logo ở mục Đối tác. Chọn và kéo thả để sắp xếp thứ tự. Để trống để ẩn danh sách.']],
        ]],
        'partner' => ['Thông tin đối tác', 'post_type', 'dvsl_partner', [
            'logo' => ['Logo đối tác', 'image', ['required' => 1, 'preview_size' => 'medium', 'instructions' => 'Chọn logo từ Thư viện. Nên dùng PNG hoặc WebP nền trong suốt.']],
            'website' => ['Website đối tác', 'url', ['instructions' => 'Không bắt buộc. Để trống nếu chỉ hiển thị logo.']],
        ]],
        'provider' => ['Trang nhà mạng', 'page_template', 'page-provider.php', [
            'provider_term' => ['Nhà mạng', 'taxonomy', ['taxonomy' => 'dvsl_provider', 'field_type' => 'select', 'allow_null' => 1]],
            'hero_image' => ['Ảnh thiết bị', 'image'],
            'intro' => ['Giới thiệu', 'textarea'],
            'featured_plans' => ['Gói nổi bật cùng nhà mạng', 'relationship', ['post_type' => ['dvsl_plan'], 'max' => 2]],
            'promotion' => ['Thông tin ưu đãi đã xác minh', 'textarea'],
            'coverage' => ['Khu vực hỗ trợ', 'textarea', ['instructions' => 'Mỗi dòng một khu vực. Thêm | URL nếu có trang thông tin.']],
            'hero_title' => ['Tiêu đề banner', 'text'],
        ]],
        'service_page' => ['Trang dịch vụ', 'page_template', 'page-service.php', [
            'intro' => ['Nhu cầu sử dụng', 'textarea'], 'hero_image' => ['Hình dịch vụ', 'image'],
            'provider_term' => ['Nhà mạng', 'taxonomy', ['taxonomy' => 'dvsl_provider', 'field_type' => 'select']],
            'service_type' => ['Nhóm gói liên quan', 'taxonomy', ['taxonomy' => 'dvsl_plan_type', 'field_type' => 'select']],
        ]],
        'promo_page' => ['Thông tin khuyến mãi', 'page_template', 'page-promotion.php', [
            'intro' => ['Mô tả', 'textarea'],
            'valid_until' => ['Hiệu lực đến', 'date_picker', ['return_format' => 'Ymd']],
            'related_plans' => ['Gói tham gia', 'relationship', ['post_type' => ['dvsl_plan']]],
        ]],
        'area' => ['Thông tin khu vực', 'post_type', 'dvsl_area', [
            'intro' => ['Tư vấn theo địa bàn', 'textarea'],
            'display_name' => ['Tên hiển thị', 'text'],
            'related_plans' => ['Gợi ý gói cước', 'relationship', ['post_type' => ['dvsl_plan']]],
        ]],
        'category' => ['Bài nổi bật theo chuyên mục', 'taxonomy', 'category', [
            'featured_posts' => ['Bài nổi bật', 'relationship', ['post_type' => ['post'], 'max' => 4]],
        ]],
        'plan' => ['Chi tiết gói cước', 'post_type', 'dvsl_plan', [
            'monthly_price' => ['Giá tháng (VNĐ)', 'number', ['instructions' => 'Để trống để hiển thị Liên hệ.']],
            'download_mbps' => ['Tải xuống (Mbps)', 'number'],
            'upload_mbps' => ['Tải lên (Mbps)', 'number'],
            'equipment' => ['Thiết bị', 'text'],
            'benefits' => ['Lợi ích', 'textarea', ['instructions' => 'Mỗi dòng một mục.']],
            'suitable_for' => ['Phù hợp với', 'textarea', ['instructions' => 'Mô tả ngắn đối tượng sử dụng cho thẻ gói cước. Để trống để dùng mô tả theo nhóm gói.']],
            'promotion' => ['Ưu đãi', 'textarea'],
            'conditions' => ['Điều kiện áp dụng', 'textarea'],
            'coverage' => ['Khu vực áp dụng', 'textarea', ['instructions' => 'Mỗi dòng một khu vực. Thêm | URL nếu có trang thông tin.']],
            'is_active' => ['Đang mở tư vấn', 'true_false', ['ui' => 1]],
        ]],
        'service' => ['Chi tiết giải pháp', 'post_type', 'dvsl_service', [
            'benefits' => ['Lợi ích', 'textarea', ['instructions' => 'Mỗi dòng một mục.']],
            'target_url' => ['Đường dẫn đích', 'url'],
            'target_type' => ['Nhóm gói đích', 'taxonomy', ['taxonomy' => 'dvsl_plan_type', 'field_type' => 'select', 'allow_null' => 1]],
        ]],
    ];
    foreach ($groups as $id => [$title, $param, $value, $definitions]) {
        $fields = [];
        foreach ($definitions as $name => $definition) {
            [$label, $type] = $definition;
            $fields[] = array_merge([
                'key' => "field_dvsl_{$id}_{$name}", 'name' => $name, 'label' => $label, 'type' => $type,
            ], in_array($type, ['relationship', 'taxonomy', 'image'], true) ? ['return_format' => 'id'] : [],
                $type === 'number' ? ['min' => 0, 'step' => 'any'] : [], $definition[2] ?? []);
        }
        acf_add_local_field_group([
            'key' => 'group_dvsl_' . $id, 'title' => $title, 'fields' => $fields,
            'location' => [[['param' => $param, 'operator' => '==', 'value' => $value]]],
        ]);
    }
});

add_filter('acf/validate_value/key=field_dvsl_provider_featured_plans', function ($valid, $value) {
    if ($valid !== true || !$value) {
        return $valid;
    }
    $provider = absint($_POST['acf']['field_dvsl_provider_provider_term'] ?? 0);
    foreach ((array) $value as $plan) {
        if (!$provider || !dvsl_plan_is_open(absint($plan), $provider)) {
            return 'Chọn gói đang mở thuộc đúng nhà mạng.';
        }
    }
    return $valid;
}, 10, 2);
