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
        'orderby' => ['date' => 'DESC', 'ID' => 'DESC'],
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
        <?php get_template_part('template-parts/knowledge-filters', null, ['filter' => $filter]); ?>
    </div></div>
    <?php get_template_part('template-parts/knowledge-featured', null, ['posts' => $featured]); ?>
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
