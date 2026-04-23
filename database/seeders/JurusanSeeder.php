<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        // Truncate dulu agar aman dijalankan ulang
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Jurusan::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $jurusans = [
            [
                'kode_jurusan' => 'TKJ',
                'nama_jurusan' => 'Teknik Komputer dan Jaringan',
                'deskripsi' => 'Jurusan yang mempelajari instalasi, konfigurasi, dan pemeliharaan perangkat keras serta jaringan komputer, termasuk administrasi server dan keamanan jaringan.',
                'mata_pelajaran_utama' => ['Jaringan Dasar', 'Sistem Komputer', 'Administrasi Sistem Jaringan', 'Teknologi Layanan Jaringan'],
                'prospek_kerja' => ['Teknisi Jaringan', 'Administrator Jaringan', 'IT Support', 'Teknisi Komputer'],
                'kriteria_minat' => ['teknologi' => 5, 'logika' => 4, 'problem_solving' => 4, 'detail_work' => 3, 'sosial' => 3, 'seni' => 1, 'bisnis' => 2], // Added missing minat fields
                'kriteria_nilai' => ['matematika' => 75, 'ipa' => 70, 'bahasa_indonesia' => 60, 'bahasa_inggris' => 65], // Added missing nilai fields
                'tags' => ['teknologi', 'komputer', 'jaringan', 'hardware', 'software', 'it'],
                'status' => true
            ],
            [
                'kode_jurusan' => 'AKL',
                'nama_jurusan' => 'Akuntansi Keuangan dan Lembaga',
                'deskripsi' => 'Jurusan yang fokus pada pencatatan transaksi keuangan, penyusunan laporan keuangan, audit, dan perpajakan untuk berbagai entitas bisnis dan organisasi.',
                'mata_pelajaran_utama' => ['Akuntansi Dasar', 'Komputer Akuntansi', 'Akuntansi Keuangan', 'Perpajakan'],
                'prospek_kerja' => ['Staf Akuntansi', 'Juru Buku', 'Staf Pajak', 'Auditor Junior'],
                'kriteria_minat' => ['bisnis' => 4, 'logika' => 4, 'detail_work' => 5, 'teknologi' => 3, 'sosial' => 3, 'seni' => 1, 'problem_solving' => 3], // Added missing minat fields
                'kriteria_nilai' => ['matematika' => 70, 'bahasa_indonesia' => 70, 'ipa' => 50, 'bahasa_inggris' => 60], // Added missing nilai fields
                'tags' => ['bisnis', 'keuangan', 'akuntansi', 'administrasi'],
                'status' => true
            ],
            [
                'kode_jurusan' => 'OTKP',
                'nama_jurusan' => 'Otomatisasi dan Tata Kelola Perkantoran',
                'deskripsi' => 'Jurusan yang membekali siswa dengan keterampilan administrasi perkantoran modern, termasuk kearsipan digital, korespondensi, dan penggunaan teknologi perkantoran.',
                'mata_pelajaran_utama' => ['Administrasi Umum', 'Kearsipan', 'Korespondensi', 'Teknologi Perkantoran'],
                'prospek_kerja' => ['Staf Administrasi', 'Sekretaris', 'Resepsionis', 'Arsiparis'],
                'kriteria_minat' => ['sosial' => 3, 'detail_work' => 4, 'komunikasi' => 4, 'teknologi' => 3, 'logika' => 2, 'seni' => 2, 'bisnis' => 3, 'problem_solving' => 3], // Added missing minat fields
                'kriteria_nilai' => ['bahasa_indonesia' => 75, 'bahasa_inggris' => 65, 'matematika' => 60, 'ipa' => 55], // Added missing nilai fields
                'tags' => ['administrasi', 'kantor', 'manajemen', 'komunikasi'],
                'status' => true
            ],
            [
                'kode_jurusan' => 'BDP',
                'nama_jurusan' => 'Bisnis Daring dan Pemasaran',
                'deskripsi' => 'Jurusan yang mempelajari strategi pemasaran digital, pengelolaan bisnis online, penjualan, dan pelayanan pelanggan di era e-commerce dan ritel modern.',
                'mata_pelajaran_utama' => ['Pemasaran Digital', 'Bisnis Online', 'Penataan Produk', 'Pelayanan Pelanggan'],
                'prospek_kerja' => ['Pemasar Online', 'Pengelola Toko Online', 'Tenaga Penjual', 'Wirausaha'],
                'kriteria_minat' => ['bisnis' => 5, 'kreativitas' => 4, 'komunikasi' => 4, 'teknologi' => 4, 'logika' => 3, 'sosial' => 4, 'seni' => 3, 'problem_solving' => 3], // Added missing minat fields
                'kriteria_nilai' => ['bahasa_indonesia' => 70, 'matematika' => 65, 'bahasa_inggris' => 65, 'ipa' => 50], // Added missing nilai fields
                'tags' => ['bisnis', 'pemasaran', 'online', 'ritel', 'e-commerce'],
                'status' => true
            ],
            [
                'kode_jurusan' => 'PH',
                'nama_jurusan' => 'Perhotelan',
                'deskripsi' => 'Jurusan yang melatih siswa dalam operasional hotel, termasuk pelayanan kamar, penyiapan makanan dan minuman, serta manajemen front office.',
                'mata_pelajaran_utama' => ['Industri Perhotelan', 'Food and Beverage Service', 'Housekeeping', 'Front Office'],
                'prospek_kerja' => ['Staf Hotel', 'Pramusaji', 'Penyaji Makanan & Minuman', 'Resepsionis Hotel'],
                'kriteria_minat' => ['sosial' => 5, 'komunikasi' => 5, 'detail_work' => 3, 'teknologi' => 2, 'logika' => 2, 'seni' => 3, 'bisnis' => 3, 'problem_solving' => 2], // Added missing minat fields
                'kriteria_nilai' => ['bahasa_inggris' => 75, 'bahasa_indonesia' => 70, 'matematika' => 60, 'ipa' => 55], // Added missing nilai fields
                'tags' => ['hospitality', 'pariwisata', 'layanan', 'hotel'],
                'status' => true
            ]
        ];

        foreach ($jurusans as $jurusan) {
            Jurusan::updateOrCreate(
                ['kode_jurusan' => $jurusan['kode_jurusan']],
                $jurusan
            );
        }
    }
}