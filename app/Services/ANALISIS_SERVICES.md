# 📘 Analisis File Services — Sistem Rekomendasi Jurusan

> Dokumen ini menjelaskan fungsi-fungsi yang terdapat pada folder `app/Services` dalam proyek Laravel **Sistem Rekomendasi Jurusan**.

---

## 📁 Struktur File

```
app/Services/
├── BaseRecommendationService.php
├── CollaborativeFilteringService.php
├── ContentBasedFilteringService.php
└── HybridRecommendationService.php
```

---

## 1. `BaseRecommendationService.php`

**Deskripsi:**
Kelas dasar (*base class*) yang menyediakan fungsi-fungsi matematika umum yang digunakan oleh service-service lain melalui *inheritance*. Kelas ini tidak berdiri sendiri, melainkan diwarisi oleh `CollaborativeFilteringService` dan `ContentBasedFilteringService`.

---

### 🔹 `cosineSimilarity($vector1, $vector2)`

| Properti | Detail |
|---|---|
| **Akses** | `protected` |
| **Parameter** | `$vector1` (array), `$vector2` (array) |
| **Return** | `float` — nilai antara 0.0 hingga 1.0 |

**Penjelasan:**
Menghitung **kemiripan kosinus** antara dua vektor (array asosiatif). Metode ini mengukur seberapa mirip arah dua vektor dalam ruang multidimensi, terlepas dari besarnya nilai masing-masing.

**Alur kerja:**
1. Gabungkan semua key dari kedua vektor.
2. Hitung **dot product** (perkalian elemen-elemen yang bersesuaian).
3. Hitung **magnitudo** (panjang) dari masing-masing vektor.
4. Kembalikan hasil `dot product / (magnitude1 × magnitude2)`.
5. Jika salah satu vektor bernilai nol, kembalikan `0.0`.

**Rumus:**
```
cos(θ) = (A · B) / (||A|| × ||B||)
```

**Kapan digunakan:** Untuk membandingkan profil siswa dengan profil jurusan, atau membandingkan profil antar siswa.

---

### 🔹 `euclideanDistance($vector1, $vector2)`

| Properti | Detail |
|---|---|
| **Akses** | `protected` |
| **Parameter** | `$vector1` (array), `$vector2` (array) |
| **Return** | `float` — nilai antara 0.0 hingga 1.0 |

**Penjelasan:**
Menghitung **jarak Euclidean** antara dua vektor, lalu mengkonversinya menjadi nilai **kemiripan** (semakin kecil jarak, semakin besar nilai similarity yang dikembalikan).

**Alur kerja:**
1. Hitung selisih setiap elemen dari kedua vektor, lalu kuadratkan.
2. Jumlahkan semua hasil kuadrat.
3. Ambil akar kuadrat dari jumlah tersebut.
4. Konversi ke similarity dengan rumus `1 / (1 + jarak)`.

**Rumus:**
```
similarity = 1 / (1 + √(Σ(a_i - b_i)²))
```

> ⚠️ Fungsi ini tersedia di base class namun **belum digunakan secara aktif** dalam service turunan saat ini.

---

### 🔹 `normalizeFeatures($features, $maxValues = [])`

| Properti | Detail |
|---|---|
| **Akses** | `protected` |
| **Parameter** | `$features` (array), `$maxValues` (array opsional) |
| **Return** | `array` — array yang telah dinormalisasi ke rentang [0.0, 1.0] |

**Penjelasan:**
Menormalisasi nilai-nilai fitur ke dalam rentang **0.0 hingga 1.0** menggunakan **Min-Max Normalization**. Jika nilai maksimum tidak disediakan, default-nya adalah `100.0`.

**Alur kerja:**
1. Iterasi setiap fitur.
2. Bagi nilai fitur dengan nilai maksimumnya (`maxValues[$key]` atau default `100.0`).
3. Pastikan hasilnya berada di rentang [0.0, 1.0] menggunakan `min` dan `max`.

