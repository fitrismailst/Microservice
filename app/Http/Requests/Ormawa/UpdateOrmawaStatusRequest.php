<?php

namespace App\Http\Requests\Ormawa;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrmawaStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'is_active' => 'required|boolean',
        ];
    }
}
