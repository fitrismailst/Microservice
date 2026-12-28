<?php

namespace App\Http\Requests\StaffRole;

use App\Models\StaffRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStaffRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        /** @var StaffRole|null $staffRole */
        $staffRole = $this->route('staffRole');
        $targetRole = $this->input('role', $staffRole?->role);

        return [
            'role'         => [
                'sometimes',
                'required',
                'in:pembina,dekan',
                Rule::unique('staff_roles', 'role')
                    ->where(fn ($query) => $query->where('id_penduduk', $staffRole?->id_penduduk))
                    ->ignore($staffRole?->id),
            ],
            'nama_cache'   => 'sometimes|nullable|string|max:150',
            'id_fakultas'  => [
                'sometimes',
                'nullable',
                'integer',
                'min:1',
                Rule::requiredIf(fn () => $targetRole === 'dekan' && ! $staffRole?->id_fakultas && ! $this->filled('id_fakultas')),
            ],
            'is_active'    => 'sometimes|boolean',
            'ormawa_ids'   => 'sometimes|nullable|array',
            'ormawa_ids.*' => 'integer|distinct|exists:ormawas,id',
        ];
    }

    public function messages(): array
    {
        return [
            'role.unique' => 'ID Penduduk tersebut sudah memiliki role yang sama.',
            'role.in'     => 'Role yang diizinkan hanya pembina atau dekan. Akun admin dikelola melalui menu Manajemen Admin lokal.',
            'id_fakultas.required' => 'ID Fakultas wajib diisi untuk role dekan.',
        ];
    }
}
