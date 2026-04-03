<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadershipProfile extends Model
{
    protected $fillable = [
        'name',
        'title',
        'position',
        'bio',
        'photo',
        'email',
        'phone',
        'linkedin',
        'twitter',
        'type',
        'sort_order',
        'is_active',
        'achievements',
        'education',
        'experience',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Scope a query to only include active profiles.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include profiles of a specific type.
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }
}
