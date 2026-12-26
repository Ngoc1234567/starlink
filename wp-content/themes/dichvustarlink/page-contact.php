<?php
/**
 * Template Name: Liên hệ dichvustarlink
 */
get_header();
while (have_posts()) : the_post();
    dvsl_breadcrumb(get_the_title());
    ?>
    <div class="page-lead"><div class="wrap"><h1><?php the_title(); ?></h1><p>Chia sẻ nhu cầu và khu vực để được tư vấn dịch vụ Internet phù hợp.</p></div></div>
    <section class="wrap section contact-grid">
        <div class="surface form-card" id="tu-van">
            <h2>Gửi yêu cầu tư vấn</h2>
            <?php dvsl_form('contact'); ?>
        </div>
        <aside class="surface contact-aside">
            <span class="icon-tile"><?php echo dvsl_icon('chat'); ?></span>
            <h2>Kênh hỗ trợ</h2>
            <?php dvsl_contact_channels(true); ?>
            <div class="article-body"><?php the_content(); ?></div>
        </aside>
    </section>
    <section class="wrap section section-follow"><div class="section-heading"><h2>Khu vực hỗ trợ</h2></div><?php get_template_part('template-parts/coverage'); ?></section>
<?php endwhile;
get_footer();
