<?php

namespace App\Services;

use App\Models\Siswa;
use App\Models\Jurusan;
use Illuminate\Support\Facades\Log;

/**
 * ContentBasedFilteringService
 * 
 * Layanan untuk memberikan rekomendasi jurusan kepada siswa menggunakan pendekatan
 * Content-Based Filtering. Metode ini membandingkan profil siswa dengan profil jurusan
 * menggunakan teknik cosine similarity dan menambahkan bonus preferensi untuk hasil
 * yang lebih akurat.
 * 
 * Cara kerja:
 * 1. Membangun profil siswa berdasarkan minat, nilai akademik, dan hasil tes
 * 2. Membangun profil jurusan berdasarkan kriteria minat, nilai minimum, dan tags
 * 3. Menghitung kesamaan antara kedua profil menggunakan cosine similarity
 * 4. Menambahkan bonus jika siswa memiliki preferensi yang sesuai dengan jurusan
 * 5. Mengurutkan hasil dan mengambil top N rekomendasi
 */
class ContentBasedFilteringService extends BaseRecommendationService
{
    /**
     * Mendapatkan rekomendasi jurusan untuk siswa tertentu
     * 
     * Fungsi utama yang mengkoordinasikan seluruh proses rekomendasi. Pertama mengambil
     * data siswa, membangun profil mereka, menghitung kesamaan dengan setiap jurusan,
     * dan mengembalikan daftar jurusan yang paling cocok dengan penjelasan singkat.
     *
     * @param int $siswaId ID siswa yang akan direkomendasikan
     * @param int $limit Jumlah maksimum rekomendasi yang dikembalikan (default: 5)
     * @return array Array berisi rekomendasi jurusan dengan format:
     *               [
     *                   'jurusan' => Jurusan object,
     *                   'skor' => float (0.0-1.0),
     *                   'ranking' => int,
     *                   'alasan' => string
     *               ]
     */
    public function getRecommendations($siswa, $limit = 5)
    {
        try {
            // Jika input adalah ID (integer/string numerik), cari modelnya
            // Jika input sudah merupakan instance model Siswa, gunakan langsung
            if (is_numeric($siswa)) {
                $siswa = Siswa::find($siswa);
            }
            
            // Jika siswa tidak ditemukan atau input tidak valid, kembalikan rekomendasi default
            if (!($siswa instanceof Siswa)) {
                return $this->getDefaultRecommendations($limit);
            }

            // Ambil semua jurusan yang aktif (status = true) untuk dievaluasi
            $jurusanList = Jurusan::where('status', true)->get();
            
            // Hitung skor kecocokan untuk setiap jurusan
            $scores = [];
            $breakdowns = [];
            foreach ($jurusanList as $jurusan) {
                // calculateMatchScore mengembalikan array ['total' => float, 'breakdown' => array]
                $matchResult = $this->calculateMatchScore($siswa, $jurusan);
                $scores[$jurusan->id] = $matchResult['total'];
                $breakdowns[$jurusan->id] = $matchResult['breakdown'];
            }

            // Urutkan skor dari tertinggi ke terendah (descending order)
            arsort($scores);

            $recommendations = [];
            $ranking = 1;
            foreach (array_slice($scores, 0, $limit, true) as $jurusanId => $score) {
                $jurusan = Jurusan::find($jurusanId);
                if ($jurusan) {
                    $recommendations[] = [
                        'jurusan' => $jurusan,
                        'skor' => $score,
                        'breakdown' => $breakdowns[$jurusanId],
                        'ranking' => $ranking++,
                        'alasan' => $this->generateReason($siswa, $jurusan, $score)
                    ];
                }
            }

            return $recommendations;

        } catch (\Exception $e) {
            // Log error jika ada exception selama proses
            Log::error('Error in CBF: ' . $e->getMessage());
            // Kembalikan rekomendasi default jika terjadi error
            return $this->getDefaultRecommendations($limit);
        }
    }

