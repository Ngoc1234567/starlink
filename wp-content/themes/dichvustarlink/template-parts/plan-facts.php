<?php
$id = (int) ($args['id'] ?? get_the_ID());
$facts = ['download_mbps' => 'Tải xuống', 'upload_mbps' => 'Tải lên', 'equipment' => 'Thiết bị', 'promotion' => 'Ưu đãi', 'conditions' => 'Điều kiện'];
?>
<dl class="plan-facts">
    <?php foreach ($facts as $key => $label) :
        $value = dvsl_meta($key, $id);
        if ($value === '') continue; ?>
        <div><dt><?php echo esc_html($label); ?></dt><dd><?php echo nl2br(esc_html($value . (substr($key, -5) === '_mbps' ? ' Mbps' : ''))); ?></dd></div>
    <?php endforeach; ?>
</dl>
<?php dvsl_list(dvsl_meta('benefits', $id)); ?>