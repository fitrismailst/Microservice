<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proposal extends Model
{
    protected $connection = 'mysql';

    protected $fillable = [
        'ormawa_id',
        'nim_pengaju',
        'judul_kegiatan',
        'deskripsi',
        'tanggal_pelaksanaan',
        'anggaran',
        'file_proposal_path',
        'file_pembina_signed_path',
        'file_final_path',
        'status',
    ];

    protected $casts = [
        'tanggal_pelaksanaan' => 'date',
        'anggaran' => 'decimal:2',
    ];

    public function ormawa(): BelongsTo
    {
        return $this->belongsTo(Ormawa::class);
    }

    public function pengaju(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nim_pengaju', 'identifier');
    }

    public function approvalLogs(): HasMany
    {
        return $this->hasMany(ApprovalLog::class);
    }
}
