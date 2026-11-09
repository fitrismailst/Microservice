<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class PengajuanKegiatan extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_DIAJUKAN = 'diajukan';

    public const STATUS_REVISI = 'revisi';

    public const STATUS_DISETUJUI = 'disetujui';

    public const STATUS_DITOLAK = 'ditolak';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'pengajuan_kegiatan';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'ormawa_id',
        'user_id',
        'nama_kegiatan',
        'deskripsi',
        'tempat',
        'tanggal_mulai',
        'tanggal_selesai',
        'anggaran',
        'file_proposal',
        'status',
        'diverifikasi_oleh',
        'diverifikasi_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'datetime',
            'tanggal_selesai' => 'datetime',
            'anggaran' => 'decimal:2',
            'diverifikasi_at' => 'datetime',
        ];
    }

    /**
     * Ormawa penyelenggara kegiatan.
     *
     * @return BelongsTo<Ormawa, $this>
     */
    public function ormawa(): BelongsTo
    {
        return $this->belongsTo(Ormawa::class, 'ormawa_id');
    }

    /**
     * User yang membuat pengajuan (pengaju).
     *
     * @return BelongsTo<User, $this>
     */
    public function pengaju(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * User yang memverifikasi pengajuan.
     *
     * @return BelongsTo<User, $this>
     */
    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    /**
     * Riwayat catatan revisi untuk pengajuan ini.
     *
     * @return MorphMany<LogRevisi, $this>
     */
    public function logRevisi(): MorphMany
    {
        return $this->morphMany(LogRevisi::class, 'revisable')->latest();
    }
}
