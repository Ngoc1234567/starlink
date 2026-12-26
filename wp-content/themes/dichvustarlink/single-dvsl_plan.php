<?php
get_header();
while (have_posts()) : the_post();
    $id = get_the_ID();
    $plan = function_exists('dvsl_current_plan') ? dvsl_current_plan($id) : null;
    $terms = get_the_terms($id, 'dvsl_provider');
    $provider = $plan['provider'] ?? (is_array($terms) ? reset($terms) : null);
    $area = $provider && function_exists('dvsl_request_area') ? dvsl_request_area($provider->slug) : 0;
    $price = dvsl_plan_price($id);
    $siblings = $provider ? dvsl_get_plans($provider->term_id) : [];
    $middle = $provider ? [[$provider->name, dvsl_provider_url($provider)]] : [];
    dvsl_breadcrumb(get_the_title(), $middle);
    ?>
    <div class="page-lead"><div class="wrap">
        <?php if (dvsl_meta('_dvsl_sample', $id)) : ?><span class="sample-label">Gói minh họa</span><?php endif; ?>
        <h1><?php the_title(); ?></h1><p><?php echo $provider ? esc_html('Internet ' . $provider->name) : 'Gói cước Internet'; ?></p>
        <?php if (!$plan) : ?><p class="sample-label">Gói đã ngừng nhận đăng ký</p><?php endif; ?>
    </div></div>
    <section class="wrap section contact-grid plan-detail">
        <div class="surface form-card" id="tu-van">
            <h2><?php echo $plan ? 'Đăng ký tư vấn gói' : 'Chọn gói thay thế'; ?></h2>
            <p class="selected-plan">Gói đang chọn <strong><?php the_title(); ?></strong></p>
            <?php if ($area) : ?><p class="plan-area">Khu vực <a class="text-link" href="<?php echo esc_url(get_permalink($area)); ?>"><?php echo esc_html(get_the_title($area)); ?></a></p><?php endif; ?>
            <?php if (count($siblings) > ($plan ? 1 : 0)) : ?>
                <details class="change-plan"><summary>Đổi gói <?php echo dvsl_icon('chevron'); ?></summary><ul>
                    <?php foreach ($siblings as $related) : if ($related->ID === $id) continue; ?>
                        <li><a href="<?php echo esc_url(dvsl_area_plan_link($related->ID, $area) . '#tu-van'); ?>"><?php echo esc_html($related->post_title); ?></a></li>
                    <?php endforeach; ?>
                </ul></details>
            <?php endif; ?>
            <?php if ($plan) : dvsl_form('plan', $id);
            else : ?><a class="text-link" href="<?php echo esc_url(get_post_type_archive_link('dvsl_plan')); ?>">Xem kho gói Internet <?php echo dvsl_icon('arrow'); ?></a><?php endif; ?>
        </div>
        <article class="surface contact-aside">
            <h2>Thông tin gói cước</h2>
            <?php if (has_post_thumbnail()) : ?><div class="plan-detail-image"><?php echo dvsl_image(get_post_thumbnail_id(), '', 'Thiết bị minh họa ' . get_the_title()); ?></div><?php endif; ?>
            <p class="price"><?php echo esc_html($price ?: 'Liên hệ'); ?><?php if ($price) : ?><small> / tháng</small><?php endif; ?></p>
            <?php get_template_part('template-parts/plan-facts', null, ['id' => $id]); ?>
            <div class="article-body"><?php the_content(); ?></div>
            <h3>Khu vực áp dụng</h3><?php dvsl_coverage(dvsl_meta('coverage', $id)); ?>
        </article>
    </section>
    <?php if (count($siblings) > ($plan ? 1 : 0)) : ?>
        <section class="wrap section section-follow"><div class="section-heading"><h2>Gói cùng nhà mạng</h2></div><div class="grid three">
            <?php foreach (array_slice(array_values(array_filter($siblings, static function ($related) use ($id) { return $related->ID !== $id; })), 0, 3) as $related) {
                get_template_part('template-parts/plan-card', null, ['id' => $related->ID, 'heading' => true, 'area' => $area]);
            } ?>
        </div></section>
    <?php endif; ?>
<?php endwhile;
get_footer();
