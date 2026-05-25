<?php

namespace Database\Factories;

use App\Models\Kegiatan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kegiatan>
 */
class KegiatanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => $this->faker->name(),
            'program_studi' => 'Teknologi Informasi',
            'tahun' => $this->faker->year(),
            'kategori' => $this->faker->randomElement(['Rekognisi', 'Kompetisi', 'Sertifikasi']),
            'tanggal' => $this->faker->date(),
            'tingkat' => $this->faker->randomElement(['International', 'Nasional', 'Provinsi', 'Kota', 'Lokal']),
            'kegiatan' => $this->faker->sentence(),
            'kepesertaan' => $this->faker->randomElement(['Individu', 'Kelompok']),
            'keterangan' => $this->faker->text(),
        ];
    }
}
