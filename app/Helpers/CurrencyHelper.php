<?php

namespace App\Helpers;

use App\Models\Configuration;

class CurrencyHelper
{
    /**
     * Get the current currency symbol
     */
    public static function symbol(): string
    {
        return Configuration::get('currency_symbol', 'RM');
    }

    /**
     * Format an amount with the current currency symbol
     */
    public static function format($amount, int $decimals = 2): string
    {
        $symbol = self::symbol();
        $amount = $amount ?? 0;
        return $symbol . ' ' . number_format((float) $amount, $decimals);
    }

    /**
     * Format an amount with the current currency symbol (no decimals)
     */
    public static function formatNoDecimals($amount): string
    {
        $symbol = self::symbol();
        $amount = $amount ?? 0;
        return $symbol . ' ' . number_format((float) $amount, 0);
    }

    /**
     * Get currency symbol for use in forms and labels
     */
    public static function symbolForLabel(): string
    {
        $symbol = self::symbol();
        return "({$symbol})";
    }

    /**
     * Get all available currency symbols
     */
    public static function getAvailableSymbols(): array
    {
        return [
            'RM' => 'Malaysian Ringgit',
            '$' => 'US Dollar',
            '€' => 'Euro',
            '£' => 'British Pound',
            '¥' => 'Japanese Yen',
            '₹' => 'Indian Rupee',
            '₽' => 'Russian Ruble',
            '₩' => 'South Korean Won',
            '₪' => 'Israeli Shekel',
            '₦' => 'Nigerian Naira',
            '₱' => 'Philippine Peso',
            '₨' => 'Pakistani Rupee',
            '₫' => 'Vietnamese Dong',
            '₴' => 'Ukrainian Hryvnia',
            '₸' => 'Kazakhstani Tenge',
        ];
    }
}
