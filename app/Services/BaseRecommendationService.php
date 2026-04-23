<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

/**
 * BaseRecommendationService
 *
 * Kelas dasar yang menyediakan fungsi-fungsi utilitas matematika untuk menghitung kesamaan
 * dan jarak antara vektor fitur dalam sistem rekomendasi. Kelas ini mengimplementasikan
 * beberapa algoritma populer dalam machine learning seperti Cosine Similarity, Euclidean Distance,
 * dan normalisasi fitur.
 *
 * Algoritma yang disediakan dapat digunakan untuk:
 * - Mengukur kesamaan antara profil pengguna dan program studi
 * - Membandingkan preferensi dan kemampuan siswa
 * - Memberikan rekomendasi jurusan berdasarkan kemiripan vektor fitur
 *
 * @package App\Services
 * @author Tim Pengembang Sistem Rekomendasi
 * @version 1.0
 */
class BaseRecommendationService
{
    /**
     * Menghitung Cosine Similarity antara dua vektor.
     *
     * Cosine Similarity adalah ukuran kesamaan antara dua vektor yang menghitung kosinus
     * dari sudut di antara mereka. Nilai hasil berkisar dari 0 hingga 1, di mana:
     * - 1 = vektor identik (kesamaan sempurna)
     * - 0 = vektor ortogonal (tidak ada kesamaan)
     *
     * Rumus Cosine Similarity:
     * similarity(A, B) = (A · B) / (||A|| × ||B||)
     * Di mana:
     *   - A · B = dot product (hasil kali titik) dari vektor A dan B
     *   - ||A|| = magnitude (besar) dari vektor A
     *   - ||B|| = magnitude (besar) dari vektor B
     *
     * @param array $vector1 Vektor pertama dengan format ['key' => nilai_numerik, ...]
     * @param array $vector2 Vektor kedua dengan format yang sama seperti $vector1
     *
     * @return float Nilai kesamaan kosinus antara 0 dan 1. Mengembalikan 0 jika salah satu
     *               atau kedua vektor memiliki magnitude 0 (vektor nol)
     */
    protected function cosineSimilarity($vector1, $vector2)
    {
        // Inisialisasi variabel untuk menyimpan hasil perhitungan
        $dotProduct = 0.0;    // Dot product (hasil kali titik) dari dua vektor
        $magnitude1 = 0.0;    // Magnitude (besar) dari vektor pertama
        $magnitude2 = 0.0;    // Magnitude (besar) dari vektor kedua

        // Gabungkan semua key dari kedua vektor untuk memastikan perbandingan yang lengkap
        // array_unique menghilangkan duplikat key dari kedua vektor
        $allKeys = array_unique(array_merge(array_keys($vector1), array_keys($vector2)));

        // Iterasi melalui setiap key untuk menghitung dot product dan magnitudes
        foreach ($allKeys as $key) {
            // Ambil nilai dari vektor1, gunakan 0.0 jika key tidak ada (null coalescing operator)
            $val1 = $vector1[$key] ?? 0.0;
            // Ambil nilai dari vektor2, gunakan 0.0 jika key tidak ada
            $val2 = $vector2[$key] ?? 0.0;

            // Hitung dot product: A · B = Σ(a_i × b_i)
            $dotProduct += $val1 * $val2;
            // Hitung kuadrat setiap elemen untuk magnitude vektor1: a_i²
            $magnitude1 += $val1 * $val1;
            // Hitung kuadrat setiap elemen untuk magnitude vektor2: b_i²
            $magnitude2 += $val2 * $val2;
        }

        // Hitung magnitude (besar) vektor1 dengan akar kuadrat dari jumlah kuadrat elemennya
        // ||A|| = √(Σ a_i²)
        $magnitude1 = sqrt($magnitude1);
        // Hitung magnitude (besar) vektor2
        // ||B|| = √(Σ b_i²)
        $magnitude2 = sqrt($magnitude2);

        // Jika salah satu magnitude adalah 0, vektor tidak memiliki arah yang jelas
        // sehingga kesamaan kosinus didefinisikan sebagai 0
        if ($magnitude1 == 0 || $magnitude2 == 0) {
            return 0.0;
        }

        // Hitung dan kembalikan cosine similarity
        // similarity = (A · B) / (||A|| × ||B||)
        return $dotProduct / ($magnitude1 * $magnitude2);
    }

