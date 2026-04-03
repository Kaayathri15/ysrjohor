<?php

/**
 * Custom server router for Laravel
 * Adds cache headers for static assets when using php artisan serve
 * 
 * Usage: php -S localhost:8000 server.php
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Check if the request is for a static asset in public directory
$publicPath = __DIR__ . '/public';
$filePath = $publicPath . $uri;

if ($uri !== '/' && file_exists($filePath) && is_file($filePath)) {
    $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
    
    // Set appropriate MIME type
    $mimeTypes = [
        'css' => 'text/css',
        'js' => 'application/javascript',
        'json' => 'application/json',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
        'svg' => 'image/svg+xml',
        'ico' => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf' => 'font/ttf',
        'otf' => 'font/otf',
        'eot' => 'application/vnd.ms-fontobject',
        'pdf' => 'application/pdf',
        'mp4' => 'video/mp4',
        'webm' => 'video/webm',
        'mp3' => 'audio/mpeg',
        'ogg' => 'audio/ogg',
    ];
    
    $mimeType = $mimeTypes[$extension] ?? 'application/octet-stream';
    
    // Set cache headers based on file type
    if (in_array($extension, ['css', 'js'])) {
        // CSS and JavaScript - 1 year (immutable)
        header('Cache-Control: public, max-age=31536000, immutable');
        header('Expires: Thu, 31 Dec 2037 23:55:55 GMT');
    } elseif (in_array($extension, ['png', 'jpg', 'jpeg', 'gif', 'webp', 'svg', 'ico'])) {
        // Images - 1 year (immutable)
        header('Cache-Control: public, max-age=31536000, immutable');
        header('Expires: Thu, 31 Dec 2037 23:55:55 GMT');
    } elseif (in_array($extension, ['woff', 'woff2', 'ttf', 'otf', 'eot'])) {
        // Fonts - 1 year (immutable)
        header('Cache-Control: public, max-age=31536000, immutable');
        header('Expires: Thu, 31 Dec 2037 23:55:55 GMT');
    } elseif ($extension === 'pdf') {
        // PDFs - 1 week
        header('Cache-Control: public, max-age=604800');
    } elseif (in_array($extension, ['mp4', 'webm', 'mp3', 'ogg'])) {
        // Videos and audio - 1 month
        header('Cache-Control: public, max-age=2592000');
    } elseif ($extension === 'json') {
        // JSON files - 1 hour
        header('Cache-Control: public, max-age=3600');
    }
    
    // Add ETag header
    $etag = md5_file($filePath);
    header('ETag: "' . $etag . '"');
    
    // Handle If-None-Match for 304 Not Modified
    if (isset($_SERVER['HTTP_IF_NONE_MATCH']) && $_SERVER['HTTP_IF_NONE_MATCH'] === '"' . $etag . '"') {
        http_response_code(304);
        exit;
    }
    
    // Set content type and serve file
    header('Content-Type: ' . $mimeType);
    header('Content-Length: ' . filesize($filePath));
    readfile($filePath);
    exit;
}

// If file doesn't exist, let Laravel handle it
require __DIR__ . '/public/index.php';



