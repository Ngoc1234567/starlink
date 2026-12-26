<?php
// Router for the PHP development server. Launch with -t .local/wordpress.
$root = realpath(__DIR__ . '/../.local/wordpress');
$uri = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
$file = realpath($root . $uri);
if ($file && strpos(str_replace('\\', '/', $file), str_replace('\\', '/', $root) . '/') === 0) {
    if (is_file($file)) {
        return false;
    }
    if (is_dir($file) && is_file($file . '/index.php')) {
        return false;
    }
}
require $root . '/index.php';