    /**
     * Menghitung Euclidean Distance (Jarak Euclidean) antara dua vektor dan mengubahnya
     * menjadi similarity score.
     *
     * Euclidean Distance mengukur jarak lurus antara dua titik dalam ruang multidimensi.
     * Karena jarak lebih besar menunjukkan ketidaksamaan, kami mengkonversinya menjadi
     * similarity score menggunakan rumus: similarity = 1 / (1 + distance)
     *
     * Rumus Euclidean Distance:
     * distance(A, B) = √(Σ(a_i - b_i)²)
     *
     * Kemudian dikonversi menjadi similarity:
     * similarity = 1 / (1 + distance)
     *
     * @param array $vector1 Vektor pertama dengan format ['key' => nilai_numerik, ...]
     * @param array $vector2 Vektor kedua dengan format yang sama seperti $vector1
     *
     * @return float Nilai kesamaan berdasarkan jarak Euclidean (antara 0 dan 1).
     *               Semakin kecil jarak, semakin besar nilai yang dikembalikan (mendekati 1)
     */
    protected function euclideanDistance($vector1, $vector2)
    {
        // Inisialisasi variabel untuk menyimpan jumlah kuadrat selisih elemen
        $sum = 0.0;
        // Gabungkan semua key dari kedua vektor untuk memastikan perbandingan yang lengkap
        $allKeys = array_unique(array_merge(array_keys($vector1), array_keys($vector2)));

        // Iterasi melalui setiap key untuk menghitung sum of squared differences
        foreach ($allKeys as $key) {
            // Ambil nilai dari vektor1, gunakan 0.0 jika key tidak ada
            $val1 = $vector1[$key] ?? 0.0;
            // Ambil nilai dari vektor2, gunakan 0.0 jika key tidak ada
            $val2 = $vector2[$key] ?? 0.0;
            // Hitung kuadrat dari selisih: (a_i - b_i)²
            // Accumulate squared differences: Σ(a_i - b_i)²
            $sum += pow($val1 - $val2, 2);
        }

        // Hitung Euclidean distance: √(Σ(a_i - b_i)²)
        // Konversi distance menjadi similarity score menggunakan rumus: 1 / (1 + distance)
        // Rumus ini memastikan:
        //   - Ketika distance = 0 (vektor identik), similarity = 1 / (1 + 0) = 1
        //   - Semakin besar distance, semakin kecil similarity (mendekati 0)
        return 1 / (1 + sqrt($sum));
    }

    /**
     * Menormalisasi fitur-fitur ke dalam rentang 0 hingga 1.
     *
     * Normalisasi adalah proses mengubah skala nilai fitur agar berada dalam rentang yang
     * sama, sehingga fitur-fitur dengan satuan atau skala berbeda dapat dibandingkan dengan
     * adil dalam perhitungan kesamaan. Proses ini penting untuk memastikan bahwa tidak ada
     * fitur tertentu yang mendominasi perhitungan karena skala nilainya yang lebih besar.
     *
     * Rumus Normalisasi Min-Max:
     * normalized_value = (value - 0) / (max_value - 0) = value / max_value
     * Kemudian diapitkan (clamp) ke rentang [0, 1] menggunakan min() dan max()
     *
     * @param array $features Array fitur dengan format ['key' => nilai_numerik, ...]
     *                         yang akan dinormalisasi
     * @param array $maxValues Array nilai maksimum untuk setiap key dengan format
     *                          ['key' => nilai_max, ...]. Jika key tidak ada, nilai
     *                          default 100.0 akan digunakan
     *
     * @return array Array fitur yang sudah dinormalisasi dengan semua nilai berada
     *               dalam rentang [0, 1]. Format output sama dengan input ($features)
     */
    protected function normalizeFeatures($features, $maxValues = [])
    {
        // Inisialisasi array untuk menyimpan hasil normalisasi
        $normalized = [];
        // Iterasi melalui setiap fitur untuk melakukan normalisasi individual
        foreach ($features as $key => $value) {
            // Ambil nilai maksimum untuk key ini dari array $maxValues
            // Jika tidak ditemukan, gunakan nilai default 100.0
            $max = $maxValues[$key] ?? 100.0;
            // Normalisasi nilai: bagi dengan nilai maksimum untuk mendapatkan skala 0-1
            // max(0.0, ...) memastikan nilai tidak kurang dari 0 jika value negatif
            // min(1.0, ...) memastikan nilai tidak lebih dari 1 jika value/max > 1
            // Hasilnya adalah nilai yang terjamin dalam rentang [0, 1]
            $normalized[$key] = min(1.0, max(0.0, (float) $value / $max));
        }
        return $normalized;
    }

    /**
     * Menghitung skor linear berbobot dari beberapa sub-skor.
     * 
     * @param array $subScores Array sub-skor dengan format ['tes' => 0.8, 'akademik' => 0.7, 'minat' => 0.9]
     * @param array $weights Bobot untuk masing-masing sub-skor ['tes' => 0.4, 'akademik' => 0.3, 'minat' => 0.3]
     * @return array Array berisi 'total' dan 'breakdown'
     */
    protected function calculateWeightedScore($subScores, $weights)
    {
        $totalScore = 0.0;
        $breakdown = [];
        $totalWeight = array_sum($weights);

        // Jika total bobot tidak valid, kembalikan 0
        if ($totalWeight <= 0) {
            return ['total' => 0.0, 'breakdown' => []];
        }

        foreach ($weights as $key => $weight) {
            // Normalisasi bobot agar memastikan totalnya 1.0 (100%)
            $normalizedWeight = $weight / $totalWeight;
            
            // Ambil sub-skor (default 0 jika tidak ada)
            $score = $subScores[$key] ?? 0.0;
            
            // Hitung kontribusi = sub-skor * bobot yang dinormalisasi
            $contribution = $score * $normalizedWeight;
            $totalScore += $contribution;
            
            // Simpan breakdown (nilai asli dan persentase kontribusinya)
            $breakdown[$key] = [
                'score' => $score,
                'weight' => $normalizedWeight,
                'contribution' => $contribution,
                'percentage' => round($contribution * 100, 2) . '%'
            ];
        }

        return [
            'total' => $totalScore,
            'breakdown' => $breakdown
        ];
    }
}