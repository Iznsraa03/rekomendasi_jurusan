<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        $jurusans = [
            [
                'kode_jurusan' => 'RPL',
                'nama_jurusan' => 'Rekayasa Perangkat Lunak',
                'deskripsi' => 'Jurusan yang mempelajari pengembangan software, aplikasi mobile, dan website. Fokus pada pemrograman, basis data, dan pengembangan sistem informasi.',
                'mata_pelajaran_utama' => ['Pemrograman Web', 'Basis Data', 'Algoritma', 'Pemrograman Berorientasi Objek', 'Mobile Programming'],
                'prospek_kerja' => ['Software Developer', 'Web Developer', 'Mobile Developer', 'Database Administrator', 'System Analyst'],
                'kriteria_minat' => ['teknologi' => 5, 'logika' => 5, 'detail' => 4],
                'kriteria_nilai' => ['matematika' => 75, 'bahasa_inggris' => 70],
                'tags' => ['teknologi', 'programming', 'software', 'it'],
                'status' => true
            ],
            [
                'kode_jurusan' => 'TKJ',
                'nama_jurusan' => 'Teknik Komputer dan Jaringan',
                'deskripsi' => 'Jurusan yang mempelajari instalasi, maintenance, dan troubleshooting jaringan komputer serta sistem telekomunikasi.',
                'mata_pelajaran_utama' => ['Jaringan Komputer', 'Sistem Operasi', 'Keamanan Jaringan', 'Troubleshooting', 'Administrasi Server'],
                'prospek_kerja' => ['Network Engineer', 'System Administrator', 'IT Support', 'Cyber Security', 'Network Administrator'],
                'kriteria_minat' => ['teknologi' => 5, 'analitis' => 4, 'problem_solving' => 4],
                'kriteria_nilai' => ['matematika' => 70, 'ipa' => 75],
                'tags' => ['teknologi', 'jaringan', 'hardware', 'it'],
                'status' => true
            ],
            [
                'kode_jurusan' => 'AKL',
                'nama_jurusan' => 'Akuntansi dan Keuangan Lembaga',
                'deskripsi' => 'Jurusan yang mempelajari akuntansi, perpajakan, dan manajemen keuangan untuk berbagai jenis lembaga dan perusahaan.',
                'mata_pelajaran_utama' => ['Akuntansi Dasar', 'Akuntansi Keuangan', 'Perpajakan', 'Manajemen Keuangan', 'Komputer Akuntansi'],
                'prospek_kerja' => ['Accountant', 'Financial Analyst', 'Tax Consultant', 'Auditor', 'Financial Planner'],
                'kriteria_minat' => ['bisnis' => 4, 'analitis' => 5, 'detail' => 5],
                'kriteria_nilai' => ['matematika' => 75, 'bahasa_indonesia' => 70],
                'tags' => ['bisnis', 'akuntansi', 'keuangan', 'manajemen'],
                'status' => true
            ],
            [
                'kode_jurusan' => 'TBG',
                'nama_jurusan' => 'Tata Boga',
                'deskripsi' => 'Jurusan yang mempelajari seni kuliner, pengolahan makanan, gizi, dan manajemen usaha di bidang makanan dan minuman.',
                'mata_pelajaran_utama' => ['Teknik Pengolahan Makanan', 'Gizi', 'Sanitasi Hygiene', 'Kue dan Roti', 'Manajemen Usaha Boga'],
                'prospek_kerja' => ['Chef', 'Baker', 'Food Consultant', 'Catering Manager', 'Food Entrepreneur'],
                'kriteria_minat' => ['seni' => 5, 'kreativitas' => 5, 'detail' => 4],
                'kriteria_nilai' => ['ipa' => 70, 'kimia' => 65],
                'tags' => ['seni', 'kuliner', 'kreatif', 'makanan'],
                'status' => true
            ],
            [
                'kode_jurusan' => 'BDP',
                'nama_jurusan' => 'Bisnis Daring dan Pemasaran',
                'deskripsi' => 'Jurusan yang mempelajari bisnis online, digital marketing, e-commerce, dan strategi pemasaran di era digital.',
                'mata_pelajaran_utama' => ['Pemasaran Digital', 'E-Commerce', 'Manajemen Bisnis', 'Komunikasi Bisnis', 'Digital Advertising'],
                'prospek_kerja' => ['Digital Marketer', 'Entrepreneur', 'Sales Manager', 'Social Media Specialist', 'E-Commerce Manager'],
                'kriteria_minat' => ['bisnis' => 5, 'komunikasi' => 4, 'kreativitas' => 4],
                'kriteria_nilai' => ['bahasa_indonesia' => 75, 'bahasa_inggris' => 70],
                'tags' => ['bisnis', 'marketing', 'digital', 'e-commerce'],
                'status' => true
            ],
            [
                'kode_jurusan' => 'PH',
                'nama_jurusan' => 'Perhotelan',
                'deskripsi' => 'Jurusan yang mempelajari manajemen perhotelan, tata graha, food and beverage service, dan front office operation.',
                'mata_pelajaran_utama' => ['Front Office', 'Housekeeping', 'Food and Beverage', 'Hospitality Management', 'Service Excellence'],
                'prospek_kerja' => ['Hotel Manager', 'Front Office Staff', 'Housekeeping Supervisor', 'Event Planner', 'Restaurant Manager'],
                'kriteria_minat' => ['sosial' => 5, 'komunikasi' => 5, 'detail' => 4],
                'kriteria_nilai' => ['bahasa_inggris' => 75, 'bahasa_indonesia' => 70],
                'tags' => ['sosial', 'hospitality', 'service', 'manajemen'],
                'status' => true
            ],
            [
                'kode_jurusan' => 'TPTU',
                'nama_jurusan' => 'Teknik Pengolahan Hasil Ternak Unggas',
                'deskripsi' => 'Jurusan yang mempelajari teknik pengolahan hasil ternak unggas, manajemen peternakan, dan pengolahan produk ternak.',
                'mata_pelajaran_utama' => ['Manajemen Ternak Unggas', 'Pengolahan Hasil Ternak', 'Kesehatan Ternak', 'Teknologi Pengolahan', 'Kewirausahaan'],
                'prospek_kerja' => ['Peternak', 'Pengolah Hasil Ternak', 'Quality Control', 'Wirausaha Ternak', 'Consultan Peternakan'],
                'kriteria_minat' => ['analitis' => 4, 'bisnis' => 3, 'detail' => 4],
                'kriteria_nilai' => ['ipa' => 70, 'biologi' => 75],
                'tags' => ['pertanian', 'peternakan', 'produksi', 'bisnis'],
                'status' => true
            ]
        ];

        foreach ($jurusans as $jurusan) {
            Jurusan::create($jurusan);
        }
    }
}