<?php

namespace App\Services;

use App\Models\Siswa;
use App\Models\Jurusan;
use App\Models\Rekomendasi;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

/**
 * CollaborativeFilteringService - Layanan Rekomendasi Jurusan Menggunakan Collaborative Filtering
 *
 * Service ini mengimplementasikan algoritma Collaborative Filtering untuk memberikan rekomendasi
 * jurusan kepada siswa berdasarkan kesamaan profil (similarity) dengan siswa lain yang memiliki
 * profil serupa. Algoritma ini bekerja dengan asumsi bahwa siswa dengan minat, nilai akademik,
 * dan preferensi yang serupa akan cocok dengan jurusan yang sama.
 *
 * Fitur utama:
 * - Menghitung kesamaan profil antar siswa menggunakan Cosine Similarity
 * - Menghasilkan rekomendasi weighted berdasarkan skor similarity siswa lain
 * - Menyediakan fallback ke rekomendasi default jika data tidak cukup
 *
 * @package App\Services
 * @extends BaseRecommendationService
 */
class CollaborativeFilteringService extends BaseRecommendationService
{
    /**
     * Mendapatkan rekomendasi jurusan untuk seorang siswa menggunakan Collaborative Filtering
     *
     * Proses:
     * 1. Validasi keberadaan siswa target
     * 2. Mengambil data siswa lain yang sudah memiliki rekomendasi
     * 3. Menghitung similarity antara siswa target dengan siswa lain
     * 4. Memfilter siswa dengan similarity > 0.2 (threshold minimum)
     * 5. Menghasilkan rekomendasi berdasarkan weighted score dari siswa serupa
     *
     * @param int $siswaId ID siswa yang akan diberikan rekomendasi
     * @param int $limit Jumlah rekomendasi yang dikembalikan (default: 5)
     * @return array Array berisi daftar rekomendasi jurusan dengan format:
     *               [
     *                   'jurusan' => Jurusan object,
     *                   'skor' => float (0.0-1.0),
     *                   'ranking' => int,
     *                   'alasan' => string (penjelasan rekomendasi)
     *               ]
     */
    public function getRecommendations($siswa, $limit = 5)
    {
        try {
            // Jika input adalah ID, cari modelnya. Jika instance Siswa, gunakan langsung.
            if (is_numeric($siswa)) {
                $siswa = Siswa::with('rekomendasis.jurusan')->find($siswa);
            }

            // Validasi keberadaan siswa
            if (!($siswa instanceof Siswa)) {
                return $this->getDefaultRecommendations($limit);
            }

            // Ambil data siswa lain untuk dihitung kemiripannya
            $otherStudents = Siswa::with('rekomendasis.jurusan')
                ->where('id', '!=', $siswa->id)
                ->whereHas('rekomendasis')
                ->get();

            // Jika tidak ada siswa lain dengan rekomendasi, gunakan rekomendasi default
            if ($otherStudents->isEmpty()) {
                return $this->getDefaultRecommendations($limit);
            }

            // Hitung kemiripan antara siswa target dengan setiap siswa lain
            $similarities = [];
            foreach ($otherStudents as $other) {
                // calculateSimilarity mengembalikan array ['total' => float, 'breakdown' => array]
                $matchResult = $this->calculateSimilarity($siswa, $other);
                $similarity = $matchResult['total'];
                
                // Threshold kemiripan: turunkan dari 0.2 ke 0.1 agar lebih inklusif
                if ($similarity > 0.1) {
                    $similarities[$other->id] = $matchResult;
                }
            }

            // Jika tidak ada siswa yang melampaui threshold similarity, gunakan rekomendasi default
            if (empty($similarities)) {
                return $this->getDefaultRecommendations($limit);
            }

            // Hasilkan rekomendasi berdasarkan weighted score dari siswa-siswa yang serupa
            $recommendations = $this->generateWeightedRecommendations($similarities, $limit);

            return $recommendations;

        } catch (\Exception $e) {
            // Log error untuk keperluan debugging dan audit
            Log::error('Error in CF: ' . $e->getMessage());
            
            // Fallback ke rekomendasi default jika terjadi error
            return $this->getDefaultRecommendations($limit);
        }
    }

