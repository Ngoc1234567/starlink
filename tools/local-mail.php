<?php
/**
 * Plugin Name: dichvustarlink Local Mailpit
 * Description: Gửi toàn bộ email WordPress cục bộ đến Mailpit.
 */
defined('ABSPATH') || exit;
if (!in_array(wp_get_environment_type(), ['local', 'development'], true)) {
    return;
}
add_action('phpmailer_init', function ($mail) {
    $mail->isSMTP();
    $mail->Host = getenv('DVSL_SMTP_HOST') ?: '127.0.0.1';
    $mail->Port = 1025;
    $mail->SMTPAuth = false;
    $mail->SMTPSecure = '';
    $mail->SMTPAutoTLS = false;
    $mail->Timeout = 3;
}, PHP_INT_MAX);
