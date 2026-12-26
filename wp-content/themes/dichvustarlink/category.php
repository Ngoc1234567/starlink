<?php
get_header();
$category = get_queried_object();
$selected = array_filter(array_map('absint', (array) get_term_meta($category->term_id, 'featured_posts', true)));
$featured = !is_paged() && $selected ? get_posts([
    'post__in' => $selected, 'orderby' => 'post__in', 'cat' => $category->term_id,
    'posts_per_page' => 4, 'has_password' => false,
]) : [];
dvsl_breadcrumb(single_cat_title('', false), [['Kiến thức', dvsl_page_link('kien-thuc')]]);
?>
<div class="page-lead center"><div class="wrap"><h1><?php single_cat_title(); ?></h1><?php echo wp_kses_post(category_description()); ?>
    <?php get_template_part('template-parts/knowledge-filters'); ?>
</div></div>
<?php get_template_part('template-parts/knowledge-featured', null, ['posts' => $featured]); ?>
<section class="wrap section<?php if ($featured) echo ' section-follow'; ?>">
    <div class="section-heading"><h2>Bài viết mới</h2></div>
    <?php get_template_part('template-parts/post-grid'); the_posts_pagination(['prev_text' => '‹ Trước', 'next_text' => 'Sau ›']); ?>
</section>
<?php get_footer(); ?>
