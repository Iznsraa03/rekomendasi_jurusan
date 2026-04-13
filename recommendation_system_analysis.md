# Analisis Mekanisme Sistem Rekomendasi

Dokumen ini menganalisis cara kerja dan logika di balik layanan sistem rekomendasi jurusan yang ada di `app/Services`.

## 1. Ringkasan Mekanisme Rekomendasi

Sistem ini menggunakan **pendekatan hybrid** yang menggabungkan dua metode utama: **Content-Based Filtering (CBF)** dan **Collaborative Filtering (CF)**. Tujuannya adalah untuk memberikan rekomendasi yang akurat dengan memanfaatkan kelebihan dari masing-masing metode.

- **Content-Based Filtering (CBF)**: Memberikan rekomendasi berdasarkan kemiripan antara profil siswa (minat, nilai, dll.) dengan profil jurusan (kriteria, mata pelajaran, dll.).
- **Collaborative Filtering (CF)**: Memberikan rekomendasi berdasarkan "kebijaksanaan orang banyak" (wisdom of the crowd). Jurusan direkomendasikan kepada seorang siswa jika siswa lain dengan profil serupa juga menyukai jurusan tersebut.
- **Hybrid Recommendation**: Menggabungkan skor dari kedua metode di atas dengan bobot tertentu (60% CBF, 40% CF) untuk menghasilkan skor akhir yang lebih seimbang.

Alur kerjanya adalah sebagai berikut:
1.  Siswa mengisi form tes minat dan bakat.
2.  Data siswa (nilai, minat, preferensi) disimpan.
3.  Sistem menjalankan `ContentBasedFilteringService` dan `CollaborativeFilteringService` secara terpisah.
4.  `HybridRecommendationService` mengambil hasil dari kedua layanan tersebut, menggabungkannya, dan menghasilkan daftar rekomendasi final.

---

## 2. Analisis Detail per Service

### `BaseRecommendationService.php`

Ini adalah kelas dasar yang berisi fungsi-fungsi matematis umum yang digunakan oleh layanan lain.

- **`cosineSimilarity($vector1, $vector2)`**: Fungsi inti yang menghitung kemiripan antara dua vektor (misalnya, profil siswa vs. profil jurusan). Semakin tinggi nilainya (mendekati 1.0), semakin mirip kedua item tersebut.
- **`euclideanDistance($vector1, $vector2)`**: Metode alternatif untuk mengukur jarak antara dua vektor. Saat ini, fungsi ini **tidak digunakan** dalam alur rekomendasi utama.
- **`normalizeFeatures($features, ...)`**: Fungsi utilitas untuk mengubah skala nilai fitur ke rentang antara 0 dan 1. Fungsi ini juga **tidak digunakan secara eksplisit** karena normalisasi dilakukan secara manual di dalam setiap service.

### `ContentBasedFilteringService.php`

Layanan ini merekomendasikan jurusan dengan mencocokkan "konten" profil siswa dengan "konten" profil jurusan.

**Cara Kerja:**

1.  **`getRecommendations($siswaId, ...)`**:
    - Mengambil data siswa dan semua data jurusan yang aktif.
    - Untuk setiap jurusan, ia memanggil `calculateMatchScore()` untuk menghitung skor kecocokan.
    - Mengurutkan jurusan berdasarkan skor tertinggi dan mengembalikannya sebagai rekomendasi.

2.  **`calculateMatchScore($siswa, $jurusan)`**:
    - Membangun dua vektor numerik: satu untuk siswa (`buildSiswaProfile`) dan satu untuk jurusan (`buildJurusanProfile`).
    - Menghitung kemiripan antara kedua vektor ini menggunakan `cosineSimilarity`.
    - Menambahkan skor bonus (`calculatePreferenceBonus`) jika jurusan tersebut cocok dengan preferensi eksplisit yang dipilih siswa.
    - Skor akhir adalah **(Skor Similaritas + Skor Bonus)**.

3.  **`buildSiswaProfile($siswa)`**:
    - Mengubah data kualitatif siswa (minat, nilai, jawaban tes) menjadi sebuah vektor numerik. Contohnya: `['minat_teknologi' => 0.8, 'nilai_matematika' => 0.75, ...]`

4.  **`buildJurusanProfile($jurusan)`**:
    - Mengubah data kriteria jurusan (kriteria minat, kriteria nilai, tags) menjadi sebuah vektor numerik. Contohnya: `['minat_teknologi' => 1.0, 'nilai_matematika' => 0.7, 'tag_it' => 1.0, ...]`

### `CollaborativeFilteringService.php`

Layanan ini merekomendasikan jurusan berdasarkan preferensi dari siswa lain yang memiliki profil serupa. Ini adalah implementasi dari **User-Based Collaborative Filtering**.

**Cara Kerja:**

1.  **`getRecommendations($siswaId, ...)`**:
    - Mengambil data siswa target dan semua siswa lainnya.
    - Untuk setiap siswa lain, ia memanggil `calculateSimilarity()` untuk menghitung tingkat kemiripan profil antara siswa target dan siswa lain tersebut.
    - Hanya siswa dengan skor similaritas di atas 0.2 yang dianggap "serupa".

2.  **`generateWeightedRecommendations($similarities, ...)`**:
    - Jika ditemukan siswa serupa, layanan ini akan mulai menghitung skor prediksi untuk setiap jurusan.
    - **Logika Inti**: Skor sebuah jurusan dihitung dengan menjumlahkan `(skor_rekomendasi_siswa_serupa * tingkat_similaritas)`. Artinya, rekomendasi dari siswa yang lebih mirip akan memiliki bobot lebih besar.
    - Skor akhir dinormalisasi dengan membaginya dengan total similaritas.

