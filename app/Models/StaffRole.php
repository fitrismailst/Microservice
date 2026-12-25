<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StaffRole extends Model
{
    protected $connection = 'mysql';

    protected $fillable = [
        'id_penduduk',
        'nama_cache',
        'role',
        'id_fakultas',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function ormawas(): HasMany
    {
        return $this->hasMany(Ormawa::class, 'pembina_id');
    }

    public function verifiedSks(): HasMany
    {
        return $this->hasMany(SkVerification::class, 'verified_by');
    }

    public function approvalLogs(): HasMany
    {
        return $this->hasMany(ApprovalLog::class, 'actor_id');
    }
}