    /**
     * Menghitung skor kecocokan antara siswa dan jurusan
     * 
     * Menggabungkan dua metrik untuk mendapatkan skor akhir:
     * - Cosine Similarity: Mengukur kesamaan profil siswa dengan profil jurusan (0.0-1.0)
     * - Preference Bonus: Memberikan bonus jika siswa memiliki preferensi yang sesuai (0.0-0.3)
     * 
     * Formula: Score = min(1.0, Similarity + PreferenceBonus)
     * 
     * Skor akhir dibatasi maksimum 1.0 untuk normalisasi.
     *
     * @param Siswa $siswa Model siswa dengan profil lengkap
     * @param Jurusan $jurusan Model jurusan dengan kriteria lengkap
     * @return array Skor kecocokan berbentuk array ['total' => float, 'breakdown' => array]
     */
    private function calculateMatchScore($siswa, $jurusan)
    {
        // Bangun representasi vektor profil siswa dari data minat, nilai, dan tes (terbagi dalam array)
        $siswaProfiles = $this->buildSiswaProfile($siswa);
        // Bangun representasi vektor profil jurusan dari kriteria dan tags (terbagi dalam array)
        $jurusanProfiles = $this->buildJurusanProfile($jurusan);

        // Hitung similarity untuk masing-masing dimensi
        $subScores = [
            'tes' => $this->cosineSimilarity($siswaProfiles['tes'], $jurusanProfiles['tes']),
            'akademik' => $this->cosineSimilarity($siswaProfiles['akademik'], $jurusanProfiles['akademik']),
            'minat' => $this->cosineSimilarity($siswaProfiles['minat'], $jurusanProfiles['minat']),
        ];

        // Tambahkan bonus untuk preferensi siswa jika dia tertarik dengan tags jurusan ke profil minat
        $preferenceBonus = $this->calculatePreferenceBonus($siswa, $jurusan);
        $subScores['minat'] = min(1.0, $subScores['minat'] + $preferenceBonus);

        // Definisikan bobot untuk setiap parameter
        // Tes 40%, Akademik 30%, Minat 30%
        $weights = [
            'tes' => 0.4,
            'akademik' => 0.3,
            'minat' => 0.3
        ];
        
        // Gabungkan sub-skor menjadi skor akhir menggunakan pembobot yang dinormalisasi
        return $this->calculateWeightedScore($subScores, $weights);
    }

