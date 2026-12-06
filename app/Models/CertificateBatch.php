<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CertificateBatch extends Model
{
    protected $fillable = [
        'user_id',
        'template',
        'document_code',
        'organizer_code',
        'organization_name',
        'event_name',
        'event_date',
        'description',
        'signer_name',
        'signer_position',
        'signature_path',
        'organization_logos',
    ];

    protected $casts = [
        'event_date' => 'date',
        'organization_logos' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }
}