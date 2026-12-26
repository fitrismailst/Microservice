<?php

namespace App\Http\Requests\Proposal;

use Illuminate\Foundation\Http\FormRequest;

class ReviewDekanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'aksi'       => 'required|in:approved,revision,rejected',
            'catatan'    => 'nullable|string',
            'file_final' => 'required_if:aksi,approved|file|mimes:pdf|max:5120',
        ];
    }
}