    /**
     * Menghitung tingkat kesamaan (similarity) antara dua profil siswa
     *
     * Menggunakan Cosine Similarity yang mengukur sudut antara dua vektor profil.
     * Semakin dekat sudutnya (mendekati 0 derajat), semakin tinggi similarity-nya (mendekati 1.0).
     * Semakin jauh sudutnya (mendekati 90 derajat), semakin rendah similarity-nya (mendekati 0.0).
     *
     * @param Siswa $siswa1 Objek siswa pertama (biasanya siswa target)
     * @param Siswa $siswa2 Objek siswa kedua (siswa untuk dibandingkan)
     * @return array Skor similarity berupa array ['total' => float, 'breakdown' => array]
     */
    private function calculateSimilarity($siswa1, $siswa2)
    {
        // Bangun vektor profil untuk kedua siswa berdasarkan minat, nilai akademik, dan preferensi
        $profiles1 = $this->buildStudentProfile($siswa1);
        $profiles2 = $this->buildStudentProfile($siswa2);

        // Hitung similarity untuk masing-masing dimensi
        $subScores = [
            'tes' => $this->cosineSimilarity($profiles1['tes'], $profiles2['tes']),
            'akademik' => $this->cosineSimilarity($profiles1['akademik'], $profiles2['akademik']),
            'minat' => $this->cosineSimilarity($profiles1['minat'], $profiles2['minat']),
        ];

        // Definisikan bobot untuk setiap parameter
        $weights = [ 'tes' => 0.4, 'akademik' => 0.3, 'minat' => 0.3 ];

        // Gabungkan sub-skor menggunakan pembobot yang dinormalisasi
        return $this->calculateWeightedScore($subScores, $weights);
    }

