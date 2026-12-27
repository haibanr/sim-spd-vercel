<?php

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$requestPath = is_string($requestPath) ? rawurldecode($requestPath) : '/';
$publicRoot = realpath(__DIR__.'/public');

if ($requestPath !== '/' && $publicRoot !== false) {
    $publicPath = realpath($publicRoot.DIRECTORY_SEPARATOR.ltrim($requestPath, '/\\'));

    if (
        $publicPath !== false
        && str_starts_with($publicPath, $publicRoot.DIRECTORY_SEPARATOR)
        && is_file($publicPath)
    ) {
        return false;
    }
}

if (preg_match('#\Astorage/images/([a-zA-Z0-9][a-zA-Z0-9._-]*)\z#', ltrim($requestPath, '/'), $matches) === 1) {
    $imageDirectory = realpath(__DIR__.'/storage/app/public/images');

    if ($imageDirectory !== false) {
        $imagePath = realpath($imageDirectory.DIRECTORY_SEPARATOR.$matches[1]);

        if (
            $imagePath !== false
            && str_starts_with($imagePath, $imageDirectory.DIRECTORY_SEPARATOR)
            && is_file($imagePath)
        ) {
            $contentType = match (strtolower(pathinfo($imagePath, PATHINFO_EXTENSION))) {
                'jpg', 'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'webp' => 'image/webp',
                default => 'application/octet-stream',
            };

            header('Content-Type: '.$contentType);
            header('Content-Length: '.(string) filesize($imagePath));
            readfile($imagePath);

            return true;
        }
    }
}

require __DIR__.'/public/index.php';
