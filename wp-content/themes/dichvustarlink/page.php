<?php get_header(); while (have_posts()) : the_post();
    $parents = [];
    foreach (array_reverse(get_post_ancestors(get_the_ID())) as $parent_id) {
        $parents[] = [get_the_title($parent_id), get_permalink($parent_id)];
    }
    dvsl_breadcrumb(get_the_title(), $parents); ?>
    <article <?php post_class('wrap narrow section article'); ?>>
        <?php if (!is_page('internet-su-kien')) : ?>
            <header class="article-header"><h1><?php the_title(); ?></h1></header>
        <?php endif; ?>
        <div class="article-body"><?php the_content(); ?></div>
    </article>
<?php endwhile; get_footer(); ?>