    /**
     * Membangun vektor profil siswa dari berbagai atribut yang dinormalisasi
     *
     * @param Siswa $siswa Objek siswa yang akan diprofil
     * @return array Array of Vektor profil (tes, akademik, minat)
     */
    private function buildStudentProfile($siswa)
    {
        // Inisialisasi array untuk menyimpan vektor profil per kategori
        $profiles = [
            'tes' => [],
            'akademik' => [],
            'minat' => []
        ];

        // 1. Minat dan Bakat
        $minat = $siswa->minat_bakat ?? [];
        if (is_string($minat)) { $minat = json_decode($minat, true) ?? []; }
        foreach ($minat as $key => $value) {
            $profiles['minat']["minat_{$key}"] = floatval($value) / 5.0;
        }

        // 2. Nilai Akademik
        $nilai = $siswa->nilai_akademik ?? [];
        if (is_string($nilai)) { $nilai = json_decode($nilai, true) ?? []; }
        foreach ($nilai as $key => $value) {
            $profiles['akademik']["nilai_{$key}"] = floatval($value) / 100.0;
        }

        // 3. Preferensi Jurusan (disatukan ke minat)
        $preferensi = $siswa->preferensi_jurusan ?? [];
        if (is_string($preferensi)) { $preferensi = json_decode($preferensi, true) ?? []; }
        foreach ($preferensi as $key => $value) {
            $profiles['minat']["pref_{$key}"] = floatval($value) / 5.0;
        }

        // ===== Dimensi 4: Tambahan Hasil Tes Minat (Skala 1-5) =====
        $tes = $siswa->jawaban_tes_minat ?? [];
        
        // Pastikan $tes adalah array
        if (is_string($tes)) {
            $tes = json_decode($tes, true) ?? [];
        }

        // Mapping: key tes (dari dataset/seeder) → dimensi minat yang dipengaruhi
        $tesMapping = [
            'problem_solving' => ['problem_solving' => 1.0, 'logika' => 0.8, 'teknologi' => 0.5],
            'tech_interest'   => ['teknologi' => 1.0, 'logika' => 0.6, 'problem_solving' => 0.4],
            'creative_work'   => ['seni' => 1.0, 'sosial' => 0.4, 'komunikasi' => 0.6],
            'business_mind'   => ['bisnis' => 1.0, 'sosial' => 0.5, 'logika' => 0.4],
            'social_skill'    => ['sosial' => 1.0, 'komunikasi' => 0.8, 'bisnis' => 0.3],
            'analysis'        => ['logika' => 1.0, 'problem_solving' => 0.7, 'detail_work' => 0.8],
            'leadership'      => ['sosial' => 0.7, 'bisnis' => 0.5, 'komunikasi' => 0.6],
            'detail_work'     => ['detail_work' => 1.0, 'logika' => 0.6, 'perkantoran' => 0.8],
            // ponytail: map new form keys
            'tkj_hardware'       => ['teknologi' => 1.0, 'problem_solving' => 0.8, 'logika' => 0.6],
            'tkj_troubleshoot'   => ['problem_solving' => 1.0, 'logika' => 0.9, 'teknologi' => 0.8],
            'tkj_security'       => ['teknologi' => 1.0, 'logika' => 0.8, 'detail_work' => 0.7],
            'akl_pembukuan'      => ['detail_work' => 1.0, 'logika' => 0.8, 'perkantoran' => 0.9],
            'akl_pajak'          => ['logika' => 1.0, 'detail_work' => 0.9, 'bisnis' => 0.6],
            'akl_analisis'       => ['logika' => 1.0, 'problem_solving' => 0.8, 'bisnis' => 0.7],
            'otkp_kearsipan'     => ['perkantoran' => 1.0, 'detail_work' => 0.9, 'logika' => 0.5],
            'otkp_korespondensi' => ['komunikasi' => 1.0, 'perkantoran' => 0.8, 'sosial' => 0.6],
            'otkp_koordinasi'    => ['sosial' => 0.9, 'komunikasi' => 0.8, 'perkantoran' => 0.8],
            'bdp_marketing'      => ['bisnis' => 1.0, 'seni' => 0.8, 'komunikasi' => 0.9],
            'bdp_jualan'         => ['komunikasi' => 1.0, 'bisnis' => 0.9, 'sosial' => 0.8],
            'bdp_ecommerce'      => ['teknologi' => 0.8, 'bisnis' => 1.0, 'seni' => 0.7],
            'ph_pelayanan'       => ['sosial' => 1.0, 'komunikasi' => 0.9, 'detail_work' => 0.5],
            'ph_fnb'             => ['seni' => 0.7, 'detail_work' => 0.8, 'sosial' => 0.6],
            'ph_hospitality'     => ['sosial' => 1.0, 'komunikasi' => 0.9, 'bisnis' => 0.6],
        ];

        $tesScores = [];
        $tesCounts = [];
        foreach ($tes as $key => $value) {
            if (isset($tesMapping[$key])) {
                foreach ($tesMapping[$key] as $dimension => $weight) {
                    $tesScores[$dimension] = ($tesScores[$dimension] ?? 0) + ($value / 5.0) * $weight;
                    $tesCounts[$dimension] = ($tesCounts[$dimension] ?? 0) + $weight;
                }
            }
        }

        foreach ($tesScores as $dimension => $score) {
            $normalized = $score / ($tesCounts[$dimension] ?? 1);
            $profiles['tes']["minat_{$dimension}"] = $normalized;
        }

        return $profiles;
    }

