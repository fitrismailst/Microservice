<?php

namespace App\Http\Requests\Ormawa;

use App\Models\Ormawa;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrmawaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        /** @var Ormawa|int|string|null $ormawa */
        $ormawa = $this->route('ormawa');
        $ormawaId = $ormawa instanceof Ormawa ? $ormawa->id : $ormawa;
        $currentPembinaId = $ormawa instanceof Ormawa ? $ormawa->pembina_id : null;

        return [
            'nama_ormawa' => 'sometimes|required|string|max:150',
            'singkatan'   => [
                'sometimes',
                'required',
                'string',
                'max:30',
                Rule::unique('ormawas', 'singkatan')->ignore($ormawaId),
            ],
            'id_fakultas' => 'sometimes|required|integer|min:1',
            'pembina_id'  => [
                'nullable',
                'integer',
                Rule::exists('staff_roles', 'id')->where(function ($query) use ($currentPembinaId) {
                    $query->where('role', 'pembina');
                    if ($this->filled('pembina_id') && (int) $this->input('pembina_id') !== (int) $currentPembinaId) {
                        $query->where('is_active', true);
                    }
                }),
            ],
            'is_active'   => 'sometimes|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'pembina_id.exists' => 'Pembina yang dipilih tidak valid, bukan role pembina, atau sedang nonaktif.',
        ];
    }
}
