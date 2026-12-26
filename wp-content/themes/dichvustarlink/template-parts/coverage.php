<?php
$providers = dvsl_routes();
if (is_page('lien-he') && dvsl_area_root_link('vnpt')) {
    $providers['lap-mang-vnpt'] = 'Internet VNPT';
}
?>
<div class="grid <?php echo count($providers) === 3 ? 'three' : 'two'; ?>">
    <?php foreach ($providers as $slug => $label) :
        $page = dvsl_page($slug);
        if (!$page || $page->post_status !== 'publish') continue; ?>
        <article class="surface coverage-tile"><h3><?php echo dvsl_icon('pin') . esc_html($label); ?></h3>
            <?php dvsl_coverage(dvsl_meta('coverage', $page->ID)); ?>
            <a class="text-link" href="<?php echo esc_url(get_permalink($page)); ?>">Xem nhà mạng <?php echo dvsl_icon('arrow'); ?></a>
            <?php $area_index = dvsl_area_root_link(substr($slug, strlen('lap-mang-'))); if ($area_index) : ?>
                <a class="text-link" href="<?php echo esc_url($area_index); ?>">Khu vực lắp đặt <?php echo dvsl_icon('arrow'); ?></a>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</div>
