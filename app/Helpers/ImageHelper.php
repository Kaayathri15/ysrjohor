<?php

if (!function_exists('optimized_image')) {
    /**
     * Generate optimized image HTML with lazy loading, WebP support, and responsive images
     *
     * @param string $path Image path (relative to public/assets)
     * @param string $alt Alt text
     * @param array $attributes Additional HTML attributes
     * @param bool $lazy Whether to use lazy loading (default: true for below-fold images)
     * @return string
     */
    function optimized_image(string $path, string $alt = '', array $attributes = [], bool $lazy = true): string
    {
        $basePath = asset('assets/' . ltrim($path, '/'));
        $webpPath = preg_replace('/\.(jpg|jpeg|png)$/i', '.webp', $basePath);
        
        // Check if WebP version exists (in production, you'd check file system)
        // For now, we'll use the original format
        $hasWebP = false; // Set to true if WebP conversion is implemented
        
        $defaultAttributes = [
            'alt' => $alt,
            'loading' => $lazy ? 'lazy' : 'eager',
            'decoding' => 'async',
        ];
        
        // Merge attributes
        $attributes = array_merge($defaultAttributes, $attributes);
        
        // Build attributes string
        $attrString = '';
        foreach ($attributes as $key => $value) {
            if ($value !== null && $value !== false) {
                $attrString .= ' ' . htmlspecialchars($key) . '="' . htmlspecialchars($value) . '"';
            }
        }
        
        // Generate picture element with WebP support if available
        if ($hasWebP) {
            return '<picture>' .
                '<source srcset="' . htmlspecialchars($webpPath) . '" type="image/webp">' .
                '<img src="' . htmlspecialchars($basePath) . '"' . $attrString . '>' .
                '</picture>';
        }
        
        // Fallback to regular img tag
        return '<img src="' . htmlspecialchars($basePath) . '"' . $attrString . '>';
    }
}