**Rumus:**
```
normalized = min(1.0, max(0.0, value / max_value))
```

---

## 2. `CollaborativeFilteringService.php`

**Deskripsi:**
Mengimplementasikan metode **Collaborative Filtering (CF)** — merekomendasikan jurusan kepada siswa berdasarkan kesamaan profil dengan siswa-siswa lain yang telah memiliki rekomendasi sebelumnya. Prinsipnya: *"Siswa yang mirip denganmu memilih jurusan ini."*

**Extends:** `BaseRecommendationService`

---

### 🔹 `getRecommendations($siswaId, $limit = 5)` *(public)*

| Properti | Detail |
|---|---|
| **Akses** | `public` |
| **Parameter** | `$siswaId` (int), `$limit` (int, default 5) |
| **Return** | `array` — daftar rekomendasi jurusan |

**Penjelasan:**
Fungsi utama yang menjadi entry point untuk mendapatkan rekomendasi berbasis Collaborative Filtering. Mengorkestrasi seluruh proses dari mengambil data siswa, menghitung similarity, hingga menghasilkan rekomendasi.

**Alur kerja:**
1. Cari data siswa target berdasarkan `$siswaId`.
2. Jika tidak ditemukan → kembalikan **rekomendasi default**.
3. Ambil semua siswa lain yang **sudah memiliki rekomendasi**.
4. Jika tidak ada siswa lain → kembalikan **rekomendasi default**.
5. Hitung **similarity** antara siswa target dengan setiap siswa lain.
6. Filter: hanya simpan siswa dengan similarity **> 0.2** (threshold).
7. Jika tidak ada yang lolos threshold → kembalikan **rekomendasi default**.
8. Generate rekomendasi berbobot dari siswa-siswa yang mirip.

---

### 🔹 `calculateSimilarity($siswa1, $siswa2)` *(private)*

| Properti | Detail |
|---|---|
| **Akses** | `private` |
| **Parameter** | `$siswa1` (Siswa model), `$siswa2` (Siswa model) |
| **Return** | `float` — nilai similarity antara 0.0 dan 1.0 |

**Penjelasan:**
Menghitung kemiripan antara dua siswa dengan cara membangun profil masing-masing siswa lalu menghitung cosine similarity-nya.

**Alur kerja:**
1. Bangun profil vektor untuk `$siswa1` menggunakan `buildStudentProfile`.
2. Bangun profil vektor untuk `$siswa2` menggunakan `buildStudentProfile`.
3. Hitung dan kembalikan `cosineSimilarity` dari kedua profil.

---

### 🔹 `buildStudentProfile($siswa)` *(private)*

| Properti | Detail |
|---|---|
| **Akses** | `private` |
| **Parameter** | `$siswa` (Siswa model) |
| **Return** | `array` — profil vektor siswa |

**Penjelasan:**
Membangun representasi vektor numerik dari profil seorang siswa. Vektor ini digunakan untuk perbandingan antar siswa.

**Komponen vektor:**

| Komponen | Sumber Data | Normalisasi | Prefix Key |
|---|---|---|---|
| Minat & Bakat | `siswa->minat_bakat` | dibagi 5.0 (skala 1-5) | `minat_` |
| Nilai Akademik | `siswa->nilai_akademik` | dibagi 100.0 (skala 0-100) | `nilai_` |
| Preferensi Jurusan | `siswa->preferensi_jurusan` | dibagi 5.0 (skala 1-5) | `pref_` |

---

### 🔹 `generateWeightedRecommendations($similarities, $limit)` *(private)*

| Properti | Detail |
|---|---|
| **Akses** | `private` |
| **Parameter** | `$similarities` (array), `$limit` (int) |
| **Return** | `array` — daftar rekomendasi terurut |

**Penjelasan:**
Menghasilkan rekomendasi jurusan dengan memberikan bobot berdasarkan tingkat similarity antar siswa. Jurusan yang dipilih oleh banyak siswa yang mirip akan mendapat skor lebih tinggi.

