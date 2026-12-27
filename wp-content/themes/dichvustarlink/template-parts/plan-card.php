<?php
$id = (int) ($args['id'] ?? get_the_ID());
$price = dvsl_plan_price($id);
$area = (int) ($args['area'] ?? 0);
$link = dvsl_area_plan_link($id, $area);
$heading = isset($args['heading']) ? 'h3' : 'h4';
$providers = get_the_terms($id, 'dvsl_provider');
$provider = is_array($providers) ? reset($providers) : null;
$terms = get_the_terms($id, 'dvsl_plan_type');
$terms = is_array($terms) ? $terms : [];
$terms_by_slug = array_column($terms, null, 'slug');
$terms_by_id = array_column($terms, null, 'term_id');
$usage = [
    'internet' => 'Gia đình sử dụng Internet cho học tập, làm việc và giải trí hằng ngày.',
    'mesh' => 'Nhà nhiều phòng hoặc nhiều tầng cần mở rộng vùng phủ Wi-Fi.',
    'camera' => 'Gia đình và cửa hàng có nhu cầu kết nối camera quan sát.',
    'truyen-hinh' => 'Gia đình cần Internet cùng dịch vụ xem truyền hình.',
    'gaming' => 'Người chơi game hoặc gia đình có nhiều thiết bị truy cập cùng lúc.',
    'doanh-nghiep' => 'Văn phòng và cửa hàng cần kết nối cho nhiều nhân viên và thiết bị.',
    'combo' => 'Người dùng muốn kết hợp Internet với các tiện ích đi kèm trong một gói.',
];
$main_slug = array_key_first(array_intersect_key($usage, $terms_by_slug));
$group = $terms_by_id[(int) dvsl_meta('_dvsl_main_type', $id)] ?? $terms_by_slug[$main_slug ?? ''] ?? ($terms[0] ?? null);
$badges = array_intersect_key([
    'nha-cao-tang' => 'Nhà nhiều tầng', 'pho-bien' => 'Gói phổ biến', 'toc-do-cao' => 'Tốc độ cao', 'noi-thanh' => 'Nội thành',
], $terms_by_slug);
$badge = reset($badges) ?: ($group->name ?? '');
$is_sample = (bool) dvsl_meta('_dvsl_sample', $id);
$subtitle = implode(' · ', array_filter([$group->name ?? '', $provider->name ?? '']));
$suitable = trim((string) dvsl_meta('suitable_for', $id));
if ($suitable === '') {
    $suitable = $usage[$group->slug ?? ''] ?? '';
}
$speeds = array_filter([
    '↓' => ['Tải xuống', dvsl_meta('download_mbps', $id)],
    '↑' => ['Tải lên', dvsl_meta('upload_mbps', $id)],
], static function ($speed) {
    return is_numeric($speed[1]) && (float) $speed[1] > 0;
});
$features = preg_split('/\R/u', implode("\n", [dvsl_meta('equipment', $id), dvsl_meta('promotion', $id), dvsl_meta('benefits', $id)]));
$features = array_unique(array_filter(array_map('trim', $features ?: []), 'strlen'));
$conditions = dvsl_meta('conditions', $id);
?>
<article class="surface plan-card">
    <div class="plan-card-header">
        <div>
            <?php if ($badge || $is_sample) : ?>
                <div class="plan-card-labels">
                    <?php if ($badge) : ?><span class="plan-card-badge"><?php echo esc_html($badge); ?></span><?php endif; ?>
                    <?php if ($is_sample) : ?><span class="sample-label">Gói minh họa</span><?php endif; ?>
                </div>
            <?php endif; ?>
            <<?php echo $heading; ?>><a href="<?php echo esc_url($link); ?>"><?php echo esc_html(get_the_title($id)); ?></a></<?php echo $heading; ?>>
            <?php if ($subtitle) : ?><p class="plan-card-subtitle"><?php echo esc_html($subtitle); ?></p><?php endif; ?>
        </div>
        <span class="plan-card-image" aria-hidden="true">
            <?php if (has_post_thumbnail($id)) : ?>
                <?php echo get_the_post_thumbnail($id, 'thumbnail', ['alt' => '', 'loading' => 'lazy', 'sizes' => '64px']); ?>
            <?php else : ?>
                <?php echo dvsl_icon('wifi'); ?>
            <?php endif; ?>
        </span>
    </div>
    <div class="plan-card-rate">
        <?php if ($price) : ?><p class="plan-card-subtitle">Cước tháng</p><?php endif; ?>
        <p class="price"><?php echo esc_html($price ?: 'Liên hệ'); ?><?php if ($price) : ?> <small>/ tháng</small><?php endif; ?></p>
    </div>
    <?php if ($speeds) : ?>
        <dl class="plan-card-speed">
            <?php foreach ($speeds as $arrow => [$label, $value]) : ?>
                <div><dt class="screen-reader-text"><?php echo esc_html($label); ?></dt><dd><span aria-hidden="true"><?php echo esc_html($arrow); ?></span> <strong><?php echo esc_html($value); ?></strong> Mbps</dd></div>
            <?php endforeach; ?>
        </dl>
    <?php endif; ?>
    <?php if ($features) : ?>
        <ul class="plan-card-features">
            <?php foreach ($features as $feature) : ?><li><span><?php echo dvsl_icon('check'); ?></span><?php echo esc_html($feature); ?></li><?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <?php if ($suitable !== '') : ?>
        <div class="plan-card-usage"><strong>Phù hợp với</strong><p><?php echo nl2br(esc_html($suitable)); ?></p></div>
    <?php endif; ?>
    <?php if ($conditions !== '') : ?><p class="plan-card-note"><?php echo nl2br(esc_html($conditions)); ?></p><?php endif; ?>
    <div class="plan-actions">
        <a class="button button-outline" href="<?php echo esc_url($link); ?>">Xem chi tiết</a>
        <a class="button button-primary" <?php if ($area) : ?>href="<?php echo esc_url($link . '#tu-van'); ?>"<?php else : dvsl_consult_link_attrs($link . '#tu-van'); endif; ?>><?php echo dvsl_icon('chat'); ?> Tư vấn</a>
    </div>
</article>
