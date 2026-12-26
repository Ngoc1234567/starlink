<?php
get_header();
while (have_posts()) : the_post();
    $id = get_the_ID();
    $provider_slug = dvsl_area_provider($id);
    $provider = $provider_slug ? get_term_by('slug', $provider_slug, 'dvsl_provider') : null;
    $name = dvsl_meta('display_name', $id) ?: get_the_title();
    $ancestors = array_reverse(get_post_ancestors($id));
    $crumbs = [];
    foreach ($ancestors as $ancestor) $crumbs[] = [dvsl_meta('display_name', $ancestor) ?: get_the_title($ancestor), get_permalink($ancestor)];
    dvsl_breadcrumb($name, $crumbs);
    $children = get_posts([
        'post_type' => 'dvsl_area', 'post_parent' => $id, 'posts_per_page' => -1,
        'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC'], 'has_password' => false,
    ]);
    $listing = !$ancestors;
    $related = array_filter((array) dvsl_meta('related_plans', $id));
    $plans = !$listing && $provider ? dvsl_related_catalog_plans($provider->term_id, 0, $related) : [];
    ?>
    <section class="area-lead page-lead">
        <div class="wrap<?php if (has_post_thumbnail()) echo ' area-hero-grid'; ?>">
            <div class="hero-copy">
                <div class="eyebrow"><span></span><?php echo esc_html($provider ? 'KHU VỰC ' . strtoupper($provider->name) : 'KHU VỰC HỖ TRỢ'); ?></div>
                <h1><?php echo esc_html($listing ? $name : 'Lắp mạng tại ' . $name); ?></h1>
                <p><?php echo esc_html(dvsl_meta('intro', $id)); ?></p>
                <div class="hero-actions">
                    <?php if ($children) : ?><a class="button button-outline" href="#dia-ban"><?php echo $listing ? 'Chọn tỉnh/thành' : 'Xem khu vực trực thuộc'; ?></a><?php endif; ?>
                    <a class="button button-primary" href="#tu-van" data-focus-form>Kiểm tra địa chỉ <?php echo dvsl_icon('arrow'); ?></a>
                </div>
            </div>
            <?php if (has_post_thumbnail()) : ?><div class="hero-visual"><?php echo dvsl_image(get_post_thumbnail_id(), '', 'Hình minh họa kết nối Internet tại ' . $name, true); ?></div><?php endif; ?>
        </div>
    </section>

    <?php if ($children) : ?>
        <section class="wrap section" id="dia-ban">
            <div class="section-heading"><h2><?php echo $listing ? 'Tỉnh và thành phố' : 'Khu vực trực thuộc'; ?></h2>
            <p>Chọn địa bàn để xem hướng dẫn và gửi yêu cầu kiểm tra.</p></div>
            <div class="grid three">
                <?php foreach ($children as $child) : ?>
                <a class="surface area-tile" href="<?php echo esc_url(get_permalink($child)); ?>">
                    <span class="icon-tile"><?php echo dvsl_icon('pin'); ?></span>
                    <span><strong><?php echo esc_html(dvsl_meta('display_name', $child->ID) ?: $child->post_title); ?></strong>
                    <small><?php echo esc_html(dvsl_meta('intro', $child->ID)); ?></small></span>
                    <?php echo dvsl_icon('arrow'); ?>
                </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($plans) : ?>
        <section class="section section-tint">
            <div class="wrap">
                <div class="section-heading"><h2>Gợi ý gói tại <?php echo esc_html($name); ?></h2>
                    <p>Cần xác nhận khả năng phục vụ theo địa chỉ trước khi đăng ký.</p></div>
                <div class="grid three">
                    <?php foreach ($plans as $plan) get_template_part('template-parts/plan-card', null, ['id' => $plan->ID, 'heading' => true, 'area' => $id]); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="wrap section contact-grid">
        <div class="surface form-card" id="tu-van"><h2>Kiểm tra địa bàn và tư vấn</h2><?php dvsl_form('contact'); ?></div>
        <aside class="surface contact-aside">
            <h2>Chuẩn bị trước khi khảo sát</h2>
            <p>Ghi lại loại nhà, vị trí muốn đặt router và số thiết bị sử dụng đồng thời. Khả năng lắp đặt chỉ được xác nhận khi có thông tin địa chỉ.</p>
            <?php if (trim(get_the_content())) : ?><div class="article-body"><?php the_content(); ?></div><?php endif; ?>
            <?php if ($ancestors) : ?><a class="text-link" href="<?php echo esc_url(get_permalink(wp_get_post_parent_id($id))); ?>">Về khu vực cấp trên <?php echo dvsl_icon('arrow'); ?></a><?php endif; ?>
            <?php if ($provider) : ?><a class="text-link" href="<?php echo esc_url(dvsl_provider_url($provider)); ?>">Xem trang <?php echo esc_html($provider->name); ?> <?php echo dvsl_icon('arrow'); ?></a><?php endif; ?>
        </aside>
    </section>
<?php endwhile; get_footer();
