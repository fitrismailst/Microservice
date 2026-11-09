<?php

namespace Database\Factories;

use App\Models\Ormawa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ormawa>
 */
class OrmawaFactory extends Factory
{
    protected $model = Ormawa::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_ormawa' => 'Himpunan Mahasiswa ' . fake()->unique()->words(2, true),
            'singkatan' => strtoupper(fake()->lexify('???')),
            'jenis' => fake()->randomElement(['BEM', 'DPM', 'HIMA', 'UKM']),
            'deskripsi' => fake()->paragraph(),
            'email' => fake()->unique()->safeEmail(),
            'logo' => null,
            'status' => Ormawa::STATUS_AKTIF,
            'masa_aktif_berakhir' => now()->addYear()->format('Y-m-d'),
        ];
    }
}
