<?php
defined('ABSPATH') || exit;

function dvsl_subpage_data() {
    return [
        json_decode(file_get_contents(__DIR__ . '/../data/routes.json'), true, 512, JSON_THROW_ON_ERROR),
        json_decode(file_get_contents(__DIR__ . '/../data/content.json'), true, 512, JSON_THROW_ON_ERROR),
    ];
}

function dvsl_subpage_paragraph($value) {
    return '<!-- wp:paragraph --><p>' . esc_html($value) . '</p><!-- /wp:paragraph -->';
}

function dvsl_subpage_heading($value, $level = 2) {
    $attributes = $level === 2 ? '' : ' {"level":' . $level . '}';
    return sprintf('<!-- wp:heading%s --><h%d class="wp-block-heading">%s</h%d><!-- /wp:heading -->', $attributes, $level, esc_html($value), $level);
}

function dvsl_subpage_content($route, $data) {
    $markup = '';
    if ($route['type'] === 'post') {
        $markup .= dvsl_subpage_heading('Tình huống thường gặp') . dvsl_subpage_paragraph($data['intro']);
        $markup .= dvsl_subpage_heading('Cách xử lý') . dvsl_subpage_paragraph($data['solution']);
        if ($route['slug'] === 'bang-gia-wifi-viettel') {
            $markup .= '<!-- wp:table --><figure class="wp-block-table"><table><thead><tr><th>Khoản cần so sánh</th><th>Nên hỏi gì?</th></tr></thead><tbody>'
                . '<tr><td>Cước tháng</td><td>Mức áp dụng tại địa chỉ và sau thời gian ưu đãi</td></tr>'
                . '<tr><td>Thiết bị</td><td>Thiết bị đi kèm, thuê hoặc bàn giao</td></tr>'
                . '<tr><td>Phí ban đầu</td><td>Phí khảo sát, lắp đặt và các điều kiện đi kèm</td></tr>'
                . '</tbody></table></figure><!-- /wp:table -->';
        }
        $markup .= dvsl_subpage_heading('Bước tiếp theo') . dvsl_subpage_paragraph($data['takeaway'] . '.');
        $markup .= '<!-- wp:paragraph --><p><a href="' . esc_url(home_url($data['link'])) . '">Xem thêm hướng dẫn hoặc dịch vụ liên quan</a></p><!-- /wp:paragraph -->';
    } elseif ($route['type'] === 'dvsl_plan') {
        $markup = dvsl_subpage_heading('Kiểm tra nhu cầu') . dvsl_subpage_paragraph($data['tip'])
            . dvsl_subpage_heading('Xác nhận trước khi đăng ký') . dvsl_subpage_paragraph('Tên thiết bị, cước, tốc độ và điều kiện trên trang này là dữ liệu minh họa. Hãy xác nhận thông tin thực tế trước khi đặt lịch.');
    } elseif ($route['template'] === 'page-service.php') {
        $markup = dvsl_subpage_heading('Hướng dẫn chọn gói') . dvsl_subpage_paragraph($data['scenario']);
        foreach ($data['guide_points'] ?? [] as [$heading, $copy]) {
            $markup .= dvsl_subpage_heading($heading, 3) . dvsl_subpage_paragraph($copy);
        }
        $markup .= dvsl_subpage_heading('Thiết bị nên kiểm tra') . dvsl_subpage_paragraph($data['equipment']);
        if (!empty($data['equipment_detail'])) {
            $markup .= dvsl_subpage_paragraph($data['equipment_detail']);
        }
        if (!empty($data['cost_note'])) {
            $markup .= dvsl_subpage_heading('Chi phí và ưu đãi cần xác nhận') . dvsl_subpage_paragraph($data['cost_note']);
        }
        if (!empty($data['install_checklist'])) {
            $markup .= dvsl_subpage_heading('Chuẩn bị trước khi lắp đặt') . '<!-- wp:list --><ul class="wp-block-list">';
            foreach ($data['install_checklist'] as $item) {
                $markup .= '<!-- wp:list-item --><li>' . esc_html($item) . '</li><!-- /wp:list-item -->';
            }
            $markup .= '</ul><!-- /wp:list -->';
        }
        $markup .= dvsl_subpage_heading('Câu hỏi thường gặp');
        foreach (array_merge([[$data['question'], $data['answer']]], $data['faqs'] ?? []) as [$question, $answer]) {
            $markup .= '<!-- wp:details --><details class="wp-block-details"><summary>' . esc_html($question)
                . '</summary>' . dvsl_subpage_paragraph($answer) . '</details><!-- /wp:details -->';
        }
    } else {
        if ($route['template'] === 'page.php' && !empty($data['intro'])) {
            $markup = dvsl_subpage_paragraph($data['intro']);
        }
        foreach ($data['sections'] ?? [] as [$heading, $copy]) {
            $markup .= dvsl_subpage_heading($heading) . dvsl_subpage_paragraph($copy);
        }
    }
    return $markup;
}

