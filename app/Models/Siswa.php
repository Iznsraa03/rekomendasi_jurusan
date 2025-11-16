<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'nisn',
        'asal_sekolah',
        'jenis_kelamin',
        'no_hp',
        'nilai_akademik',
        'minat_bakat',
        'jawaban_tes_minat',
        'preferensi_jurusan'
    ];

    protected $casts = [
        'nilai_akademik' => 'array',
        'minat_bakat' => 'array',
        'jawaban_tes_minat' => 'array',
        'preferensi_jurusan' => 'array'
    ];

    // Relationship dengan User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship dengan Rekomendasi
    public function rekomendasis()
    {
        return $this->hasMany(Rekomendasi::class);
    }

    // Method helper
    public function getRataRataNilaiAttribute()
    {
        $nilai = $this->nilai_akademik ?? [];
        return count($nilai) > 0 ? array_sum($nilai) / count($nilai) : 0;
    }

    public function getTotalTesAttribute()
    {
        return $this->rekomendasis()->count();
    }
}