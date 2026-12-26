<?php $show_all = !is_category(); ?>
<nav class="filter-list" aria-label="Lọc theo chuyên mục">
    <a class="filter" href="<?php echo esc_url(dvsl_page_link('kien-thuc')); ?>" <?php if ($show_all && empty($args['filter'])) echo 'aria-current="page"'; ?>>Tất cả</a>
    <?php foreach (dvsl_site_categories() as $slug) :
        $item = get_category_by_slug($slug);
        if (!$item) continue;
        ?>
        <a class="filter" href="<?php echo esc_url(get_category_link($item)); ?>"
            <?php if (is_category($slug) || ($args['filter'] ?? '') === $slug) echo 'aria-current="page"'; ?>>
            <?php echo esc_html($item->name); ?>
        </a>
    <?php endforeach; ?>
</nav>