function dvsl_subpage_image($key, &$images) {
    if (isset($images[$key])) return $images[$key];
    $names = [
        'apartment' => 'Góc đặt router trong căn hộ', 'office' => 'Thiết bị mạng trong văn phòng nhỏ',
        'floors' => 'Bố trí các nút Mesh trong nhà nhiều tầng', 'gaming' => 'Thiết bị mạng tại bàn máy tính',
        'viettel' => 'Modem minh họa', 'fpt' => 'Router minh họa', 'wifi' => 'Router đặt trên kệ',
        'network' => 'Cáp Ethernet', 'stream' => 'TV trong phòng khách', 'security' => 'Camera trên kệ sách',
        'mesh' => 'Nút phát Mesh Wi-Fi', 'tv' => 'TV và thiết bị truyền hình', 'camera' => 'Camera quan sát',
        'combo' => 'Thiết bị kết nối kết hợp', 'hero' => 'Router và thiết bị kết nối',
        'story-unstable' => 'Người dùng thử cuộc họp trực tuyến trong phòng ngủ',
    ];
    foreach ([$key . '.webp', $key . '.jpg', 'wifi.jpg'] as $file) {
        $path = get_theme_file_path('assets/images/' . $file);
        if (is_readable($path)) {
            return $images[$key] = dvsl_seed_image(pathinfo($file, PATHINFO_FILENAME), $names[$key] ?? 'Thiết bị Wi-Fi minh họa', $path);
        }
    }
    return $images[$key] = 0;
}

