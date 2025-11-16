<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Siswa;
use Illuminate\Console\Command;

class CheckRegistration extends Command
{
    protected $signature = 'check:registration';
    protected $description = 'Check user registration and siswa data';

    public function handle()
    {
        $users = User::with('siswa')->get();

        $this->info('Total Users: ' . $users->count());
        
        $tableData = [];
        foreach ($users as $user) {
            $tableData[] = [
                'User ID' => $user->id,
                'Name' => $user->name,
                'Email' => $user->email,
                'Is Admin' => $user->is_admin ? 'Yes' : 'No',
                'Has Siswa' => $user->siswa ? 'Yes' : 'No',
                'Siswa ID' => $user->siswa ? $user->siswa->id : 'NULL',
                'Siswa Name' => $user->siswa ? $user->siswa->nama_lengkap : 'NULL'
            ];
        }

        $this->table([
            'User ID', 'Name', 'Email', 'Is Admin', 'Has Siswa', 'Siswa ID', 'Siswa Name'
        ], $tableData);

        // Check for users without siswa
        $usersWithoutSiswa = User::whereDoesntHave('siswa')->where('is_admin', false)->get();
        
        if ($usersWithoutSiswa->count() > 0) {
            $this->error('Found ' . $usersWithoutSiswa->count() . ' users without siswa data:');
            foreach ($usersWithoutSiswa as $user) {
                $this->line("- {$user->name} ({$user->email})");
            }
            
            if ($this->confirm('Fix missing siswa data?')) {
                $this->fixMissingSiswa($usersWithoutSiswa);
            }
        }
    }

    private function fixMissingSiswa($users)
    {
        foreach ($users as $user) {
            try {
                Siswa::create([
                    'user_id' => $user->id,
                    'nama_lengkap' => $user->name,
                    'nisn' => 'TEMP_' . $user->id,
                    'asal_sekolah' => 'Belum diisi',
                    'jenis_kelamin' => 'Laki-laki',
                    'no_hp' => '08123456789',
                    'nilai_akademik' => [],
                    'minat_bakat' => [],
                    'jawaban_tes_minat' => [],
                    'preferensi_jurusan' => []
                ]);
                $this->info("Fixed siswa data for user: {$user->name}");
            } catch (\Exception $e) {
                $this->error("Failed to fix user {$user->name}: " . $e->getMessage());
            }
        }
    }
}