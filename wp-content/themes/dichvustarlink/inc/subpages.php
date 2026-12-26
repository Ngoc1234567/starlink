<?php
defined('ABSPATH') || exit;

function dvsl_area_root_link($slug) {
    $root = get_page_by_path($slug, OBJECT, ['dvsl_area']);
    return $root && $root->post_status === 'publish' ? get_permalink($root) : '';
}

function dvsl_area_plan_link($plan_id, $area_id = 0) {
    $url = get_permalink($plan_id);
    return $area_id ? add_query_arg('khu-vuc', $area_id, $url) : $url;
}

function dvsl_related_catalog_plans($provider_id, $type_id = 0, $chosen = []) {
    $args = ['posts_per_page' => 3];
    $taxes = [['taxonomy' => 'dvsl_provider', 'field' => 'term_id', 'terms' => [(int) $provider_id]]];
    if ($type_id) {
        $taxes[] = ['taxonomy' => 'dvsl_plan_type', 'field' => 'term_id', 'terms' => [(int) $type_id]];
        $args['tax_query'] = $taxes;
    }
    if ($chosen) {
        $args['post__in'] = array_map('absint', $chosen);
        $args['orderby'] = 'post__in';
    } elseif (get_option('dvsl_subpages_imported') && function_exists('dvsl_catalog_sample_clause')) {
        $args['meta_query'] = [dvsl_active_clause(), dvsl_catalog_sample_clause()];
    }
    return dvsl_get_plans($provider_id, $args);
}

function dvsl_catalog_title() {
    return is_tax() ? single_term_title('', false) : 'Kho gói cước Internet';
}

function dvsl_catalog_controls() {
    $active = is_tax(['dvsl_provider', 'dvsl_plan_type']) ? get_queried_object() : null;
    $archive = get_post_type_archive_link('dvsl_plan');
    $base = $active instanceof WP_Term ? get_term_link($active) : $archive;
    $taxonomies = ['nha-mang' => ['dvsl_provider', 'Nhà mạng'], 'loai' => ['dvsl_plan_type', 'Loại gói']];
    ?>
    <form class="surface catalog-controls" method="get" action="<?php echo esc_url($base); ?>">
        <?php foreach ($taxonomies as $name => [$taxonomy, $label]) :
            if ($active && $active->taxonomy === $taxonomy) continue;
            $terms = get_terms(['taxonomy' => $taxonomy, 'hide_empty' => true]);
            if (!is_array($terms)) continue;
            ?>
            <label><?php echo esc_html($label); ?>
                <select name="<?php echo esc_attr($name); ?>">
                    <option value="">Tất cả</option>
                    <?php foreach ($terms as $term) : ?>
                        <option value="<?php echo esc_attr($term->slug); ?>" <?php selected(function_exists('dvsl_request_key') ? dvsl_request_key($name) : '', $term->slug); ?>><?php echo esc_html($term->name); ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        <?php endforeach; ?>
        <label>Sắp xếp
            <select name="sap-xep">
                <?php foreach (['' => 'Mặc định', 'gia-tang' => 'Giá tăng dần', 'gia-giam' => 'Giá giảm dần', 'toc-do' => 'Tốc độ cao trước'] as $value => $label) : ?>
                    <option value="<?php echo esc_attr($value); ?>" <?php selected(function_exists('dvsl_request_key') ? dvsl_request_key('sap-xep') : '', $value); ?>><?php echo esc_html($label); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button class="button button-primary" type="submit">Lọc gói</button>
        <a class="text-link" href="<?php echo esc_url($base); ?>">Xóa bộ lọc</a>
    </form>
    <?php
}

add_action('wp_head', function () {
    if (!is_post_type_archive('dvsl_plan') && !is_tax(['dvsl_provider','dvsl_plan_type']) && !is_category(dvsl_site_categories())) {
        return;
    }
    if (defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('AIOSEO_VERSION') || defined('SEOPRESS_VERSION')) return;
    $base = is_post_type_archive('dvsl_plan') ? get_post_type_archive_link('dvsl_plan') : get_term_link(get_queried_object());
    if (is_wp_error($base) || !$base) return;
    $paged = (int) get_query_var('paged');
    if ($paged > 1) {
        $base = get_option('permalink_structure')
            ? trailingslashit($base) . user_trailingslashit('page/' . $paged, 'paged')
            : add_query_arg('paged', $paged, $base);
    }
    printf("<link rel=\"canonical\" href=\"%s\" />\n", esc_url($base));
}, 10);
