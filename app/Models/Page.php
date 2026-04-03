<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'excerpt',
        'featured_image',
        'type',
        'status',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'is_homepage',
        'show_in_menu',
        'sort_order',
    ];

    protected $casts = [
        'meta_keywords' => 'array',
        'is_homepage' => 'boolean',
        'show_in_menu' => 'boolean',
    ];

    /**
     * Scope a query to only include published pages.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope a query to only include pages that should be shown in menu.
     */
    public function scopeInMenu($query)
    {
        return $query->where('show_in_menu', true);
    }
}
