<?php
$services = get_pages([
    'parent' => $args['parent'],
    'meta_key' => '_wp_page_template', 'meta_value' => 'page-service.php',
    'sort_column' => 'menu_order,post_title',
]);
$services = array_filter($services, static function ($service) use ($args) {
    return (int) $service->ID !== (int) $args['id'];
});
$area_url = empty($args['starlink']) ? dvsl_area_root_link('viettel') : '';
?>
<?php if ($services || $area_url) : ?>
    <section class="wrap section">
        <div class="section-heading"><h2><?php echo esc_html(empty($args['starlink']) ? 'Giải pháp Viettel theo nhu cầu khác' : 'Giải pháp Starlink theo nhu cầu khác'); ?></h2></div>
        <ul class="service-resource-list">
            <?php foreach ($services as $service) : ?>
                <li><a class="button button-outline" href="<?php echo esc_url(get_permalink($service)); ?>"><?php echo esc_html(get_the_title($service)); ?> <?php echo dvsl_icon('arrow'); ?></a></li>
            <?php endforeach; ?>
            <?php if ($area_url) : ?>
                <li><a class="button button-outline" href="<?php echo esc_url($area_url); ?>">Khu vực hỗ trợ lắp đặt <?php echo dvsl_icon('pin'); ?></a></li>
            <?php endif; ?>
        </ul>
    </section>
<?php endif; ?>