    /**
     * Membangun profil vektor siswa dari berbagai atribut
     * 
     * Mengonversi data siswa (minat, nilai akademik, hasil tes) menjadi vektor numerik
     * yang dinormalisasi (0.0 - 1.0) untuk memudahkan perhitungan similarity.
     * 
     * Profil mencakup:
     * - Minat dan bakat: Dinormalisasi dari skala 1-5 menjadi 0.0-1.0
     * - Nilai akademik: Dinormalisasi dari skala 0-100 menjadi 0.0-1.0
     * - Hasil tes minat: Dinormalisasi dari skala 1-5 menjadi 0.0-1.0
     *
     * @param Siswa $siswa Model siswa
     * @return array Associative array dengan key "minat_*", "nilai_*", "tes_*" dan value 0.0-1.0
     */
    private function buildSiswaProfile($siswa)
    {
        $profiles = [
            'tes' => [],
            'akademik' => [],
            'minat' => []
        ];

        // 1. Dimensi Minat dan Bakat
        $minat = $siswa->minat_bakat ?? [];
        if (is_string($minat)) { $minat = json_decode($minat, true) ?? []; }
        foreach ($minat as $key => $value) {
            $profiles['minat']["minat_{$key}"] = floatval($value) / 5.0;
        }

        // 2. Dimensi Nilai Akademik
        $nilai = $siswa->nilai_akademik ?? [];
        if (is_string($nilai)) { $nilai = json_decode($nilai, true) ?? []; }
        foreach ($nilai as $mata_pelajaran => $val) {
            $profiles['akademik']["nilai_{$mata_pelajaran}"] = floatval($val) / 100.0;
        }

        // Ekstrak jawaban tes minat dan petakan ke dimensi minat yang relevan
        $tes = $siswa->jawaban_tes_minat ?? [];
        
        // Pastikan $tes adalah array (handle jika cast di Eloquent tidak berjalan atau data masih JSON string)
        if (is_string($tes)) {
            $tes = json_decode($tes, true) ?? [];
        }

        // Mapping: key tes (dari dataset/seeder) → dimensi minat yang dipengaruhi
        // Ini menghubungkan pertanyaan tes psikologi dengan kriteria teknis jurusan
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

        // Akumulasi skor per dimensi minat berdasarkan jawaban tes
        $tesScores  = [];
        $tesCounts  = [];
        foreach ($tes as $key => $value) {
            // ponytail: hapus tes_{$key} agar dimensi vektor sama dgn jurusan


            if (isset($tesMapping[$key])) {
                foreach ($tesMapping[$key] as $dimension => $weight) {
                    $tesScores[$dimension]  = ($tesScores[$dimension]  ?? 0) + (floatval($value) / 5.0) * $weight;
                    $tesCounts[$dimension]  = ($tesCounts[$dimension]  ?? 0) + $weight;
                }
            }
        }

        // Rata-rata berbobot per dimensi dan gabungkan ke profil tes
        foreach ($tesScores as $dimension => $score) {
            $normalized = $score / ($tesCounts[$dimension] ?? 1);
            $profiles['tes']["minat_{$dimension}"] = $normalized;
        }

        return $profiles;
    }

    /**
     * Membangun profil vektor jurusan dari berbagai kriteria
     * 
     * Mengonversi kriteria jurusan (minat yang dibutuhkan, nilai minimum, tags)
     * menjadi vektor numerik yang dinormalisasi untuk perbandingan dengan profil siswa.
     * 
     * Profil mencakup:
     * - Kriteria minat: Bobot minat yang diharapkan (dinormalisasi dari 1-5)
     * - Kriteria nilai: Nilai minimum per mata pelajaran (dinormalisasi dari 0-100)
     * - Tags: Label jurusan seperti "STEM", "Bisnis", dll (nilai 1.0 untuk ada, tidak ada jika tidak ada key)
     *
     * @param Jurusan $jurusan Model jurusan
     * @return array Associative array dengan key "minat_*", "nilai_*", "tag_*" dan value 0.0-1.0
     */
    private function buildJurusanProfile($jurusan)
    {
        $profiles = [
            'tes' => [],
            'akademik' => [],
            'minat' => []
        ];

        // 1. Kriteria Minat Jurusan
        $kriteriaMinat = $jurusan->kriteria_minat ?? [];
        if (is_string($kriteriaMinat)) { $kriteriaMinat = json_decode($kriteriaMinat, true) ?? []; }
        foreach ($kriteriaMinat as $minat => $bobot) {
            $normalized = floatval($bobot) / 5.0;
            $profiles['minat']["minat_{$minat}"] = $normalized;
            $profiles['tes']["minat_{$minat}"] = $normalized; // Tes diukur terhadap kriteria minat
        }

        // 2. Kriteria Nilai Minimum
        $kriteriaNilai = $jurusan->kriteria_nilai ?? [];
        if (is_string($kriteriaNilai)) { $kriteriaNilai = json_decode($kriteriaNilai, true) ?? []; }
        foreach ($kriteriaNilai as $mapel => $batas) {
            $profiles['akademik']["nilai_{$mapel}"] = floatval($batas) / 100.0;
        }

        // 3. Tags Jurusan
        // ponytail: dihapus loop penambahan tag_{$tag} ke minat agar tdk mendistorsi bobot
        
        return $profiles;
    }