    /**
     * Menghasilkan rekomendasi jurusan berdasarkan weighted score dari siswa-siswa yang serupa
     *
     * Algoritma Weighted Score:
     * 1. Untuk setiap siswa serupa, ambil semua jurusan yang direkomendasikan
     * 2. Hitung weighted score: skor_jurusan × similarity_siswa
     *    - Semakin tinggi similarity siswa, semakin besar pengaruh rekomendasinya
     *    - Skor jurusan dari siswa dengan similarity tinggi akan lebih dominan
     * 3. Aggregasi: sum semua weighted score untuk setiap jurusan
     * 4. Normalisasi: bagi dengan total similarity untuk mendapatkan skor final 0.0-1.0
     * 5. Urutkan jurusan berdasarkan skor descending dan ambil top $limit
     *
     * Contoh:
     * - Siswa A (similarity 0.9) merekomendasi Teknik dengan skor 0.8 → weighted = 0.8 × 0.9 = 0.72
     * - Siswa B (similarity 0.7) merekomendasi Teknik dengan skor 0.6 → weighted = 0.6 × 0.7 = 0.42
     * - Total weighted untuk Teknik = 0.72 + 0.42 = 1.14
     * - Jika total similarity = 1.6, maka skor final Teknik = 1.14 / 1.6 = 0.7125
     *
     * @param array $similarities Array dengan format [siswa_id => similarity_score]
     *                           Hanya berisi siswa dengan similarity > 0.2
     * @param int $limit Jumlah rekomendasi top yang akan dikembalikan
     * @return array Array rekomendasi dengan format yang sama seperti getRecommendations
     */
    private function generateWeightedRecommendations($similarities, $limit)
    {
        // Inisialisasi array untuk menyimpan agregat skor setiap jurusan
        $jurusanScores = [];
        $jurusanSimSums = []; // Menyimpan total similarity per jurusan
        
        // Hitung total similarity dari semua siswa serupa
        // Digunakan untuk normalisasi skor akhir
        $totalSimilarity = 0.0;
        foreach ($similarities as $simData) {
            $totalSimilarity += $simData['total'];
        }

        // ===== STEP 1 & 2: Hitung Weighted Score =====
        // Iterasi melalui setiap siswa yang memiliki similarity > 0.1
        foreach ($similarities as $siswaId => $simData) {
            // Ambil data siswa
            $siswa = Siswa::find($siswaId);
            $rekoms = $siswa->rekomendasis()->where('metode', 'HYBRID')->get();
            if ($rekoms->isEmpty()) $rekoms = $siswa->rekomendasis; // Fallback jika tidak ada hybrid
            
            $similarityScore = $simData['total'];
            $similarityBreakdown = $simData['breakdown'];
            
            // Iterasi melalui semua jurusan yang direkomendasikan untuk siswa ini
            foreach ($rekoms as $rekom) {
                // ID jurusan yang direkomendasikan
                $jurusanId = $rekom->jurusan_id;
                
                // Hitung weighted score: perkalian skor jurusan dengan similarity siswa
                $weight = $rekom->skor * $similarityScore;

                // Inisialisasi skor jurusan jika belum ada
                if (!isset($jurusanScores[$jurusanId])) {
                    $jurusanScores[$jurusanId] = 0.0;
                    $jurusanSimSums[$jurusanId] = 0.0;
                    $jurusanBreakdowns[$jurusanId] = ['tes' => 0.0, 'akademik' => 0.0, 'minat' => 0.0];
                }

                // Akumulasi weighted score untuk jurusan ini
                $jurusanScores[$jurusanId] += $weight;
                $jurusanSimSums[$jurusanId] += $similarityScore;
                
                // Akumulasi breakdown secara proporsional dengan similarity dan skor rekomendasi
                foreach ($similarityBreakdown as $key => $parts) {
                    $jurusanBreakdowns[$jurusanId][$key] += ($parts['contribution'] * $rekom->skor);
                }
            }
        }

        // ===== STEP 3: Normalisasi Skor (0.0-1.0) =====
        foreach ($jurusanScores as $jurusanId => $score) {
            // Skor mentah: rata-rata berbobot (weighted score / total similarity yang relevan)
            $simSum = $jurusanSimSums[$jurusanId];
            $finalScore = $simSum > 0 ? ($score / $simSum) : 0;
            $jurusanScores[$jurusanId] = min(1.0, $finalScore);
            
            // Format ulang breakdowns menjadi bentuk format persentase
            $normalizedBreakdown = [];
            foreach ($jurusanBreakdowns[$jurusanId] as $key => $val) {
                // Kontribusi absolut dari komponen
                $contrib = $simSum > 0 ? ($val / $simSum) : 0;
                
                $normalizedBreakdown[$key] = [
                    'contribution' => $contrib,
                    'percentage' => round($contrib * 100, 2) . '%'
                ];
            }
            $jurusanBreakdowns[$jurusanId] = $normalizedBreakdown;
        }

        // ===== STEP 4: Urutkan Skor Descending =====
        arsort($jurusanScores);

        // ===== STEP 5: Ambil Top $limit Rekomendasi =====
        $recommendations = [];
        $ranking = 1;

        foreach (array_slice($jurusanScores, 0, $limit, true) as $jurusanId => $score) {
            $jurusan = Jurusan::find($jurusanId);
            
            if ($jurusan) {
                $recommendations[] = [
                    'jurusan' => $jurusan,
                    'skor' => $score,
                    'breakdown' => $jurusanBreakdowns[$jurusanId],
                    'ranking' => $ranking++,
                    'alasan' => 'Berdasarkan kesamaan dengan siswa lain yang memiliki profil serupa'
                ];
            }
        }

        // Kembalikan array rekomendasi jurusan yang sudah diurutkan berdasarkan skor
        return $recommendations;
    }

