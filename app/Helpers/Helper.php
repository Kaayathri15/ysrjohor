<?php

namespace App\Helpers;

class Helper
{
    /**
     * Get application classes configuration
     */
    public static function appClasses()
    {
        return [
            'layout' => 'vertical',
            'navbarType' => 'navbar-sticky',
            'menuFixed' => 'layout-menu-fixed',
            'footerFixed' => 'layout-footer-fixed',
            'contentLayout' => 'compact',
            'hasCustomizer' => false,
            'theme' => 'light',
            'textDirection' => 'ltr',
            'skinName' => 'default',
            'semiDark' => false,
            'menuAttributes' => ['data-menu' => 'vertical-menu'],
        ];
    }

    /**
     * Update page configuration
     */
    public static function updatePageConfig($pageConfigs)
    {
        // This method can be used to update page-specific configurations
        return $pageConfigs;
    }

    /**
     * Generate primary color CSS
     */
    public static function generatePrimaryColorCSS($color)
    {
        return "
        :root {
            --bs-primary: {$color};
            --bs-primary-rgb: " . self::hexToRgb($color) . ";
        }
        ";
    }

    /**
     * Convert hex color to RGB
     */
    private static function hexToRgb($hex)
    {
        $hex = str_replace('#', '', $hex);
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        return "{$r}, {$g}, {$b}";
    }
}