function dvsl_subpage_record($route, $data, $parent, &$images) {
    $type = $route['type'];
    $path = $type === 'dvsl_area' ? substr($route['path'], strlen('/lap-mang/')) : ($type === 'page' ? $route['path'] : $route['slug']);
    $existing = get_page_by_path(trim($path, '/'), OBJECT, [$type]);
    if ($existing) {
        if ($existing->post_status !== 'publish') {
            WP_CLI::warning("Giữ trạng thái hiện có: {$route['path']}");
        }
        return $existing->ID;
    }
    $known = get_posts([
        'post_type' => $type, 'post_status' => ['publish', 'draft', 'pending', 'private', 'future', 'trash'],
        'meta_key' => '_dvsl_route', 'meta_value' => $route['path'], 'fields' => 'ids', 'numberposts' => 1,
    ]);
    if ($known) {
        WP_CLI::warning("Giữ bản ghi đã chỉnh sửa: {$route['path']}");
        return $known[0];
    }
    $properties = [
        'post_type' => $type, 'post_status' => 'publish', 'post_title' => $data['title'],
        'post_name' => $route['slug'], 'post_parent' => $parent,
        'post_excerpt' => $data['intro'] ?? '', 'post_content' => dvsl_subpage_content($route, $data),
        'menu_order' => (int) $route['id'],
        'meta_input' => ['_dvsl_sample' => '1', '_dvsl_route' => $route['path']],
    ];
    if ($type === 'page') $properties['page_template'] = $route['template'] === 'page.php' ? 'default' : $route['template'];
    if ($type === 'post') $properties['post_category'] = [dvsl_seed_term('category', $data['category'], $data['category'])];
    $id = wp_insert_post($properties, true);
    if (is_wp_error($id)) WP_CLI::error($id->get_error_message());
    $image = !empty($data['image']) ? dvsl_subpage_image($data['image'], $images) : 0;
    if ($image) set_post_thumbnail($id, $image);
    if ($type === 'dvsl_plan') {
        $provider = get_term_by('slug', $data['provider'], 'dvsl_provider');
        wp_set_object_terms($id, [$provider->term_id], 'dvsl_provider');
        wp_set_object_terms($id, $data['types'], 'dvsl_plan_type');
        $term = get_term_by('slug', $data['types'][0], 'dvsl_plan_type');
        if ($term) update_post_meta($id, '_dvsl_main_type', $term->term_id);
        $equipment = ['camera' => 'Router và camera mẫu', 'mesh' => 'Bộ phát Mesh mẫu',
            'truyen-hinh' => 'Router và đầu thu mẫu', 'doanh-nghiep' => 'Thiết bị mạng văn phòng mẫu'];
        dvsl_seed_meta($id, 'plan', [
            'monthly_price' => $data['price'], 'download_mbps' => $data['speed'],
            'equipment' => $equipment[$data['types'][0]] ?? 'Router Wi-Fi mẫu',
            'benefits' => $data['tip'], 'conditions' => 'Thông số và cước chỉ dùng để minh họa.',
            'is_active' => 1,
        ]);
    } elseif ($type === 'dvsl_area') {
        dvsl_seed_meta($id, 'area', ['display_name' => $data['title'], 'intro' => $data['intro']]);
    } elseif (in_array($route['template'], ['page-provider.php', 'page-service.php', 'page-promotion.php'], true)) {
        $provider = get_term_by('slug', $data['provider'], 'dvsl_provider');
        $group = ['page-provider.php' => 'provider', 'page-service.php' => 'service_page', 'page-promotion.php' => 'promo_page'][$route['template']];
        $fields = ['intro' => $data['intro']];
        if ($group === 'promo_page') {
            $fields['valid_until'] = $data['validUntil'];
        } else {
            $fields += ['provider_term' => $provider->term_id, 'hero_image' => $image];
            if ($group === 'service_page') {
                $plan_type = get_term_by('slug', $data['planType'], 'dvsl_plan_type');
                $fields['service_type'] = $plan_type->term_id;
            }
        }
        dvsl_seed_meta($id, $group, $fields);
    }
    return $id;
}

function dvsl_subpage_menu($ids) {
    $locations = get_nav_menu_locations();
    $menu = !empty($locations['primary']) ? wp_get_nav_menu_object($locations['primary']) : false;
    if (!$menu) return;
    $items = wp_get_nav_menu_items($menu->term_id) ?: [];
    $children = [
        'viettel' => [
            'Danh mục gói Viettel' => '/danh-muc-goi-cuoc/viettel/', 'Internet gia đình' => '/lap-mang-viettel/internet-viettel-gia-dinh/',
            'Truyền hình' => '/lap-mang-viettel/internet-truyen-hinh-viettel/', 'Mesh Wi-Fi' => '/lap-mang-viettel/mesh-wifi-viettel/',
            'Camera' => '/lap-mang-viettel/internet-camera-viettel/', 'Doanh nghiệp' => '/lap-mang-viettel/internet-viettel-doanh-nghiep/',
            'Khu vực Viettel' => '/lap-mang/viettel/', 'Khuyến mãi' => '/khuyen-mai-viettel/',
        ],
        'fpt' => ['Danh mục gói FPT' => '/danh-muc-goi-cuoc/fpt/', 'Khu vực FPT' => '/lap-mang/fpt/'],
    ];
    $urls = array_map(static function ($item) { return untrailingslashit($item->url); }, $items);
    foreach ($children as $provider => $links) {
        $provider_url = untrailingslashit(get_permalink($ids["/lap-mang-$provider/"]));
        foreach ($items as $parent) {
            if (untrailingslashit($parent->url) !== $provider_url) continue;
            foreach ($links as $label => $path) {
                $url = untrailingslashit(home_url($path));
                if (in_array($url, $urls, true)) continue;
                $created = wp_update_nav_menu_item($menu->term_id, 0, [
                    'menu-item-type' => 'custom', 'menu-item-title' => $label,
                    'menu-item-url' => home_url($path), 'menu-item-parent-id' => $parent->ID,
                    'menu-item-status' => 'publish',
                ]);
                if (!is_wp_error($created)) $urls[] = $url;
            }
            if ($menu->name === 'Điều hướng dichvustarlink') {
                foreach ($items as $old) {
                    if ((int) $old->menu_item_parent === (int) $parent->ID && strpos($old->url, '#nhom-') !== false) {
                        update_post_meta($old->ID, '_dvsl_retired_fragment', 1);
                    }
                }
            }
            break;
        }
    }
}