    /**
     * Menghitung bonus preferensi untuk jurusan tertentu
     * 
     * Memberikan bonus poin jika siswa memiliki preferensi jurusan yang sesuai dengan
     * tags jurusan. Bonus ini mendorong rekomendasi ke arah yang diinginkan siswa.
     * 
     * Cara kerja:
     * 1. Ambil daftar preferensi siswa dan tags jurusan
     * 2. Untuk setiap preferensi yang cocok dengan tags, hitung: (nilai/5.0) * 0.1
     * 3. Akumulasi bonus dari semua preferensi yang cocok
     * 4. Batasi maksimum bonus hingga 0.3 untuk menghindari over-weighting preferensi
     * 
     * Mengapa bonus maksimal 0.3?
     * - Cosine similarity memberikan skor 0.0-1.0 berdasarkan kesamaan profil objektif
     * - Bonus 0.3 cukup signifikan (~30% dari skor maksimum) untuk mendorong preferensi
     * - Tapi tidak terlalu besar sehingga preferensi siswa tidak sepenuhnya mengesampingkan
     *   kecocokan profil yang sesungguhnya
     * - Ini menjaga keseimbangan antara akurasi teknis dan keinginan siswa
     *
     * @param Siswa $siswa Model siswa dengan field preferensi_jurusan
     * @param Jurusan $jurusan Model jurusan dengan field tags
     * @return float Bonus preferensi antara 0.0 hingga 0.3
     */
    private function calculatePreferenceBonus($siswa, $jurusan)
    {
        // Ambil daftar preferensi siswa
        $preferensi = $siswa->preferensi_jurusan ?? [];
        if (is_string($preferensi)) { $preferensi = json_decode($preferensi, true) ?? []; }
        
        // ponytail: cek langsung kode jurusan di array preferensi dari input form
        $bonus = 0.0;
        if (isset($preferensi[$jurusan->kode_jurusan])) {
            $bonus = (floatval($preferensi[$jurusan->kode_jurusan]) / 5.0) * 0.3;
        }

        // Batasi total bonus agar tidak melebihi 0.3
        // min(0.3, $bonus) berarti: jika bonus > 0.3, return 0.3; jika bonus <= 0.3, return bonus
        // Contoh: 4 preferensi cocok = 0.1+0.1+0.08+0.08 = 0.36, tapi dibatasi ke 0.3
        return min(0.3, $bonus); // Maksimal bonus 0.3 untuk menghindari dominasi preferensi
    }

