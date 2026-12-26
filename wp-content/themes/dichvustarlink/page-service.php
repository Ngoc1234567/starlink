<?php
/**
 * Template Name: Dịch vụ dichvustarlink
 */
get_header();
while (have_posts()) : the_post();
    $id = get_the_ID();
    $parent = wp_get_post_parent_id($id);
    $provider = (int) dvsl_meta('provider_term', $id);
    $type = (int) dvsl_meta('service_type', $id);
    $plans = dvsl_related_catalog_plans($provider, $type);
    dvsl_breadcrumb(get_the_title(), $parent ? [[get_the_title($parent), get_permalink($parent)]] : []);
    ?>
    <section class="provider-hero viettel">
        <div class="wrap hero-grid">
            <div class="hero-copy">
                <div class="eyebrow"><span></span>GIẢI PHÁP INTERNET</div>
                <h1><?php the_title(); ?></h1><p><?php echo esc_html(dvsl_meta('intro', $id)); ?></p>
                <div class="hero-actions">
                    <a class="button button-primary" <?php dvsl_consult_link_attrs('#tu-van', true); ?>>Tư vấn <?php echo dvsl_icon('arrow'); ?></a>
                    <?php if ($plans) : ?><a class="button button-outline" href="#goi-de-xuat">Xem gói phù hợp</a><?php endif; ?>
                </div>
            </div>
            <div class="hero-visual"><?php echo dvsl_image((int) dvsl_meta('hero_image', $id) ?: get_post_thumbnail_id($id), 'viettel', get_the_title(), true); ?></div>
        </div>
    </section>
    <?php if ($plans) : ?>
        <section class="wrap section" id="goi-de-xuat">
            <div class="section-heading"><h2>Gợi ý gói Internet</h2></div>
            <div class="grid three"><?php foreach ($plans as $plan) get_template_part('template-parts/plan-card', null, ['heading' => true, 'id' => $plan->ID]); ?></div>
        </section>
    <?php endif; ?>
    <section class="section section-tint">
        <div class="wrap contact-grid">
            <div class="article-body"><?php the_content(); ?>
                <?php $tall = dvsl_page_link('lap-mang-viettel/internet-viettel-nha-nhieu-tang', '#tu-van');
                if (is_page('mesh-wifi-viettel')) : ?><a class="text-link" href="<?php echo esc_url($tall); ?>">Xem cách bố trí Wi-Fi cho nhà nhiều tầng <?php echo dvsl_icon('arrow'); ?></a><?php endif; ?>
            </div>
            <div class="surface form-card" id="tu-van"><h2>Trao đổi nhu cầu lắp đặt</h2><?php dvsl_form('contact'); ?></div>
        </div>
    </section>
<?php endwhile; get_footer();