function dvsl_subpages_import($args, $flags) {
    [$routes, $content] = dvsl_subpage_data();
    if (isset($flags['dry-run'])) {
        WP_CLI::success(count($routes) . ' URL trong manifest. Chưa ghi dữ liệu.');
        return;
    }
    if (!in_array(wp_get_environment_type(), ['local', 'development', 'staging'], true)) {
        WP_CLI::error('Chỉ nhập dữ liệu minh họa trên local, development hoặc staging.');
    }
    if (!function_exists('update_field') || !class_exists('WPCF7_ContactForm') || get_stylesheet() !== 'dichvustarlink') {
        WP_CLI::error('Kích hoạt theme dichvustarlink, ACF và Contact Form 7 trước.');
    }
    if (!get_option('permalink_structure')) {
        WP_CLI::error('Bật đường dẫn tĩnh trong WordPress trước khi nhập.');
    }
    if (!get_page_by_path('kien-thuc')) {
        dvsl_seed_command([], []);
    }
    foreach (['viettel' => 'Viettel', 'fpt' => 'FPT', 'vnpt' => 'VNPT'] as $slug => $name) {
        dvsl_seed_term('dvsl_provider', $slug, $name);
    }
    foreach (['internet' => 'Internet cơ bản', 'mesh' => 'Mesh Wi-Fi', 'gaming' => 'Gaming', 'combo' => 'Combo đa dịch vụ'] as $slug => $name) {
        dvsl_seed_term('dvsl_plan_type', $slug, $name);
    }
    foreach ($routes as $route) {
        if (in_array($route['type'], ['dvsl_plan_type', 'category'], true)) {
            dvsl_seed_term($route['type'], $route['slug'], $content[$route['path']]['title']);
        }
    }
    $ids = $images = [];
    foreach ($routes as $route) {
        if (!in_array($route['type'], ['page', 'post', 'dvsl_area', 'dvsl_plan'], true)) continue;
        $parent = $route['parent'] ? ($ids[$route['parent']] ?? 0) : 0;
        if ($route['parent'] && !$parent) WP_CLI::error("Thiếu trang cha: {$route['parent']}");
        $ids[$route['path']] = dvsl_subpage_record($route, $content[$route['path']], $parent, $images);
    }
    $featured = [
        'internet-wifi' => ['/wifi-cham-yeu-chap-chon/', '/mesh-wifi-la-gi-khi-nao-nen-dung/', '/cach-doi-mat-khau-wifi-viettel/'],
        'tin-tuc' => ['/bang-gia-wifi-viettel/', '/phi-hoa-mang-la-gi/', '/nen-lap-mang-viettel-fpt-hay-vnpt/'],
        'camera' => ['/lap-mang-sola-park/', '/lap-mang-chung-cu-lumi-ha-noi/'],
        'truyen-hinh' => ['/lap-mang-chung-cu/', '/lap-mang-chung-cu-lumiere-evergreen/'],
    ];
    foreach ($featured as $slug => $paths) {
        $term = get_category_by_slug($slug);
        if (!$term || metadata_exists('term', $term->term_id, 'featured_posts')) continue;
        $selected = array_map(static function ($path) use ($ids) { return $ids[$path]; }, $paths);
        update_field('field_dvsl_category_featured_posts', $selected, 'term_' . $term->term_id);
    }
    dvsl_subpage_menu($ids);
    update_option('dvsl_subpages_imported', true, false);
    WP_CLI::success(count($routes) . ' URL trong manifest. Bản ghi đã có được giữ nguyên.');
}

WP_CLI::add_command('dvsl subpages import', 'dvsl_subpages_import', [
    'synopsis' => [['type' => 'flag', 'name' => 'dry-run', 'optional' => true]],
]);
