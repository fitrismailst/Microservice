<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ormawa extends Model
{
    protected $fillable = [
        'nama_ormawa',
        'singkatan',
        'id_fakultas',
        'pembina_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function pembina(): BelongsTo
    {
        return $this->belongsTo(StaffRole::class, 'pembina_id');
    }

    public function skVerifications(): HasMany
    {
        return $this->hasMany(SkVerification::class);
    }

    public function proposals(): HasMany
    {
        return $this->hasMany(Proposal::class);
    }
}
