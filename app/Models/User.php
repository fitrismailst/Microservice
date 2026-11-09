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

    public const ROLE_ADMIN = 'admin';

    public const ROLE_PEMBINA = 'pembina';

    public const ROLE_DPM_F = 'dpm_f';

    public const ROLE_DEKAN = 'dekan';

    public const ROLE_BAUAK = 'bauak';

    public const ROLE_ORMAWA = 'ormawa';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'users';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'ormawa_id',
        'no_hp',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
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
     * Ormawa tempat user bernaung (untuk role ormawa / pembina / mahasiswa).
     *
     * @return BelongsTo<Ormawa, $this>
     */
    public function ormawa(): BelongsTo
    {
        return $this->belongsTo(Ormawa::class, 'ormawa_id');
    }

    /**
     * Pengajuan aktivasi yang diajukan oleh user.
     *
     * @return HasMany<PengajuanAktivasi, $this>
     */
    public function pengajuanAktivasi(): HasMany
    {
        return $this->hasMany(PengajuanAktivasi::class, 'user_id');
    }

    /**
     * Pengajuan kegiatan yang diajukan oleh user.
     *
     * @return HasMany<PengajuanKegiatan, $this>
     */
    public function pengajuanKegiatan(): HasMany
    {
        return $this->hasMany(PengajuanKegiatan::class, 'user_id');
    }

    /**
     * Pengajuan aktivasi yang diverifikasi oleh user (admin).
     *
     * @return HasMany<PengajuanAktivasi, $this>
     */
    public function verifikasiAktivasi(): HasMany
    {
        return $this->hasMany(PengajuanAktivasi::class, 'diverifikasi_oleh');
    }

    /**
     * Pengajuan kegiatan yang diverifikasi oleh user (admin / pembina).
     *
     * @return HasMany<PengajuanKegiatan, $this>
     */
    public function verifikasiKegiatan(): HasMany
    {
        return $this->hasMany(PengajuanKegiatan::class, 'diverifikasi_oleh');
    }

    /**
     * Catatan revisi yang dibuat oleh user (reviewer).
     *
     * @return HasMany<LogRevisi, $this>
     */
    public function logRevisi(): HasMany
    {
        return $this->hasMany(LogRevisi::class, 'user_id');
    }

    /**
     * Check whether the user has one of the specified roles (case-insensitive).
     *
     * @param  string  ...$roles
     */
    public function hasRole(string ...$roles): bool
    {
        $currentRole = strtolower($this->role ?? '');
        $allowedRoles = array_map('strtolower', $roles);

        if (in_array($currentRole, $allowedRoles, true)) {
            return true;
        }

        // Kompatibilitas: role 'ormawa' dan 'mahasiswa' dapat saling beririsan
        if ($currentRole === self::ROLE_ORMAWA && in_array(self::ROLE_MAHASISWA, $allowedRoles, true)) {
            return true;
        }

        if ($currentRole === self::ROLE_MAHASISWA && in_array(self::ROLE_ORMAWA, $allowedRoles, true)) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user has the mahasiswa role.
     */
    public function isMahasiswa(): bool
    {
        return $this->hasRole(self::ROLE_MAHASISWA, self::ROLE_ORMAWA);
    }

    /**
     * Determine whether the user has the admin role.
     */
    public function isAdmin(): bool
    {
        return $this->hasRole(self::ROLE_ADMIN);
    }

    /**
     * Determine whether the user has the pembina role.
     */
    public function isPembina(): bool
    {
        return $this->hasRole(self::ROLE_PEMBINA);
    }

    /**
     * Determine whether the user has the dpm_f role.
     */
    public function isDpmF(): bool
    {
        return $this->hasRole(self::ROLE_DPM_F);
    }

    /**
     * Determine whether the user has the dekan role.
     */
    public function isDekan(): bool
    {
        return $this->hasRole(self::ROLE_DEKAN);
    }

    /**
     * Determine whether the user has the bauak role.
     */
    public function isBauak(): bool
    {
        return $this->hasRole(self::ROLE_BAUAK);
    }

    /**
     * Determine whether the user has the ormawa role.
     */
    public function isOrmawa(): bool
    {
        return $this->hasRole(self::ROLE_ORMAWA, self::ROLE_MAHASISWA);
    }
}
