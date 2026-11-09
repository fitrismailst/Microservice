<?php

namespace App\Policies;

use App\Models\Ormawa;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class OrmawaPolicy
{
    use HandlesAuthorization;

    /**
     * Pre-authorization check: Admin memiliki hak akses penuh (bypass).
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole(
            User::ROLE_MAHASISWA,
            User::ROLE_ADMIN,
            User::ROLE_PEMBINA,
            User::ROLE_DPM_F,
            User::ROLE_DEKAN,
            User::ROLE_BAUAK,
            User::ROLE_ORMAWA,
        );
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Ormawa $ormawa): bool
    {
        return $user->hasRole(
            User::ROLE_MAHASISWA,
            User::ROLE_ADMIN,
            User::ROLE_PEMBINA,
            User::ROLE_DPM_F,
            User::ROLE_DEKAN,
            User::ROLE_BAUAK,
            User::ROLE_ORMAWA,
        );
    }

    /**
     * Determine whether the user can create models.
     * Hanya Admin dan BAUAK yang dapat mendaftarkan/membuat Ormawa baru.
     */
    public function create(User $user): bool
    {
        return $user->hasRole(User::ROLE_ADMIN, User::ROLE_BAUAK);
    }

    /**
     * Determine whether the user can update the model.
     * Admin dan BAUAK dapat mengupdate semua Ormawa.
     * Mahasiswa/Pengurus dan Pembina hanya dapat mengupdate data ormawa tempat mereka bernaung.
     */
    public function update(User $user, Ormawa $ormawa): bool
    {
        if ($user->hasRole(User::ROLE_ADMIN, User::ROLE_BAUAK)) {
            return true;
        }

        if ($user->hasRole(User::ROLE_MAHASISWA, User::ROLE_PEMBINA, User::ROLE_ORMAWA)) {
            return (int) $user->ormawa_id === (int) $ormawa->id;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     * Hanya Admin yang berhak menghapus data Ormawa.
     */
    public function delete(User $user, Ormawa $ormawa): bool
    {
        return $user->hasRole(User::ROLE_ADMIN);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Ormawa $ormawa): bool
    {
        return $user->hasRole(User::ROLE_ADMIN);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Ormawa $ormawa): bool
    {
        return $user->hasRole(User::ROLE_ADMIN);
    }
}
