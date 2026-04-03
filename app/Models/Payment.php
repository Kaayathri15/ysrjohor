<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'reference',
        'amount',
        'customer_name',
        'customer_email',
        'customer_phone',
        'donation_id',
        'status',
        'payment_method',
        'transaction_id',
        'response_data',
        'completed_at',
        'is_recurring_charge',
        'billing_cycle_number',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'response_data' => 'array',
        'completed_at' => 'datetime',
        'is_recurring_charge' => 'boolean',
        'billing_cycle_number' => 'integer',
    ];

    /**
     * Get the donation that owns the payment.
     */
    public function donation(): BelongsTo
    {
        return $this->belongsTo(Donation::class);
    }

    /**
     * Scope for completed payments
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope for pending payments
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for failed payments
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    /**
     * Check if payment is completed
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if payment is pending
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if payment is failed
     */
    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }
}
