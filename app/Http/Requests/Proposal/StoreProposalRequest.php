<?php

namespace App\Http\Requests\Proposal;

use Illuminate\Foundation\Http\FormRequest;

class StoreProposalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul_kegiatan'      => 'required|string|max:200',
            'deskripsi'           => 'required|string',
            'tanggal_pelaksanaan' => 'required|date',
            'anggaran'            => 'required|numeric|min:0',
            'file_proposal'       => 'required|file|mimes:pdf|max:5120',
        ];
    }
}
