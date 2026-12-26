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
            'ormawa_id' => 'required|exists:ormawas,id',
            'periode'   => 'required|string|max:50',
            'file_sk'   => 'required|file|mimes:pdf|max:2048',
        ];
    }
}
