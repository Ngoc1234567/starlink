<?php $featured = $args['posts'] ?? []; if ($featured) : ?>
    <section class="wrap section">
        <div class="section-heading"><h2><?php echo dvsl_icon('bolt'); ?> Bài nổi bật</h2></div>
        <div class="featured-articles">
            <?php $lead = array_shift($featured); ?>
            <article class="featured-article">
                <a class="card-media" aria-hidden="true" tabindex="-1" href="<?php echo esc_url(get_permalink($lead)); ?>"><?php echo dvsl_image(get_post_thumbnail_id($lead), '', $lead->post_title); ?></a>
                <h3><a href="<?php echo esc_url(get_permalink($lead)); ?>"><?php echo esc_html($lead->post_title); ?></a></h3>
                <p><?php echo esc_html(get_the_excerpt($lead)); ?></p>
            </article>
            <div class="featured-list">
                <?php foreach ($featured as $item) : ?>
                    <article>
                        <a class="card-media" aria-hidden="true" tabindex="-1" href="<?php echo esc_url(get_permalink($item)); ?>"><?php echo dvsl_image(get_post_thumbnail_id($item), '', $item->post_title); ?></a>
                        <h3><a href="<?php echo esc_url(get_permalink($item)); ?>"><?php echo esc_html($item->post_title); ?></a></h3>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
