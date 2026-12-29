<?php

namespace App\Http\Requests\SkVerification;

use Illuminate\Foundation\Http\FormRequest;

class SubmitSkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ormawa_id'      => 'required|exists:ormawas,id',
            'periode'        => 'required|string|max:20',
            'nim_sekretaris' => ['required', 'string', 'max:30', 'regex:/^\d+$/'],
            'file_sk'        => 'required|file|mimes:pdf|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'nim_sekretaris.required' => 'NIM Sekretaris wajib diisi.',
            'nim_sekretaris.regex'    => 'NIM Sekretaris hanya boleh berisi angka.',
        ];
    }
}
