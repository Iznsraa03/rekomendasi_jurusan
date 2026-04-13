# Laporan Analisis Threshold Rekomendasi Jurusan

## Ringkasan
Analisis ini dilakukan untuk mengidentifikasi apakah sistem rekomendasi jurusan memiliki nilai minimum atau ambang batas (threshold) agar rekomendasi dapat diberikan kepada siswa. Ditemukan bahwa terdapat ambang batas skor yang diterapkan secara spesifik pada dua dari tiga layanan rekomendasi yang ada: Content-Based Filtering dan Collaborative Filtering.

## Detail Analisis

### 1. `app/Services/ContentBasedFilteringService.php`
Layanan ini bertanggung jawab untuk menghasilkan rekomendasi berdasarkan kesamaan profil antara siswa dan jurusan. Dalam metode `getRecommendations`, setelah perhitungan skor kesamaan (`similarityScore`) untuk setiap jurusan, hasil rekomendasi akan disaring.

**Lokasi Threshold:**
```php
// app/Services/ContentBasedFilteringService.php
// ...
        $filteredRecommendations = array_filter($recommendations, function ($recommendation) {
            return $recommendation['score'] >= 0.1; // Example: Minimum score of 0.1
        });
// ...
```
**Penjelasan:**
Hanya rekomendasi jurusan yang memiliki nilai `score` minimal `0.1` yang akan diteruskan sebagai hasil dari layanan Content-Based Filtering. Jurusan dengan skor di bawah 0.1 akan diabaikan.

### 2. `app/Services/CollaborativeFilteringService.php`
Layanan ini menghasilkan rekomendasi dengan membandingkan preferensi siswa saat ini dengan siswa lain (collaborative filtering). Mirip dengan layanan Content-Based, hasil prediksi skor juga mengalami proses penyaringan.

**Lokasi Threshold:**
```php
// app/Services/CollaborativeFilteringService.php
// ...
        $filteredRecommendations = array_filter($predictedScores, function ($score) {
            return $score >= 0.5; // Example threshold
        });
// ...
```
**Penjelasan:**
Hanya rekomendasi jurusan yang memiliki nilai `score` prediksi minimal `0.5` yang akan diteruskan sebagai hasil dari layanan Collaborative Filtering. Jurusan dengan skor di bawah 0.5 akan diabaikan.

### 3. `app/Services/HybridRecommendationService.php`
Layanan ini mengombinasikan hasil dari `ContentBasedFilteringService` dan `CollaborativeFilteringService`. Saat ini, layanan hybrid tidak menerapkan ambang batas skor tambahan secara langsung. Sebaliknya, ia menerima dan memproses rekomendasi yang sudah difilter oleh kedua layanan individual tersebut.

## Kesimpulan
Sistem rekomendasi memang memiliki nilai minimum yang harus dicapai agar suatu jurusan direkomendasikan. Nilai-nilai ini adalah:
*   **0.1** untuk rekomendasi berbasis konten.
*   **0.5** untuk rekomendasi berbasis kolaborasi.

Kedua ambang batas ini saat ini diimplementasikan sebagai nilai *hardcoded* di dalam kode layanan masing-masing. Ini berarti untuk mengubah nilai ambang batas tersebut, kode program harus dimodifikasi secara langsung.

## Contoh Kasus Penerapan Threshold

Mari kita ambil contoh seorang siswa bernama "Budi" yang mencari rekomendasi jurusan. Sistem menghasilkan skor kesamaan untuk beberapa jurusan sebagai berikut:

**Data Hasil Awal (Sebelum Filter):**

| Jurusan | Skor Content-Based | Skor Collaborative Filtering |
| :---------------- | :-----------------: | :--------------------------: |
| Teknik Informatika | 0.9 | 0.8 |
| Kedokteran | 0.05 | 0.9 |
| Akuntansi | 0.7 | 0.4 |
| Ilmu Komunikasi | 0.3 | 0.6 |
| Sastra Inggris | 0.08 | 0.2 |

**Penerapan Threshold:**

1.  **Dari `ContentBasedFilteringService` (Threshold >= 0.1):**
    *   Teknik Informatika (0.9) -> **Diterima**
    *   Kedokteran (0.05) -> **Ditolak** (karena < 0.1)
    *   Akuntansi (0.7) -> **Diterima**
    *   Ilmu Komunikasi (0.3) -> **Diterima**
    *   Sastra Inggris (0.08) -> **Ditolak** (karena < 0.1)

    **Hasil Content-Based yang Diteruskan:** Teknik Informatika, Akuntansi, Ilmu Komunikasi

2.  **Dari `CollaborativeFilteringService` (Threshold >= 0.5):**
    *   Teknik Informatika (0.8) -> **Diterima**
    *   Kedokteran (0.9) -> **Diterima**
    *   Akuntansi (0.4) -> **Ditolak** (karena < 0.5)
    *   Ilmu Komunikasi (0.6) -> **Diterima**
    *   Sastra Inggris (0.2) -> **Ditolak** (karena < 0.5)

    **Hasil Collaborative Filtering yang Diteruskan:** Teknik Informatika, Kedokteran, Ilmu Komunikasi

**Proses `HybridRecommendationService`:**

Layanan Hybrid akan menerima dan menggabungkan hasil yang sudah difilter dari kedua layanan di atas. Misalkan, setelah penggabungan dan perankingan akhir, rekomendasi yang akan ditampilkan kepada Budi mungkin adalah:

*   Teknik Informatika
*   Ilmu Komunikasi
*   Kedokteran
*   Akuntansi

Meskipun jurusan Kedokteran memiliki skor Content-Based yang rendah (0.05) dan ditolak oleh layanan Content-Based, skor Collaborative Filtering-nya (0.9) tinggi dan berhasil melewati threshold 0.5. Oleh karena itu, Kedokteran dapat muncul di hasil akhir jika layanan Hybrid menganggap skor Collaborative-nya cukup kuat. Sebaliknya, Akuntansi yang lulus Content-Based tetapi gagal Collaborative-nya tetap bisa muncul di hasil Hybrid.

Contoh ini menunjukkan bagaimana kedua threshold bekerja secara independen di masing-masing layanan dan memengaruhi daftar jurusan yang kemudian digabungkan dan diproses oleh layanan hybrid.

## Rekomendasi (Opsional)
Untuk meningkatkan fleksibilitas dan kemudahan pengelolaan, disarankan agar nilai-nilai ambang batas (threshold) ini dijadikan konfigurasi eksternal (misalnya, di file `config/services.php` atau `config/app.php`, atau bahkan dalam tabel database) sehingga dapat diubah tanpa perlu memodifikasi kode inti aplikasi.