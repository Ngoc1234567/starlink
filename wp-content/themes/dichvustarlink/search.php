<?php get_header(); dvsl_breadcrumb('Tìm kiếm'); ?>
<div class="page-lead"><div class="wrap"><h1>Kết quả tìm kiếm</h1><p><?php echo esc_html('Từ khóa: ' . get_search_query(false)); ?></p><?php get_search_form(); ?></div></div>
<section class="wrap section">
    <?php if (have_posts()) : ?>
    <div class="grid three">
        <?php while (have_posts()) : the_post();
            if (get_post_type() === 'dvsl_plan') {
                get_template_part('template-parts/plan-card', null, ['heading' => true]);
            } else {
                get_template_part('template-parts/post-card');
            }
        endwhile; ?>
    </div>
    <?php the_posts_pagination(['prev_text' => '‹ Trước', 'next_text' => 'Sau ›']); ?>
    <?php else : ?><p class="empty-state">Không tìm thấy bài viết hoặc gói cước. Hãy thử từ khóa khác.</p><?php endif; ?>
</section>
<?php get_footer(); ?>