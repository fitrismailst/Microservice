<?php

namespace App\Services;

use App\Models\Ormawa;
use App\Models\StaffRole;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Throwable;

class StaffRoleService
{
    public function __construct(private SsoService $sso) {}

    public function getAll(?string $role = null, ?string $isActive = null, ?string $search = null): Collection
    {
        $query = StaffRole::with('ormawas')
            ->whereIn('role', ['pembina', 'dekan'])
            ->orderBy('role')
            ->orderBy('nama_cache');

        if ($role !== null && in_array($role, ['pembina', 'dekan'], true)) {
            $query->where('role', $role);
        }

        if ($isActive !== null && $isActive !== '') {
            $boolValue = filter_var($isActive, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($boolValue !== null) {
                $query->where('is_active', $boolValue);
            }
        }

        if ($search !== null && trim($search) !== '') {
            $term = trim($search);
            $query->where(function ($q) use ($term) {
                $q->where('id_penduduk', 'like', "%{$term}%")
                    ->orWhere('nama_cache', 'like', "%{$term}%");
            });
        }

        return $query->get();
    }

    public function create(array $data): StaffRole
    {
        $namaCache = $data['nama_cache'] ?? $this->resolveNameFromSso($data['id_penduduk']);

        return DB::transaction(function () use ($data, $namaCache) {
            $staff = StaffRole::create([
                'id_penduduk' => $data['id_penduduk'],
                'nama_cache'  => $namaCache,
                'role'        => $data['role'],
                'id_fakultas' => $data['id_fakultas'] ?? null,
                'is_active'   => $data['is_active'] ?? true,
            ]);

            if ($staff->role === 'pembina' && ! empty($data['ormawa_ids'])) {
                Ormawa::whereIn('id', $data['ormawa_ids'])
                    ->update(['pembina_id' => $staff->id]);
            }

            return $staff->load('ormawas');
        });
    }

    public function update(StaffRole $staff, array $data): StaffRole
    {
        return DB::transaction(function () use ($staff, $data) {
            $updateFields = collect($data)
                ->only(['role', 'nama_cache', 'id_fakultas', 'is_active'])
                ->toArray();

            if (! empty($updateFields)) {
                $staff->update($updateFields);
            }

            if ($staff->role === 'dekan') {
                // Role Dekan tidak memiliki pemetaan Ormawa binaan langsung
                Ormawa::where('pembina_id', $staff->id)->update(['pembina_id' => null]);
            } elseif (array_key_exists('ormawa_ids', $data)) {
                $ormawaIds = $data['ormawa_ids'] ?? [];

                Ormawa::where('pembina_id', $staff->id)
                    ->when(! empty($ormawaIds), fn ($q) => $q->whereNotIn('id', $ormawaIds))
                    ->update(['pembina_id' => null]);

                if (! empty($ormawaIds)) {
                    Ormawa::whereIn('id', $ormawaIds)
                        ->update(['pembina_id' => $staff->id]);
                }
            }

            return $staff->fresh('ormawas');
        });
    }

    private function resolveNameFromSso(string $idPenduduk): ?string
    {
        try {
            $response = $this->sso->getDosen($idPenduduk);
            $list = $response['data']['data'] ?? [];
            $match = collect($list)->firstWhere('id_penduduk', $idPenduduk);

            return $match['nama'] ?? null;
        } catch (Throwable) {
            return null;
        }
    }
}
