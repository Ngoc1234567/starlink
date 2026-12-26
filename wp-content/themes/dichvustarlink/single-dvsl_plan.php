<?php
get_header();
while (have_posts()) : the_post();
    $id = get_the_ID();
    $plan = function_exists('dvsl_current_plan') ? dvsl_current_plan($id) : null;
    $provider = $plan['provider'] ?? null;
    $price = dvsl_plan_price($id);
    $siblings = $provider ? dvsl_get_plans($provider->term_id) : [];
    $middle = $provider ? [[$provider->name, dvsl_provider_url($provider)]] : [];
    dvsl_breadcrumb(get_the_title(), $middle);
    ?>
    <div class="page-lead"><div class="wrap">
        <?php if (dvsl_meta('_dvsl_sample', $id)) : ?><span class="sample-label">Gói minh họa</span><?php endif; ?>
        <h1><?php the_title(); ?></h1><p><?php echo $provider ? esc_html('Internet ' . $provider->name) : 'Gói cước Internet'; ?></p>
    </div></div>
    <section class="wrap section contact-grid plan-detail">
        <div class="surface form-card" id="tu-van">
            <h2>Đăng ký tư vấn gói</h2>
            <p class="selected-plan">Gói đang chọn <strong><?php the_title(); ?></strong></p>
            <?php if (count($siblings) > 1) : ?>
                <details class="change-plan"><summary>Đổi gói <?php echo dvsl_icon('chevron'); ?></summary><ul>
                    <?php foreach ($siblings as $related) : if ($related->ID === $id) continue; ?>
                        <li><a href="<?php echo esc_url(get_permalink($related) . '#tu-van'); ?>"><?php echo esc_html($related->post_title); ?></a></li>
                    <?php endforeach; ?>
                </ul></details>
            <?php endif; ?>
            <?php if ($plan) dvsl_form('plan', $id); else dvsl_contact_channels(true); ?>
        </div>
        <article class="surface contact-aside">
            <h2>Thông tin gói cước</h2>
            <p class="price"><?php echo esc_html($price ?: 'Liên hệ'); ?><?php if ($price) : ?><small> / tháng</small><?php endif; ?></p>
            <?php get_template_part('template-parts/plan-facts', null, ['id' => $id]); ?>
            <div class="article-body"><?php the_content(); ?></div>
            <h3>Khu vực áp dụng</h3><?php dvsl_coverage(dvsl_meta('coverage', $id)); ?>
        </article>
    </section>
    <?php if (count($siblings) > 1) : ?>
        <section class="wrap section section-follow"><div class="section-heading"><h2>Gói cùng nhà mạng</h2></div><div class="grid three">
            <?php foreach (array_slice(array_values(array_filter($siblings, static function ($related) use ($id) { return $related->ID !== $id; })), 0, 3) as $related) {
                get_template_part('template-parts/plan-card', null, ['id' => $related->ID, 'heading' => true]);
            } ?>
        </div></section>
    <?php endif; ?>
<?php endwhile;
get_footer();
