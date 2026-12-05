<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_MAHASISWA = 'mahasiswa';
    public const ROLE_PENGURUS = 'pengurus';
    public const ROLE_ADMIN = 'admin';
    public const ROLE_PEMBINA = 'pembina';
    public const ROLE_DPM = 'dpm';
    public const ROLE_DEKAN = 'dekan';

    /**
     * Nama tabel yang terhubung dengan model ini.
     *
     * @var string
     */
    protected $table = 'users';

    /**
     * Atribut yang dapat diisi secara mass-assignment.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'nim',
        'password',
        'role',
        'ormawa_id',
        'no_hp',
    ];

    /**
     * Atribut yang disembunyikan saat serialisasi array / JSON.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Atribut yang harus di-cast ke tipe data tertentu.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi ke Ormawa tempat pengurus/anggota bernaung.
     *
     * @return BelongsTo<Ormawa, $this>
     */
    public function ormawa(): BelongsTo
    {
        return $this->belongsTo(Ormawa::class, 'ormawa_id');
    }

    /**
     * Relasi ke daftar pengajuan aktivasi akun yang diajukan oleh user ini.
     *
     * @return HasMany<PengajuanAktivasi, $this>
     */
    public function pengajuanAktivasi(): HasMany
    {
        return $this->hasMany(PengajuanAktivasi::class, 'user_id');
    }

    /**
     * Helper untuk memeriksa apakah user memiliki salah satu dari role yang ditentukan.
     */
    public function hasRole(string ...$roles): bool
    {
        return in_array(strtolower($this->role ?? ''), array_map('strtolower', $roles), true);
    }

    /**
     * Cek apakah user adalah Mahasiswa.
     */
    public function isMahasiswa(): bool
    {
        return $this->role === self::ROLE_MAHASISWA;
    }

    /**
     * Cek apakah user adalah Pengurus Ormawa.
     */
    public function isPengurus(): bool
    {
        return $this->role === self::ROLE_PENGURUS;
    }

    /**
     * Cek apakah user adalah Admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Cek apakah user adalah Pembina.
     */
    public function isPembina(): bool
    {
        return $this->role === self::ROLE_PEMBINA;
    }

    /**
     * Cek apakah user adalah DPM (Dewan Perwakilan Mahasiswa).
     */
    public function isDpm(): bool
    {
        return $this->role === self::ROLE_DPM;
    }

    /**
     * Cek apakah user adalah Dekan.
     */
    public function isDekan(): bool
    {
        return $this->role === self::ROLE_DEKAN;
    }
}
