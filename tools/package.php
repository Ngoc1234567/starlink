<?php
if (PHP_SAPI !== 'cli') {
    exit;
}

$root = dirname(__DIR__);
$output = $root . '/dist';
if (!is_dir($output) && !mkdir($output, 0775, true)) {
    throw new RuntimeException('Không tạo được thư mục dist.');
}

$sources = [
    'dichvustarlink' => 'wp-content/themes',
    'dichvustarlink-core' => 'wp-content/plugins',
];

foreach ($sources as $name => $parent) {
    $source = $root . '/' . $parent;
    $destination = $output . '/' . $name . '.zip';
    $temporary = $destination . '.tmp';
    $zip = new ZipArchive();
    if ($zip->open($temporary, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
        throw new RuntimeException("Không tạo được ZIP cho $name.");
    }
    try {
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(
            $source . '/' . $name,
            FilesystemIterator::SKIP_DOTS
        ));
        foreach ($files as $file) {
            if (!$file->isFile() || $file->isLink()) {
                continue;
            }
            $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($source) + 1));
            if (!$zip->addFile($file->getPathname(), $relative)) {
                throw new RuntimeException("Không thêm được $relative vào ZIP.");
            }
        }
        if (!$zip->close() || !rename($temporary, $destination)) {
            throw new RuntimeException("Không hoàn tất được ZIP cho $name.");
        }
        echo $destination, PHP_EOL;
    } finally {
        if (is_file($temporary)) {
            unlink($temporary);
        }
    }
}