**Alur kerja:**
1. Iterasi setiap siswa yang mirip beserta similarity-nya.
2. Ambil rekomendasi jurusan milik siswa tersebut.
3. Akumulasi skor: `skor_jurusan += skor_rekomendasi × similarity`.
4. Normalisasi semua skor dengan membagi total similarity.
5. Urutkan jurusan berdasarkan skor tertinggi (`arsort`).
6. Ambil `$limit` teratas dan bentuk array hasil rekomendasi.

---

### 🔹 `getDefaultRecommendations($limit)` *(private)*

| Properti | Detail |
|---|---|
| **Akses** | `private` |
| **Parameter** | `$limit` (int) |
| **Return** | `array` — daftar rekomendasi default |

**Penjelasan:**
Fallback ketika tidak ada data yang cukup untuk menghasilkan rekomendasi berbasis CF. Mengambil jurusan aktif secara **acak** dari database.

**Skor default:** `0.5` untuk setiap jurusan.

---

## 3. `ContentBasedFilteringService.php`

**Deskripsi:**
Mengimplementasikan metode **Content-Based Filtering (CBF)** — merekomendasikan jurusan berdasarkan **kecocokan antara profil siswa dengan karakteristik jurusan**. Prinsipnya: *"Jurusan ini cocok karena sesuai dengan minat dan nilai akademikmu."*

**Extends:** `BaseRecommendationService`

---

### 🔹 `getRecommendations($siswaId, $limit = 5)` *(public)*

| Properti | Detail |
|---|---|
| **Akses** | `public` |
| **Parameter** | `$siswaId` (int), `$limit` (int, default 5) |
| **Return** | `array` — daftar rekomendasi jurusan |

**Penjelasan:**
Fungsi utama untuk mendapatkan rekomendasi berbasis Content-Based Filtering. Menghitung skor kecocokan antara profil siswa dengan setiap jurusan yang aktif.

**Alur kerja:**
1. Cari data siswa berdasarkan `$siswaId`.
2. Jika tidak ditemukan → kembalikan **rekomendasi default**.
3. Ambil semua jurusan dengan status aktif.
4. Hitung **match score** antara siswa dengan setiap jurusan.
5. Urutkan skor dari tertinggi ke terendah (`arsort`).
6. Ambil `$limit` teratas dan sertakan **alasan** rekomendasi.

---

### 🔹 `calculateMatchScore($siswa, $jurusan)` *(private)*

| Properti | Detail |
|---|---|
| **Akses** | `private` |
| **Parameter** | `$siswa` (Siswa model), `$jurusan` (Jurusan model) |
| **Return** | `float` — skor kecocokan antara 0.0 dan 1.0 |

**Penjelasan:**
Menghitung seberapa cocok seorang siswa dengan suatu jurusan. Menggabungkan **cosine similarity** profil dengan **bonus preferensi**.

**Alur kerja:**
1. Bangun profil vektor siswa (`buildSiswaProfile`).
2. Bangun profil vektor jurusan (`buildJurusanProfile`).
3. Hitung cosine similarity antara keduanya.
4. Hitung bonus preferensi (`calculatePreferenceBonus`).
5. Kembalikan `min(1.0, similarity + preferenceBonus)`.

---

### 🔹 `buildSiswaProfile($siswa)` *(private)*

| Properti | Detail |
|---|---|
| **Akses** | `private` |
| **Parameter** | `$siswa` (Siswa model) |
| **Return** | `array` — profil vektor siswa |

**Penjelasan:**
Membangun representasi vektor numerik dari profil siswa untuk dibandingkan dengan profil jurusan.

**Komponen vektor:**

