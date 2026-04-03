<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartnerDocument extends Model
{
    protected $fillable = [
        'partner_id',
        'profile_document_path',
        'ssm_document_path',
        'audit_document_path',
        'authorized_signatory',
        'pdpa_consent',
        'status',
    ];

    protected $casts = [
        'authorized_signatory' => 'boolean',
        'pdpa_consent' => 'boolean',
    ];

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }
}