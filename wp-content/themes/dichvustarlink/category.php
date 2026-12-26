<?php get_header(); dvsl_breadcrumb(single_cat_title('', false), [['Kiến thức', dvsl_page_link('kien-thuc')]]); ?>
<div class="page-lead"><div class="wrap"><h1><?php single_cat_title(); ?></h1><?php echo wp_kses_post(category_description()); ?></div></div>
<section class="wrap section">
    <?php get_template_part('template-parts/post-grid'); the_posts_pagination(['prev_text' => '‹ Trước', 'next_text' => 'Sau ›']); ?>
</section>
<?php get_footer(); ?>