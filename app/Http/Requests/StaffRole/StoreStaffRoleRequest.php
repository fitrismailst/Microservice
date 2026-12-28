<?php

namespace App\Http\Requests\StaffRole;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStaffRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_penduduk'  => [
                'required',
                'string',
                'max:50',
                Rule::unique('staff_roles', 'id_penduduk')->where(
                    fn ($query) => $query->where('role', $this->input('role'))
                ),
            ],
            'nama_cache'   => 'nullable|string|max:150',
            'role'         => 'required|in:pembina,dekan',
            'id_fakultas'  => 'nullable|required_if:role,dekan|integer|min:1',
            'is_active'    => 'nullable|boolean',
            'ormawa_ids'   => 'nullable|array',
            'ormawa_ids.*' => 'integer|distinct|exists:ormawas,id',
        ];
    }

    public function messages(): array
    {
        return [
            'id_penduduk.unique' => 'ID Penduduk tersebut sudah terdaftar dengan role yang sama.',
            'role.in'            => 'Role yang diizinkan hanya pembina atau dekan. Akun admin dibuat melalui menu Manajemen Admin lokal.',
            'id_fakultas.required_if' => 'ID Fakultas wajib diisi untuk role dekan.',
        ];
    }
}
