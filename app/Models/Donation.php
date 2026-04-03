<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Donation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'donor_id',
        'campaign_id',
        'amount',
        'fee_amount',
        'total_amount',
        'type',
        'donation_type',
        'recurring_frequency',
        'recurring_start_date',
        'recurring_end_date',
        'recurring_installments',
        'recurring_reference',
        'recurring_token',
        'recurring_status',
        'next_recurring_date',
        'recurring_details',
        'status',
        'payment_method',
        'payment_reference',
        'receipt_number',
        'fee_recovery',
        'is_anonymous',
        'donor_message',
        'admin_notes',
        'payment_details',
        'payment_slip_path',
        'processed_at',
        'refunded_at',
        'refund_reason',
        'parent_id',
        'current_recurrence',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'fee_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'fee_recovery' => 'boolean',
        'is_anonymous' => 'boolean',
        'payment_details' => 'array',
        'recurring_details' => 'array',
        'recurring_start_date' => 'date',
        'recurring_end_date' => 'date',
        'next_recurring_date' => 'datetime',
        'processed_at' => 'datetime',
        'refunded_at' => 'datetime',
        'current_recurrence' => 'integer',
    ];

    /**
     * Get the donor that owns the donation.
     */
    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }

    /**
     * Get the campaign that owns the donation.
     */
    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    /**
     * Get the parent donation (subscription) for this transaction.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Donation::class, 'parent_id');
    }

    /**
     * Get the child donations (transactions) for this subscription.
     */
    public function children(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Donation::class, 'parent_id');
    }

    /**
     * Generate a unique receipt number.
     */
    public static function generateReceiptNumber(): string
    {
        do {
            $receiptNumber = 'RCP-' . date('Y') . '-' . str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT);
        } while (self::where('receipt_number', $receiptNumber)->exists());

        return $receiptNumber;
    }

    /**
     * Check if the donation is completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if the donation is pending.
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if the donation is recurring.
     */
    public function isRecurring(): bool
    {
        return $this->donation_type === 'recurring';
    }

    /**
     * Check if the recurring donation is active.
     */
    public function isRecurringActive(): bool
    {
        return $this->isRecurring() && $this->recurring_status === 'active';
    }

    /**
     * Calculate next recurring date based on frequency.
     */
    public function calculateNextRecurringDate(): ?\Carbon\Carbon
    {
        if (!$this->isRecurring() || !$this->recurring_frequency) {
            return null;
        }

        $baseDate = $this->next_recurring_date ?? $this->recurring_start_date ?? now();

        switch ($this->recurring_frequency) {
            case 'monthly':
                return $baseDate->addMonth();
            case 'quarterly':
                return $baseDate->addMonths(3);
            case 'yearly':
                return $baseDate->addYear();
            default:
                return null;
        }
    }

    /**
     * Check if recurring donation should end based on installments or end date.
     */
    public function shouldEndRecurring(): bool
    {
        if (!$this->isRecurring()) {
            return false;
        }

        // Check if we have a specific end date
        if ($this->recurring_end_date && now()->gte($this->recurring_end_date)) {
            return true;
        }

        // Check if we have a specific number of installments
        if ($this->recurring_installments) {
            $completedInstallments = self::where('recurring_reference', $this->recurring_reference)
                ->where('status', 'completed')
                ->count();
            
            return $completedInstallments >= $this->recurring_installments;
        }

        return false;
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Ensure donor_id is always set before saving
        static::saving(function ($donation) {
            if (empty($donation->donor_id)) {
                throw new \Exception('Donation must be associated with a donor. donor_id cannot be null.');
            }
        });
    }
}
