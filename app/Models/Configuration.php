<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Configuration extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
        'description',
    ];

    protected $casts = [
        'value' => 'string',
    ];

    /**
     * Get a configuration value by key with caching
     */
    public static function get($key, $default = null)
    {
        $cacheKey = "config.{$key}";
        
        return Cache::remember($cacheKey, 3600, function () use ($key, $default) {
            $config = static::where('key', $key)->first();
            
            if (!$config) {
                return $default;
            }

            // Cast value based on type
            switch ($config->type) {
                case 'boolean':
                    return filter_var($config->value, FILTER_VALIDATE_BOOLEAN);
                case 'number':
                    return is_numeric($config->value) ? (float) $config->value : $default;
                case 'json':
                    return json_decode($config->value, true) ?? $default;
                default:
                    return $config->value;
            }
        });
    }

    /**
     * Set a configuration value
     */
    public static function set($key, $value, $type = 'string', $description = null)
    {
        $config = static::updateOrCreate(
            ['key' => $key],
            [
                'value' => is_array($value) ? json_encode($value) : (string) $value,
                'type' => $type,
                'description' => $description,
            ]
        );

        // Clear cache
        Cache::forget("config.{$key}");

        return $config;
    }

    /**
     * Get all configurations as key-value pairs
     */
    public static function getAll()
    {
        return Cache::remember('config.all', 3600, function () {
            return static::pluck('value', 'key')->toArray();
        });
    }

    /**
     * Clear all configuration cache
     */
    public static function clearCache()
    {
        $keys = static::pluck('key');
        foreach ($keys as $key) {
            Cache::forget("config.{$key}");
        }
        Cache::forget('config.all');
    }
}