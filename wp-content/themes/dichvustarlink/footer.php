</main>
<?php
$hotline = dvsl_option('hotline');
$zalo_url = esc_url(dvsl_option('zalo'), ['https']);
if ($hotline || $zalo_url) : ?>
    <aside class="floating-contact" aria-label="Liên hệ nhanh">
        <?php if ($zalo_url) : ?>
            <a class="floating-zalo" href="<?php echo $zalo_url; ?>" target="_blank" rel="noopener noreferrer">
                <span class="floating-icon" aria-hidden="true"><span class="floating-zalo-mark">Zalo</span></span>
                <span>Tư vấn Zalo</span>
            </a>
        <?php endif; ?>
        <?php if ($hotline) : ?>
            <a class="floating-call" href="<?php echo esc_url('tel:' . $hotline); ?>">
                <span class="floating-icon" aria-hidden="true"><?php echo dvsl_icon('phone'); ?></span>
                <span>Gọi ngay</span>
            </a>
        <?php endif; ?>
    </aside>
<?php endif; ?>
<footer class="site-footer">
    <div class="wrap footer-grid">
        <div>
            <a class="footer-brand" href="<?php echo esc_url(home_url('/')); ?>"><span class="brand-mark"><?php echo dvsl_icon('wifi'); ?></span><?php echo esc_html(dvsl_brand()); ?></a>
            <p><?php echo esc_html(get_bloginfo('description') ?: 'Tư vấn Internet cáp quang và Wi-Fi cho gia đình, cửa hàng và văn phòng.'); ?></p>
        </div>
        <div><h2>Dịch vụ</h2>
            <?php foreach (dvsl_routes() as $slug => $label) :
                $page = dvsl_page($slug);
                if (!$page || $page->post_status !== 'publish') continue; ?>
                <a href="<?php echo esc_url(get_permalink($page)); ?>"><?php echo esc_html($label); ?></a>
            <?php endforeach; ?>
            <?php if (dvsl_area_root_link('vnpt')) : ?><a href="<?php echo esc_url(dvsl_area_root_link('vnpt')); ?>">Khu vực VNPT</a><?php endif; ?>
            <?php if (get_post_type_archive_link('dvsl_plan')) : ?><a href="<?php echo esc_url(get_post_type_archive_link('dvsl_plan')); ?>">Kho gói cước</a><?php endif; ?>
            <a <?php dvsl_consult_link_attrs(dvsl_page_link('lien-he')); ?>>Liên hệ tư vấn</a>
        </div>
        <div><h2>Kiến thức</h2>
            <?php foreach (dvsl_site_categories() as $slug) :
                $term = get_category_by_slug($slug);
                if (!$term) continue; ?>
                <a href="<?php echo esc_url(get_category_link($term)); ?>"><?php echo esc_html($term->name); ?></a>
            <?php endforeach; ?>
        </div>
        <div><h2>Hỗ trợ</h2><?php dvsl_contact_channels(true); ?>
            <?php foreach ([
                'gioi-thieu' => 'Giới thiệu', 'huong-dan-dang-ky' => 'Hướng dẫn đăng ký', 'chinh-sach-bao-mat' => 'Bảo mật',
                'chinh-sach-thanh-toan' => 'Thanh toán', 'dieu-khoan-su-dung' => 'Điều khoản sử dụng', 'lien-he' => 'Liên hệ',
            ] as $slug => $label) : $page = dvsl_page($slug); ?>
                <?php if ($page && $page->post_status === 'publish') : ?><a href="<?php echo esc_url(get_permalink($page)); ?>"><?php echo esc_html($label); ?></a><?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="wrap footer-bottom">
        <span>© <?php echo esc_html(wp_date('Y') . ' ' . dvsl_brand()); ?></span>
        <?php if (dvsl_privacy_link()) : ?><a href="<?php echo esc_url(dvsl_privacy_link()); ?>">Chính sách riêng tư</a><?php endif; ?>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
