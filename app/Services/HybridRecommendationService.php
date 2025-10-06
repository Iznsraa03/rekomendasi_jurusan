<?php

namespace App\Services;

use App\Models\Siswa;
use App\Models\Jurusan;

class HybridRecommendationService
{
    protected $cfService;
    protected $cbfService;

    public function __construct()
    {
        $this->cfService = new CollaborativeFilteringService();
        $this->cbfService = new ContentBasedFilteringService();
    }

    public function getRecommendations($siswaId, $limit = 5)
    {
        $cfRecommendations = $this->cfService->getRecommendations($siswaId, $limit * 2);
        $cbfRecommendations = $this->cbfService->getRecommendations($siswaId, $limit * 2);

        $combinedScores = [];

        // Kombinasi skor dari kedua metode
        foreach ($cfRecommendations as $rec) {
            $jurusanId = $rec['jurusan']->id;
            $combinedScores[$jurusanId] = [
                'jurusan' => $rec['jurusan'],
                'cf_score' => $rec['skor'],
                'cbf_score' => 0,
                'alasan' => $rec['alasan']
            ];
        }

        foreach ($cbfRecommendations as $rec) {
            $jurusanId = $rec['jurusan']->id;
            if (isset($combinedScores[$jurusanId])) {
                $combinedScores[$jurusanId]['cbf_score'] = $rec['skor'];
                // Gabungkan alasan
                $combinedScores[$jurusanId]['alasan'] .= " | " . $rec['alasan'];
            } else {
                $combinedScores[$jurusanId] = [
                    'jurusan' => $rec['jurusan'],
                    'cf_score' => 0,
                    'cbf_score' => $rec['skor'],
                    'alasan' => $rec['alasan']
                ];
            }
        }

        // Hitung skor hybrid (weighted average)
        $finalScores = [];
        foreach ($combinedScores as $jurusanId => $data) {
            $hybridScore = ($data['cf_score'] * 0.4) + ($data['cbf_score'] * 0.6);
            $finalScores[$jurusanId] = [
                'jurusan' => $data['jurusan'],
                'skor' => min(1.0, $hybridScore),
                'alasan' => $data['alasan']
            ];
        }

        // Urutkan berdasarkan skor hybrid
        uasort($finalScores, function($a, $b) {
            return $b['skor'] <=> $a['skor'];
        });

        $recommendations = [];
        $ranking = 1;
        foreach (array_slice($finalScores, 0, $limit, true) as $jurusanId => $data) {
            $recommendations[] = [
                'jurusan' => $data['jurusan'],
                'skor' => $data['skor'],
                'ranking' => $ranking++,
                'alasan' => $data['alasan'],
                'metode' => 'HYBRID'
            ];
        }

        return $recommendations;
    }
}