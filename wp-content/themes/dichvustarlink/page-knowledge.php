<?php
/**
 * Template Name: Kiến thức dichvustarlink
 */
get_header();
while (have_posts()) : the_post();
    $root = get_permalink();
    $filter = isset($_GET['chuyen-muc']) && is_string($_GET['chuyen-muc']) ? sanitize_title(wp_unslash($_GET['chuyen-muc'])) : '';
    $filter = in_array($filter, dvsl_site_categories(), true) ? $filter : '';
    $paged = isset($_GET['trang']) && is_scalar($_GET['trang']) ? max(1, absint($_GET['trang'])) : 1;
    $category = $filter ? get_category_by_slug($filter) : null;
    $base = $filter ? add_query_arg('chuyen-muc', $filter, $root) : $root;
    $knowledge_query = new WP_Query(array_merge([
        'posts_per_page' => 12, 'paged' => $paged, 'ignore_sticky_posts' => true, 'has_password' => false,
    ], $category ? ['cat' => $category->term_id] : ($filter ? ['post__in' => [0]] : [])));
    $home = (int) get_option('page_on_front');
    $featured_ids = array_filter(array_map('absint', (array) dvsl_meta('featured_posts', $home)));
    $featured = $paged === 1 && !$filter && $featured_ids ? get_posts([
        'post__in' => $featured_ids, 'orderby' => 'post__in', 'posts_per_page' => 4, 'has_password' => false,
    ]) : [];
    dvsl_breadcrumb(get_the_title());
    ?>
    <div class="page-lead center"><div class="wrap">
        <h1><?php the_title(); ?></h1>
        <p>Hướng dẫn chọn gói, tối ưu Wi-Fi và cài đặt thiết bị tại nhà.</p>
        <nav class="filter-list" aria-label="Lọc theo chuyên mục">
            <a class="filter" href="<?php echo esc_url($root); ?>" <?php if (!$filter) echo 'aria-current="page"'; ?>>Tất cả</a>
            <?php foreach (dvsl_site_categories() as $slug) :
                $item = get_category_by_slug($slug);
                if (!$item) continue; ?>
                <a class="filter" href="<?php echo esc_url(add_query_arg('chuyen-muc', $slug, $root)); ?>" <?php if ($filter === $slug) echo 'aria-current="page"'; ?>><?php echo esc_html($item->name); ?></a>
            <?php endforeach; ?>
        </nav>
    </div></div>
    <?php if ($featured) : ?>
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
    <section class="wrap section <?php echo $featured ? 'section-follow' : ''; ?>">
        <div class="section-heading"><h2><?php echo esc_html($category ? $category->name : 'Bài viết mới'); ?></h2></div>
        <?php get_template_part('template-parts/post-grid', null, ['query' => $knowledge_query]); ?>
        <?php if ($knowledge_query->max_num_pages > 1) : ?>
            <nav class="pagination" aria-label="Phân trang bài viết">
                <?php echo paginate_links([
                    'base' => str_replace('dvsl_page_number', '%#%', add_query_arg('trang', 'dvsl_page_number', $base)),
                    'format' => '', 'total' => $knowledge_query->max_num_pages, 'current' => $paged,
                    'prev_text' => '‹ Trước', 'next_text' => 'Sau ›', 'add_args' => false,
                ]); ?>
            </nav>
        <?php endif; ?>
    </section>
<?php endwhile; get_footer();
