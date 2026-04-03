<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentMethod extends Model
{
    protected $fillable = [
        'code',
        'name',
        'category',
        'icon',
        'description',
        'fee_amount',
        'fee_type',
        'is_enabled',
        'display_order',
        'is_popular',
        'usage_count',
        'total_amount',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'is_popular' => 'boolean',
        'usage_count' => 'integer',
        'total_amount' => 'decimal:2',
        'display_order' => 'integer',
        'fee_amount' => 'decimal:4',
    ];

    /**
     * Get payments using this payment method
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'payment_method', 'code');
    }

    /**
     * Scope for enabled payment methods
     */
    public function scopeEnabled($query)
    {
        return $query->where('is_enabled', true);
    }

    /**
     * Scope for disabled payment methods
     */
    public function scopeDisabled($query)
    {
        return $query->where('is_enabled', false);
    }

    /**
     * Scope for popular payment methods
     */
    public function scopePopular($query)
    {
        return $query->where('is_popular', true);
    }

    /**
     * Scope by category
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Toggle enabled status
     */
    public function toggleStatus(): bool
    {
        $this->is_enabled = !$this->is_enabled;
        return $this->save();
    }

    /**
     * Increment usage statistics
     */
    public function incrementUsage($amount = 0): void
    {
        $this->increment('usage_count');
        if ($amount > 0) {
            $this->increment('total_amount', $amount);
        }
    }

    /**
     * Get category display name
     */
    public function getCategoryNameAttribute(): string
    {
        return config("payment_methods.categories.{$this->category}", ucfirst($this->category));
    }

    /**
     * Get formatted total amount
     */
    public function getFormattedTotalAmountAttribute(): string
    {
        return \App\Helpers\CurrencyHelper::format($this->total_amount);
    }

    /**
     * Check if method is available for use
     */
    public function isAvailable(): bool
    {
        return $this->is_enabled;
    }

    /**
     * Get enabled payment methods ordered by display
     */
    public static function getEnabled(): \Illuminate\Database\Eloquent\Collection
    {
        return static::enabled()
            ->orderBy('display_order')
            ->orderBy('name')
            ->get();
    }

    /**
     * Get enabled payment methods by category
     */
    public static function getEnabledByCategory(string $category): \Illuminate\Database\Eloquent\Collection
    {
        return static::enabled()
            ->byCategory($category)
            ->orderBy('display_order')
            ->orderBy('name')
            ->get();
    }

    /**
     * Get popular enabled payment methods
     */
    public static function getPopularEnabled(): \Illuminate\Database\Eloquent\Collection
    {
        return static::enabled()
            ->popular()
            ->orderBy('display_order')
            ->orderBy('name')
            ->get();
    }

    /**
     * Calculate fee for a given amount
     */
    public function calculateFee(float $amount): float
    {
        if (!$this->fee_type || !$this->fee_amount) {
            return 0;
        }

        if ($this->fee_type === 'percentage') {
            return ($amount * $this->fee_amount) / 100;
        } elseif ($this->fee_type === 'fixed') {
            return $this->fee_amount;
        }

        return 0;
    }

    /**
     * Get formatted fee description
     */
    public function getFeeDescriptionAttribute(): ?string
    {
        if (!$this->fee_type || !$this->fee_amount) {
            return null;
        }

        if ($this->fee_type === 'percentage') {
            return $this->fee_amount . '%';
        } elseif ($this->fee_type === 'fixed') {
            return \App\Helpers\CurrencyHelper::symbol() . ' ' . number_format($this->fee_amount, 2);
        }

        return null;
    }
}
