<?php

namespace App\Http\Requests\Proposal;

use Illuminate\Foundation\Http\FormRequest;

class ReviewPembinaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'aksi'    => 'required|in:approved,revision,rejected',
            'catatan' => 'nullable|string',
        ];
    }
}
