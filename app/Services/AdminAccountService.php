<?php

namespace App\Services;

use App\Models\StaffRole;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AdminAccountService
{
    public function getAll(?string $search = null, ?string $isActive = null): Collection
    {
        $query = User::with(['staffRoles' => fn ($q) => $q->where('role', 'admin')])
            ->where('user_type', 'staff')
            ->where('role', 'admin')
            ->orderBy('name');

        if ($search !== null && trim($search) !== '') {
            $term = trim($search);
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('identifier', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%");
            });
        }

        $admins = $query->get()->map(fn (User $user) => $this->formatAdmin($user));

        if ($isActive !== null && $isActive !== '') {
            $boolValue = filter_var($isActive, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($boolValue !== null) {
                $admins = $admins->filter(fn (array $item) => $item['is_active'] === $boolValue)->values();
            }
        }

        return $admins;
    }

    public function create(array $data): array
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'identifier' => $data['username'],
                'user_type'  => 'staff',
                'role'       => 'admin',
                'name'       => $data['name'],
                'email'      => $data['email'],
                'password'   => $data['password'],
            ]);

            StaffRole::create([
                'id_penduduk' => $user->identifier,
                'nama_cache'  => $user->name,
                'role'        => 'admin',
                'id_fakultas' => $data['id_fakultas'] ?? null,
                'is_active'   => $data['is_active'] ?? true,
            ]);

            return $this->formatAdmin($user->load(['staffRoles' => fn ($q) => $q->where('role', 'admin')]));
        });
    }

    public function update(User $admin, array $data): array
    {
        return DB::transaction(function () use ($admin, $data) {
            $oldIdentifier = $admin->identifier;

            $userUpdates = [];
            if (array_key_exists('name', $data)) {
                $userUpdates['name'] = $data['name'];
            }
            if (array_key_exists('username', $data)) {
                $userUpdates['identifier'] = $data['username'];
            }
            if (array_key_exists('email', $data)) {
                $userUpdates['email'] = $data['email'];
            }
            if (! empty($data['password'])) {
                $userUpdates['password'] = $data['password'];
            }

            if (! empty($userUpdates)) {
                $admin->update($userUpdates);
            }

            $staffRole = StaffRole::firstOrNew([
                'id_penduduk' => $oldIdentifier,
                'role'        => 'admin',
            ]);

            $staffRole->id_penduduk = $admin->identifier;
            $staffRole->nama_cache = $admin->name;
            if (array_key_exists('id_fakultas', $data)) {
                $staffRole->id_fakultas = $data['id_fakultas'];
            }
            if (array_key_exists('is_active', $data)) {
                $staffRole->is_active = (bool) $data['is_active'];
            } elseif (! $staffRole->exists) {
                $staffRole->is_active = true;
            }
            $staffRole->save();

            if (array_key_exists('is_active', $data) && ! $data['is_active']) {
                $admin->tokens()->delete();
            }

            return $this->formatAdmin($admin->fresh(['staffRoles' => fn ($q) => $q->where('role', 'admin')]));
        });
    }

    public function delete(User $admin): void
    {
        DB::transaction(function () use ($admin) {
            $admin->tokens()->delete();

            $staffRole = StaffRole::where('id_penduduk', $admin->identifier)
                ->where('role', 'admin')
                ->first();

            if ($staffRole) {
                if ($staffRole->verifiedSks()->exists()) {
                    $staffRole->update(['is_active' => false]);
                } else {
                    $staffRole->delete();
                }
            }

            $admin->delete();
        });
    }

    public function countActiveAdmins(): int
    {
        return StaffRole::where('role', 'admin')
            ->where('is_active', true)
            ->count();
    }

    public function isActive(User $admin): bool
    {
        return StaffRole::where('id_penduduk', $admin->identifier)
            ->where('role', 'admin')
            ->where('is_active', true)
            ->exists();
    }

    public function formatAdmin(User $user): array
    {
        $staffRole = $user->staffRoles->firstWhere('role', 'admin');

        return [
            'id'          => $user->id,
            'name'        => $user->name,
            'username'    => $user->identifier,
            'email'       => $user->email,
            'role'        => 'admin',
            'id_fakultas' => $staffRole?->id_fakultas,
            'is_active'   => $staffRole ? (bool) $staffRole->is_active : true,
            'created_at'  => $user->created_at,
            'updated_at'  => $user->updated_at,
        ];
    }
}
