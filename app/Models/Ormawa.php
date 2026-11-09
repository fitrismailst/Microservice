<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Ormawa extends Model
{
    public const STATUS_NONAKTIF = 'nonaktif';

    public const STATUS_AKTIF = 'aktif';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'ormawa';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama_ormawa',
        'singkatan',
        'jenis',
        'deskripsi',
        'email',
        'logo',
        'status',
        'masa_aktif_berakhir',
    ];

    /**
     * Get the attributes that should be cast.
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
     * Akun user yang terhubung ke ormawa (pengurus & pembina).
     *
     * @return HasMany<User, $this>
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'ormawa_id');
    }

    /**
     * Riwayat pengajuan aktivasi ormawa.
     *
     * @return HasMany<PengajuanAktivasi, $this>
     */
    public function pengajuanAktivasi(): HasMany
    {
        return $this->hasMany(PengajuanAktivasi::class, 'ormawa_id');
    }

    /**
     * Pengajuan aktivasi terbaru milik ormawa.
     *
     * @return HasOne<PengajuanAktivasi, $this>
     */
    public function pengajuanAktivasiTerbaru(): HasOne
    {
        return $this->hasOne(PengajuanAktivasi::class, 'ormawa_id')->latestOfMany();
    }

    /**
     * Daftar pengajuan kegiatan milik ormawa.
     *
     * @return HasMany<PengajuanKegiatan, $this>
     */
    public function pengajuanKegiatan(): HasMany
    {
        return $this->hasMany(PengajuanKegiatan::class, 'ormawa_id');
    }

    /**
     * Determine whether the ormawa is currently active.
     */
    public function isAktif(): bool
    {
        return $this->status === self::STATUS_AKTIF;
    }
}
