<?php
$id = (int) ($args['id'] ?? get_the_ID());
$price = dvsl_plan_price($id);
$area = (int) ($args['area'] ?? 0);
$link = dvsl_area_plan_link($id, $area);
?>
<article class="surface plan-card">
    <?php if (dvsl_meta('_dvsl_sample', $id)) : ?><span class="sample-label">Gói minh họa</span><?php endif; ?>
    <h<?php echo isset($args['heading']) ? '3' : '4'; ?>><a href="<?php echo esc_url($link); ?>"><?php echo esc_html(get_the_title($id)); ?></a></h<?php echo isset($args['heading']) ? '3' : '4'; ?>>
    <p class="price"><?php echo esc_html($price ?: 'Liên hệ'); ?><?php if ($price) : ?><small> / tháng</small><?php endif; ?></p>
    <?php get_template_part('template-parts/plan-facts', null, ['id' => $id]); ?>
    <div class="plan-actions">
        <a class="button button-outline" href="<?php echo esc_url($link); ?>">Xem chi tiết</a>
        <?php if ($area) : ?><a class="button button-primary" href="<?php echo esc_url($link . '#tu-van'); ?>">Tư vấn</a>
        <?php else : ?><a class="button button-primary" <?php dvsl_consult_link_attrs($link . '#tu-van'); ?>>Tư vấn</a><?php endif; ?>
    </div>
</article>