| Komponen | Sumber Data | Normalisasi | Prefix Key |
|---|---|---|---|
| Minat & Bakat | `siswa->minat_bakat` | dibagi 5.0 | `minat_` |
| Nilai Akademik | `siswa->nilai_akademik` | dibagi 100.0 | `nilai_` |
| Jawaban Tes Minat | `siswa->jawaban_tes_minat` | dibagi 5.0 | `tes_` |

---

### 🔹 `buildJurusanProfile($jurusan)` *(private)*

| Properti | Detail |
|---|---|
| **Akses** | `private` |
| **Parameter** | `$jurusan` (Jurusan model) |
| **Return** | `array` — profil vektor jurusan |

**Penjelasan:**
Membangun representasi vektor numerik dari karakteristik sebuah jurusan agar bisa dibandingkan dengan profil siswa.

**Komponen vektor:**

| Komponen | Sumber Data | Normalisasi | Prefix Key |
|---|---|---|---|
| Kriteria Minat | `jurusan->kriteria_minat` | dibagi 5.0 | `minat_` |
| Kriteria Nilai | `jurusan->kriteria_nilai` | dibagi 100.0 | `nilai_` |
| Tags Jurusan | `jurusan->tags` | bernilai tetap 1.0 | `tag_` |

---

### 🔹 `calculatePreferenceBonus($siswa, $jurusan)` *(private)*

| Properti | Detail |
|---|---|
| **Akses** | `private` |
| **Parameter** | `$siswa` (Siswa model), `$jurusan` (Jurusan model) |
| **Return** | `float` — nilai bonus antara 0.0 dan 0.3 |

**Penjelasan:**
Menghitung **bonus skor tambahan** jika preferensi siswa cocok dengan tag-tag yang dimiliki suatu jurusan. Ini untuk mengakomodasi preferensi eksplisit siswa.

**Alur kerja:**
1. Ambil daftar preferensi siswa dan tags jurusan.
2. Untuk setiap preferensi yang cocok dengan tag jurusan, tambahkan bonus `(value / 5.0) × 0.1`.
3. Kembalikan nilai bonus, maksimal **0.3**.

---

### 🔹 `generateReason($siswa, $jurusan, $score)` *(private)*

| Properti | Detail |
|---|---|
| **Akses** | `private` |
| **Parameter** | `$siswa` (Siswa model), `$jurusan` (Jurusan model), `$score` (float) |
| **Return** | `string` — kalimat alasan rekomendasi |

**Penjelasan:**
Menghasilkan **teks penjelasan** mengapa suatu jurusan direkomendasikan kepada siswa. Alasan bersifat human-readable dan ditampilkan ke pengguna.

**Alur kerja:**
1. Cek setiap kriteria minat jurusan — jika nilai minat siswa ≥ 4, tambahkan alasan minat.
2. Cek setiap kriteria nilai jurusan — jika nilai akademik siswa ≥ batas minimum, tambahkan alasan nilai.
3. Jika tidak ada alasan yang cocok, kembalikan pesan generik.
4. Gabungkan maksimal **3 alasan** pertama dengan separator koma.

---

### 🔹 `getDefaultRecommendations($limit)` *(private)*

Sama seperti pada `CollaborativeFilteringService` — mengembalikan jurusan aktif secara acak sebagai fallback dengan skor default `0.5`.

---

## 4. `HybridRecommendationService.php`

**Deskripsi:**
Mengimplementasikan metode **Hybrid Recommendation** dengan menggabungkan hasil dari **Collaborative Filtering (CF)** dan **Content-Based Filtering (CBF)**. Ini adalah service utama yang digunakan oleh aplikasi untuk menghasilkan rekomendasi terbaik. Pendekatan hybrid menutup kelemahan masing-masing metode secara individual.

**Komposisi:**
- CF mendapat bobot **40%**
- CBF mendapat bobot **60%**

---

### 🔹 `__construct()`

| Properti | Detail |
|---|---|
| **Akses** | `public` |

**Penjelasan:**
Constructor yang menginisialisasi kedua service yang diperlukan:
- `$this->cfService` → instance dari `CollaborativeFilteringService`
- `$this->cbfService` → instance dari `ContentBasedFilteringService`

