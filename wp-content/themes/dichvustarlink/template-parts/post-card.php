<?php $categories = get_the_category(); ?>
<article <?php post_class('image-card'); ?>>
    <a class="card-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php echo dvsl_image(get_post_thumbnail_id(), '', get_the_title()); ?></a>
    <div class="card-body">
        <?php if ($categories) : ?><span class="category-label"><?php echo esc_html($categories[0]->name); ?></span><?php endif; ?>
        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 19)); ?></p>
    </div>
</article>