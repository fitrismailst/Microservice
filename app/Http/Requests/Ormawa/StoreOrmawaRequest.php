<?php

namespace App\Http\Requests\Ormawa;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrmawaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_ormawa' => 'required|string|max:150',
            'singkatan'   => 'required|string|max:30|unique:ormawas,singkatan',
            'id_fakultas' => 'required|integer|min:1',
            'pembina_id'  => [
                'nullable',
                'integer',
                Rule::exists('staff_roles', 'id')->where(function ($query) {
                    $query->where('role', 'pembina')->where('is_active', true);
                }),
            ],
            'is_active'   => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'pembina_id.exists' => 'Pembina yang dipilih tidak valid, bukan role pembina, atau sedang nonaktif.',
        ];
    }
}
