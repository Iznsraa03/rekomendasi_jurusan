<?php

namespace App\Services;

use App\Models\Siswa;
use App\Models\Jurusan;
use App\Models\Rekomendasi;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class CollaborativeFilteringService extends BaseRecommendationService
{
    public function getRecommendations($siswaId, $limit = 5)
    {
        try {
            $targetSiswa = Siswa::with('rekomendasis.jurusan')->find($siswaId);
            
            if (!$targetSiswa) {
                return $this->getDefaultRecommendations($limit);
            }

            // Dapatkan semua siswa lain yang sudah memiliki rekomendasi
            $otherSiswa = Siswa::with('rekomendasis.jurusan')
                ->where('id', '!=', $siswaId)
                ->whereHas('rekomendasis')
                ->get();

            if ($otherSiswa->isEmpty()) {
                return $this->getDefaultRecommendations($limit);
            }

            // Hitung similarity dengan setiap siswa
            $similarities = [];
            foreach ($otherSiswa as $siswa) {
                $similarity = $this->calculateSimilarity($targetSiswa, $siswa);
                if ($similarity > 0.2) { // Threshold similarity
                    $similarities[$siswa->id] = $similarity;
                }
            }

            if (empty($similarities)) {
                return $this->getDefaultRecommendations($limit);
            }

            // Dapatkan rekomendasi berdasarkan similarity
            $recommendations = $this->generateWeightedRecommendations($similarities, $limit);

            return $recommendations;

        } catch (\Exception $e) {
            Log::error('Error in CF: ' . $e->getMessage());
            return $this->getDefaultRecommendations($limit);
        }
    }

    private function calculateSimilarity($siswa1, $siswa2)
    {
        $profile1 = $this->buildStudentProfile($siswa1);
        $profile2 = $this->buildStudentProfile($siswa2);

        return $this->cosineSimilarity($profile1, $profile2);
    }

    private function buildStudentProfile($siswa)
    {
        $profile = [];

        // Minat dan bakat (scale 1-5)
        $minat = $siswa->minat_bakat ?? [];
        foreach ($minat as $key => $value) {
            $profile["minat_{$key}"] = $value / 5.0;
        }

        // Nilai akademik (scale 0-100)
        $nilai = $siswa->nilai_akademik ?? [];
        foreach ($nilai as $key => $value) {
            $profile["nilai_{$key}"] = $value / 100.0;
        }

        // Preferensi jurusan
        $preferensi = $siswa->preferensi_jurusan ?? [];
        foreach ($preferensi as $key => $value) {
            $profile["pref_{$key}"] = $value / 5.0;
        }

        return $profile;
    }

    private function generateWeightedRecommendations($similarities, $limit)
    {
        $jurusanScores = [];
        $totalSimilarity = array_sum($similarities);

        foreach ($similarities as $siswaId => $similarity) {
            $siswa = Siswa::with('rekomendasis')->find($siswaId);
            
            foreach ($siswa->rekomendasis as $rekom) {
                $jurusanId = $rekom->jurusan_id;
                $weight = $rekom->skor * $similarity;

                if (!isset($jurusanScores[$jurusanId])) {
                    $jurusanScores[$jurusanId] = 0;
                }

                $jurusanScores[$jurusanId] += $weight;
            }
        }

        // Normalize scores
        foreach ($jurusanScores as $jurusanId => $score) {
            $jurusanScores[$jurusanId] = $totalSimilarity > 0 ? $score / $totalSimilarity : 0;
        }

        arsort($jurusanScores);

        $recommendations = [];
        $ranking = 1;
        foreach (array_slice($jurusanScores, 0, $limit, true) as $jurusanId => $score) {
            $jurusan = Jurusan::find($jurusanId);
            if ($jurusan) {
                $recommendations[] = [
                    'jurusan' => $jurusan,
                    'skor' => min(1.0, $score),
                    'ranking' => $ranking++,
                    'alasan' => 'Berdasarkan kesamaan dengan siswa lain yang memiliki profil serupa'
                ];
            }
        }

        return $recommendations;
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
                'alasan' => 'Rekomendasi default berdasarkan ketersediaan jurusan'
            ];
        }

        return $recommendations;
    }
}