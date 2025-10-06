<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Siswa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        User::truncate();
        Siswa::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Create Admin User
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@smkn1toraja.sch.id',
            'password' => Hash::make('password123'),
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);

        echo "Admin user created:\n";
        echo "Email: admin@smkn1toraja.sch.id\n";
        echo "Password: password123\n";
        echo "Is Admin: " . ($admin->is_admin ? 'Yes' : 'No') . "\n\n";

        // Create Sample Student
        $user = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => Hash::make('password123'),
            'is_admin' => false,
            'email_verified_at' => now(),
        ]);

        $siswa = Siswa::create([
            'user_id' => $user->id,
            'nama_lengkap' => 'Budi Santoso',
            'nisn' => '1234567890',
            'asal_sekolah' => 'SMP Negeri 1 Toraja Utara',
            'jenis_kelamin' => 'Laki-laki',
            'no_hp' => '081234567890',
            'nilai_akademik' => [
                'matematika' => 85,
                'bahasa_indonesia' => 78,
                'bahasa_inggris' => 82,
                'ipa' => 79
            ],
            'minat_bakat' => [
                'teknologi' => 4,
                'logika' => 5,
                'seni' => 2,
                'bisnis' => 3,
                'sosial' => 4
            ],
            'jawaban_tes_minat' => [
                'problem_solving' => 5,
                'tech_interest' => 4,
                'creative_work' => 2,
                'business_mind' => 3,
                'social_skill' => 4,
                'analysis' => 5,
                'leadership' => 3,
                'detail_work' => 4
            ],
            'preferensi_jurusan' => [
                'teknologi' => 3,
                'rekayasa' => 3
            ]
        ]);

        echo "Student user created:\n";
        echo "Email: budi@example.com\n";
        echo "Password: password123\n";
        echo "Is Admin: " . ($user->is_admin ? 'Yes' : 'No') . "\n\n";

        // Create more sample students
        User::factory(5)->create()->each(function ($user) {
            Siswa::factory()->create(['user_id' => $user->id]);
            echo "Created student: {$user->email}\n";
        });
    }
}