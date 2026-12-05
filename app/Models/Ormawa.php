<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Ormawa extends Model
{
    use HasFactory;

    public const STATUS_NONAKTIF = 'nonaktif';
    public const STATUS_AKTIF = 'aktif';

    /**
     * Nama tabel yang terhubung dengan model ini.
     *
     * @var string
     */
    protected $table = 'ormawa';

    /**
     * Atribut yang dapat diisi secara mass-assignment.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama_ormawa',
        'deskripsi',
        'singkatan',
        'jenis',
        'email',
        'logo',
        'status',
        'masa_aktif_berakhir',
    ];

    /**
     * Atribut yang harus di-cast ke tipe data tertentu.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'masa_aktif_berakhir' => 'date',
        ];
    }

    /**
     * Riwayat semua pengajuan aktivasi untuk ormawa ini.
     *
     * @return HasMany<PengajuanAktivasi, $this>
     */
    public function pengajuanAktivasi(): HasMany
    {
        return $this->hasMany(PengajuanAktivasi::class, 'ormawa_id');
    }

    /**
     * Pengajuan aktivasi terbaru dari ormawa ini.
     *
     * @return HasOne<PengajuanAktivasi, $this>
     */
    public function pengajuanAktivasiTerbaru(): HasOne
    {
        return $this->hasOne(PengajuanAktivasi::class, 'ormawa_id')->latestOfMany();
    }

    /**
     * Daftar user/pengurus yang terhubung ke ormawa ini.
     *
     * @return HasMany<User, $this>
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'ormawa_id');
    }

    /**
     * Cek apakah ormawa dalam status aktif.
     */
    public function isAktif(): bool
    {
        return $this->status === self::STATUS_AKTIF;
    }
}
