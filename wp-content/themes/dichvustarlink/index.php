<?php get_header(); ?>
<div class="page-lead"><div class="wrap"><h1><?php echo esc_html(is_archive() ? wp_strip_all_tags(get_the_archive_title()) : 'Bài viết'); ?></h1></div></div>
<section class="wrap section">
    <?php get_template_part('template-parts/post-grid'); the_posts_pagination(['prev_text' => '‹ Trước', 'next_text' => 'Sau ›']); ?>
</section>
<?php get_footer(); ?>