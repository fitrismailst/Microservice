<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class LogRevisi extends Model
{
    public const STATUS_MENUNGGU_PERBAIKAN = 'menunggu_perbaikan';

    public const STATUS_SUDAH_DIPERBAIKI = 'sudah_diperbaiki';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'log_revisi';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'revisable_type',
        'revisable_id',
        'user_id',
        'catatan',
        'status',
        'diperbaiki_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'diperbaiki_at' => 'datetime',
        ];
    }

    /**
     * Pengajuan yang direvisi (PengajuanKegiatan atau PengajuanAktivasi).
     *
     * @return MorphTo<Model, $this>
     */
    public function revisable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * User (reviewer) yang memberikan catatan revisi.
     *
     * @return BelongsTo<User, $this>
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
