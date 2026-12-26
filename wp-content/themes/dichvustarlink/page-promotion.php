<?php
/**
 * Template Name: Khuyến mãi dichvustarlink
 */
get_header();
while (have_posts()) : the_post();
    $id = get_the_ID();
    $valid_until = dvsl_meta('valid_until', $id);
    $expiry = $valid_until && preg_match('/^\d{8}$/D', $valid_until) ? $valid_until : '';
    $available = $expiry && $expiry >= wp_date('Ymd');
    $provider = get_term_by('slug','viettel','dvsl_provider');
    $chosen = (array) dvsl_meta('related_plans', $id);
    $plans = $provider && array_filter($chosen) ? dvsl_related_catalog_plans($provider->term_id, 0, $chosen) : [];
    dvsl_breadcrumb(get_the_title(), [['Internet Viettel', dvsl_page_link('lap-mang-viettel')]]);
    ?>
    <div class="page-lead"><div class="wrap"><span class="icon-tile"><?php echo dvsl_icon('bolt'); ?></span>
        <h1><?php the_title(); ?></h1><p><?php echo esc_html(dvsl_meta('intro', $id)); ?></p>
    </div></div>
    <section class="wrap section contact-grid">
        <div class="article-body"><?php the_content(); ?></div>
        <aside class="surface form-card">
            <h2>Trạng thái ưu đãi</h2>
            <p><?php
            echo !$expiry ? 'Chưa có chương trình được xác nhận.' : ($available
                ? esc_html('Áp dụng đến ' . substr($expiry, 6, 2) . '/' . substr($expiry, 4, 2) . '/' . substr($expiry, 0, 4))
                : 'Chương trình đã kết thúc.'); ?></p>
            <a class="text-link" href="<?php echo esc_url(dvsl_page_link('lap-mang-viettel') . '#tat-ca-goi'); ?>">Xem nhóm gói Viettel <?php echo dvsl_icon('arrow'); ?></a>
            <?php if ($available) : ?><a class="button button-primary" <?php dvsl_consult_link_attrs(dvsl_page_link('lien-he')); ?>>Hỏi về ưu đãi</a><?php endif; ?>
        </aside>
    </section>
    <?php if ($available && $plans) : ?>
        <section class="wrap section section-follow"><div class="section-heading"><h2>Gói áp dụng</h2></div>
        <div class="grid three"><?php foreach ($plans as $plan) get_template_part('template-parts/plan-card', null, ['heading' => true, 'id' => $plan->ID]); ?></div></section>
    <?php endif; ?>
<?php endwhile; get_footer();
