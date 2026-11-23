<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Organization extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
    ];

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'organization_id');
    }
    public function organization()
    {
    return $this->belongsTo(Organization::class, 'organization_id');
    }
}