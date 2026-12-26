<?php
get_header();
while (have_posts()) : the_post();
    $id = get_the_ID();
    $categories = get_the_category();
    $middle = [['Kiến thức', dvsl_page_link('kien-thuc')]];
    if ($categories) {
        $middle[] = [$categories[0]->name, get_category_link($categories[0])];
    }
    dvsl_breadcrumb(get_the_title(), $middle);
    ?>
    <article <?php post_class('wrap narrow section article'); ?>>
        <header class="article-header">
            <?php if ($categories) : ?><span class="category-label"><?php echo esc_html($categories[0]->name); ?></span><?php endif; ?>
            <h1><?php the_title(); ?></h1>
            <time datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>"><?php echo esc_html(get_the_date()); ?></time>
        </header>
        <?php if (has_post_thumbnail()) : ?><div class="article-cover"><?php echo dvsl_image(get_post_thumbnail_id(), '', get_the_title(), true); ?></div><?php endif; ?>
        <div class="article-body"><?php dvsl_article_content(); ?></div>
        <div class="article-cta"><strong>Cần tư vấn về Internet hoặc Wi-Fi?</strong><a class="button button-primary" <?php dvsl_consult_link_attrs(dvsl_page_link('lien-he')); ?>>Nhận tư vấn <?php echo dvsl_icon('arrow'); ?></a></div>
    </article>
    <?php
    $related = new WP_Query(['posts_per_page' => 4, 'post__not_in' => [$id], 'category__in' => wp_list_pluck($categories, 'term_id'), 'ignore_sticky_posts' => true, 'has_password' => false]);
    if ($related->have_posts()) : ?>
        <section class="wrap section section-follow"><div class="section-heading"><h2>Bài viết liên quan</h2></div><?php get_template_part('template-parts/post-grid', null, ['query' => $related]); ?></section>
    <?php endif;
endwhile;
get_footer();
