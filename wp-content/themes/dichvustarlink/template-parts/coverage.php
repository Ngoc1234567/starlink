<div class="grid two">
    <?php foreach (dvsl_routes() as $slug => $label) :
        $page = dvsl_page($slug);
        if (!$page || $page->post_status !== 'publish') continue; ?>
        <article class="surface coverage-tile"><h3><?php echo dvsl_icon('pin') . esc_html($label); ?></h3>
            <?php dvsl_coverage(dvsl_meta('coverage', $page->ID)); ?>
            <a class="text-link" href="<?php echo esc_url(get_permalink($page)); ?>">Xem nhà mạng <?php echo dvsl_icon('arrow'); ?></a>
        </article>
    <?php endforeach; ?>
</div>