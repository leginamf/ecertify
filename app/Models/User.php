<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'free_certificates_used',
        'free_quota_limit',
        'paid_quota',
        'is_subscribed',
        'organization_name',
        'organization_address',
        'organization_logo_path',
        'organization_logos',
        'default_signer_name',
        'default_signer_position',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'organization_logos' => 'array',
            'is_subscribed' => 'boolean',
        ];
    }

    /**
     * Return 4 normalized logo slots (1..4) for this user.
     *
     * @return array<int, string|null>
     */
    public function resolvedOrganizationLogos(): array
    {
        $saved = is_array($this->organization_logos) ? $this->organization_logos : [];
        $slots = [
            1 => $saved[1] ?? $saved['1'] ?? $saved[0] ?? null,
            2 => $saved[2] ?? $saved['2'] ?? null,
            3 => $saved[3] ?? $saved['3'] ?? null,
            4 => $saved[4] ?? $saved['4'] ?? null,
        ];

        if (empty($slots[1]) && !empty($this->organization_logo_path)) {
            $slots[1] = $this->organization_logo_path;
        }

        return $slots;
    }

    public function certificateBatches(): HasMany
    {
        return $this->hasMany(CertificateBatch::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }
}
