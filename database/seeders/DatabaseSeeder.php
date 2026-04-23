<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            JurusanSeeder::class, // Harus pertama - FK dari rekomendasis ke jurusans
            UserSeeder::class,    // Users + Siswas + Rekomendasis (CF, CBF, Hybrid)
        ]);
    }
}