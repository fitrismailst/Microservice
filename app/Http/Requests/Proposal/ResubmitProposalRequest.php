<?php

namespace App\Http\Requests\Proposal;

use Illuminate\Foundation\Http\FormRequest;

class ResubmitProposalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul_kegiatan'      => 'sometimes|required|string|max:200',
            'deskripsi'           => 'sometimes|required|string',
            'tanggal_pelaksanaan' => 'sometimes|required|date',
            'anggaran'            => 'sometimes|required|numeric|min:0',
            'file_proposal'       => 'required|file|mimes:pdf|max:5120',
        ];
    }
}
