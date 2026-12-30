<?php
get_header();
$id = get_queried_object_id();
$hero_title = dvsl_meta('hero_title', $id) ?: 'Internet phù hợp, kết nối theo cách của bạn.';
$highlight = dvsl_meta('hero_highlight', $id) ?: 'kết nối theo cách của bạn.';
$title_parts = $highlight ? explode($highlight, $hero_title, 2) : [$hero_title];
$background = wp_get_attachment_image_url((int) dvsl_meta('hero_background', $id), 'full');
?>
<section class="home-hero"<?php if ($background) : ?> style="--hero-image:url('<?php echo esc_url($background); ?>')"<?php endif; ?>>
    <?php get_template_part('template-parts/hero-carousel', null, ['page_id' => $id]); ?>
    <div class="wrap">
        <div class="hero-copy">
            <div class="eyebrow"><span></span><?php echo esc_html(dvsl_meta('hero_kicker', $id) ?: 'TƯ VẤN INTERNET STARLINK'); ?></div>
            <h1><?php echo esc_html($title_parts[0]); ?><?php if (isset($title_parts[1])) : ?><em><?php echo esc_html($highlight); ?></em><?php echo esc_html($title_parts[1]); ?><?php endif; ?></h1>
            <p><?php echo esc_html(dvsl_meta('hero_description', $id) ?: 'Khám phá Internet Starlink, so sánh giải pháp Wi-Fi và chọn gói phù hợp với chi phí và công việc.'); ?></p>
            <div class="hero-actions">
                <a class="button button-primary" <?php dvsl_consult_link_attrs('#tu-van', true); ?>>Nhận tư vấn <?php echo dvsl_icon('arrow'); ?></a>
                <?php if (dvsl_option('hotline')) : ?>
                    <a class="button button-outline" href="<?php echo esc_url('tel:' . dvsl_option('hotline')); ?>"><?php echo dvsl_icon('phone'); ?> Gọi ngay</a>
                <?php else : ?>
                    <a class="button button-outline" href="#nha-mang">Xem nhà mạng</a>
                <?php endif; ?>
            </div>
        </div>
        <section class="quick-panel" id="tu-van">
            <div class="quick-intro"><span class="icon-tile"><?php echo dvsl_icon('phone'); ?></span><div><h2>Đăng ký tư vấn nhanh</h2><p>Để lại số điện thoại để được tư vấn gói phù hợp.</p></div></div>
            <?php dvsl_form('quick'); ?>
        </section>
    </div>
</section>

<section class="wrap section" id="nha-mang">
    <div class="section-heading center"><h2>Đăng ký Internet Vệ Tinh Starlink</h2><p>Chọn nhà mạng để xem các nhóm gói và điều kiện lắp đặt.</p></div>
    <div class="provider-grid">
        <?php foreach (dvsl_routes() as $slug => $label) :
            $provider_page = dvsl_page($slug);
            if (!$provider_page || $provider_page->post_status !== 'publish') continue;
            $provider = substr($slug, strlen('lap-mang-'));
            ?>
            <article class="provider-tile <?php echo esc_attr($provider); ?>">
                <div><span class="provider-wordmark"><?php echo esc_html($provider === 'fpt' ? 'FPT' : 'Viettel'); ?></span>
                    <h3><?php echo esc_html($label); ?></h3>
                    <p><?php echo esc_html(dvsl_meta('intro', $provider_page->ID)); ?></p>
                    <div class="provider-actions">
                        <a class="text-link" href="<?php echo esc_url(get_permalink($provider_page)); ?>">Xem gói cước <?php echo dvsl_icon('arrow'); ?></a>
                        <a <?php dvsl_consult_link_attrs('#tu-van', true); ?>>Tư vấn</a>
                    </div>
                </div>
                <?php echo dvsl_image((int) dvsl_meta('hero_image', $provider_page->ID), $provider, 'Thiết bị minh họa ' . $label); ?>
            </article>
        <?php endforeach; ?>
        <?php if (!dvsl_page('lap-mang-viettel') && !dvsl_page('lap-mang-fpt')) : ?><p class="muted">Thông tin nhà mạng đang được cập nhật.</p><?php endif; ?>
    </div>
</section>

<?php
$selected_services = array_filter(array_map('absint', (array) dvsl_meta('service_ids', $id)));
$services = get_posts(array_merge(['post_type' => 'dvsl_service', 'posts_per_page' => 4, 'orderby' => 'menu_order', 'order' => 'ASC', 'has_password' => false],
    $selected_services ? ['post__in' => $selected_services, 'orderby' => 'post__in'] : []));
