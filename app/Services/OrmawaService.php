<?php

namespace App\Services;

use App\Models\Ormawa;
use Illuminate\Database\Eloquent\Collection;

class OrmawaService
{
    public function getAll(?string $search = null, ?string $isActive = null): Collection
    {
        $query = Ormawa::with('pembina')
            ->withCount(['skVerifications', 'proposals'])
            ->orderBy('nama_ormawa');

        if ($search !== null && trim($search) !== '') {
            $term = trim($search);
            $query->where(function ($q) use ($term) {
                $q->where('nama_ormawa', 'like', "%{$term}%")
                    ->orWhere('singkatan', 'like', "%{$term}%");
            });
        }

        if ($isActive !== null && $isActive !== '') {
            $boolValue = filter_var($isActive, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($boolValue !== null) {
                $query->where('is_active', $boolValue);
            }
        }

        return $query->get();
    }

    public function create(array $data): Ormawa
    {
        $ormawa = Ormawa::create([
            'nama_ormawa' => $data['nama_ormawa'],
            'singkatan'   => $data['singkatan'],
            'id_fakultas' => $data['id_fakultas'],
            'pembina_id'  => $data['pembina_id'] ?? null,
            'is_active'   => $data['is_active'] ?? true,
        ]);

        return $ormawa->load('pembina')->loadCount(['skVerifications', 'proposals']);
    }

    public function update(Ormawa $ormawa, array $data): Ormawa
    {
        $ormawa->update($data);

        return $ormawa->fresh('pembina')->loadCount(['skVerifications', 'proposals']);
    }

    public function updateStatus(Ormawa $ormawa, bool $isActive): Ormawa
    {
        $ormawa->update(['is_active' => $isActive]);

        return $ormawa->fresh('pembina')->loadCount(['skVerifications', 'proposals']);
    }

    public function deactivate(Ormawa $ormawa): Ormawa
    {
        return $this->updateStatus($ormawa, false);
    }
}
