<?php

namespace App\Services;

use App\Models\Siswa;
use App\Models\Jurusan;

/**
 * HybridRecommendationService
 *
 * Layanan untuk memberikan rekomendasi jurusan kepada siswa menggunakan pendekatan hybrid.
 * Menggabungkan dua metode rekomendasi:
 * 1. Collaborative Filtering (CF) - berdasarkan preferensi siswa lain yang mirip
 * 2. Content-Based Filtering (CBF) - berdasarkan kesamaan konten/atribut jurusan
 *
 * Bobot yang digunakan dalam hybrid recommendation:
 * - Collaborative Filtering (CF): 40% (0.4)
 * - Content-Based Filtering (CBF): 60% (0.6)
 *
 * CBF diberikan bobot lebih tinggi karena dianggap lebih akurat dalam mencocokkan
 * karakteristik siswa dengan atribut jurusan secara langsung.
 *
 * Formula skor hybrid: (CF_score × 0.4) + (CBF_score × 0.6)
 */
class HybridRecommendationService
{
    /**
     * @var CollaborativeFilteringService
     * Instance untuk layanan Collaborative Filtering
     */
    protected $cfService;

    /**
     * @var ContentBasedFilteringService
     * Instance untuk layanan Content-Based Filtering
     */
    protected $cbfService;

    /**
     * Konstruktor HybridRecommendationService
     *
     * Menginisialisasi kedua service rekomendasi (CF dan CBF) yang akan digunakan
     * dalam proses hybrid recommendation.
     */
    public function __construct()
    {
        // Inisialisasi service Collaborative Filtering
        $this->cfService = new CollaborativeFilteringService();

        // Inisialisasi service Content-Based Filtering
        $this->cbfService = new ContentBasedFilteringService();
    }

