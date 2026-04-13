# Laporan Hubungan Metode Rekomendasi dengan Data

## Pendahuluan
Sistem rekomendasi jurusan ini mengimplementasikan tiga pendekatan utama: Content-Based Filtering, Collaborative Filtering, dan Hybrid Recommendation. Setiap metode menggunakan set data tertentu yang tersedia dalam struktur aplikasi (terutama melalui model `Siswa`, `Jurusan`, dan `Rekomendasi`) untuk menghasilkan rekomendasi. Laporan ini menjelaskan bagaimana setiap metode berinteraksi dan memanfaatkan data tersebut.

## 1. Content-Based Filtering
**Penjelasan Metode:**
Content-Based Filtering merekomendasikan jurusan kepada seorang siswa berdasarkan kesamaan antara profil siswa dengan atribut-atribut jurusan. Metode ini mencari jurusan yang atributnya cocok atau mirip dengan preferensi dan karakteristik siswa.

**Data yang Digunakan:**
*   **Dari Model `Siswa`:**
    *   `minat`: Minat atau preferensi siswa.
    *   `nilai_mtk`, `nilai_ipa`, `nilai_big`, `nilai_bin`: Nilai akademik siswa pada mata pelajaran Matematika, IPA, Bahasa Inggris, dan Bahasa Indonesia.
*   **Dari Model `Jurusan`:**
    *   `nama_jurusan`, `deskripsi`, `kategori`: Informasi deskriptif mengenai jurusan.
    *   `minat_terkait`: Minat yang relevan dengan jurusan tersebut.
    *   `syarat_nilai_mtk`, `syarat_nilai_ipa`, `syarat_nilai_big`, `syarat_nilai_bin`: Persyaratan nilai minimum untuk masuk ke jurusan tersebut.

**Pemanfaatan Data:**
Layanan `ContentBasedFilteringService` membandingkan atribut siswa dengan atribut jurusan. Misalnya, nilai `minat` siswa akan dicocokkan dengan `minat_terkait` dari jurusan. Demikian pula, nilai-nilai akademik siswa (`nilai_mtk`, dll.) dibandingkan dengan `syarat_nilai` yang ditentukan oleh setiap jurusan. Semakin tinggi tingkat kecocokan, semakin tinggi skor rekomendasi Content-Based Filtering untuk jurusan tersebut. Data `deskripsi` dan `kategori` jurusan juga dapat digunakan untuk memperkaya profil jurusan.

## 2. Collaborative Filtering
**Penjelasan Metode:**
Collaborative Filtering merekomendasikan jurusan kepada seorang siswa berdasarkan preferensi siswa lain yang memiliki kemiripan perilaku atau profil. Jika siswa A memiliki preferensi yang mirip dengan siswa B, maka jurusan yang disukai siswa B (tetapi belum diketahui siswa A) akan direkomendasikan kepada siswa A.

**Data yang Digunakan:**
*   **Dari Model `Siswa`:**
    *   `jurusan_id`: Jurusan yang telah dipilih atau direkomendasikan sebelumnya kepada siswa (mewakili interaksi siswa-jurusan historis).
*   **Dari Model `Rekomendasi`:**
    *   `siswa_id`, `jurusan_id`, `score`: Data historis rekomendasi yang menunjukkan interaksi siswa dengan jurusan tertentu beserta skor yang diberikan.

**Pemanfaatan Data:**
Layanan `CollaborativeFilteringService` menggunakan data historis dari interaksi siswa-jurusan yang tersimpan di model `Rekomendasi` dan `Siswa`. Ini bisa berupa riwayat pilihan jurusan siswa (`Siswa->jurusan_id`) atau data skor rekomendasi sebelumnya yang tersimpan di tabel `Rekomendasi`. Layanan ini akan mengidentifikasi siswa-siswa yang "mirip" dengan siswa target, kemudian menggunakan pilihan atau preferensi dari siswa-siswa serupa tersebut untuk memprediksi potensi minat siswa target terhadap jurusan yang belum pernah ia pilih atau nilai.

## 3. Hybrid Recommendation
**Penjelasan Metode:**
Hybrid Recommendation menggabungkan hasil dari Content-Based Filtering dan Collaborative Filtering untuk mengatasi kelemahan masing-masing metode dan meningkatkan kualitas rekomendasi secara keseluruhan.

**Data yang Digunakan:**
*   Hasil (daftar rekomendasi beserta skor yang sudah difilter) dari `ContentBasedFilteringService`.
*   Hasil (daftar rekomendasi beserta skor yang sudah difilter) dari `CollaborativeFilteringService`.

**Pemanfaatan Data:**
Layanan `HybridRecommendationService` tidak secara langsung memproses data mentah dari `Siswa` atau `Jurusan`. Sebaliknya, ia menerima output yang telah diproses dan difilter dari kedua layanan rekomendasi lainnya. Layanan ini kemudian akan menggabungkan daftar rekomendasi tersebut, dan dapat menerapkan logika tambahan seperti pembobotan (misalnya, memberikan bobot lebih pada hasil Content-Based atau Collaborative), atau strategi perankingan ulang (re-ranking) untuk menyajikan daftar rekomendasi akhir yang paling relevan dan beragam kepada siswa.

## Kesimpulan
Keseluruhan sistem rekomendasi dibangun di atas data yang kaya dari model `Siswa` dan `Jurusan`. `ContentBasedFilteringService` secara ekstensif menggunakan atribut demografi, minat, dan nilai akademik siswa untuk dicocokkan dengan persyaratan dan karakteristik jurusan. Sementara itu, `CollaborativeFilteringService` memanfaatkan data historis interaksi siswa-jurusan yang tercatat di model `Rekomendasi` dan `Siswa` untuk menemukan pola dan kemiripan antar siswa. `HybridRecommendationService` bertindak sebagai orkestrator, mengintegrasikan hasil yang telah diolah dari kedua metode tersebut untuk memberikan rekomendasi yang lebih komprehensif dan akurat. Integrasi data yang tepat ini memungkinkan sistem untuk memberikan rekomendasi yang personal dan kontekstual.
