<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Volunteer extends Model
{
    protected $fillable = [
        'name',
        'email',
        'gender',
        'phone_no',
        'availability',
        'address_1',
        'address_2',
        'postcode',
        'district',
        'has_physical_disability',
        'disability_details',
        'employment_status',
        'other_employment_status',
        'job_title',
        'company',
        'emergency_name',
        'emergency_phone',
        'emergency_relationship',
        'status',
    ];

    protected $casts = [
        'has_physical_disability' => 'boolean',
    ];

    public function preference(): HasOne
    {
        return $this->hasOne(VolunteerPreference::class);
    }
}