---

### 🔹 `getRecommendations($siswaId, $limit = 5)` *(public)*

| Properti | Detail |
|---|---|
| **Akses** | `public` |
| **Parameter** | `$siswaId` (int), `$limit` (int, default 5) |
| **Return** | `array` — daftar rekomendasi hybrid terurut |

**Penjelasan:**
Fungsi utama yang menggabungkan rekomendasi dari CF dan CBF menjadi satu daftar rekomendasi hybrid menggunakan **weighted average**.

**Alur kerja:**

```
1. Ambil rekomendasi CF  (limit × 2 untuk kandidat lebih banyak)
2. Ambil rekomendasi CBF (limit × 2 untuk kandidat lebih banyak)
3. Gabungkan skor dari kedua metode per jurusan:
   - Jika jurusan ada di CF saja  → cf_score = nilai CF, cbf_score = 0
   - Jika jurusan ada di CBF saja → cf_score = 0, cbf_score = nilai CBF
   - Jika jurusan ada di keduanya → gabungkan kedua skor dan alasan
4. Hitung skor hybrid:
   hybrid_score = (cf_score × 0.4) + (cbf_score × 0.6)
5. Urutkan berdasarkan hybrid_score tertinggi (uasort)
6. Ambil $limit teratas dengan ranking 1, 2, 3, ...
7. Tambahkan metadata 'metode' = 'HYBRID'
```

**Formula skor hybrid:**
```
hybrid_score = (CF_score × 0.4) + (CBF_score × 0.6)
```

---

## 🔄 Diagram Relasi Antar Service

```
BaseRecommendationService
├── cosineSimilarity()
├── euclideanDistance()
└── normalizeFeatures()
        ↑                   ↑
        |                   |
CollaborativeFilteringService   ContentBasedFilteringService
(CF — 40%)                      (CBF — 60%)
        \                   /
         \                 /
          HybridRecommendationService
          (Output Akhir ke Controller)
```

---

## 📊 Perbandingan Metode

| Aspek | Collaborative Filtering | Content-Based Filtering | Hybrid |
|---|---|---|---|
| **Basis Rekomendasi** | Kemiripan antar siswa | Kecocokan profil-jurusan | Gabungan keduanya |
| **Bobot** | 40% | 60% | — |
| **Data yang dibutuhkan** | Riwayat rekomendasi siswa lain | Profil siswa + kriteria jurusan | Keduanya |
| **Kelebihan** | Menemukan pola tersembunyi | Transparan & dapat dijelaskan | Lebih akurat & robust |
| **Kelemahan** | Cold-start problem | Terbatas pada fitur yang ada | Kompleksitas lebih tinggi |
| **Threshold** | Similarity > 0.2 | — | — |
| **Fallback** | `getDefaultRecommendations()` | `getDefaultRecommendations()` | Fallback dari masing-masing |

---

## 📝 Catatan Teknis

- **Normalisasi konsisten:** Semua nilai minat dinormalisasi ke skala 1-5 → `/5.0`, nilai akademik ke 0-100 → `/100.0`.
- **Threshold CF:** Hanya siswa dengan similarity > 0.2 yang dipertimbangkan, untuk menghindari noise dari siswa yang terlalu berbeda.
- **Bonus preferensi CBF:** Maksimal 0.3, mencegah preferensi mendominasi skor keseluruhan.
- **`euclideanDistance`** tersedia di base class namun belum digunakan — dapat diimplementasikan sebagai alternatif similarity metric di masa depan.
- **Error handling:** Semua fungsi publik menggunakan `try-catch` dan akan fallback ke `getDefaultRecommendations()` jika terjadi exception, memastikan aplikasi tetap berjalan.

---

*Dokumen dibuat secara otomatis — Analisis Kode `app/Services` Sistem Rekomendasi Jurusan*
