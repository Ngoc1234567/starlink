<!doctype html>
<html lang="vi" <?php if (is_rtl()) echo 'dir="rtl"'; ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#noi-dung">Đến nội dung</a>
<header class="site-header">
    <div class="wrap header-inner">
        <div class="site-brand">
            <?php if (has_custom_logo()) : the_custom_logo(); else : ?>
                <a href="<?php echo esc_url(home_url('/')); ?>">
                    <span class="brand-mark"><?php echo dvsl_icon('wifi'); ?></span>
                    <span><?php echo esc_html(dvsl_brand()); ?></span>
                </a>
            <?php endif; ?>
        </div>
        <button class="icon-button mobile-toggle" type="button" aria-expanded="false" aria-controls="site-navigation">
            <?php echo dvsl_icon('menu'); ?><span class="screen-reader-text">Menu</span>
        </button>
        <nav class="site-navigation" id="site-navigation" aria-label="Điều hướng chính">
            <?php if (has_nav_menu('primary')) :
                wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'menu_class' => 'site-menu', 'fallback_cb' => false]);
            else : ?>
                <ul class="site-menu">
                    <li><a href="<?php echo esc_url(home_url('/')); ?>" <?php if (is_front_page()) echo 'aria-current="page"'; ?>>Trang chủ</a></li>
                    <?php foreach (dvsl_routes() + ['kien-thuc' => 'Kiến thức', 'lien-he' => 'Liên hệ'] as $slug => $label) :
                        $nav_page = dvsl_page($slug);
                        if (!$nav_page || $nav_page->post_status !== 'publish') continue;
                        ?>
                        <li><a href="<?php echo esc_url(get_permalink($nav_page)); ?>" <?php if (is_page($nav_page->ID)) echo 'aria-current="page"'; ?>><?php echo esc_html($label); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <details class="header-search">
                <summary class="icon-button"><?php echo dvsl_icon('search'); ?><span class="screen-reader-text">Tìm kiếm</span></summary>
                <div class="search-popover"><?php get_search_form(['input_id' => 'header']); ?></div>
            </details>
            <a class="button button-primary header-cta" <?php dvsl_consult_link_attrs(dvsl_page_link('lien-he')); ?>><?php echo dvsl_icon('chat'); ?> Tư vấn ngay</a>
        </nav>
    </div>
</header>
<main id="noi-dung">