3.  **`buildStudentProfile($siswa)`**:
    - Sama seperti pada CBF, fungsi ini membuat vektor numerik dari profil siswa untuk dibandingkan dengan siswa lain.

### `HybridRecommendationService.php`

Layanan ini bertugas menggabungkan hasil dari CF dan CBF.

**Cara Kerja:**

1.  **`getRecommendations($siswaId, ...)`**:
    - Memanggil `getRecommendations()` dari `cfService` dan `cbfService` untuk mendapatkan dua set rekomendasi.
    - Menggabungkan kedua set hasil tersebut ke dalam satu array.
    - Menghitung **skor hybrid** untuk setiap jurusan dengan rumus:
      ```
      hybridScore = (skor_cf * 0.4) + (skor_cbf * 0.6)
      ```
      Ini menunjukkan bahwa sistem lebih memprioritaskan hasil dari Content-Based Filtering (CBF).
    - Mengurutkan jurusan berdasarkan skor hybrid tertinggi dan mengembalikannya sebagai hasil akhir.

---

## 3. Perbandingan dengan Rumus Standar

### Cosine Similarity

Rumus standar untuk Cosine Similarity adalah:

```
Similarity(A, B) = (A · B) / (||A|| * ||B||)
```

- `A · B`: Dot product dari vektor A dan B.
- `||A||`: Magnitudo (panjang) dari vektor A.

**Perbandingan dengan Kode:**

Implementasi `cosineSimilarity()` di `BaseRecommendationService.php` **sesuai** dengan rumus standar.

- `$dotProduct` menghitung `A · B`.
- `$magnitude1` dan `$magnitude2` menghitung `||A||` dan `||B||`.
- `return $dotProduct / ($magnitude1 * $magnitude2)` adalah implementasi langsung dari rumus tersebut.

### Content-Based Filtering (CBF)

Metodologi CBF standar adalah merepresentasikan item dan preferensi pengguna sebagai vektor, lalu menghitung kemiripan di antara keduanya.

**Perbandingan dengan Kode:**

Implementasi di `ContentBasedFilteringService.php` **sesuai** dengan pendekatan standar.
- **Representasi Vektor**: `buildSiswaProfile()` dan `buildJurusanProfile()` berfungsi untuk membuat vektor fitur dari siswa dan jurusan.
- **Kalkulasi Kemiripan**: `cosineSimilarity()` digunakan untuk menghitung skor kemiripan antara vektor siswa dan vektor jurusan.
- **Bonus**: Kode ini menambahkan logika bonus (`calculatePreferenceBonus`) yang merupakan kustomisasi umum untuk memberikan bobot lebih pada preferensi yang dinyatakan secara eksplisit oleh pengguna.

### User-Based Collaborative Filtering (CF)

Metodologi User-Based CF standar melibatkan langkah-langkah berikut:
1.  Menemukan pengguna yang paling mirip dengan pengguna target (disebut *neighbors*).
2.  Memprediksi rating/skor untuk item yang belum pernah dilihat oleh pengguna target, berdasarkan rating dari para *neighbors*-nya.

Rumus prediksi yang umum digunakan adalah **Weighted Average**:

```
Prediksi(u, i) = avg_rating(u) + [ Σ ( kemiripan(u,v) * (rating(v,i) - avg_rating(v)) ) / Σ |kemiripan(u,v)| ]
```
- `u`: pengguna target
- `i`: item yang akan diprediksi
- `v`: pengguna lain (neighbor)

**Perbandingan dengan Kode:**

Implementasi di `CollaborativeFilteringService.php` adalah versi yang lebih sederhana dari User-Based CF.
- **Perbedaan Utama**: Kode ini tidak menggunakan `rating` (seperti rating bintang 1-5), melainkan `skor` rekomendasi yang sudah ada dari siswa lain.
- **Logika `generateWeightedRecommendations`**: Fungsi ini pada dasarnya mengimplementasikan **weighted average** dari skor-skor yang ada.
  - `weight = $rekom->skor * $similarity`: Ini adalah inti dari pembobotan.
  - `score / $totalSimilarity`: Ini adalah langkah normalisasi.

Meskipun tidak mengimplementasikan rumus prediksi standar secara harfiah (karena tidak ada data `rating`), logika yang digunakan **valid** dan sejalan dengan prinsip dasar User-Based CF, yaitu memberikan bobot lebih pada rekomendasi dari pengguna yang lebih mirip.

---

## 4. Kesimpulan

- Sistem rekomendasi ini dibangun dengan baik menggunakan arsitektur hybrid yang menggabungkan kekuatan CBF dan CF.
- Implementasi matematis, terutama `cosineSimilarity`, sudah benar dan sesuai dengan standar teoretis.
- Logika CF disederhanakan namun tetap efektif untuk konteks sistem ini, di mana tidak ada data rating eksplisit dari pengguna.
- Pembobotan pada layanan hybrid (60% CBF, 40% CF) menunjukkan bahwa sistem lebih mengandalkan data profil siswa-jurusan (konten) daripada data dari siswa lain (kolaboratif), yang merupakan pilihan desain yang logis, terutama jika data interaksi siswa masih sedikit.
- Ada kode yang tidak terpakai (`euclideanDistance` dan `normalizeFeatures`) yang bisa dibersihkan untuk efisiensi.
