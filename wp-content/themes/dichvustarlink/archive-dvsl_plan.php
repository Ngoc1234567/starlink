<?php
get_header();
$title = dvsl_catalog_title();
$middle = is_tax() ? [['Kho gói cước', get_post_type_archive_link('dvsl_plan')]] : [];
dvsl_breadcrumb($title, $middle);
?>
<div class="page-lead catalog-lead">
    <div class="wrap">
        <span class="icon-tile"><?php echo dvsl_icon('wifi'); ?></span>
        <h1><?php echo esc_html($title); ?></h1>
        <p>Lọc theo nhu cầu và so sánh cước minh họa, thiết bị cùng điều kiện áp dụng.</p>
        <div class="catalog-quick">
            <?php foreach (['viettel' => 'Gói Viettel', 'fpt' => 'Gói FPT'] as $slug => $label) :
                $url = get_term_link($slug, 'dvsl_provider');
                if (is_wp_error($url)) continue; ?>
                <a class="filter" href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a>
            <?php endforeach; ?>
            <?php if (is_tax()) : ?><a class="filter" href="<?php echo esc_url(get_post_type_archive_link('dvsl_plan')); ?>">Tất cả gói</a><?php endif; ?>
        </div>
        <?php if (!is_tax()) : ?>
            <details class="catalog-types"><summary>Duyệt theo loại gói</summary><div class="catalog-quick">
                <?php foreach (['doanh-nghiep', 'pho-bien', 'nha-cao-tang', 'truyen-hinh', 'camera', 'noi-thanh', 'toc-do-cao'] as $slug) :
                    $term = get_term_by('slug', $slug, 'dvsl_plan_type');
                    if (!$term) continue;
                    $link = get_term_link($term);
                    if (!is_wp_error($link)) : ?><a class="filter" href="<?php echo esc_url($link); ?>"><?php echo esc_html($term->name); ?></a><?php endif; ?>
                <?php endforeach; ?>
            </div></details>
        <?php endif; ?>
    </div>
</div>
<section class="wrap section catalog-results">
    <?php dvsl_catalog_controls(); ?>
    <?php if (have_posts()) : ?>
        <div class="grid three">
            <?php while (have_posts()) : the_post(); get_template_part('template-parts/plan-card', null, ['heading' => true]); endwhile; ?>
        </div>
        <?php the_posts_pagination(['prev_text' => '‹ Trước', 'next_text' => 'Sau ›']); ?>
    <?php else : ?>
        <p class="empty-state">Chưa có gói đang mở theo bộ lọc này. Bạn có thể xóa bộ lọc hoặc gửi yêu cầu tư vấn.</p>
    <?php endif; ?>
</section>
<?php get_footer();
