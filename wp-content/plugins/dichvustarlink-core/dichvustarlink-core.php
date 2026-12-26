<?php
/**
 * Plugin Name: dichvustarlink Core
 * Description: Gói cước, giải pháp, cấu hình liên hệ và tích hợp form.
 * Version: 1.0.0
 * Requires PHP: 7.4
 * Requires at least: 6.6
 */
defined('ABSPATH') || exit;

require __DIR__ . '/inc/content.php';
require __DIR__ . '/inc/settings.php';
require __DIR__ . '/inc/fields.php';
require __DIR__ . '/inc/forms.php';

register_activation_hook(__FILE__, function () {
    dvsl_register_content();
    flush_rewrite_rules();
});

if (defined('WP_CLI') && WP_CLI) {
    require __DIR__ . '/inc/seed.php';
}
