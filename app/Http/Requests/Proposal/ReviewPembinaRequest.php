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
            'aksi'                => 'required|in:approved,revision,rejected',
            'catatan'             => 'nullable|string',
            'file_pembina_signed' => 'required_if:aksi,approved|file|mimes:pdf|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'file_pembina_signed.required_if' => 'Berkas PDF proposal bertanda tangan Pembina wajib diunggah saat menyetujui proposal.',
        ];
    }
}
