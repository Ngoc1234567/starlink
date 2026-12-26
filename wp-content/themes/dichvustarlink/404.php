<?php get_header(); ?>
<section class="wrap narrow section not-found">
    <h1>Không tìm thấy trang</h1>
    <p>Đường dẫn này có thể đã thay đổi. Bạn có thể tìm gói cước hoặc bài viết dưới đây.</p>
    <?php get_search_form(); ?>
    <a class="text-link" href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ <?php echo dvsl_icon('arrow'); ?></a>
</section>
<?php get_footer(); ?>