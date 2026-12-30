<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SkVerification extends Model
{
    protected $fillable = [
        'nim',
        'nim_sekretaris',
        'ormawa_id',
        'file_sk_path',
        'periode',
        'status',
        'verified_by',
        'catatan_admin',
        'verified_at',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    public function ormawa(): BelongsTo
    {
        return $this->belongsTo(Ormawa::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(StaffRole::class, 'verified_by');
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nim', 'identifier');
    }

    public function sekretaris(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nim_sekretaris', 'identifier');
    }
}
