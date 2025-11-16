<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rekomendasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'siswa_id',
        'jurusan_id',
        'metode',
        'skor',
        'ranking',
        'alasan'
    ];

    protected $casts = [
        'skor' => 'decimal:3'
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function getSkorPersenAttribute()
    {
        return round($this->skor * 100, 1);
    }

    
}