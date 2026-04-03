<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VolunteerPreference extends Model
{
    protected $fillable = [
        'volunteer_id',
        'areas_of_interest',
        'other_interests',
        'skills',
        'other_skills',
        'status',
    ];

    protected $casts = [
        'areas_of_interest' => 'array',
        'skills' => 'array',
    ];

    public function volunteer(): BelongsTo
    {
        return $this->belongsTo(Volunteer::class);
    }
}