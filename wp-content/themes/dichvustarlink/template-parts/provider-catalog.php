<?php
$page_id = $args['page_id'];
$provider_name = $args['provider_name'];
$provider_slug = $args['provider_slug'];
$featured_ids = $args['featured_ids'];
$groups = array_filter($args['groups'], static function ($group) {
    return !empty($group['plans']);
});

$basic_in_featured = false;
foreach ($groups as $key => $group) {
    if (($group['term']->slug ?? '') !== 'internet') {
        continue;
    }
    $remaining = array_filter($group['plans'], static function ($plan) use ($featured_ids) {
        return !in_array((int) $plan->ID, $featured_ids, true);
    });
    if ($remaining) {
        $groups[$key]['plans'] = $remaining;
    } else {
        $basic_in_featured = true;
        unset($groups[$key]);
    }
    break;
}

$descriptions = [
    'internet' => ['wifi', 'Kết nối cho nhu cầu học tập, làm việc và giải trí hằng ngày.'],
    'truyen-hinh' => ['book', 'So sánh gói cáp quang có thêm dịch vụ xem truyền hình.'],
    'mesh' => ['wifi', 'Bổ sung điểm phát cho nhà nhiều phòng hoặc nhiều tầng.'],
    'camera' => ['pin', 'Xem các gói kết nối đi kèm thiết bị quan sát.'],
    'gaming' => ['bolt', 'Xem các gói tốc độ cao cho chơi game và kết nối nhiều thiết bị.'],
    'doanh-nghiep' => ['bolt', 'Chọn theo số người dùng và cách vận hành của văn phòng.'],
    'combo' => ['check', 'Gộp những dịch vụ Internet và tiện ích bạn cần trong cùng một gói.'],
];
$promotion = dvsl_meta('promotion', $page_id);
?>
<?php if ($featured_ids || $groups) : ?>
<div class="provider-catalog" id="tat-ca-goi">
    <?php if ($featured_ids) : ?>
        <section class="wrap section provider-featured"<?php if ($basic_in_featured) echo ' id="nhom-internet"'; ?>>
            <div class="provider-featured-intro">
                <h2>Gói Internet <?php echo esc_html($provider_name); ?> phổ biến</h2>
                <p>Chọn gói theo nhu cầu sử dụng, thiết bị đi kèm và điều kiện tại nơi lắp đặt.</p>
                <?php if ($groups) : ?><a class="text-link" href="#<?php echo esc_attr('nhom-goi-' . $provider_slug); ?>">Xem nhóm gói <?php echo dvsl_icon('arrow'); ?></a><?php endif; ?>
            </div>
            <div class="provider-featured-cards">
                <?php foreach ($featured_ids as $plan_id) {
                    get_template_part('template-parts/plan-card', null, ['id' => $plan_id, 'heading' => true]);
                } ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($groups) : ?>
        <div class="provider-group-list" id="<?php echo esc_attr('nhom-goi-' . $provider_slug); ?>">
            <?php foreach ($groups as $group) :
                $group_slug = $group['term']->slug ?? 'khac';
                $group_name = $group['term']->name ?? 'Gói khác';
                [$icon, $description] = $descriptions[$group_slug] ?? ['wifi', 'Xem thông tin và thiết bị của từng gói.'];
                $count = count($group['plans']);
                $layout = [1 => ' provider-group-single', 2 => ' provider-group-two'][$count] ?? '';
                ?>
                <section class="provider-group<?php echo esc_attr($layout); ?>" id="<?php echo esc_attr('nhom-' . $group_slug); ?>">
                    <div class="wrap provider-group-content">
                        <div class="provider-group-heading">
                            <span class="icon-tile"><?php echo dvsl_icon($icon); ?></span>
                            <div><h2><?php echo esc_html($group_name); ?></h2><p><?php echo esc_html($description); ?></p></div>
                        </div>
                        <div class="provider-group-cards">
                            <?php foreach ($group['plans'] as $plan) {
                                get_template_part('template-parts/plan-card', null, ['id' => $plan->ID, 'heading' => true]);
                            } ?>
                        </div>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<section class="wrap section provider-signup" id="tu-van">
    <div class="provider-promotion">
        <span class="icon-tile"><?php echo dvsl_icon('bolt'); ?></span>
        <h2>Ưu đãi khi đăng ký Internet</h2>
        <p><?php echo nl2br(esc_html($promotion ?: 'Gửi khu vực lắp đặt để được kiểm tra gói cước, chi phí và ưu đãi áp dụng tại địa chỉ của bạn.')); ?></p>
        <?php dvsl_contact_channels(); ?>
    </div>
    <div class="surface form-card">
        <h2>Đăng ký tư vấn <?php echo esc_html($provider_name); ?></h2>
        <?php dvsl_form('contact'); ?>
    </div>
</section>

<?php if (trim(get_the_content())) : ?>
    <section class="provider-guide section section-tint">
        <div class="wrap narrow article-body"><?php the_content(); ?></div>
    </section>
<?php endif; ?>

<section class="wrap section provider-coverage">
    <div class="section-heading">
        <span class="icon-tile"><?php echo dvsl_icon('pin'); ?></span>
        <h2>Khu vực hỗ trợ lắp đặt <?php echo esc_html($provider_name); ?></h2>
        <?php dvsl_coverage(dvsl_meta('coverage', $page_id)); ?>
        <?php $area_index = dvsl_area_root_link($provider_slug); if ($area_index) : ?>
            <a class="text-link" href="<?php echo esc_url($area_index); ?>">Xem danh sách khu vực <?php echo dvsl_icon('arrow'); ?></a>
        <?php endif; ?>
    </div>
    <a class="button button-outline" <?php dvsl_consult_link_attrs('#tu-van', true); ?>>Hỏi về khu vực lắp đặt <?php echo dvsl_icon('arrow'); ?></a>
</section>
