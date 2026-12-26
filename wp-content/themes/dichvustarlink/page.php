<?php get_header(); while (have_posts()) : the_post(); dvsl_breadcrumb(get_the_title()); ?>
    <article <?php post_class('wrap narrow section article'); ?>>
        <header class="article-header"><h1><?php the_title(); ?></h1></header>
        <div class="article-body"><?php the_content(); ?></div>
    </article>
<?php endwhile; get_footer(); ?>