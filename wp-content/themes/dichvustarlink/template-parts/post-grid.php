<?php
$query = $args['query'] ?? $GLOBALS['wp_query'];
if (!$query->have_posts()) : ?>
    <p class="empty-state">Chưa có bài viết phù hợp.</p>
<?php else : ?>
    <div class="grid four">
        <?php while ($query->have_posts()) : $query->the_post(); get_template_part('template-parts/post-card'); endwhile; ?>
    </div>
<?php endif;
if (isset($args['query'])) wp_reset_postdata();
