<?php
/**
 * Template Name: Nhà mạng dichvustarlink
 */
get_header();
while (have_posts()) : the_post();
    $page_id = get_the_ID();
    $provider = (int) dvsl_meta('provider_term', $page_id);
    $term = $provider && taxonomy_exists('dvsl_provider') ? get_term($provider, 'dvsl_provider') : null;
    $slug = $term instanceof WP_Term ? $term->slug : (is_page('lap-mang-fpt') ? 'fpt' : 'viettel');
    $plans = dvsl_get_plans($provider);
    $by_id = $plans ? array_column($plans, null, 'ID') : [];
    $featured = array_intersect_key(array_flip(array_filter(array_map('absint', (array) dvsl_meta('featured_plans', $page_id)))), $by_id);
    $featured_ids = $featured ? array_slice(array_keys($featured), 0, 2) : array_slice(array_keys($by_id), 0, 2);
    $groups = [];
    if ($plans) {
        foreach (['internet', 'truyen-hinh', 'mesh', 'camera', 'gaming', 'doanh-nghiep', 'combo'] as $group_slug) {
            $group_term = get_term_by('slug', $group_slug, 'dvsl_plan_type');
            if ($group_term) $groups[$group_term->term_id] = ['term' => $group_term, 'plans' => []];
        }
        foreach ($plans as $plan) {
            $terms = get_the_terms($plan, 'dvsl_plan_type');
            if (!is_array($terms)) {
                $groups[0]['plans'][] = $plan;
                continue;
            }
            $main_type = (int) dvsl_meta('_dvsl_main_type', $plan->ID);
            foreach ($terms as $group_term) {
                if ($main_type && $main_type !== $group_term->term_id && has_term($main_type, 'dvsl_plan_type', $plan)) continue;
                $groups[$group_term->term_id]['term'] = $group_term;
                $groups[$group_term->term_id]['plans'][] = $plan;
            }
        }
    }
    dvsl_breadcrumb(get_the_title());
    ?>
    <section class="provider-hero <?php echo esc_attr($slug); ?>">
        <div class="wrap hero-grid">
            <div class="hero-copy">
                <div class="eyebrow"><span></span> INTERNET CÁP QUANG</div>
                <h1><?php echo esc_html(dvsl_meta('hero_title', $page_id) ?: get_the_title()); ?></h1>
                <p><?php echo esc_html(dvsl_meta('intro', $page_id) ?: 'Xem gói cước đang mở và gửi yêu cầu tư vấn theo khu vực lắp đặt.'); ?></p>
                <div class="hero-actions">
                    <a class="button button-primary" <?php dvsl_consult_link_attrs('#tu-van', true); ?>>Nhận tư vấn <?php echo dvsl_icon('arrow'); ?></a>
                    <?php if ($plans) : ?><a class="button button-outline" href="#tat-ca-goi">Xem gói cước</a><?php endif; ?>
                </div>
            </div>
            <div class="hero-visual"><?php echo dvsl_image((int) dvsl_meta('hero_image', $page_id), $slug === 'fpt' ? 'fpt' : 'viettel', 'Thiết bị minh họa ' . get_the_title(), true); ?></div>
        </div>
    </section>
    <div class="provider-layout provider-layout-<?php echo esc_attr($slug); ?>">
        <?php get_template_part('template-parts/provider-catalog', null, [
            'page_id' => $page_id,
            'provider_name' => $term instanceof WP_Term ? $term->name : ($slug === 'fpt' ? 'FPT' : 'Viettel'),
            'provider_slug' => $slug,
            'groups' => $groups,
            'featured_ids' => $featured_ids,
        ]); ?>
    </div>
<?php endwhile;
get_footer();
