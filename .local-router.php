<?php
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
$asset = realpath(__DIR__ . $path);
$public = realpath(__DIR__ . '/public') . DIRECTORY_SEPARATOR;
if ($asset && is_file($asset) && str_starts_with($asset, $public)) {
    return false;
}
require __DIR__ . '/index.php';
