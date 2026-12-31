<?php
/**
 * Template Name: Dịch vụ dichvustarlink
 */
get_header();
while (have_posts()) : the_post();
    $service_id = get_the_ID();
    $parent = wp_get_post_parent_id($service_id);
    $viettel = dvsl_page('lap-mang-viettel');
    $viettel_service = $viettel && in_array((int) $viettel->ID, get_post_ancestors($service_id), true);
    $starlink_service = in_array(get_post_field('post_name', $service_id), ['starlink-local', 'starlink-business'], true);
    $full_layout = $viettel_service || $starlink_service;
    $parent_label = get_the_title($parent);
    if ($starlink_service) {
        $parent_labels = ['lap-mang-viettel' => 'Starlink Viettel', 'starlink-viettel' => 'Starlink Viettel', 'lap-mang-fpt' => 'Starlink Saigontel', 'starlink-saigontel' => 'Starlink Saigontel', 'starlink-mmc' => 'Starlink MMC'];
        $parent_label = $parent_labels[get_post_field('post_name', $parent)] ?? $parent_label;
    }
    $provider = (int) dvsl_meta('provider_term', $service_id);
    $type = (int) dvsl_meta('service_type', $service_id);
    $plans = dvsl_related_catalog_plans($provider, $type);
    dvsl_breadcrumb(get_the_title(), $parent ? [[$parent_label, get_permalink($parent)]] : []);
    ?>
    <section class="provider-hero viettel">
        <div class="wrap hero-grid">
            <div class="hero-copy">
                <div class="eyebrow"><span></span>GIẢI PHÁP INTERNET</div>
                <h1><?php the_title(); ?></h1><p><?php echo esc_html(dvsl_meta('intro', $service_id)); ?></p>
                <div class="hero-actions">
                    <a class="button button-primary" <?php dvsl_consult_link_attrs('#tu-van', true); ?>>Tư vấn <?php echo dvsl_icon('arrow'); ?></a>
                    <?php if ($plans || $starlink_service) : ?><a class="button button-outline" href="#goi-de-xuat">Xem gói phù hợp</a><?php endif; ?>
                </div>
            </div>
            <div class="hero-visual"><?php echo dvsl_image((int) dvsl_meta('hero_image', $service_id) ?: get_post_thumbnail_id($service_id), 'viettel', get_the_title(), true); ?></div>
        </div>
    </section>
    <?php if ($plans || $starlink_service) : ?>
        <section class="wrap section" id="goi-de-xuat">
            <?php if ($full_layout) : ?>
                <?php get_template_part('template-parts/service-plan-comparison', null, ['plans' => $plans, 'title' => $starlink_service ? 'So sánh gói cước ' . $parent_label : 'So sánh gói cước Viettel']); ?>
            <?php endif; ?>
            <div class="section-heading">
                <?php if ($full_layout) : ?><h3>Gói đề xuất cho nhu cầu này</h3><?php else : ?><h2>Gợi ý gói Internet</h2><?php endif; ?>
            </div>
            <div class="grid three"><?php foreach ($plans as $plan) get_template_part('template-parts/plan-card', null, ['heading' => true, 'id' => $plan->ID]); ?></div>
            <?php if (!$plans) : ?><p>Liên hệ để được tư vấn gói cước phù hợp với nhu cầu và địa điểm triển khai.</p><?php endif; ?>
        </section>
    <?php endif; ?>
    <section class="section section-tint">
        <div class="wrap contact-grid">
            <div class="article-body<?php if ($full_layout) echo ' service-guide'; ?>"><?php the_content(); ?>
                <?php $tall = dvsl_page_link('lap-mang-viettel/internet-viettel-nha-nhieu-tang', '#tu-van');
                if (is_page('mesh-wifi-viettel')) : ?><a class="text-link" href="<?php echo esc_url($tall); ?>">Xem cách bố trí Wi-Fi cho nhà nhiều tầng <?php echo dvsl_icon('arrow'); ?></a><?php endif; ?>
            </div>
            <div class="surface form-card" id="tu-van"><h2>Trao đổi nhu cầu lắp đặt</h2><?php dvsl_form('contact'); ?></div>
        </div>
    </section>
    <?php if ($full_layout) : ?>
        <?php get_template_part('template-parts/service-resources', null, ['parent' => $starlink_service ? $parent : (int) $viettel->ID, 'id' => $service_id, 'starlink' => $starlink_service]); ?>
    <?php endif; ?>
<?php endwhile; get_footer();
