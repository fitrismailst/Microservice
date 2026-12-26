<?php

namespace App\Http\Requests\SkVerification;

use Illuminate\Foundation\Http\FormRequest;

class VerifySkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status'        => 'required|in:approved,rejected,revoked',
            'catatan_admin' => 'nullable|string',
        ];
    }
}
