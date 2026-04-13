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
    public function getRecommendations($siswaId, $limit = 5)
    {
        try {
            // Ambil data siswa target dengan relasi rekomendasi dan jurusan
            $targetSiswa = Siswa::with('rekomendasis.jurusan')->find($siswaId);
            
            // Jika siswa tidak ditemukan, kembalikan rekomendasi default
            if (!$targetSiswa) {
                return $this->getDefaultRecommendations($limit);
            }

            // Dapatkan semua siswa lain yang sudah memiliki rekomendasi untuk perhitungan kesamaan
            // Query ini mengecualikan siswa target dan hanya mengambil siswa yang memiliki
            // minimal satu rekomendasi (menggunakan whereHas)
            $otherSiswa = Siswa::with('rekomendasis.jurusan')
                ->where('id', '!=', $siswaId)
                ->whereHas('rekomendasis')
                ->get();

            // Jika tidak ada siswa lain dengan rekomendasi, gunakan rekomendasi default
            if ($otherSiswa->isEmpty()) {
                return $this->getDefaultRecommendations($limit);
            }

            // Hitung similarity (kesamaan) antara siswa target dengan setiap siswa lain
            // Menyimpan hasil dalam array dengan key = siswa_id dan value = nilai similarity
            $similarities = [];
            foreach ($otherSiswa as $siswa) {
                $similarity = $this->calculateSimilarity($targetSiswa, $siswa);
                
                // Filter: hanya siswa dengan similarity > 0.2 yang dipertimbangkan
                // Threshold 0.2 dipilih untuk memastikan hanya siswa dengan profil yang cukup serupa
                // yang mempengaruhi rekomendasi. Nilai ini menghindari noise dari siswa dengan
                // profil yang terlalu berbeda sambil tetap mempertahankan cukup data untuk rekomendasi
                if ($similarity > 0.2) {
                    $similarities[$siswa->id] = $similarity;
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
     * @return float Nilai similarity dalam range 0.0 hingga 1.0
     *               - 1.0 = profil identik
     *               - 0.0 = profil sama sekali berbeda
     */
    private function calculateSimilarity($siswa1, $siswa2)
    {
        // Bangun vektor profil untuk kedua siswa berdasarkan minat, nilai akademik, dan preferensi
        $profile1 = $this->buildStudentProfile($siswa1);
        $profile2 = $this->buildStudentProfile($siswa2);

        // Hitung dan kembalikan nilai cosine similarity
        // Implementasi cosineSimilarity ada di parent class BaseRecommendationService
        return $this->cosineSimilarity($profile1, $profile2);
    }

    /**
     * Membangun vektor profil siswa dari berbagai atribut yang dinormalisasi
     *
     * Profil dibuat dengan menggabungkan tiga dimensi utama:
     * 1. Minat dan Bakat - skala 1-5 dinormalisasi ke 0.0-1.0
     * 2. Nilai Akademik - skala 0-100 dinormalisasi ke 0.0-1.0
     * 3. Preferensi Jurusan - skala 1-5 dinormalisasi ke 0.0-1.0
     *
     * Normalisasi dilakukan untuk memastikan semua dimensi memiliki skala yang sama
     * dan tidak ada satu dimensi yang mendominasi perhitungan similarity.
     *
     * @param Siswa $siswa Objek siswa yang akan diprofil
     * @return array Vektor profil dengan format key => normalized_value
     *              Contoh: ['minat_matematika' => 0.8, 'nilai_ipa' => 0.75, 'pref_teknik' => 0.6]
     */
    private function buildStudentProfile($siswa)
    {
        // Inisialisasi array kosong untuk menyimpan vektor profil
        $profile = [];

        // ===== Dimensi 1: Minat dan Bakat (Skala 1-5) =====
        // Mengambil data minat bakat dengan default array kosong jika tidak ada
        $minat = $siswa->minat_bakat ?? [];
        foreach ($minat as $key => $value) {
            // Normalisasi ke range 0.0-1.0 dengan membagi 5.0
            $profile["minat_{$key}"] = $value / 5.0;
        }

        // ===== Dimensi 2: Nilai Akademik (Skala 0-100) =====
        // Mengambil data nilai akademik dengan default array kosong jika tidak ada
        $nilai = $siswa->nilai_akademik ?? [];
        foreach ($nilai as $key => $value) {
            // Normalisasi ke range 0.0-1.0 dengan membagi 100.0
            $profile["nilai_{$key}"] = $value / 100.0;
        }

        // ===== Dimensi 3: Preferensi Jurusan (Skala 1-5) =====
        // Mengambil data preferensi jurusan dengan default array kosong jika tidak ada
        $preferensi = $siswa->preferensi_jurusan ?? [];
        foreach ($preferensi as $key => $value) {
            // Normalisasi ke range 0.0-1.0 dengan membagi 5.0
            $profile["pref_{$key}"] = $value / 5.0;
        }

        // Kembalikan vektor profil yang sudah dinormalisasi
        return $profile;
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
        
        // Hitung total similarity dari semua siswa serupa
        // Digunakan untuk normalisasi skor akhir
        $totalSimilarity = array_sum($similarities);

        // ===== STEP 1 & 2: Hitung Weighted Score =====
        // Iterasi melalui setiap siswa yang memiliki similarity > 0.2
        foreach ($similarities as $siswaId => $similarity) {
            // Ambil data siswa dengan relasi rekomendasi yang sudah diberikan
            $siswa = Siswa::with('rekomendasis')->find($siswaId);
            
            // Iterasi melalui semua jurusan yang direkomendasikan untuk siswa ini
            foreach ($siswa->rekomendasis as $rekom) {
                // ID jurusan yang direkomendasikan
                $jurusanId = $rekom->jurusan_id;
                
                // Hitung weighted score: perkalian skor jurusan dengan similarity siswa
                // Formula: skor_jurusan × similarity_siswa
                // Ini memastikan rekomendasi dari siswa dengan profil lebih serupa
                // memiliki bobot lebih besar dalam keputusan final
                $weight = $rekom->skor * $similarity;

                // Inisialisasi skor jurusan jika belum ada
                if (!isset($jurusanScores[$jurusanId])) {
                    $jurusanScores[$jurusanId] = 0;
                }

                // Akumulasi weighted score untuk jurusan ini
                // Setiap siswa serupa menambah skor jurusan sesuai bobot keserupaannya
                $jurusanScores[$jurusanId] += $weight;
            }
        }

        // ===== STEP 3: Normalisasi Skor (0.0-1.0) =====
        // Bagi setiap skor dengan total similarity untuk mendapatkan rata-rata weighted
        // Ini mengkonversi skor raw menjadi nilai dalam range 0.0-1.0
        foreach ($jurusanScores as $jurusanId => $score) {
            $jurusanScores[$jurusanId] = $totalSimilarity > 0 ? $score / $totalSimilarity : 0;
        }

        // ===== STEP 4: Urutkan Skor Descending =====
        // arsort = array reverse sort (mengurutkan dari nilai terbesar ke terkecil)
        // Menjaga key-value association (array_key intact)
        arsort($jurusanScores);

        // ===== STEP 5: Ambil Top $limit Rekomendasi =====
        // Inisialisasi array untuk menyimpan hasil akhir rekomendasi
        $recommendations = [];
        
        // Counter untuk ranking (urutan prioritas rekomendasi)
        $ranking = 1;
        
        // array_slice untuk mengambil hanya $limit jurusan teratas
        // preserve_keys = true untuk mempertahankan jurusan_id sebagai key
        foreach (array_slice($jurusanScores, 0, $limit, true) as $jurusanId => $score) {
            // Ambil data jurusan dari database
            $jurusan = Jurusan::find($jurusanId);
            
            // Hanya masukkan ke rekomendasi jika jurusan ditemukan di database
            if ($jurusan) {
                $recommendations[] = [
                    // Objek model Jurusan dengan semua attributenya
                    'jurusan' => $jurusan,
                    
                    // Skor final dalam range 0.0-1.0
                    // min(1.0, $score) memastikan skor tidak pernah melebihi 1.0
                    'skor' => min(1.0, $score),
                    
                    // Urutan prioritas rekomendasi (1 = paling prioritas)
                    'ranking' => $ranking++,
                    
                    // Penjelasan mengapa jurusan ini direkomendasikan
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