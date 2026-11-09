<?php

namespace App\Http\Resources;

use App\Models\Ormawa;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Ormawa
 */
class OrmawaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama_ormawa' => $this->nama_ormawa,
            'singkatan' => $this->singkatan,
            'jenis' => $this->jenis,
            'deskripsi' => $this->deskripsi,
            'email' => $this->email,
            'logo' => $this->logo,
            'status' => $this->status,
            'masa_aktif_berakhir' => $this->masa_aktif_berakhir?->format('Y-m-d'),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
