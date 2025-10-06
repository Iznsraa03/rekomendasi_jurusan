# 🎓 Sistem Rekomendasi Jurusan SMKN 1 Toraja Utara

Sistem rekomendasi jurusan berbasis web untuk **SMKN 1 Toraja Utara** yang menggunakan algoritma **Collaborative Filtering** dan **Content-Based Filtering** untuk membantu siswa memilih jurusan yang sesuai.

---

## 🚀 Fitur Utama

- 🔐 **Autentikasi User** – Login & registrasi untuk siswa dan admin  
- 🧠 **Tes Minat & Bakat** – Form tes komprehensif untuk analisis profil siswa  
- ⚙️ **Algoritma Rekomendasi**
  - **Collaborative Filtering (CF)** – Berbasis similaritas pengguna  
  - **Content-Based Filtering (CBF)** – Berbasis profil individu  
  - **Hybrid** – Kombinasi CF + CBF  
- 📊 **Hasil Rekomendasi** – Tampilan perbandingan dengan chart interaktif  
- 🕘 **Riwayat Tes** – Penyimpanan dan manajemen hasil tes sebelumnya  
- 📄 **Export PDF** – Laporan hasil rekomendasi dalam format PDF  
- 🧭 **Admin Panel** – Kelola data jurusan, siswa, dan monitoring sistem  

---

## 🛠️ Teknologi yang Digunakan

- **Backend**: Laravel 12, PHP 8.3  
- **Frontend**: Tailwind CSS, Chart.js  
- **Database**: MySQL  
- **PDF Export**: DomPDF  
- **Authentication**: Laravel Breeze *(optional)*  

---

## 📋 Prerequisites

Pastikan software berikut sudah terinstall:

- PHP ≥ 8.3  
- Composer  
- MySQL 5.7+ / MariaDB  
- Node.js & NPM  
- Git  

---

## ⚡ Quick Setup

### 1. Clone Repository
```bash
git clone https://github.com/username/sistem-rekomendasi-jurusan.git
cd sistem-rekomendasi-jurusan


# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install

# Build assets
npm run build

# setup ENV
cp .env.example .env
php artisan key:generate

# Migrasi dan Seeder
php artisan migrate
php artisan db:seed

---

Apakah kamu ingin saya buatkan juga **versi file `.md`-nya langsung (README.md)** supaya bisa kamu unduh dan letakkan di root proyek Laravel kamu?