    /**
     * Mendapatkan rekomendasi jurusan default sebagai fallback
     *
     * Fungsi ini digunakan ketika:
     * - Siswa tidak ditemukan di database
     * - Tidak ada siswa lain dengan data rekomendasi
     * - Semua siswa lain memiliki similarity ≤ 0.2
     * - Terjadi error/exception saat processing
     *
     * Rekomendasi default dipilih secara random dari semua jurusan aktif
     * untuk memberikan pengalaman yang bervariasi meski tidak berdasarkan data siswa.
     *
     * @param int $limit Jumlah rekomendasi default yang dikembalikan
     * @return array Array rekomendasi dengan format yang sama seperti getRecommendations
     *              Semua item akan memiliki skor 0.5 dan alasan yang sama
     */
    private function getDefaultRecommendations($limit)
    {
        // Ambil jurusan yang aktif (status = true) secara random
        // inRandomOrder() untuk memastikan rekomendasi default tidak monoton
        $jurusan = Jurusan::where('status', true)
            ->inRandomOrder()
            ->limit($limit)
            ->get();

        // Inisialisasi array untuk menyimpan rekomendasi default
        $recommendations = [];
        
        // Iterasi melalui setiap jurusan default
        foreach ($jurusan as $index => $j) {
            $recommendations[] = [
                // Objek model Jurusan
                'jurusan' => $j,
                
                // Skor neutral 0.5 untuk rekomendasi default
                // Nilai ini menunjukkan rekomendasi tanpa analisis mendalam
                'skor' => 0.5,
                'breakdown' => [
                    'tes' => ['contribution' => 0.0, 'percentage' => '0%'],
                    'akademik' => ['contribution' => 0.0, 'percentage' => '0%'],
                    'minat' => ['contribution' => 0.0, 'percentage' => '0%']
                ],
                
                // Ranking berdasarkan urutan dalam query (1-indexed)
                'ranking' => $index + 1,
                
                // Penjelasan untuk user bahwa ini adalah rekomendasi default
                'alasan' => 'Rekomendasi default berdasarkan ketersediaan jurusan'
            ];
        }

        // Kembalikan array rekomendasi default
        return $recommendations;
    }
}