<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartnerProfile extends Model
{
    protected $fillable = [
        'partner_id',
        'core_services',
        'target_experience',
        'staff_count',
        'partnership_category',
        'proposed_contribution',
        'geographic_coverage',
        'csr_track_record',
        'conflict_of_interest',
    ];

    protected $casts = [
        'core_services' => 'array',
        'geographic_coverage' => 'array',
    ];

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }
}