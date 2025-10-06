<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SiswaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'nama_lengkap' => fake()->name(),
            'nisn' => fake()->unique()->numerify('##########'),
            'asal_sekolah' => 'SMP ' . fake()->city(),
            'jenis_kelamin' => fake()->randomElement(['Laki-laki', 'Perempuan']),
            'no_hp' => fake()->phoneNumber(),
            'nilai_akademik' => [
                'matematika' => fake()->numberBetween(70, 95),
                'bahasa_indonesia' => fake()->numberBetween(70, 95),
                'bahasa_inggris' => fake()->numberBetween(70, 95),
                'ipa' => fake()->numberBetween(70, 95),
            ],
            'minat_bakat' => [
                'teknologi' => fake()->numberBetween(1, 5),
                'logika' => fake()->numberBetween(1, 5),
                'seni' => fake()->numberBetween(1, 5),
                'bisnis' => fake()->numberBetween(1, 5),
                'sosial' => fake()->numberBetween(1, 5),
            ],
            'jawaban_tes_minat' => [
                'problem_solving' => fake()->numberBetween(1, 5),
                'tech_interest' => fake()->numberBetween(1, 5),
                'creative_work' => fake()->numberBetween(1, 5),
                'business_mind' => fake()->numberBetween(1, 5),
                'social_skill' => fake()->numberBetween(1, 5),
                'analysis' => fake()->numberBetween(1, 5),
                'leadership' => fake()->numberBetween(1, 5),
                'detail_work' => fake()->numberBetween(1, 5),
            ],
            'preferensi_jurusan' => [
                fake()->randomElement(['teknologi', 'rekayasa', 'bisnis', 'seni', 'sosial']) => 3
            ],
        ];
    }
}