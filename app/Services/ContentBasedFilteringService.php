<?php

namespace App\Services;

use App\Models\Siswa;
use App\Models\Jurusan;
use Illuminate\Support\Facades\Log;

class ContentBasedFilteringService extends BaseRecommendationService
{
    public function getRecommendations($siswaId, $limit = 5)
    {
        try {
            $siswa = Siswa::find($siswaId);
            
            if (!$siswa) {
                return $this->getDefaultRecommendations($limit);
            }

            $jurusanList = Jurusan::where('status', true)->get();
            
            $scores = [];
            foreach ($jurusanList as $jurusan) {
                $score = $this->calculateMatchScore($siswa, $jurusan);
                $scores[$jurusan->id] = $score;
            }

            arsort($scores);

            $recommendations = [];
            $ranking = 1;
            foreach (array_slice($scores, 0, $limit, true) as $jurusanId => $score) {
                $jurusan = Jurusan::find($jurusanId);
                if ($jurusan) {
                    $recommendations[] = [
                        'jurusan' => $jurusan,
                        'skor' => $score,
                        'ranking' => $ranking++,
                        'alasan' => $this->generateReason($siswa, $jurusan, $score)
                    ];
                }
            }

            return $recommendations;

        } catch (\Exception $e) {
            Log::error('Error in CBF: ' . $e->getMessage());
            return $this->getDefaultRecommendations($limit);
        }
    }

    private function calculateMatchScore($siswa, $jurusan)
    {
        $siswaProfile = $this->buildSiswaProfile($siswa);
        $jurusanProfile = $this->buildJurusanProfile($jurusan);

        // Cosine similarity untuk kecocokan profil
        $similarity = $this->cosineSimilarity($siswaProfile, $jurusanProfile);

        // Tambahkan bonus untuk preferensi siswa
        $preferenceBonus = $this->calculatePreferenceBonus($siswa, $jurusan);

        return min(1.0, $similarity + $preferenceBonus);
    }

    private function buildSiswaProfile($siswa)
    {
        $profile = [];

        // Minat dan bakat
        $minat = $siswa->minat_bakat ?? [];
        foreach ($minat as $key => $value) {
            $profile["minat_{$key}"] = $value / 5.0;
        }

        // Nilai akademik
        $nilai = $siswa->nilai_akademik ?? [];
        foreach ($nilai as $mata_pelajaran => $nilai) {
            $profile["nilai_{$mata_pelajaran}"] = $nilai / 100.0;
        }

        // Jawaban tes minat
        $tes = $siswa->jawaban_tes_minat ?? [];
        foreach ($tes as $key => $value) {
            $profile["tes_{$key}"] = $value / 5.0;
        }

        return $profile;
    }

    private function buildJurusanProfile($jurusan)
    {
        $profile = [];

        // Kriteria minat yang dibutuhkan jurusan
        $kriteriaMinat = $jurusan->kriteria_minat ?? [];
        foreach ($kriteriaMinat as $minat => $bobot) {
            $profile["minat_{$minat}"] = $bobot / 5.0;
        }

        // Kriteria nilai minimum
        $kriteriaNilai = $jurusan->kriteria_nilai ?? [];
        foreach ($kriteriaNilai as $mapel => $batas) {
            $profile["nilai_{$mapel}"] = $batas / 100.0;
        }

        // Tags jurusan
        $tags = $jurusan->tags ?? [];
        foreach ($tags as $tag) {
            $profile["tag_{$tag}"] = 1.0;
        }

        return $profile;
    }

    private function calculatePreferenceBonus($siswa, $jurusan)
    {
        $preferensi = $siswa->preferensi_jurusan ?? [];
        $jurusanTags = $jurusan->tags ?? [];
        
        $bonus = 0.0;
        foreach ($preferensi as $pref => $value) {
            if (in_array($pref, $jurusanTags)) {
                $bonus += ($value / 5.0) * 0.1; // Bonus maksimal 0.1 per preferensi
            }
        }

        return min(0.3, $bonus); // Maksimal bonus 0.3
    }

    private function generateReason($siswa, $jurusan, $score)
    {
        $reasons = [];
        
        // Cek kecocokan minat
        $minatSiswa = $siswa->minat_bakat ?? [];
        $kriteriaJurusan = $jurusan->kriteria_minat ?? [];
        
        foreach ($kriteriaJurusan as $minat => $bobot) {
            if (isset($minatSiswa[$minat]) && $minatSiswa[$minat] >= 4) {
                $reasons[] = "Memiliki minat yang kuat dalam {$minat}";
            }
        }

        // Cek kecocokan nilai
        $nilaiSiswa = $siswa->nilai_akademik ?? [];
        $kriteriaNilai = $jurusan->kriteria_nilai ?? [];
        
        foreach ($kriteriaNilai as $mapel => $batas) {
            if (isset($nilaiSiswa[$mapel]) && $nilaiSiswa[$mapel] >= $batas) {
                $reasons[] = "Nilai {$mapel} memenuhi kriteria";
            }
        }

        if (empty($reasons)) {
            return "Profil Anda cukup sesuai dengan karakteristik jurusan ini";
        }

        return implode(', ', array_slice($reasons, 0, 3));
    }

    private function getDefaultRecommendations($limit)
    {
        $jurusan = Jurusan::where('status', true)
            ->inRandomOrder()
            ->limit($limit)
            ->get();

        $recommendations = [];
        foreach ($jurusan as $index => $j) {
            $recommendations[] = [
                'jurusan' => $j,
                'skor' => 0.5,
                'ranking' => $index + 1,
                'alasan' => 'Rekomendasi berdasarkan ketersediaan jurusan'
            ];
        }

        return $recommendations;
    }
}