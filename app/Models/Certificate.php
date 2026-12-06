<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificate extends Model
{
    protected $fillable = [
        'certificate_batch_id',
        'user_id',
        'certificate_number',
        'verification_code',
        'recipient_name',
        'institution',
        'custom_data',
        'download_count',
    ];

    protected $casts = [
        'custom_data' => 'array',
    ];

    /**
     * Merge batch-level certificate metadata with any per-certificate overrides.
     *
     * @return array<string, mixed>
     */
    public function resolvedBatchData(): array
    {
        $batch = $this->batch;
        $overrides = is_array($this->custom_data) ? $this->custom_data : [];

        $base = [
            'organization_name' => $batch?->organization_name,
            'event_name' => $batch?->event_name,
            'event_date' => optional($batch?->event_date)->format('Y-m-d'),
            'description' => $batch?->description,
            'signer_name' => $batch?->signer_name,
            'signer_position' => $batch?->signer_position,
            'template' => $batch?->template ?? 'elegant-gold',
        ];

        foreach (['organization_name', 'event_name', 'event_date', 'description', 'signer_name', 'signer_position'] as $key) {
            if (array_key_exists($key, $overrides)) {
                $base[$key] = $overrides[$key];
            }
        }

        return $base;
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(CertificateBatch::class, 'certificate_batch_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}