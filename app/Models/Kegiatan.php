<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kegiatan extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'DRAFT';
    public const STATUS_REVIEW_PEMBINA = 'REVIEW_PEMBINA';
    public const STATUS_REVIEW_DPM = 'REVIEW_DPM';
    public const STATUS_REVIEW_DEKAN = 'REVIEW_DEKAN';
    public const STATUS_APPROVED_FAKULTAS = 'APPROVED_FAKULTAS';
    public const STATUS_REVISI = 'REVISI';
    public const STATUS_SUBMITTED_TO_BAUAK = 'SUBMITTED_TO_BAUAK';

    /**
     * Nama tabel yang terhubung dengan model ini.
     *
     * @var string
     */
    protected $table = 'kegiatans';

    /**
     * Atribut yang dapat diisi secara mass-assignment.
     *
     * @var list<string>
     */
    protected $fillable = [
        'ormawa_id',
        'user_id',
        'nama_kegiatan',
        'tanggal_pelaksanaan',
        'deskripsi',
        'file_proposal',
        'file_rab',
        'status',
    ];

    /**
     * Atribut yang harus di-cast ke tipe data tertentu.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_pelaksanaan' => 'date',
        ];
    }

    /**
     * Relasi ke Ormawa pemilik kegiatan.
     *
     * @return BelongsTo<Ormawa, $this>
     */
    public function ormawa(): BelongsTo
    {
        return $this->belongsTo(Ormawa::class, 'ormawa_id');
    }

    /**
     * Relasi ke User (Pengurus) yang mengajukan kegiatan.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke riwayat log proses kegiatan (KegiatanLog).
     *
     * @return HasMany<KegiatanLog, $this>
     */
    public function logs(): HasMany
    {
        return $this->hasMany(KegiatanLog::class, 'kegiatan_id');
    }
}
