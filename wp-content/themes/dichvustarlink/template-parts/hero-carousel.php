<?php
$page_id = (int) $args['page_id'];
$slides = [
    ['hero_image', 'starlink-banner-home.webp', 'Router Wi-Fi trắng trên kệ gỗ trong phòng khách'],
    ['hero_slide_2', 'starlink-banner-mesh.webp', 'Hai bộ phát Wi-Fi Mesh đặt ở hai tầng trong nhà'],
    ['hero_slide_3', 'starlink-banner-office.webp', 'Laptop và router Wi-Fi trên bàn làm việc cạnh cửa sổ'],
];
?>
<div class="hero-visual hero-carousel" data-hero-carousel role="region" aria-roledescription="băng chuyền" aria-label="Ảnh banner trang chủ">
    <div id="hero-carousel-slides">
        <?php foreach ($slides as $index => [$field, $fallback, $alt]) : ?>
            <?php $image_id = (int) dvsl_meta($field, $page_id); ?>
            <div class="hero-slide" role="group" aria-label="<?php echo esc_attr(sprintf('Ảnh %d / %d', $index + 1, count($slides))); ?>"<?php echo $index ? ' hidden' : ''; ?>>
                <?php echo dvsl_image($image_id, $fallback, wp_attachment_is_image($image_id) ? '' : $alt, true, [
                    'sizes' => '100vw',
                    'fetchpriority' => $index === 0 ? 'high' : 'low',
                ]); ?>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="hero-carousel-controls" role="group" aria-label="Chọn ảnh banner" hidden>
        <button type="button" class="hero-carousel-prev" aria-label="Ảnh trước" aria-controls="hero-carousel-slides"><?php echo dvsl_icon('arrow'); ?></button>
        <div class="hero-carousel-pagination">
            <?php foreach (array_keys($slides) as $index) : ?>
                <button type="button" class="hero-carousel-dot" aria-label="<?php echo esc_attr(sprintf('Xem ảnh %d', $index + 1)); ?>" aria-controls="hero-carousel-slides"<?php echo $index === 0 ? ' aria-current="true"' : ''; ?>></button>
            <?php endforeach; ?>
        </div>
        <button type="button" class="hero-carousel-next" aria-label="Ảnh tiếp theo" aria-controls="hero-carousel-slides"><?php echo dvsl_icon('arrow'); ?></button>
    </div>
    <span class="screen-reader-text" role="status"></span>
</div>
