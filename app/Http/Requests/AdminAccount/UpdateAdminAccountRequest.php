<?php

namespace App\Http\Requests\AdminAccount;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAdminAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        /** @var User|null $admin */
        $admin = $this->route('admin');
        $adminId = $admin?->id;
        $currentIdentifier = $admin?->identifier;

        return [
            'name'        => 'sometimes|required|string|max:255',
            'username'    => [
                'sometimes',
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('users', 'identifier')->ignore($adminId),
                Rule::unique('staff_roles', 'id_penduduk')->where(
                    fn ($query) => $query->where('id_penduduk', '!=', $currentIdentifier)
                ),
            ],
            'email'       => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($adminId),
            ],
            'password'    => 'sometimes|nullable|string|min:8',
            'id_fakultas' => 'sometimes|nullable|integer|min:1',
            'is_active'   => 'sometimes|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'username.unique' => 'Username sudah digunakan oleh akun lain.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
        ];
    }
}
