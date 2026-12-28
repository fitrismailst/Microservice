<?php

namespace App\Http\Requests\AdminAccount;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAdminAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'username'    => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                'unique:users,identifier',
                Rule::unique('staff_roles', 'id_penduduk'),
            ],
            'email'       => 'required|email|max:255|unique:users,email',
            'password'    => 'required|string|min:8',
            'id_fakultas' => 'nullable|integer|min:1',
            'is_active'   => 'nullable|boolean',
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