    /**
     * Mendapatkan rekomendasi jurusan hybrid untuk seorang siswa
     *
     * Proses:
     * 1. Mengambil rekomendasi dari CF dan CBF (masing-masing limit * 2 untuk keragaman)
     * 2. Menggabungkan skor dari kedua metode untuk setiap jurusan
     * 3. Menghitung skor hybrid menggunakan weighted average
     * 4. Mengurutkan berdasarkan skor hybrid
     * 5. Mengembalikan top-N rekomendasi
     *
     * @param int $siswaId ID siswa yang akan dicari rekomendasinya
     * @param int $limit Jumlah rekomendasi yang dikembalikan (default: 5)
     *
     * @return array Array berisi rekomendasi jurusan dengan struktur:
     *               - jurusan: Objek model Jurusan
     *               - skor: Skor hybrid (0-1)
     *               - ranking: Urutan ranking (1, 2, 3, dst)
     *               - alasan: Penjelasan kombinasi alasan dari CF dan CBF
     *               - metode: String 'HYBRID' (untuk identifikasi metode)
     */
    public function getRecommendations($siswaId, $limit = 5)
    {
        // Ambil rekomendasi dari Collaborative Filtering dengan limit * 2
        // Alasan limit * 2: untuk mendapatkan lebih banyak kandidat sebelum filtering,
        // sehingga hasil akhir (top-$limit) lebih akurat setelah hybrid scoring
        $cfRecommendations = $this->cfService->getRecommendations($siswaId, $limit * 2);        // Ambil rekomendasi dari Content-Based Filtering dengan limit * 2
        // Alasan yang sama seperti CF: lebih banyak kandidat = hasil hybrid lebih baik
        $cbfRecommendations = $this->cbfService->getRecommendations($siswaId, $limit * 2);

        // Cek apakah CF memberikan hasil riil atau default
        // Jika alasan rekomendasi pertama adalah default, anggap seluruh hasil CF adalah default
        $isCfDefault = false;
        if (!empty($cfRecommendations) && isset($cfRecommendations[0]['alasan']) && 
            $cfRecommendations[0]['alasan'] === 'Rekomendasi default berdasarkan ketersediaan jurusan') {
            $isCfDefault = true;
        }

        // Array untuk menampung skor gabungan dari kedua metode
        $combinedScores = [];

        // ====== FASE 1: Masukkan skor CF ke dalam combined scores ======
        // Iterasi setiap rekomendasi dari Collaborative Filtering
        foreach ($cfRecommendations as $rec) {
            // Ekstrak ID jurusan dari objek jurusan
            $jurusanId = $rec['jurusan']->id;

            // Inisialisasi entry untuk jurusan ini dengan skor CF
            // CBF score diset 0 untuk saat ini (akan diisi saat memproses CBF recommendations)
            $combinedScores[$jurusanId] = [
                'jurusan' => $rec['jurusan'],        // Objek jurusan
                'cf_score' => $rec['skor'],          // Skor dari CF
                'cf_breakdown' => $rec['breakdown'] ?? [], // Breakdown komponen dari CF
                'cbf_score' => 0,                    // Placeholder untuk skor CBF
                'cbf_breakdown' => [],                 // Placeholder breakdown CBF
                'alasan' => $rec['alasan']           // Alasan dari CF
            ];
        }

        // ====== FASE 2: Tambahkan/gabungkan skor CBF ke dalam combined scores ======
        // Iterasi setiap rekomendasi dari Content-Based Filtering
        foreach ($cbfRecommendations as $rec) {
            // Ekstrak ID jurusan dari objek jurusan
            $jurusanId = $rec['jurusan']->id;

            // Cek apakah jurusan ini sudah ada di combined scores (dari CF)
            if (isset($combinedScores[$jurusanId])) {
                // Jurusan sudah ada: update skor CBF dan gabungkan alasan
                $combinedScores[$jurusanId]['cbf_score'] = $rec['skor'];
                $combinedScores[$jurusanId]['cbf_breakdown'] = $rec['breakdown'] ?? [];

                // Gabungkan alasan jika CF bukan default
                if (!$isCfDefault) {
                    $combinedScores[$jurusanId]['alasan'] .= " | " . $rec['alasan'];
                } else {
                    // Jika CF default, gunakan alasan dari CBF saja karena lebih relevan
                    $combinedScores[$jurusanId]['alasan'] = $rec['alasan'];
                }
            } else {
                // Jurusan belum ada: inisialisasi entry baru dengan skor CBF
                // CF score diset 0 atau 0.5 sesuai status default
                $combinedScores[$jurusanId] = [
                    'jurusan' => $rec['jurusan'],        // Objek jurusan
                    'cf_score' => $isCfDefault ? 0.5 : 0,  // Placeholder
                    'cf_breakdown' => [],                // Placeholder breakdown CF
                    'cbf_score' => $rec['skor'],         // Skor dari CBF
                    'cbf_breakdown' => $rec['breakdown'] ?? [], // Breakdown dari CBF
                    'alasan' => $rec['alasan']           // Alasan dari CBF
                ];
            }
        }

        // ====== FASE 3: Hitung skor hybrid menggunakan weighted average ======
        $finalScores = [];

        // Iterasi setiap jurusan yang memiliki skor gabungan dari CF dan/atau CBF
        foreach ($combinedScores as $jurusanId => $data) {
            $hybridBreakdown = [
                'tes' => ['contribution' => 0.0, 'percentage' => '0%'],
                'akademik' => ['contribution' => 0.0, 'percentage' => '0%'],
                'minat' => ['contribution' => 0.0, 'percentage' => '0%']
            ];

            // Hitung skor hybrid dengan formula dinamis:
            if ($isCfDefault) {
                // Jika CF default, berikan bobot 100% pada CBF karena lebih akurat secara individu
                $hybridScore = $data['cbf_score'];
                if (!empty($data['cbf_breakdown'])) {
                    $hybridBreakdown = $data['cbf_breakdown'];
                }
            } else {
                // Jika CF riil, gunakan formula weighted average asli (40/60)
                $hybridScore = ($data['cf_score'] * 0.4) + ($data['cbf_score'] * 0.6);
                
                foreach (['tes', 'akademik', 'minat'] as $key) {
                    $cfContrib = $data['cf_breakdown'][$key]['contribution'] ?? 0;
                    $cbfContrib = $data['cbf_breakdown'][$key]['contribution'] ?? 0;
                    
                    $hybridBreakdown[$key]['contribution'] = ($cfContrib * 0.4) + ($cbfContrib * 0.6);
                    $hybridBreakdown[$key]['percentage'] = number_format($hybridBreakdown[$key]['contribution'] * 100, 1) . '%';
                }
            }

            // Simpan skor hybrid, capping maksimal 1.0 untuk normalisasi
            $finalScores[$jurusanId] = [
                'jurusan' => $data['jurusan'],
                'skor' => min(1.0, (float)$hybridScore),
                'breakdown' => $hybridBreakdown,
                'alasan' => $data['alasan']
            ];
        }

        // ====== FASE 4: Urutkan berdasarkan skor hybrid (descending) ======
        // Menggunakan uasort() bukan arsort() karena alasan:
        // - uasort(): Mengurutkan array sambil MEMPERTAHANKAN ASOSIASI KEY-VALUE
        //   Penting karena $jurusanId adalah key yang akan digunakan di loop berikutnya
        // - arsort(): Akan mengurutkan nilai tetapi index numerik berubah
        //
        // Closure comparison: $b['skor'] <=> $a['skor']
        // Spaceship operator <=> memberikan hasil: -1 (b < a), 0 (b == a), 1 (b > a)
        // Urutan $b, $a (bukan $a, $b) untuk sorting descending (tertinggi dulu)
        uasort($finalScores, function($a, $b) {
            return $b['skor'] <=> $a['skor'];
        });

        // ====== FASE 5: Ambil top-N rekomendasi dan format output ======
        $recommendations = [];
        $ranking = 1;

        // array_slice($finalScores, 0, $limit, true)
        // Parameter true memastikan KEY (jurusanId) tetap terasosiasi dengan VALUE
        // Tanpa true, key akan di-reindex menjadi 0, 1, 2, ... (tidak dibutuhkan di sini)
        foreach (array_slice($finalScores, 0, $limit, true) as $jurusanId => $data) {
            // Buat array rekomendasi dengan format lengkap
            $recommendations[] = [
                'jurusan' => $data['jurusan'],              // Objek model Jurusan
                'skor' => $data['skor'],                    // Skor hybrid (0-1)
                'breakdown' => $data['breakdown'],          // Rincian proporsi pendukung skor
                'ranking' => $ranking++,                    // Nomor urut (1, 2, 3, ...)
                'alasan' => $data['alasan'],                // Alasan gabungan CF + CBF
                'metode' => 'HYBRID'                        // Identifier metode rekomendasi
            ];
        }

        // Kembalikan array rekomendasi yang sudah terurut dan terbatas jumlahnya
        return $recommendations;
    }
}