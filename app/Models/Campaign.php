<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Str;

class Campaign extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'short_description',
        'goal_amount',
        'current_amount',
        'featured_image',
        'gallery_images',
        'start_date',
        'end_date',
        'status',
        'is_featured',
        'is_urgent',
        'impact_description',
        'summary',
        'challenge',
        'challenge_image',
        'challenge_bullets',
        'challenge_extra_text',
        'target_beneficiaries',
        'campaign_type',
    ];

    protected $casts = [
        'goal_amount' => 'decimal:2',
        'current_amount' => 'decimal:2',
        'gallery_images' => 'array',
        'target_beneficiaries' => 'array',
        'challenge_bullets' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_featured' => 'boolean',
        'is_urgent' => 'boolean',
    ];

    /**
     * Get the donations for the campaign.
     */
    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    /**
     * Get the comments for the campaign.
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Get the donors for the campaign through donations.
     */
    public function donors()
    {
        return $this->hasManyThrough(Donor::class, Donation::class, 'campaign_id', 'id', 'id', 'donor_id');
    }

    /**
     * Get the progress percentage of the campaign.
     */
    public function getProgressPercentageAttribute(): float
    {
        if (!$this->goal_amount || $this->goal_amount <= 0) {
            return 0;
        }

        return min(100, ($this->current_amount / $this->goal_amount) * 100);
    }

    /**
     * Get the remaining amount needed for the campaign.
     */
    public function getRemainingAmountAttribute(): float
    {
        if (!$this->goal_amount) {
            return 0;
        }

        return max(0, $this->goal_amount - $this->current_amount);
    }

    /**
     * Automatically generate slug from name when setting the name attribute.
     */
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }
}
