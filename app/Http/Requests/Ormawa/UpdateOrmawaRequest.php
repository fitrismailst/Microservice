<?php

namespace App\Http\Requests\Ormawa;

use App\Models\Ormawa;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrmawaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $ormawa = $this->route('ormawa');

        return $this->user()?->can('update', $ormawa) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Ormawa|int|string $ormawa */
        $ormawa = $this->route('ormawa');
        $ormawaId = $ormawa instanceof Ormawa ? $ormawa->id : $ormawa;

        return [
            'nama_ormawa' => ['sometimes', 'required', 'string', 'max:255'],
            'singkatan' => ['nullable', 'string', 'max:50'],
            'jenis' => ['nullable', 'string', 'max:50'],
            'deskripsi' => ['nullable', 'string'],
            'email' => [
                'nullable',
                'string',
                'email',
                'max:255',
                Rule::unique('ormawa', 'email')->ignore($ormawaId),
            ],
            'logo' => ['nullable', 'string', 'max:255'],
            'status' => ['sometimes', 'required', Rule::in([Ormawa::STATUS_AKTIF, Ormawa::STATUS_NONAKTIF])],
            'masa_aktif_berakhir' => ['nullable', 'date'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nama_ormawa' => 'nama ormawa',
            'singkatan' => 'singkatan',
            'jenis' => 'jenis',
            'deskripsi' => 'deskripsi',
            'email' => 'email ormawa',
            'logo' => 'logo ormawa',
            'status' => 'status',
            'masa_aktif_berakhir' => 'masa aktif berakhir',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_ormawa.required' => 'Nama ormawa tidak boleh kosong.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ormawa sudah terdaftar pada ormawa lain.',
            'status.in' => 'Status harus berupa aktif atau nonaktif.',
            'masa_aktif_berakhir.date' => 'Format tanggal masa aktif tidak valid.',
        ];
    }
}
