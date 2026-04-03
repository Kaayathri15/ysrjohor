<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Partner extends Model
{
    protected $fillable = [
        'agency_name',
        'ssm_number',
        'organization_type',
        'years_in_operation',
        'office_address',
        'website_url',
        'contact_person',
        'contact_phone',
        'contact_email',
    ];

    public function profile(): HasOne
    {
        return $this->hasOne(PartnerProfile::class);
    }

    public function documents(): HasOne
    {
        return $this->hasOne(PartnerDocument::class);
    }
}