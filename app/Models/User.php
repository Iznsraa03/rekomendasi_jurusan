<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'avatar'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    // Relationship dengan Siswa
    public function siswa()
    {
        return $this->hasOne(Siswa::class);
    }

    public function isAdmin()
    {
        return $this->is_admin === true;
    }

    // Method untuk create siswa otomatis
    public function createSiswaProfile($data)
    {
        return $this->siswa()->create([
            'nama_lengkap' => $data['nama_lengkap'] ?? $this->name,
            'nisn' => $data['nisn'],
            'asal_sekolah' => $data['asal_sekolah'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            'no_hp' => $data['no_hp'],
            'nilai_akademik' => $data['nilai_akademik'] ?? [],
            'minat_bakat' => $data['minat_bakat'] ?? [],
            'jawaban_tes_minat' => $data['jawaban_tes_minat'] ?? [],
            'preferensi_jurusan' => $data['preferensi_jurusan'] ?? []
        ]);
    }
}