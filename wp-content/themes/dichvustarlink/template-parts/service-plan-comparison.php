<?php $has_sample = false; ?>
<div class="section-heading"><h2 id="service-plan-comparison"><?php echo esc_html($args['title'] ?? 'So sánh gói cước Viettel'); ?></h2></div>
<div class="surface service-plan-table" role="region" aria-labelledby="service-plan-comparison" tabindex="0">
    <table>
        <thead>
            <tr><th scope="col">Gói cước</th><th scope="col">Tốc độ tải xuống</th><th scope="col">Thiết bị</th><th scope="col">Cước tháng</th></tr>
        </thead>
        <tbody>
            <?php if (!$args['plans']) : ?><tr><td colspan="4">Thông tin gói cước đang được cập nhật. Vui lòng liên hệ tư vấn.</td></tr><?php endif; ?>
            <?php foreach ($args['plans'] as $plan) : ?>
                <?php
                $sample = (bool) dvsl_meta('_dvsl_sample', $plan->ID);
                $has_sample = $has_sample || $sample;
                $speed = dvsl_meta('download_mbps', $plan->ID);
                ?>
                <tr>
                    <th scope="row">
                        <a href="<?php echo esc_url(get_permalink($plan)); ?>"><?php echo esc_html(get_the_title($plan)); ?></a>
                        <?php if ($sample) : ?><small>Minh họa</small><?php endif; ?>
                    </th>
                    <td><?php echo esc_html(is_numeric($speed) && $speed > 0 ? $speed . ' Mbps' : 'Chưa có thông số'); ?></td>
                    <td><?php echo esc_html(dvsl_meta('equipment', $plan->ID) ?: 'Liên hệ'); ?></td>
                    <td><?php echo esc_html(dvsl_plan_price($plan->ID) ?: 'Liên hệ'); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php if ($has_sample) : ?><p class="service-plan-note">Các dòng ghi “Minh họa” dùng để tham khảo. Hãy xác nhận cước, tốc độ và thiết bị theo địa chỉ lắp đặt.</p><?php endif; ?>
