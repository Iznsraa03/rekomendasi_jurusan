<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_jurusan',
        'nama_jurusan',
        'deskripsi',
        'mata_pelajaran_utama',
        'prospek_kerja',
        'kriteria_minat',
        'kriteria_nilai',
        'tags',
        'status'
    ];

    protected $casts = [
        'mata_pelajaran_utama' => 'array',
        'prospek_kerja' => 'array',
        'kriteria_minat' => 'array',
        'kriteria_nilai' => 'array',
        'tags' => 'array',
        'status' => 'boolean'
    ];

    public function rekomendasis()
    {
        return $this->hasMany(Rekomendasi::class);
    }

    public function getTotalRekomendasiAttribute()
    {
        return $this->rekomendasis()->count();
    }
}