    /**
     * Membuat penjelasan singkat mengapa jurusan ini direkomendasikan
     * 
     * Fungsi ini menganalisis kecocokan siswa dengan jurusan dan menghasilkan 1-3 alasan
     * spesifik yang mudah dipahami, berdasarkan:
     * - Kecocokan minat: Apakah siswa memiliki minat yang kuat pada bidang yang dibutuhkan?
     * - Kecocokan nilai: Apakah nilai akademik siswa memenuhi standar jurusan?
     * 
     * Threshold minat >= 4:
     * Threshold 4 dari skala 1-5 dipilih karena:
     * - Nilai 4-5 menunjukkan minat yang "kuat" atau "sangat kuat"
     * - Nilai 1-3 dianggap minat biasa atau rendah, tidak dianggap sebagai alasan rekomendasi
     * - Ini membuat penjelasan lebih bermakna dan hanya menampilkan alasan yang signifikan
     * - Membantu siswa memahami bahwa rekomendasi didasarkan pada minat serius mereka
     *
     * @param Siswa $siswa Model siswa
     * @param Jurusan $jurusan Model jurusan
     * @param float $score Skor kecocokan (tidak digunakan dalam logika tapi bisa untuk konteks)
     * @return string Penjelasan alasan rekomendasi, maksimal menampilkan 3 alasan
     */
    private function generateReason($siswa, $jurusan, $score)
    {
        // Array untuk menampung daftar alasan mengapa jurusan ini cocok
        $reasons = [];
        
        // ==================== CEK KECOCOKAN MINAT ====================
        // Ambil minat dan bakat siswa
        $minatSiswa = $siswa->minat_bakat ?? [];
        // Ambil kriteria minat yang diharapkan jurusan
        $kriteriaJurusan = $jurusan->kriteria_minat ?? [];
        
        // Periksa setiap minat yang menjadi kriteria jurusan
        foreach ($kriteriaJurusan as $minat => $bobot) {
            // Cek apakah siswa memiliki minat di bidang ini dengan nilai >= 4
            // (nilai >= 4 dari skala 1-5 dianggap sebagai minat "kuat" yang layak menjadi alasan)
            if (isset($minatSiswa[$minat]) && $minatSiswa[$minat] >= 4) {
                // Tambahkan alasan ke daftar
                $reasons[] = "Memiliki minat yang kuat dalam {$minat}";
            }
        }

        // ==================== CEK KECOCOKAN NILAI AKADEMIK ====================
        // Ambil nilai akademik siswa per mata pelajaran
        $nilaiSiswa = $siswa->nilai_akademik ?? [];
        // Ambil kriteria nilai minimum yang diharapkan jurusan
        $kriteriaNilai = $jurusan->kriteria_nilai ?? [];
        
        // Periksa setiap mata pelajaran yang menjadi kriteria nilai jurusan
        foreach ($kriteriaNilai as $mapel => $batas) {
            // Cek apakah nilai siswa pada mata pelajaran ini memenuhi minimum yang ditetapkan
            if (isset($nilaiSiswa[$mapel]) && $nilaiSiswa[$mapel] >= $batas) {
                // Tambahkan alasan ke daftar
                $reasons[] = "Nilai {$mapel} memenuhi kriteria";
            }
        }

        // Jika tidak ada alasan spesifik yang ditemukan, kembalikan pesan umum
        if (empty($reasons)) {
            return "Profil Anda cukup sesuai dengan karakteristik jurusan ini";
        }

        // Gabungkan hingga 3 alasan pertama dengan separator koma
        // Dibatasi 3 alasan agar penjelasan tetap ringkas dan mudah dibaca
        return implode(', ', array_slice($reasons, 0, 3));
    }

    /**
     * Mendapatkan rekomendasi default ketika siswa tidak ditemukan atau terjadi error
     * 
     * Mengembalikan daftar jurusan yang dipilih secara random sebagai fallback.
     * Digunakan ketika:
     * - Siswa dengan ID tertentu tidak ditemukan di database
     * - Terjadi exception selama proses kalkulasi rekomendasi
     * 
     * Semua jurusan yang dikembalikan memiliki skor 0.5 (netral) karena tidak ada
     * kalkulasi khusus, hanya untuk memastikan user tetap mendapat pilihan jurusan.
     *
     * @param int $limit Jumlah jurusan yang dikembalikan
     * @return array Array rekomendasi default dengan skor 0.5 dan alasan generic
     */
    private function getDefaultRecommendations($limit)
    {
        // Ambil jurusan yang aktif secara random, dengan batasan jumlah sesuai $limit
        $jurusan = Jurusan::where('status', true)
            ->inRandomOrder()
            ->limit($limit)
            ->get();

        // Format data jurusan menjadi struktur rekomendasi
        $recommendations = [];
        foreach ($jurusan as $index => $j) {
            // Susun setiap jurusan dengan ranking berdasarkan urutan, skor netral 0.5, dan alasan generic
            $recommendations[] = [
                'jurusan' => $j,
                'skor' => 0.5,
                'breakdown' => [
                    'tes' => ['contribution' => 0.0, 'percentage' => '0%'],
                    'akademik' => ['contribution' => 0.0, 'percentage' => '0%'],
                    'minat' => ['contribution' => 0.0, 'percentage' => '0%']
                ],
                'ranking' => $index + 1,
                'alasan' => 'Rekomendasi berdasarkan ketersediaan jurusan'
            ];
        }

        return $recommendations;
    }
}
