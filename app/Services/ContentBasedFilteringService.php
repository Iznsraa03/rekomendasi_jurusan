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
    public function getRecommendations($siswaId, $limit = 5)
    {
        try {
            // Cari data siswa berdasarkan ID yang diberikan
            $siswa = Siswa::find($siswaId);
            
            // Jika siswa tidak ditemukan, kembalikan rekomendasi default (random)
            if (!$siswa) {
                return $this->getDefaultRecommendations($limit);
            }

            // Ambil semua jurusan yang aktif (status = true) untuk dievaluasi
            $jurusanList = Jurusan::where('status', true)->get();
            
            // Hitung skor kecocokan untuk setiap jurusan
            $scores = [];
            foreach ($jurusanList as $jurusan) {
                // calculateMatchScore menghitung nilai kecocokan (0.0 - 1.0) antara siswa dan jurusan
                $score = $this->calculateMatchScore($siswa, $jurusan);
                $scores[$jurusan->id] = $score;
            }

            // Urutkan skor dari tertinggi ke terendah (descending order)
            arsort($scores);

            // Ambil top N jurusan dengan skor tertinggi dan format hasilnya
            $recommendations = [];
            $ranking = 1;
            foreach (array_slice($scores, 0, $limit, true) as $jurusanId => $score) {
                // Ambil detail jurusan berdasarkan ID
                $jurusan = Jurusan::find($jurusanId);
                if ($jurusan) {
                    // Susun array rekomendasi dengan semua informasi yang diperlukan
                    $recommendations[] = [
                        'jurusan' => $jurusan,
                        'skor' => $score,
                        'ranking' => $ranking++,
                        // generateReason membuat penjelasan kenapa jurusan ini direkomendasikan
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
     * @return float Skor kecocokan antara 0.0 hingga 1.0
     */
    private function calculateMatchScore($siswa, $jurusan)
    {
        // Bangun representasi vektor profil siswa dari data minat, nilai, dan tes
        $siswaProfile = $this->buildSiswaProfile($siswa);
        // Bangun representasi vektor profil jurusan dari kriteria dan tags
        $jurusanProfile = $this->buildJurusanProfile($jurusan);

        // Hitung cosine similarity: mengukur kesamaan sudut antara dua vektor profil
        // Semakin dekat sudutnya (semakin kecil), semakin mirip profilnya (nilai mendekati 1.0)
        $similarity = $this->cosineSimilarity($siswaProfile, $jurusanProfile);

        // Tambahkan bonus untuk preferensi siswa jika dia tertarik dengan tags jurusan
        // Ini meningkatkan skor jika ada kecocokan preferensi eksplisit dari siswa
        $preferenceBonus = $this->calculatePreferenceBonus($siswa, $jurusan);

        // Gabungkan similarity dan bonus, capped pada 1.0 untuk tetap dalam range valid
        // Contoh: similarity=0.75 + bonus=0.15 = min(1.0, 0.90) = 0.90
        return min(1.0, $similarity + $preferenceBonus);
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
        $profile = [];

        // Ekstrak data minat dan bakat siswa, default ke array kosong jika tidak ada
        // Minat bakat biasanya berisi rating 1-5 untuk berbagai jenis minat
        $minat = $siswa->minat_bakat ?? [];
        foreach ($minat as $key => $value) {
            // Normalisasi dari skala 1-5 ke 0.0-1.0 dengan membagi 5.0
            // Contoh: nilai 5 (minat maksimal) menjadi 1.0, nilai 1 menjadi 0.2
            $profile["minat_{$key}"] = $value / 5.0;
        }

        // Ekstrak data nilai akademik siswa per mata pelajaran
        // Nilai akademik biasanya berupa angka 0-100
        $nilai = $siswa->nilai_akademik ?? [];
        foreach ($nilai as $mata_pelajaran => $nilai) {
            // Normalisasi dari skala 0-100 ke 0.0-1.0 dengan membagi 100.0
            // Contoh: nilai 85 menjadi 0.85, nilai 70 menjadi 0.70
            $profile["nilai_{$mata_pelajaran}"] = $nilai / 100.0;
        }

        // Ekstrak jawaban tes minat dan petakan ke dimensi minat yang relevan
        // Key tes dikelompokkan per jurusan → dikonversi ke bobot minat generik
        $tes = $siswa->jawaban_tes_minat ?? [];

        // Mapping: key tes → dimensi minat yang dipengaruhi
        $tesMapping = [
            // TKJ → teknologi + logika
            'tkj_hardware'     => ['teknologi' => 1.0, 'logika' => 0.5],
            'tkj_troubleshoot' => ['teknologi' => 0.7, 'logika' => 1.0],
            'tkj_security'     => ['teknologi' => 0.8, 'logika' => 0.7],
            // AKL → bisnis + logika + detail
            'akl_pembukuan'    => ['bisnis' => 0.6, 'logika' => 0.8, 'detail_work' => 1.0],
            'akl_pajak'        => ['bisnis' => 0.8, 'logika' => 0.7, 'detail_work' => 0.8],
            'akl_analisis'     => ['bisnis' => 0.7, 'logika' => 1.0, 'detail_work' => 0.7],
            // OTKP → sosial + detail + komunikasi
            'otkp_kearsipan'   => ['sosial' => 0.4, 'detail_work' => 1.0],
            'otkp_korespondensi' => ['sosial' => 0.7, 'detail_work' => 0.6],
            'otkp_koordinasi'  => ['sosial' => 0.8, 'detail_work' => 0.5],
            // BDP → bisnis + sosial + kreativitas
            'bdp_marketing'    => ['bisnis' => 0.8, 'sosial' => 0.5, 'seni' => 0.5],
            'bdp_jualan'       => ['bisnis' => 0.9, 'sosial' => 0.8],
            'bdp_ecommerce'    => ['bisnis' => 1.0, 'teknologi' => 0.5, 'sosial' => 0.4],
            // PH → sosial + komunikasi
            'ph_pelayanan'     => ['sosial' => 1.0, 'detail_work' => 0.4],
            'ph_fnb'           => ['sosial' => 0.7, 'seni' => 0.5],
            'ph_hospitality'   => ['sosial' => 0.9, 'bisnis' => 0.4],
        ];

        // Akumulasi skor per dimensi minat berdasarkan jawaban tes
        $tesScores  = [];
        $tesCounts  = [];
        foreach ($tes as $key => $value) {
            // Simpan juga sebagai tes_{key} untuk referensi langsung
            $profile["tes_{$key}"] = $value / 5.0;

            if (isset($tesMapping[$key])) {
                foreach ($tesMapping[$key] as $dimension => $weight) {
                    $tesScores[$dimension]  = ($tesScores[$dimension]  ?? 0) + ($value / 5.0) * $weight;
                    $tesCounts[$dimension]  = ($tesCounts[$dimension]  ?? 0) + $weight;
                }
            }
        }

        // Rata-rata berbobot per dimensi dan gabungkan ke profil
        // Gunakan bobot 0.4 agar tidak mendominasi data minat_bakat langsung
        foreach ($tesScores as $dimension => $score) {
            $normalized = $score / ($tesCounts[$dimension] ?? 1);
            $existing   = $profile["minat_{$dimension}"] ?? 0;
            // Blending: 60% dari data minat_bakat langsung + 40% dari hasil tes
            $profile["minat_{$dimension}"] = ($existing * 0.6) + ($normalized * 0.4);
        }

        return $profile;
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
        $profile = [];

        // Ekstrak kriteria minat yang diperlukan oleh jurusan
        // Berisi bobot (importance) untuk setiap jenis minat yang diharapkan, skala 1-5
        $kriteriaMinat = $jurusan->kriteria_minat ?? [];
        foreach ($kriteriaMinat as $minat => $bobot) {
            // Normalisasi bobot dari 1-5 ke 0.0-1.0
            // Minat dengan bobot tinggi menunjukkan minat yang sangat penting untuk jurusan ini
            $profile["minat_{$minat}"] = $bobot / 5.0;
        }

        // Ekstrak kriteria nilai minimum per mata pelajaran yang harus dipenuhi siswa
        // Berisi nilai standar minimum (0-100) untuk diterima di jurusan
        $kriteriaNilai = $jurusan->kriteria_nilai ?? [];
        foreach ($kriteriaNilai as $mapel => $batas) {
            // Normalisasi nilai minimum dari 0-100 ke 0.0-1.0
            // Contoh: jika nilai minimum 70, menjadi 0.70
            $profile["nilai_{$mapel}"] = $batas / 100.0;
        }

        // Ekstrak tags/label jurusan yang mendeskripsikan karakteristik jurusan
        // Tags adalah string seperti "STEM", "Seni", "Bisnis", dll yang mempermudah kategorisasi
        $tags = $jurusan->tags ?? [];
        foreach ($tags as $tag) {
            // Setiap tag yang ada diberi nilai 1.0 (presence indicator)
            // Tags yang tidak ada dalam array tidak akan ada dalam profil
            $profile["tag_{$tag}"] = 1.0;
        }

        return $profile;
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
        // Ambil daftar preferensi siswa (apa yang dia inginkan), default kosong jika tidak ada
        $preferensi = $siswa->preferensi_jurusan ?? [];
        // Ambil daftar tags jurusan (kategori/label jurusan)
        $jurusanTags = $jurusan->tags ?? [];
        
        // Akumulator untuk menghitung total bonus
        $bonus = 0.0;
        // Periksa setiap preferensi siswa
        foreach ($preferensi as $pref => $value) {
            // Jika preferensi ada dalam tags jurusan, berikan bonus
            if (in_array($pref, $jurusanTags)) {
                // Hitung bonus: (nilai preferensi / 5.0) * 0.1
                // Contoh: preferensi bernilai 5 pada tag yang cocok = (5/5.0)*0.1 = 0.1
                // Contoh: preferensi bernilai 3 pada tag yang cocok = (3/5.0)*0.1 = 0.06
                $bonus += ($value / 5.0) * 0.1; // Bonus maksimal 0.1 per preferensi yang cocok
            }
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
                'ranking' => $index + 1,
                'alasan' => 'Rekomendasi berdasarkan ketersediaan jurusan'
            ];
        }

        return $recommendations;
    }
}