if ($services) : ?>
<section class="section section-tint">
    <div class="wrap">
        <div class="section-heading"><h2>Giải pháp Internet Starlink</h2><p>Kết nối theo từng nhu cầu sử dụng.</p></div>
        <div class="grid four">
            <?php foreach ($services as $service) :
                $service_id = $service->ID;
                $target = dvsl_meta('target_url', $service_id);
                $term_id = (int) dvsl_meta('target_type', $service_id);
                if (!$target && $term_id && taxonomy_exists('dvsl_plan_type')) {
                    $term = get_term($term_id, 'dvsl_plan_type');
                    if ($term instanceof WP_Term) {
                        foreach (['viettel', 'fpt'] as $candidate) {
                            $service_page = dvsl_page('lap-mang-' . $candidate);
                            $provider_id = $service_page ? (int) dvsl_meta('provider_term', $service_page->ID) : 0;
                            if ($provider_id && dvsl_get_plans($provider_id, [
                                'posts_per_page' => 1,
                                'tax_query' => [
                                    ['taxonomy' => 'dvsl_provider', 'field' => 'term_id', 'terms' => [$provider_id]],
                                    ['taxonomy' => 'dvsl_plan_type', 'field' => 'term_id', 'terms' => [$term_id]],
                                ],
                            ])) {
                                $target = dvsl_provider_url($candidate, '#nhom-' . $term->slug);
                                break;
                            }
                        }
                    }
                }
                ?>
                <article class="image-card">
                    <div class="card-media"><?php echo dvsl_image(get_post_thumbnail_id($service_id), '', $service->post_title); ?></div>
                    <div class="card-body"><h3><?php echo esc_html($service->post_title); ?></h3>
                        <p><?php echo esc_html(get_the_excerpt($service)); ?></p>
                        <?php dvsl_list(dvsl_meta('benefits', $service_id)); ?>
                        <a class="text-link" href="<?php echo esc_url($target ?: dvsl_page_link('lien-he')); ?>">Tìm hiểu <?php echo dvsl_icon('arrow'); ?></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="wrap section">
    <div class="section-heading"><h2>Khu vực hỗ trợ</h2><p>Kiểm tra khả năng lắp đặt theo địa chỉ của bạn.</p></div>
    <?php get_template_part('template-parts/coverage'); ?>
</section>
<section class="section section-tint">
    <div class="wrap">
        <div class="section-heading"><h2>Vì sao chọn <?php echo esc_html(dvsl_brand()); ?>?</h2></div>
        <div class="grid three">
            <?php foreach ([
                ['wifi', 'Chọn theo nhu cầu', 'Xem các nhóm gói phù hợp với số người và thiết bị sử dụng.'],
                ['book', 'So sánh dễ dàng', 'Đọc thông tin tốc độ, thiết bị và điều kiện của từng gói ở cùng một nơi.'],
                ['pin', 'Kiểm tra theo địa chỉ', 'Gửi khu vực dự kiến lắp để được tư vấn thêm về khả năng phục vụ.'],
            ] as [$icon, $title, $description]) : ?>
                <article class="reason"><span class="icon-tile"><?php echo dvsl_icon($icon); ?></span><h3><?php echo esc_html($title); ?></h3><p><?php echo esc_html($description); ?></p></article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="wrap section">
    <div class="section-heading between"><div><h2>Kiến thức và kinh nghiệm</h2><p>Hướng dẫn chọn và sử dụng Internet tại nhà.</p></div><a class="text-link" href="<?php echo esc_url(dvsl_page_link('kien-thuc')); ?>">Xem tất cả bài viết <?php echo dvsl_icon('arrow'); ?></a></div>
    <?php
    $featured = array_filter(array_map('absint', (array) dvsl_meta('featured_posts', $id)));
    $posts_query = new WP_Query(array_merge(['posts_per_page' => 4, 'ignore_sticky_posts' => true, 'has_password' => false],
        $featured ? ['post__in' => $featured, 'orderby' => 'post__in'] : []));
    get_template_part('template-parts/post-grid', null, ['query' => $posts_query]);
    ?>
</section>
<?php
$partner_ids = array_filter(array_map('absint', (array) dvsl_meta('partner_ids', $id)));
$partners_enabled = !metadata_exists('post', $id, 'partners_enabled') || (bool) dvsl_meta('partners_enabled', $id);
$partners = $partners_enabled && $partner_ids ? get_posts([
    'post_type' => 'dvsl_partner', 'post_status' => 'publish', 'has_password' => false,
    'post__in' => $partner_ids, 'orderby' => 'post__in', 'posts_per_page' => -1,
]) : [];
$partners = array_filter($partners, static function ($partner) {
    return wp_attachment_is_image((int) dvsl_meta('logo', $partner->ID));
});
if ($partners) : ?>
<section class="section section-tint partner-section" aria-labelledby="partners-title">
    <div class="wrap">
        <div class="section-heading center"><h2 id="partners-title"><?php echo esc_html(dvsl_meta('partners_title', $id) ?: 'Đối tác'); ?></h2></div>
        <ul class="partner-logos">
            <?php foreach ($partners as $partner) :
                $website = esc_url(dvsl_meta('website', $partner->ID), ['http', 'https']);
                $logo = wp_get_attachment_image((int) dvsl_meta('logo', $partner->ID), 'medium', false, [
                    'alt' => $partner->post_title, 'loading' => 'lazy', 'decoding' => 'async',
                ]);
                ?>
                <li class="partner-logo">
                    <?php if ($website) : ?><a href="<?php echo $website; ?>" target="_blank" rel="noopener noreferrer"><?php echo $logo; ?></a>
                    <?php else : echo $logo; endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
<?php endif; ?>
<?php get_footer(); ?>
