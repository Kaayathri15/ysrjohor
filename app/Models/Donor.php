<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donor extends Model
{
    use Notifiable;
    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'country',
        'postal_code',
        'date_of_birth',
        'gender',
        'occupation',
        'company',
        'notes',
        'profile_photo',
        'is_anonymous',
        'is_active',
        'email_opt_in',
        'sms_opt_in',
        'communication_preferences',
        'total_donated',
        'donation_count',
        'last_donation_at',
        'email_verified_at',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'is_anonymous' => 'boolean',
        'is_active' => 'boolean',
        'email_opt_in' => 'boolean',
        'sms_opt_in' => 'boolean',
        'communication_preferences' => 'array',
        'total_donated' => 'decimal:2',
        'last_donation_at' => 'datetime',
        'email_verified_at' => 'datetime',
    ];

    /**
     * Get the donations for the donor.
     */
    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    /**
     * The user account linked to this donor.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the donor's full name.
     */
    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    /**
     * Get the donor's display name (anonymous if preferred).
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->is_anonymous ? 'Anonymous Donor' : $this->full_name;
    }
}
