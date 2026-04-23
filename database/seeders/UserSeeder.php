<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Siswa;
use App\Models\Rekomendasi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Rekomendasi::truncate();
        Siswa::truncate();
        User::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // ============================================================
        // ADMIN USER
        // ============================================================
        User::create([
            'name'             => 'Administrator',
            'email'            => 'admin@smkn1toraja.sch.id',
            'password'         => Hash::make('password123'),
            'is_admin'         => true,
            'email_verified_at'=> now(),
        ]);

        // ============================================================
        // SISWA DATA (dari dataset SMKN 1 Toraja)
        // Jurusan ID: 1=TKJ, 2=AKL, 3=OTKP, 4=BDP, 5=PH
        // ============================================================
        $siswas = [];

        // [1] AMELIA RONI KARAENG - AKL
        $user = User::create([
            'name'              => 'AMELIA RONI KARAENG',
            'email'             => 'amelia.karaeng.5136@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'AMELIA RONI KARAENG',
            'nisn'              => '0103305136',
            'asal_sekolah'      => 'SMP Negeri 1 Mengkendek',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08168000803',
            'nilai_akademik'    => '{"matematika": 85, "bahasa_indonesia": 73, "bahasa_inggris": 62, "ipa": 83}',
            'minat_bakat'       => '{"bisnis": 4, "logika": 3, "detail_work": 4, "teknologi": 2, "sosial": 4, "seni": 1, "problem_solving": 4}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 2, "creative_work": 3, "business_mind": 5, "social_skill": 2, "analysis": 3, "leadership": 2, "detail_work": 4}',
            'preferensi_jurusan'=> '{"AKL": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.8411,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 84.1%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.3589,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 35.9%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8393,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 83.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8115,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 81.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7854,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 78.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7473,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 74.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7202,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 72.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.84,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 84.0% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.6305,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 63.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5512,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.1% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5284,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.8% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5121,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.2% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [2] ASWINDA SULO - AKL
        $user = User::create([
            'name'              => 'ASWINDA SULO',
            'email'             => 'aswinda.sulo.4226@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'ASWINDA SULO',
            'nisn'              => '0108664226',
            'asal_sekolah'      => 'SMP Katolik Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08673833903',
            'nilai_akademik'    => '{"matematika": 81, "bahasa_indonesia": 89, "bahasa_inggris": 62, "ipa": 77}',
            'minat_bakat'       => '{"bisnis": 3, "logika": 5, "detail_work": 5, "teknologi": 2, "sosial": 3, "seni": 3, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 2, "creative_work": 3, "business_mind": 5, "social_skill": 3, "analysis": 4, "leadership": 2, "detail_work": 4}',
            'preferensi_jurusan'=> '{"AKL": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.894,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 89.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.306,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 30.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8224,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 82.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7873,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 78.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7649,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 76.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7325,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 73.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6982,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 69.8% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.851,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 85.1% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5948,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 59.5% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5389,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.9% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5195,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.9% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4989,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.9% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [3] BRYAN AARON PAUL - AKL
        $user = User::create([
            'name'              => 'BRYAN AARON PAUL',
            'email'             => 'bryan.paul.3719@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'BRYAN AARON PAUL',
            'nisn'              => '0104093719',
            'asal_sekolah'      => 'MTs Negeri Makale',
            'jenis_kelamin'     => 'Laki-laki',
            'no_hp'             => '08333893106',
            'nilai_akademik'    => '{"matematika": 68, "bahasa_indonesia": 72, "bahasa_inggris": 74, "ipa": 63}',
            'minat_bakat'       => '{"bisnis": 4, "logika": 4, "detail_work": 5, "teknologi": 2, "sosial": 4, "seni": 2, "problem_solving": 4}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 3, "creative_work": 1, "business_mind": 5, "social_skill": 4, "analysis": 5, "leadership": 3, "detail_work": 4}',
            'preferensi_jurusan'=> '{"AKL": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.9469,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 94.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2531,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 25.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.814,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 81.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7746,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 77.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7627,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 76.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.738,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 73.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.702,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 70.2% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.8672,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 86.7% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.566,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.6% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5376,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.8% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5228,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.3% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5012,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.1% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [4] CAROL RISPA MUSA - AKL
        $user = User::create([
            'name'              => 'CAROL RISPA MUSA',
            'email'             => 'carol.musa.6046@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'CAROL RISPA MUSA',
            'nisn'              => '0105036046',
            'asal_sekolah'      => 'MTs Negeri Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08985673417',
            'nilai_akademik'    => '{"matematika": 66, "bahasa_indonesia": 91, "bahasa_inggris": 69, "ipa": 84}',
            'minat_bakat'       => '{"bisnis": 4, "logika": 3, "detail_work": 4, "teknologi": 2, "sosial": 3, "seni": 2, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 3, "creative_work": 1, "business_mind": 5, "social_skill": 3, "analysis": 3, "leadership": 4, "detail_work": 5}',
            'preferensi_jurusan'=> '{"AKL": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8159,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 81.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7759,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 77.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7727,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 77.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7302,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 73.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6976,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 69.8% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.8895,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 88.9% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5455,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.5% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5436,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.4% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5181,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.8% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4986,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.9% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [5] CHELSY - AKL
        $user = User::create([
            'name'              => 'CHELSY',
            'email'             => 'chelsy.0483@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'CHELSY',
            'nisn'              => '0104210483',
            'asal_sekolah'      => 'SMP Negeri 2 Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08631196129',
            'nilai_akademik'    => '{"matematika": 84, "bahasa_indonesia": 90, "bahasa_inggris": 67, "ipa": 77}',
            'minat_bakat'       => '{"bisnis": 5, "logika": 3, "detail_work": 4, "teknologi": 3, "sosial": 3, "seni": 2, "problem_solving": 4}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 2, "creative_work": 3, "business_mind": 5, "social_skill": 2, "analysis": 3, "leadership": 2, "detail_work": 5}',
            'preferensi_jurusan'=> '{"AKL": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.9471,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 94.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2529,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 25.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8616,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 86.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8244,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 82.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8112,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 81.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7577,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 75.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7456,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 74.6% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.8958,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 89.6% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5958,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 59.6% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5667,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.7% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5346,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.5% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5274,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.7% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [6] CHELSYA ANGEL PARE - AKL
        $user = User::create([
            'name'              => 'CHELSYA ANGEL PARE',
            'email'             => 'chelsya.pare.0953@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'CHELSYA ANGEL PARE',
            'nisn'              => '0108800953',
            'asal_sekolah'      => 'SMP Negeri 1 Sangalla',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08446673808',
            'nilai_akademik'    => '{"matematika": 73, "bahasa_indonesia": 72, "bahasa_inggris": 68, "ipa": 78}',
            'minat_bakat'       => '{"bisnis": 5, "logika": 4, "detail_work": 4, "teknologi": 4, "sosial": 3, "seni": 2, "problem_solving": 4}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 2, "business_mind": 4, "social_skill": 2, "analysis": 5, "leadership": 4, "detail_work": 5}',
            'preferensi_jurusan'=> '{"AKL": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.8406,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 84.1%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.3594,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 35.9%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.852,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 85.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8317,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 83.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7976,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 79.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7465,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 74.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7416,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 74.2% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.8474,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 84.7% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.6428,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 64.3% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5586,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.9% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5279,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.8% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.525,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.5% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [7] DETA MARGARETA LIMBONGBUA' - AKL
        $user = User::create([
            'name'              => 'DETA MARGARETA LIMBONGBUA\'',
            'email'             => 'deta.limbongbua.1230@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'DETA MARGARETA LIMBONGBUA\'',
            'nisn'              => '0107801230',
            'asal_sekolah'      => 'SMP Negeri 1 Mengkendek',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08404505751',
            'nilai_akademik'    => '{"matematika": 83, "bahasa_indonesia": 82, "bahasa_inggris": 73, "ipa": 67}',
            'minat_bakat'       => '{"bisnis": 3, "logika": 5, "detail_work": 5, "teknologi": 2, "sosial": 2, "seni": 1, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 2, "creative_work": 3, "business_mind": 5, "social_skill": 4, "analysis": 3, "leadership": 3, "detail_work": 5}',
            'preferensi_jurusan'=> '{"AKL": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.9471,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 94.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2529,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 25.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8207,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 82.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7817,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 78.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7478,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 74.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.6937,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 69.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6638,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 66.4% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.8713,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 87.1% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5702,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5287,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.9% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.4962,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.6% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4783,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 47.8% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [8] EMBUN WENSY TUMAYA - AKL
        $user = User::create([
            'name'              => 'EMBUN WENSY TUMAYA',
            'email'             => 'embun.tumaya.7607@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'EMBUN WENSY TUMAYA',
            'nisn'              => '0101247607',
            'asal_sekolah'      => 'SMP Negeri 3 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08687670209',
            'nilai_akademik'    => '{"matematika": 81, "bahasa_indonesia": 78, "bahasa_inggris": 79, "ipa": 60}',
            'minat_bakat'       => '{"bisnis": 5, "logika": 5, "detail_work": 4, "teknologi": 4, "sosial": 4, "seni": 2, "problem_solving": 4}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 2, "business_mind": 5, "social_skill": 2, "analysis": 4, "leadership": 2, "detail_work": 5}',
            'preferensi_jurusan'=> '{"AKL": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.7344,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 73.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.4656,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 46.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8855,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 88.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8589,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 85.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8213,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 82.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7798,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 78.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7718,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 77.2% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.8251,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 82.5% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.7016,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 70.2% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5728,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.3% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5479,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.8% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5431,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.3% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [9] ERLHYN HENDRIK DANIEL - AKL
        $user = User::create([
            'name'              => 'ERLHYN HENDRIK DANIEL',
            'email'             => 'erlhyn.daniel.5079@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'ERLHYN HENDRIK DANIEL',
            'nisn'              => '0091335079',
            'asal_sekolah'      => 'SMP Negeri 1 Sanggalangi',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08240224505',
            'nilai_akademik'    => '{"matematika": 81, "bahasa_indonesia": 73, "bahasa_inggris": 82, "ipa": 69}',
            'minat_bakat'       => '{"bisnis": 5, "logika": 5, "detail_work": 4, "teknologi": 2, "sosial": 3, "seni": 1, "problem_solving": 4}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 2, "creative_work": 3, "business_mind": 5, "social_skill": 3, "analysis": 3, "leadership": 2, "detail_work": 5}',
            'preferensi_jurusan'=> '{"AKL": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.8941,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 89.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.3059,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 30.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8626,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 86.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8194,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 81.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7881,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 78.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.742,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 74.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7281,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 72.8% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.8752,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 87.5% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.614,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 61.4% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5529,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.3% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5252,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.5% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5169,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.7% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [10] FAREL - AKL
        $user = User::create([
            'name'              => 'FAREL',
            'email'             => 'farel.6312@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'FAREL',
            'nisn'              => '0087756312',
            'asal_sekolah'      => 'SMP Negeri 1 Sanggalangi',
            'jenis_kelamin'     => 'Laki-laki',
            'no_hp'             => '08621127607',
            'nilai_akademik'    => '{"matematika": 72, "bahasa_indonesia": 71, "bahasa_inggris": 69, "ipa": 78}',
            'minat_bakat'       => '{"bisnis": 3, "logika": 3, "detail_work": 5, "teknologi": 2, "sosial": 4, "seni": 1, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 3, "creative_work": 3, "business_mind": 4, "social_skill": 3, "analysis": 5, "leadership": 4, "detail_work": 5}',
            'preferensi_jurusan'=> '{"AKL": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.947,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 94.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.253,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 25.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7944,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 79.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7629,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 76.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.747,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 74.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7144,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 71.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6615,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 66.1% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.8554,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 85.5% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5589,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.9% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5282,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.8% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5086,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.9% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4769,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 47.7% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [11] GEBIYANTI TAMPANG - AKL
        $user = User::create([
            'name'              => 'GEBIYANTI TAMPANG',
            'email'             => 'gebiyanti.tampang.8694@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'GEBIYANTI TAMPANG',
            'nisn'              => '0096878694',
            'asal_sekolah'      => 'SMP Katolik Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08469087606',
            'nilai_akademik'    => '{"matematika": 82, "bahasa_indonesia": 92, "bahasa_inggris": 68, "ipa": 82}',
            'minat_bakat'       => '{"bisnis": 4, "logika": 4, "detail_work": 5, "teknologi": 3, "sosial": 4, "seni": 2, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 2, "creative_work": 1, "business_mind": 5, "social_skill": 2, "analysis": 5, "leadership": 4, "detail_work": 4}',
            'preferensi_jurusan'=> '{"AKL": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8257,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 82.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7905,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 79.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7721,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 77.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7424,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 74.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7126,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 71.3% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.8954,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 89.5% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5543,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.4% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5433,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.3% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5254,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.5% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5076,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.8% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [12] GRACE DEMMALLUNGAN - AKL
        $user = User::create([
            'name'              => 'GRACE DEMMALLUNGAN',
            'email'             => 'grace.demmallungan.6649@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'GRACE DEMMALLUNGAN',
            'nisn'              => '0107416649',
            'asal_sekolah'      => 'SMP Negeri 1 Rembon',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08918464025',
            'nilai_akademik'    => '{"matematika": 65, "bahasa_indonesia": 72, "bahasa_inggris": 84, "ipa": 80}',
            'minat_bakat'       => '{"bisnis": 3, "logika": 3, "detail_work": 4, "teknologi": 2, "sosial": 3, "seni": 1, "problem_solving": 4}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 3, "creative_work": 3, "business_mind": 5, "social_skill": 2, "analysis": 5, "leadership": 2, "detail_work": 5}',
            'preferensi_jurusan'=> '{"AKL": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.6803,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 68.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.5197,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 52.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.788,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 78.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7591,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 75.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7415,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 74.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7034,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 70.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6597,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 66.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.7449,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 74.5% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.6633,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 66.3% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5249,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.5% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.502,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.2% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4758,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 47.6% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [13] IRA - AKL
        $user = User::create([
            'name'              => 'IRA',
            'email'             => 'ira.1723@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'IRA',
            'nisn'              => '0104281723',
            'asal_sekolah'      => 'SMP Negeri 1 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08149330844',
            'nilai_akademik'    => '{"matematika": 90, "bahasa_indonesia": 85, "bahasa_inggris": 87, "ipa": 73}',
            'minat_bakat'       => '{"bisnis": 3, "logika": 3, "detail_work": 4, "teknologi": 4, "sosial": 3, "seni": 2, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 3, "creative_work": 3, "business_mind": 4, "social_skill": 4, "analysis": 5, "leadership": 4, "detail_work": 4}',
            'preferensi_jurusan'=> '{"AKL": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.6802,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 68.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.5198,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 52.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7862,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 78.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7811,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 78.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7482,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 74.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7068,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 70.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6915,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 69.2% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.7438,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 74.4% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.6766,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 67.7% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5289,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.9% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5041,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.4% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4949,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.5% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [14] JINIES PALULLUNGAN - AKL
        $user = User::create([
            'name'              => 'JINIES PALULLUNGAN',
            'email'             => 'jinies.palullungan.0811@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'JINIES PALULLUNGAN',
            'nisn'              => '0098750811',
            'asal_sekolah'      => 'SMP Negeri 2 Makale',
            'jenis_kelamin'     => 'Laki-laki',
            'no_hp'             => '08772355141',
            'nilai_akademik'    => '{"matematika": 77, "bahasa_indonesia": 80, "bahasa_inggris": 87, "ipa": 63}',
            'minat_bakat'       => '{"bisnis": 3, "logika": 3, "detail_work": 4, "teknologi": 4, "sosial": 3, "seni": 1, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 3, "creative_work": 2, "business_mind": 4, "social_skill": 2, "analysis": 4, "leadership": 4, "detail_work": 4}',
            'preferensi_jurusan'=> '{"AKL": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.6794,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 67.9%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.5206,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 52.1%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8151,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 81.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8044,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 80.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7677,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 76.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7216,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 72.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7031,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 70.3% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.7544,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 75.4% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.6973,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 69.7% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5406,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.1% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.513,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.3% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5019,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.2% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [15] JULIATI - AKL
        $user = User::create([
            'name'              => 'JULIATI',
            'email'             => 'juliati.6823@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'JULIATI',
            'nisn'              => '3097696823',
            'asal_sekolah'      => 'SMP Katolik Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08998402124',
            'nilai_akademik'    => '{"matematika": 85, "bahasa_indonesia": 87, "bahasa_inggris": 88, "ipa": 60}',
            'minat_bakat'       => '{"bisnis": 3, "logika": 3, "detail_work": 4, "teknologi": 3, "sosial": 3, "seni": 2, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 1, "business_mind": 5, "social_skill": 2, "analysis": 4, "leadership": 3, "detail_work": 5}',
            'preferensi_jurusan'=> '{"AKL": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.947,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 94.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.253,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 25.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8286,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 82.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7972,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 79.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7819,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 78.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7419,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 74.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7055,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 70.5% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.876,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 87.6% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5795,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 58.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5491,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.9% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5251,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.5% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5033,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.3% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [16] JUMITA BUTTU - AKL
        $user = User::create([
            'name'              => 'JUMITA BUTTU',
            'email'             => 'jumita.buttu.2960@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'JUMITA BUTTU',
            'nisn'              => '0091662960',
            'asal_sekolah'      => 'SMP Kristen Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08117481970',
            'nilai_akademik'    => '{"matematika": 78, "bahasa_indonesia": 92, "bahasa_inggris": 85, "ipa": 85}',
            'minat_bakat'       => '{"bisnis": 5, "logika": 5, "detail_work": 5, "teknologi": 2, "sosial": 2, "seni": 2, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 2, "creative_work": 3, "business_mind": 5, "social_skill": 2, "analysis": 3, "leadership": 4, "detail_work": 5}',
            'preferensi_jurusan'=> '{"AKL": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8359,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 83.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7751,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 77.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7654,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 76.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7215,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 72.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6985,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 69.8% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.9015,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 90.1% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5451,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.5% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5392,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.9% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5129,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.3% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4991,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.9% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [17] LIANTI BAENA - AKL
        $user = User::create([
            'name'              => 'LIANTI BAENA',
            'email'             => 'lianti.baena.7483@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'LIANTI BAENA',
            'nisn'              => '0105867483',
            'asal_sekolah'      => 'SMP Negeri 2 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08269633510',
            'nilai_akademik'    => '{"matematika": 66, "bahasa_indonesia": 86, "bahasa_inggris": 64, "ipa": 65}',
            'minat_bakat'       => '{"bisnis": 3, "logika": 5, "detail_work": 4, "teknologi": 4, "sosial": 2, "seni": 2, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 2, "creative_work": 3, "business_mind": 4, "social_skill": 4, "analysis": 3, "leadership": 3, "detail_work": 5}',
            'preferensi_jurusan'=> '{"AKL": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.8402,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 84.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.3598,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 36.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8403,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 84.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8273,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 82.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7809,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 78.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.72,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 72.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.711,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 71.1% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.8403,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 84.0% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.6403,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 64.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5485,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.9% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.512,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.2% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5066,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.7% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [18] MARLINA SOKKO - AKL
        $user = User::create([
            'name'              => 'MARLINA SOKKO',
            'email'             => 'marlina.sokko.7320@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'MARLINA SOKKO',
            'nisn'              => '0092717320',
            'asal_sekolah'      => 'SMP Kristen Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08590182620',
            'nilai_akademik'    => '{"matematika": 71, "bahasa_indonesia": 91, "bahasa_inggris": 84, "ipa": 70}',
            'minat_bakat'       => '{"bisnis": 3, "logika": 4, "detail_work": 5, "teknologi": 2, "sosial": 4, "seni": 3, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 3, "creative_work": 1, "business_mind": 4, "social_skill": 3, "analysis": 5, "leadership": 4, "detail_work": 4}',
            'preferensi_jurusan'=> '{"AKL": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.8943,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 89.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.3057,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 30.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8118,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 81.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7781,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 77.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7706,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 77.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7495,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 75.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7032,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 70.3% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.8448,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 84.5% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5891,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 58.9% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5424,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.2% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5297,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.0% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5019,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.2% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [19] MELSYE PETRUS - AKL
        $user = User::create([
            'name'              => 'MELSYE PETRUS',
            'email'             => 'melsye.petrus.9136@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'MELSYE PETRUS',
            'nisn'              => '0101129136',
            'asal_sekolah'      => 'SMP Negeri 1 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08559346003',
            'nilai_akademik'    => '{"matematika": 82, "bahasa_indonesia": 76, "bahasa_inggris": 78, "ipa": 68}',
            'minat_bakat'       => '{"bisnis": 3, "logika": 4, "detail_work": 4, "teknologi": 2, "sosial": 3, "seni": 2, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 3, "creative_work": 3, "business_mind": 4, "social_skill": 4, "analysis": 5, "leadership": 3, "detail_work": 4}',
            'preferensi_jurusan'=> '{"AKL": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7861,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 78.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7562,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 75.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7338,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 73.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7058,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 70.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6756,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 67.6% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.8717,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 87.2% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5337,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.4% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5203,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.0% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5035,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.3% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4854,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 48.5% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [20] NARTI TANDI LINO - AKL
        $user = User::create([
            'name'              => 'NARTI TANDI LINO',
            'email'             => 'narti.lino.0263@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'NARTI TANDI LINO',
            'nisn'              => '0108050263',
            'asal_sekolah'      => 'SMP Negeri 2 Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08839369897',
            'nilai_akademik'    => '{"matematika": 73, "bahasa_indonesia": 73, "bahasa_inggris": 65, "ipa": 83}',
            'minat_bakat'       => '{"bisnis": 5, "logika": 3, "detail_work": 5, "teknologi": 3, "sosial": 4, "seni": 1, "problem_solving": 4}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 3, "business_mind": 5, "social_skill": 4, "analysis": 4, "leadership": 3, "detail_work": 4}',
            'preferensi_jurusan'=> '{"AKL": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.894,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 89.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.306,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 30.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8251,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 82.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.795,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 79.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7748,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 77.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7342,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 73.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7137,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 71.4% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.8527,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 85.3% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5994,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 59.9% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5449,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.5% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5205,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.0% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5082,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.8% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [21] NUR SAMSIH - AKL
        $user = User::create([
            'name'              => 'NUR SAMSIH',
            'email'             => 'nur.samsih.3615@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'NUR SAMSIH',
            'nisn'              => '0108643615',
            'asal_sekolah'      => 'SMP Negeri 1 Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08797929178',
            'nilai_akademik'    => '{"matematika": 85, "bahasa_indonesia": 83, "bahasa_inggris": 88, "ipa": 68}',
            'minat_bakat'       => '{"bisnis": 3, "logika": 3, "detail_work": 5, "teknologi": 2, "sosial": 4, "seni": 2, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 3, "creative_work": 3, "business_mind": 5, "social_skill": 4, "analysis": 3, "leadership": 2, "detail_work": 4}',
            'preferensi_jurusan'=> '{"AKL": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.9471,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 94.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2529,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 25.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.809,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 80.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7745,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 77.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7661,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 76.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7416,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 74.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6926,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 69.3% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.8642,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 86.4% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5659,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.6% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5397,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.0% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.525,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.5% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4956,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.6% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [22] NURUL HAFIZHA - AKL
        $user = User::create([
            'name'              => 'NURUL HAFIZHA',
            'email'             => 'nurul.hafizha.9779@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'NURUL HAFIZHA',
            'nisn'              => '0096839779',
            'asal_sekolah'      => 'SMP Negeri 1 Sangalla',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08270700744',
            'nilai_akademik'    => '{"matematika": 82, "bahasa_indonesia": 71, "bahasa_inggris": 88, "ipa": 71}',
            'minat_bakat'       => '{"bisnis": 5, "logika": 5, "detail_work": 4, "teknologi": 3, "sosial": 2, "seni": 1, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 2, "business_mind": 4, "social_skill": 4, "analysis": 3, "leadership": 4, "detail_work": 4}',
            'preferensi_jurusan'=> '{"AKL": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.947,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 94.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.253,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 25.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8414,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 84.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8085,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 80.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7668,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 76.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7201,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 72.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7153,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 71.5% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.8836,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 88.4% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5863,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 58.6% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5401,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.0% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5121,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.2% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5092,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.9% antara profil siswa dengan jurusan Perhotelan.']);

        // [23] OKTRIANI FILADELFIA - AKL
        $user = User::create([
            'name'              => 'OKTRIANI FILADELFIA',
            'email'             => 'oktriani.filadelfia.9297@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'OKTRIANI FILADELFIA',
            'nisn'              => '0109319297',
            'asal_sekolah'      => 'SMP Negeri 1 Mengkendek',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08394226159',
            'nilai_akademik'    => '{"matematika": 89, "bahasa_indonesia": 87, "bahasa_inggris": 75, "ipa": 79}',
            'minat_bakat'       => '{"bisnis": 5, "logika": 3, "detail_work": 4, "teknologi": 2, "sosial": 2, "seni": 2, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 3, "creative_work": 2, "business_mind": 4, "social_skill": 3, "analysis": 3, "leadership": 4, "detail_work": 4}',
            'preferensi_jurusan'=> '{"AKL": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8109,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 81.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7548,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 75.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7525,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 75.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7144,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 71.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7017,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 70.2% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.8865,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 88.6% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5329,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.3% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5315,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.1% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5086,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.9% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.501,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.1% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [24] PINA MALLISA - AKL
        $user = User::create([
            'name'              => 'PINA MALLISA',
            'email'             => 'pina.mallisa.8618@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'PINA MALLISA',
            'nisn'              => '0108108618',
            'asal_sekolah'      => 'SMP Negeri 2 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08802858478',
            'nilai_akademik'    => '{"matematika": 92, "bahasa_indonesia": 71, "bahasa_inggris": 77, "ipa": 67}',
            'minat_bakat'       => '{"bisnis": 3, "logika": 4, "detail_work": 5, "teknologi": 3, "sosial": 2, "seni": 1, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 2, "creative_work": 2, "business_mind": 5, "social_skill": 3, "analysis": 3, "leadership": 3, "detail_work": 5}',
            'preferensi_jurusan'=> '{"AKL": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.8936,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 89.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.3064,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 30.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8376,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 83.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8111,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 81.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7696,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 77.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7083,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 70.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6816,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 68.2% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.86,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 86.0% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.6092,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 60.9% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5418,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.2% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.505,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.5% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.489,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 48.9% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [25] SALMA WATI BINTI JOHN - AKL
        $user = User::create([
            'name'              => 'SALMA WATI BINTI JOHN',
            'email'             => 'salma.john.6772@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'SALMA WATI BINTI JOHN',
            'nisn'              => '0084476772',
            'asal_sekolah'      => 'SMP Negeri 3 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08368853440',
            'nilai_akademik'    => '{"matematika": 86, "bahasa_indonesia": 87, "bahasa_inggris": 72, "ipa": 60}',
            'minat_bakat'       => '{"bisnis": 3, "logika": 4, "detail_work": 4, "teknologi": 4, "sosial": 3, "seni": 1, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 3, "creative_work": 2, "business_mind": 5, "social_skill": 3, "analysis": 5, "leadership": 4, "detail_work": 4}',
            'preferensi_jurusan'=> '{"AKL": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.7348,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 73.5%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.4652,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 46.5%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8014,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 80.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7919,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 79.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.747,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 74.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.6984,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 69.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6906,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 69.1% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.7748,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 77.5% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.6612,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 66.1% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5282,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.8% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.499,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.9% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4944,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.4% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [26] SISILIA BETRISIA - AKL
        $user = User::create([
            'name'              => 'SISILIA BETRISIA',
            'email'             => 'sisilia.betrisia.4538@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'SISILIA BETRISIA',
            'nisn'              => '0109334538',
            'asal_sekolah'      => 'SMP Negeri 2 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08499264207',
            'nilai_akademik'    => '{"matematika": 83, "bahasa_indonesia": 76, "bahasa_inggris": 70, "ipa": 61}',
            'minat_bakat'       => '{"bisnis": 5, "logika": 4, "detail_work": 4, "teknologi": 4, "sosial": 4, "seni": 3, "problem_solving": 4}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 2, "creative_work": 2, "business_mind": 5, "social_skill": 2, "analysis": 5, "leadership": 3, "detail_work": 5}',
            'preferensi_jurusan'=> '{"AKL": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.8939,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 89.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.3061,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 30.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8609,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 86.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8381,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 83.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8122,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 81.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7726,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 77.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7633,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 76.3% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.8741,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 87.4% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.6253,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 62.5% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5673,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.7% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5436,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.4% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.538,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.8% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [27] SUSAN - AKL
        $user = User::create([
            'name'              => 'SUSAN',
            'email'             => 'susan.8645@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'SUSAN',
            'nisn'              => '0095288645',
            'asal_sekolah'      => 'SMP Negeri 1 Rembon',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08796763109',
            'nilai_akademik'    => '{"matematika": 88, "bahasa_indonesia": 79, "bahasa_inggris": 78, "ipa": 69}',
            'minat_bakat'       => '{"bisnis": 5, "logika": 4, "detail_work": 5, "teknologi": 3, "sosial": 4, "seni": 2, "problem_solving": 4}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 2, "creative_work": 2, "business_mind": 5, "social_skill": 4, "analysis": 5, "leadership": 2, "detail_work": 5}',
            'preferensi_jurusan'=> '{"AKL": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.9472,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 94.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2528,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 25.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8476,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 84.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8058,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 80.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7897,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 79.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7548,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 75.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.729,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 72.9% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.8874,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 88.7% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5846,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 58.5% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5538,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.4% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5329,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.3% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5174,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.7% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [28] VERONIKA BERLIAN - AKL
        $user = User::create([
            'name'              => 'VERONIKA BERLIAN',
            'email'             => 'veronika.berlian.7036@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'VERONIKA BERLIAN',
            'nisn'              => '0092347036',
            'asal_sekolah'      => 'SMP Negeri 1 Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08155606161',
            'nilai_akademik'    => '{"matematika": 82, "bahasa_indonesia": 70, "bahasa_inggris": 71, "ipa": 69}',
            'minat_bakat'       => '{"bisnis": 3, "logika": 4, "detail_work": 5, "teknologi": 3, "sosial": 3, "seni": 2, "problem_solving": 4}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 3, "creative_work": 3, "business_mind": 4, "social_skill": 4, "analysis": 3, "leadership": 3, "detail_work": 5}',
            'preferensi_jurusan'=> '{"AKL": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.6807,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 68.1%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.5193,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 51.9%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8349,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 83.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8115,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 81.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.779,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 77.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7339,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 73.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6983,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 69.8% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.7592,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 75.9% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.7087,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 70.9% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5474,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.7% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5203,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.0% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.499,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.9% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [29] ADI - BR
        $user = User::create([
            'name'              => 'ADI',
            'email'             => 'adi.1827@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'ADI',
            'nisn'              => '0076661827',
            'asal_sekolah'      => 'MTs Negeri Makale',
            'jenis_kelamin'     => 'Laki-laki',
            'no_hp'             => '08771737478',
            'nilai_akademik'    => '{"matematika": 88, "bahasa_indonesia": 92, "bahasa_inggris": 72, "ipa": 79}',
            'minat_bakat'       => '{"bisnis": 5, "kreativitas": 3, "komunikasi": 4, "teknologi": 3, "logika": 2, "sosial": 3, "seni": 2, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 2, "creative_work": 4, "business_mind": 5, "social_skill": 4, "analysis": 4, "leadership": 5, "detail_work": 3}',
            'preferensi_jurusan'=> '{"BDP": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.79,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 79.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7852,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 78.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7639,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 76.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7371,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 73.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7151,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 71.5% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.874,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 87.4% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5511,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.1% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5383,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.8% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5223,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.2% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5091,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.9% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [30] ANASTASYA LUDIA LOTTONG - BR
        $user = User::create([
            'name'              => 'ANASTASYA LUDIA LOTTONG',
            'email'             => 'anastasya.lottong.0580@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'ANASTASYA LUDIA LOTTONG',
            'nisn'              => '0103390580',
            'asal_sekolah'      => 'SMP Negeri 1 Sangalla',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08879524067',
            'nilai_akademik'    => '{"matematika": 74, "bahasa_indonesia": 75, "bahasa_inggris": 69, "ipa": 78}',
            'minat_bakat'       => '{"bisnis": 4, "kreativitas": 3, "komunikasi": 5, "teknologi": 3, "logika": 2, "sosial": 5, "seni": 4, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 4, "creative_work": 3, "business_mind": 4, "social_skill": 5, "analysis": 2, "leadership": 4, "detail_work": 4}',
            'preferensi_jurusan'=> '{"BDP": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8359,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 83.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8286,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 82.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8143,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 81.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7506,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 75.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7301,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 73.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.8886,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 88.9% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5815,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 58.1% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5772,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.7% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5304,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.0% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5181,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.8% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [31] ANGGELINA SAMPE - BR
        $user = User::create([
            'name'              => 'ANGGELINA SAMPE',
            'email'             => 'anggelina.sampe.1642@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'ANGGELINA SAMPE',
            'nisn'              => '3100271642',
            'asal_sekolah'      => 'SMP Negeri 1 Malimbong',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08910924352',
            'nilai_akademik'    => '{"matematika": 86, "bahasa_indonesia": 82, "bahasa_inggris": 84, "ipa": 81}',
            'minat_bakat'       => '{"bisnis": 5, "kreativitas": 5, "komunikasi": 5, "teknologi": 3, "logika": 4, "sosial": 4, "seni": 3, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 4, "creative_work": 4, "business_mind": 5, "social_skill": 4, "analysis": 3, "leadership": 4, "detail_work": 2}',
            'preferensi_jurusan'=> '{"BDP": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8408,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 84.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7886,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 78.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7825,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 78.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7274,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 72.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7152,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 71.5% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.9045,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 90.5% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5532,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.3% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5495,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.9% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5164,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.6% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5091,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.9% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [32] ARJUNA DATU RATTE - BR
        $user = User::create([
            'name'              => 'ARJUNA DATU RATTE',
            'email'             => 'arjuna.ratte.0792@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'ARJUNA DATU RATTE',
            'nisn'              => '0107190792',
            'asal_sekolah'      => 'SMP Negeri 2 Rantepao',
            'jenis_kelamin'     => 'Laki-laki',
            'no_hp'             => '08560883210',
            'nilai_akademik'    => '{"matematika": 69, "bahasa_indonesia": 76, "bahasa_inggris": 75, "ipa": 68}',
            'minat_bakat'       => '{"bisnis": 4, "kreativitas": 3, "komunikasi": 4, "teknologi": 3, "logika": 3, "sosial": 5, "seni": 2, "problem_solving": 4}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 2, "creative_work": 4, "business_mind": 5, "social_skill": 5, "analysis": 4, "leadership": 4, "detail_work": 3}',
            'preferensi_jurusan'=> '{"BDP": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8002,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 80.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7957,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 79.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.795,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 79.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7491,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 74.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7363,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 73.6% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.8801,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 88.0% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5574,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.7% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.557,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.7% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5295,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.9% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5218,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.2% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [33] AUREL - BR
        $user = User::create([
            'name'              => 'AUREL',
            'email'             => 'aurel.8234@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'AUREL',
            'nisn'              => '0092498234',
            'asal_sekolah'      => 'SMP Negeri 1 Rembon',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08197924383',
            'nilai_akademik'    => '{"matematika": 68, "bahasa_indonesia": 81, "bahasa_inggris": 77, "ipa": 82}',
            'minat_bakat'       => '{"bisnis": 4, "kreativitas": 5, "komunikasi": 5, "teknologi": 4, "logika": 2, "sosial": 4, "seni": 3, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 4, "creative_work": 5, "business_mind": 4, "social_skill": 5, "analysis": 2, "leadership": 4, "detail_work": 3}',
            'preferensi_jurusan'=> '{"BDP": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8202,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 82.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.791,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 79.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7855,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 78.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7146,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 71.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7138,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 71.4% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.8921,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 89.2% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5546,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.5% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5513,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.1% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5088,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.9% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5083,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.8% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [34] CHELSI - BR
        $user = User::create([
            'name'              => 'CHELSI',
            'email'             => 'chelsi.9680@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'CHELSI',
            'nisn'              => '0108849680',
            'asal_sekolah'      => 'SMP Negeri 1 Malimbong',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08202202698',
            'nilai_akademik'    => '{"matematika": 62, "bahasa_indonesia": 80, "bahasa_inggris": 75, "ipa": 79}',
            'minat_bakat'       => '{"bisnis": 5, "kreativitas": 5, "komunikasi": 4, "teknologi": 4, "logika": 2, "sosial": 5, "seni": 4, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 4, "creative_work": 5, "business_mind": 4, "social_skill": 4, "analysis": 4, "leadership": 4, "detail_work": 2}',
            'preferensi_jurusan'=> '{"BDP": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8328,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 83.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7844,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 78.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.775,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 77.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7122,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 71.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7089,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 70.9% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.8997,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 90.0% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5506,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.1% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.545,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.5% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5073,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.7% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5053,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.5% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [35] CITRA SULILING - BR
        $user = User::create([
            'name'              => 'CITRA SULILING',
            'email'             => 'citra.suliling.9697@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'CITRA SULILING',
            'nisn'              => '0094439697',
            'asal_sekolah'      => 'SMP Negeri 1 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08329159242',
            'nilai_akademik'    => '{"matematika": 67, "bahasa_indonesia": 69, "bahasa_inggris": 73, "ipa": 70}',
            'minat_bakat'       => '{"bisnis": 5, "kreativitas": 3, "komunikasi": 5, "teknologi": 4, "logika": 3, "sosial": 4, "seni": 3, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 4, "business_mind": 4, "social_skill": 4, "analysis": 3, "leadership": 3, "detail_work": 4}',
            'preferensi_jurusan'=> '{"BDP": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8598,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 86.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8492,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 84.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8475,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 84.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7965,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 79.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7784,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 77.8% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.9095,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 91.0% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5959,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 59.6% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5885,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 58.9% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5579,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.8% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.547,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.7% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [36] DATU BUA' - BR
        $user = User::create([
            'name'              => 'DATU BUA\'',
            'email'             => 'datu.bua.6154@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'DATU BUA\'',
            'nisn'              => '0108406154',
            'asal_sekolah'      => 'SMP Kristen Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08183686071',
            'nilai_akademik'    => '{"matematika": 86, "bahasa_indonesia": 88, "bahasa_inggris": 66, "ipa": 82}',
            'minat_bakat'       => '{"bisnis": 4, "kreativitas": 3, "komunikasi": 4, "teknologi": 3, "logika": 4, "sosial": 3, "seni": 2, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 4, "creative_work": 3, "business_mind": 4, "social_skill": 5, "analysis": 4, "leadership": 4, "detail_work": 3}',
            'preferensi_jurusan'=> '{"BDP": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7869,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 78.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7804,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 78.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7635,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 76.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7462,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 74.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7306,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 73.1% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.8721,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 87.2% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5482,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.8% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5381,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.8% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5277,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.8% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5184,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.8% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [37] DIA KARTIKA YASA - BR
        $user = User::create([
            'name'              => 'DIA KARTIKA YASA',
            'email'             => 'dia.yasa.2484@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'DIA KARTIKA YASA',
            'nisn'              => '0098672484',
            'asal_sekolah'      => 'SMP Negeri 1 Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08737458510',
            'nilai_akademik'    => '{"matematika": 81, "bahasa_indonesia": 87, "bahasa_inggris": 88, "ipa": 80}',
            'minat_bakat'       => '{"bisnis": 4, "kreativitas": 3, "komunikasi": 5, "teknologi": 3, "logika": 4, "sosial": 3, "seni": 3, "problem_solving": 4}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 3, "creative_work": 4, "business_mind": 4, "social_skill": 4, "analysis": 4, "leadership": 5, "detail_work": 4}',
            'preferensi_jurusan'=> '{"BDP": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8226,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 82.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8048,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 80.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8033,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 80.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7674,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 76.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.752,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 75.2% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.8829,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 88.3% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5736,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.4% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.562,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.2% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5404,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.0% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5312,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.1% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [38] DINDA CHIREINE PONGSILURANG - BR
        $user = User::create([
            'name'              => 'DINDA CHIREINE PONGSILURANG',
            'email'             => 'dinda.pongsilurang.5172@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'DINDA CHIREINE PONGSILURANG',
            'nisn'              => '3109465172',
            'asal_sekolah'      => 'SMP Negeri 2 Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08657749020',
            'nilai_akademik'    => '{"matematika": 65, "bahasa_indonesia": 90, "bahasa_inggris": 89, "ipa": 67}',
            'minat_bakat'       => '{"bisnis": 4, "kreativitas": 5, "komunikasi": 4, "teknologi": 4, "logika": 4, "sosial": 4, "seni": 4, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 4, "creative_work": 5, "business_mind": 5, "social_skill": 4, "analysis": 3, "leadership": 4, "detail_work": 2}',
            'preferensi_jurusan'=> '{"BDP": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8285,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 82.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7743,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 77.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.771,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 77.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7209,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 72.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7199,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 72.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.8971,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 89.7% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5446,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.5% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5426,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.3% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5125,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.2% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5119,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.2% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [39] DION FAISAL AKBAR - BR
        $user = User::create([
            'name'              => 'DION FAISAL AKBAR',
            'email'             => 'dion.akbar.3660@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'DION FAISAL AKBAR',
            'nisn'              => '0105603660',
            'asal_sekolah'      => 'SMP Negeri 1 Rembon',
            'jenis_kelamin'     => 'Laki-laki',
            'no_hp'             => '08577886922',
            'nilai_akademik'    => '{"matematika": 73, "bahasa_indonesia": 88, "bahasa_inggris": 79, "ipa": 80}',
            'minat_bakat'       => '{"bisnis": 4, "kreativitas": 4, "komunikasi": 4, "teknologi": 4, "logika": 4, "sosial": 5, "seni": 3, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 4, "creative_work": 5, "business_mind": 5, "social_skill": 5, "analysis": 2, "leadership": 3, "detail_work": 3}',
            'preferensi_jurusan'=> '{"BDP": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.825,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 82.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8019,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 80.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.799,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 79.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7602,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 76.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7582,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 75.8% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.895,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 89.5% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5611,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.1% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5594,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.9% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5361,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.6% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5349,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.5% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [40] ERNI - BR
        $user = User::create([
            'name'              => 'ERNI',
            'email'             => 'erni.0024@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'ERNI',
            'nisn'              => '0098820024',
            'asal_sekolah'      => 'SMP Negeri 1 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08108657116',
            'nilai_akademik'    => '{"matematika": 69, "bahasa_indonesia": 92, "bahasa_inggris": 79, "ipa": 76}',
            'minat_bakat'       => '{"bisnis": 5, "kreativitas": 4, "komunikasi": 4, "teknologi": 4, "logika": 3, "sosial": 3, "seni": 3, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 3, "creative_work": 4, "business_mind": 5, "social_skill": 5, "analysis": 4, "leadership": 3, "detail_work": 4}',
            'preferensi_jurusan'=> '{"BDP": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8101,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 81.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8032,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 80.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7816,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 78.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.76,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 76.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7351,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 73.5% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.8861,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 88.6% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5619,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.2% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.549,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.9% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.536,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.6% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5211,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.1% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [41] FEBI MAGAMMI - BR
        $user = User::create([
            'name'              => 'FEBI MAGAMMI',
            'email'             => 'febi.magammi.6895@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'FEBI MAGAMMI',
            'nisn'              => '0105816895',
            'asal_sekolah'      => 'SMP Negeri 1 Malimbong',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08468909933',
            'nilai_akademik'    => '{"matematika": 64, "bahasa_indonesia": 75, "bahasa_inggris": 88, "ipa": 71}',
            'minat_bakat'       => '{"bisnis": 5, "kreativitas": 5, "komunikasi": 4, "teknologi": 4, "logika": 4, "sosial": 5, "seni": 3, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 2, "creative_work": 4, "business_mind": 4, "social_skill": 5, "analysis": 4, "leadership": 3, "detail_work": 3}',
            'preferensi_jurusan'=> '{"BDP": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8534,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 85.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8112,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 81.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8089,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 80.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7696,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 77.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.758,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 75.8% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.912,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 91.2% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5667,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.7% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5653,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.5% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5418,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.2% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5348,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.5% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [42] FERLINA SILAMBI' PARENDEN - BR
        $user = User::create([
            'name'              => 'FERLINA SILAMBI\' PARENDEN',
            'email'             => 'ferlina.parenden.4621@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'FERLINA SILAMBI\' PARENDEN',
            'nisn'              => '0097534621',
            'asal_sekolah'      => 'SMP Negeri 1 Mengkendek',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08229486590',
            'nilai_akademik'    => '{"matematika": 77, "bahasa_indonesia": 85, "bahasa_inggris": 81, "ipa": 69}',
            'minat_bakat'       => '{"bisnis": 5, "kreativitas": 5, "komunikasi": 5, "teknologi": 4, "logika": 4, "sosial": 4, "seni": 3, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 3, "business_mind": 4, "social_skill": 5, "analysis": 2, "leadership": 5, "detail_work": 4}',
            'preferensi_jurusan'=> '{"BDP": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8562,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 85.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8349,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 83.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8219,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 82.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7849,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 78.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7639,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 76.4% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.9137,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 91.4% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5809,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 58.1% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5731,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.3% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5509,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.1% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5383,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.8% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [43] IMEL - BR
        $user = User::create([
            'name'              => 'IMEL',
            'email'             => 'imel.5573@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'IMEL',
            'nisn'              => '0096095573',
            'asal_sekolah'      => 'SMP Negeri 1 Mengkendek',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08553456129',
            'nilai_akademik'    => '{"matematika": 68, "bahasa_indonesia": 74, "bahasa_inggris": 88, "ipa": 73}',
            'minat_bakat'       => '{"bisnis": 5, "kreativitas": 5, "komunikasi": 5, "teknologi": 3, "logika": 2, "sosial": 4, "seni": 2, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 3, "creative_work": 3, "business_mind": 4, "social_skill": 5, "analysis": 2, "leadership": 3, "detail_work": 4}',
            'preferensi_jurusan'=> '{"BDP": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8366,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 83.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8199,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 82.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8147,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 81.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7525,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 75.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7206,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 72.1% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.902,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 90.2% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5719,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.2% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5688,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.9% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5315,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.1% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5124,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.2% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [44] JESIKA ARUNG SAKKE - BR
        $user = User::create([
            'name'              => 'JESIKA ARUNG SAKKE',
            'email'             => 'jesika.sakke.2329@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'JESIKA ARUNG SAKKE',
            'nisn'              => '0105722329',
            'asal_sekolah'      => 'SMP Negeri 1 Malimbong',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08241921987',
            'nilai_akademik'    => '{"matematika": 84, "bahasa_indonesia": 72, "bahasa_inggris": 85, "ipa": 82}',
            'minat_bakat'       => '{"bisnis": 5, "kreativitas": 3, "komunikasi": 4, "teknologi": 4, "logika": 3, "sosial": 4, "seni": 3, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 2, "creative_work": 4, "business_mind": 5, "social_skill": 4, "analysis": 2, "leadership": 4, "detail_work": 3}',
            'preferensi_jurusan'=> '{"BDP": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8345,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 83.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8193,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 81.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8134,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 81.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.773,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 77.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7633,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 76.3% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.9007,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 90.1% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5716,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.2% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.568,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.8% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5438,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.4% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.538,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.8% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [45] JULITA LUKAS - BR
        $user = User::create([
            'name'              => 'JULITA LUKAS',
            'email'             => 'julita.lukas.1987@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'JULITA LUKAS',
            'nisn'              => '0096741987',
            'asal_sekolah'      => 'SMP Kristen Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08176051319',
            'nilai_akademik'    => '{"matematika": 80, "bahasa_indonesia": 88, "bahasa_inggris": 86, "ipa": 59}',
            'minat_bakat'       => '{"bisnis": 4, "kreativitas": 3, "komunikasi": 5, "teknologi": 3, "logika": 2, "sosial": 3, "seni": 4, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 4, "creative_work": 5, "business_mind": 4, "social_skill": 5, "analysis": 3, "leadership": 4, "detail_work": 3}',
            'preferensi_jurusan'=> '{"BDP": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7956,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 79.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7941,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 79.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7881,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 78.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7149,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 71.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.6977,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 69.8% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.8774,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 87.7% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5565,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.6% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5529,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.3% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5089,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.9% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.4986,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.9% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [46] KESYA BANNE - BR
        $user = User::create([
            'name'              => 'KESYA BANNE',
            'email'             => 'kesya.banne.3607@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'KESYA BANNE',
            'nisn'              => '0095013607',
            'asal_sekolah'      => 'SMP Negeri 2 Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08511318205',
            'nilai_akademik'    => '{"matematika": 71, "bahasa_indonesia": 86, "bahasa_inggris": 84, "ipa": 59}',
            'minat_bakat'       => '{"bisnis": 4, "kreativitas": 3, "komunikasi": 4, "teknologi": 4, "logika": 4, "sosial": 3, "seni": 2, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 4, "creative_work": 3, "business_mind": 4, "social_skill": 4, "analysis": 3, "leadership": 4, "detail_work": 4}',
            'preferensi_jurusan'=> '{"BDP": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8158,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 81.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8055,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 80.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7938,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 79.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7817,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 78.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.758,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 75.8% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.8833,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 88.3% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5695,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.0% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5563,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.6% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.549,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.9% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5348,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.5% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [47] KRISNA - BR
        $user = User::create([
            'name'              => 'KRISNA',
            'email'             => 'krisna.6573@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'KRISNA',
            'nisn'              => '0103536573',
            'asal_sekolah'      => 'SMP Negeri 2 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08884651200',
            'nilai_akademik'    => '{"matematika": 71, "bahasa_indonesia": 69, "bahasa_inggris": 72, "ipa": 67}',
            'minat_bakat'       => '{"bisnis": 5, "kreativitas": 5, "komunikasi": 5, "teknologi": 3, "logika": 4, "sosial": 3, "seni": 3, "problem_solving": 4}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 4, "creative_work": 3, "business_mind": 5, "social_skill": 4, "analysis": 4, "leadership": 3, "detail_work": 4}',
            'preferensi_jurusan'=> '{"BDP": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8357,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 83.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8187,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 81.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7993,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 79.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7702,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 77.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7485,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 74.9% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.9014,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 90.1% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5712,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.1% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5596,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.0% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5421,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.2% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5291,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.9% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [48] LENA TANAN - BR
        $user = User::create([
            'name'              => 'LENA TANAN',
            'email'             => 'lena.tanan.4394@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'LENA TANAN',
            'nisn'              => '0105584394',
            'asal_sekolah'      => 'SMP Katolik Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08209980341',
            'nilai_akademik'    => '{"matematika": 70, "bahasa_indonesia": 72, "bahasa_inggris": 67, "ipa": 59}',
            'minat_bakat'       => '{"bisnis": 4, "kreativitas": 4, "komunikasi": 5, "teknologi": 4, "logika": 2, "sosial": 4, "seni": 4, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 3, "creative_work": 4, "business_mind": 5, "social_skill": 5, "analysis": 2, "leadership": 5, "detail_work": 2}',
            'preferensi_jurusan'=> '{"BDP": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8281,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 82.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7929,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 79.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7921,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 79.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7158,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 71.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7108,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 71.1% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.8969,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 89.7% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5557,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.6% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5553,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.5% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5095,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.9% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5065,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.6% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);

        // [49] LUPIAH MELSA - BR
        $user = User::create([
            'name'              => 'LUPIAH MELSA',
            'email'             => 'lupiah.melsa.8046@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'LUPIAH MELSA',
            'nisn'              => '0077218046',
            'asal_sekolah'      => 'SMP Negeri 2 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08436458586',
            'nilai_akademik'    => '{"matematika": 85, "bahasa_indonesia": 78, "bahasa_inggris": 84, "ipa": 66}',
            'minat_bakat'       => '{"bisnis": 4, "kreativitas": 3, "komunikasi": 4, "teknologi": 3, "logika": 4, "sosial": 4, "seni": 4, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 3, "creative_work": 5, "business_mind": 5, "social_skill": 5, "analysis": 2, "leadership": 5, "detail_work": 3}',
            'preferensi_jurusan'=> '{"BDP": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7935,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 79.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7847,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 78.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7789,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 77.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7376,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 73.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7196,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 72.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.8761,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 87.6% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5508,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.1% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5473,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.7% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5226,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.3% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5118,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.2% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [50] MELI - BR
        $user = User::create([
            'name'              => 'MELI',
            'email'             => 'meli.0556@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'MELI',
            'nisn'              => '0097560556',
            'asal_sekolah'      => 'SMP Negeri 3 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08421322967',
            'nilai_akademik'    => '{"matematika": 64, "bahasa_indonesia": 83, "bahasa_inggris": 76, "ipa": 71}',
            'minat_bakat'       => '{"bisnis": 5, "kreativitas": 4, "komunikasi": 4, "teknologi": 3, "logika": 3, "sosial": 4, "seni": 4, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 4, "creative_work": 4, "business_mind": 4, "social_skill": 5, "analysis": 2, "leadership": 4, "detail_work": 3}',
            'preferensi_jurusan'=> '{"BDP": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8311,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 83.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8046,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 80.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8032,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 80.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7523,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 75.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.73,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 73.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.8987,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 89.9% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5628,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.3% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5619,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.2% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5314,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.1% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.518,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.8% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [51] MERRY SAKKE - BR
        $user = User::create([
            'name'              => 'MERRY SAKKE',
            'email'             => 'merry.sakke.3014@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'MERRY SAKKE',
            'nisn'              => '0084833014',
            'asal_sekolah'      => 'SMP Negeri 1 Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08510943598',
            'nilai_akademik'    => '{"matematika": 65, "bahasa_indonesia": 92, "bahasa_inggris": 77, "ipa": 74}',
            'minat_bakat'       => '{"bisnis": 4, "kreativitas": 5, "komunikasi": 5, "teknologi": 4, "logika": 2, "sosial": 3, "seni": 4, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 3, "creative_work": 5, "business_mind": 5, "social_skill": 4, "analysis": 2, "leadership": 4, "detail_work": 4}',
            'preferensi_jurusan'=> '{"BDP": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8205,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 82.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8105,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 81.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.792,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 79.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7327,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 73.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7202,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 72.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.8923,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 89.2% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5663,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.6% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5552,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.5% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5196,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.0% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5121,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.2% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [52] MIRA - BR
        $user = User::create([
            'name'              => 'MIRA',
            'email'             => 'mira.5483@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'MIRA',
            'nisn'              => '0105985483',
            'asal_sekolah'      => 'SMP Katolik Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08973347156',
            'nilai_akademik'    => '{"matematika": 71, "bahasa_indonesia": 82, "bahasa_inggris": 87, "ipa": 73}',
            'minat_bakat'       => '{"bisnis": 4, "kreativitas": 3, "komunikasi": 4, "teknologi": 3, "logika": 3, "sosial": 5, "seni": 2, "problem_solving": 4}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 3, "business_mind": 4, "social_skill": 5, "analysis": 2, "leadership": 5, "detail_work": 2}',
            'preferensi_jurusan'=> '{"BDP": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8272,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 82.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8085,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 80.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8033,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 80.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7498,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 75.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.748,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 74.8% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.8963,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 89.6% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5651,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.5% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.562,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.2% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5299,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.0% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5288,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.9% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [53] RESKI JULI PRATAMA - BR
        $user = User::create([
            'name'              => 'RESKI JULI PRATAMA',
            'email'             => 'reski.pratama.8070@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'RESKI JULI PRATAMA',
            'nisn'              => '0104358070',
            'asal_sekolah'      => 'SMP Katolik Makale',
            'jenis_kelamin'     => 'Laki-laki',
            'no_hp'             => '08242964672',
            'nilai_akademik'    => '{"matematika": 84, "bahasa_indonesia": 77, "bahasa_inggris": 81, "ipa": 80}',
            'minat_bakat'       => '{"bisnis": 5, "kreativitas": 4, "komunikasi": 5, "teknologi": 4, "logika": 2, "sosial": 4, "seni": 4, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 5, "business_mind": 4, "social_skill": 4, "analysis": 3, "leadership": 4, "detail_work": 3}',
            'preferensi_jurusan'=> '{"BDP": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8426,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 84.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8173,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 81.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8169,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 81.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7415,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 74.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7301,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 73.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.9056,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 90.6% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5704,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.0% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5701,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.0% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5249,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.5% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5181,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.8% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [54] SELVIANI SAMPE - BR
        $user = User::create([
            'name'              => 'SELVIANI SAMPE',
            'email'             => 'selviani.sampe.8913@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'SELVIANI SAMPE',
            'nisn'              => '0099208913',
            'asal_sekolah'      => 'SMP Negeri 1 Rembon',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08827070406',
            'nilai_akademik'    => '{"matematika": 88, "bahasa_indonesia": 68, "bahasa_inggris": 74, "ipa": 81}',
            'minat_bakat'       => '{"bisnis": 5, "kreativitas": 5, "komunikasi": 5, "teknologi": 3, "logika": 3, "sosial": 5, "seni": 3, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 4, "creative_work": 5, "business_mind": 5, "social_skill": 5, "analysis": 3, "leadership": 3, "detail_work": 4}',
            'preferensi_jurusan'=> '{"BDP": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8209,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 82.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8013,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 80.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8009,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 80.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7486,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 74.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.728,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 72.8% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.8925,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 89.2% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5608,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.1% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5605,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.0% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5292,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.9% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5168,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.7% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [55] SINTIA ALLO - BR
        $user = User::create([
            'name'              => 'SINTIA ALLO',
            'email'             => 'sintia.allo.4472@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'SINTIA ALLO',
            'nisn'              => '0101384472',
            'asal_sekolah'      => 'SMP Negeri 1 Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08173456403',
            'nilai_akademik'    => '{"matematika": 80, "bahasa_indonesia": 80, "bahasa_inggris": 72, "ipa": 82}',
            'minat_bakat'       => '{"bisnis": 5, "kreativitas": 3, "komunikasi": 5, "teknologi": 4, "logika": 4, "sosial": 4, "seni": 3, "problem_solving": 4}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 2, "creative_work": 4, "business_mind": 4, "social_skill": 4, "analysis": 4, "leadership": 5, "detail_work": 3}',
            'preferensi_jurusan'=> '{"BDP": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8401,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 84.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8327,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 83.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8187,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 81.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7788,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 77.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7758,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 77.6% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.9041,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 90.4% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5796,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 58.0% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5712,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.1% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5473,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.7% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5455,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.5% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [56] SIREN AMALIA - BR
        $user = User::create([
            'name'              => 'SIREN AMALIA',
            'email'             => 'siren.amalia.1975@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'SIREN AMALIA',
            'nisn'              => '3095951975',
            'asal_sekolah'      => 'SMP Kristen Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08704829337',
            'nilai_akademik'    => '{"matematika": 76, "bahasa_indonesia": 71, "bahasa_inggris": 81, "ipa": 72}',
            'minat_bakat'       => '{"bisnis": 4, "kreativitas": 5, "komunikasi": 4, "teknologi": 4, "logika": 4, "sosial": 3, "seni": 2, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 3, "creative_work": 5, "business_mind": 5, "social_skill": 4, "analysis": 3, "leadership": 5, "detail_work": 4}',
            'preferensi_jurusan'=> '{"BDP": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7997,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 80.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7818,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 78.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.758,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 75.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7518,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 75.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7433,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 74.3% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.8798,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 88.0% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5491,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.9% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5348,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.5% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5311,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.1% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.526,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.6% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [57] SYAHRINI PUTRI IBRAHIM - BR
        $user = User::create([
            'name'              => 'SYAHRINI PUTRI IBRAHIM',
            'email'             => 'syahrini.ibrahim.2591@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'SYAHRINI PUTRI IBRAHIM',
            'nisn'              => '0102132591',
            'asal_sekolah'      => 'SMP Negeri 1 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08755325292',
            'nilai_akademik'    => '{"matematika": 72, "bahasa_indonesia": 88, "bahasa_inggris": 87, "ipa": 82}',
            'minat_bakat'       => '{"bisnis": 5, "kreativitas": 5, "komunikasi": 4, "teknologi": 3, "logika": 2, "sosial": 5, "seni": 4, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 4, "creative_work": 3, "business_mind": 5, "social_skill": 4, "analysis": 4, "leadership": 5, "detail_work": 2}',
            'preferensi_jurusan'=> '{"BDP": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8252,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 82.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7823,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 78.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7669,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 76.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7051,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 70.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.6912,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 69.1% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.8951,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 89.5% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5494,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.9% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5401,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.0% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5031,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.3% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.4947,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.5% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [58] WINDA TANDI - BR
        $user = User::create([
            'name'              => 'WINDA TANDI',
            'email'             => 'winda.tandi.0233@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'WINDA TANDI',
            'nisn'              => '0095390233',
            'asal_sekolah'      => 'SMP Negeri 1 Rembon',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08276218805',
            'nilai_akademik'    => '{"matematika": 67, "bahasa_indonesia": 90, "bahasa_inggris": 74, "ipa": 58}',
            'minat_bakat'       => '{"bisnis": 4, "kreativitas": 4, "komunikasi": 4, "teknologi": 4, "logika": 3, "sosial": 4, "seni": 3, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 4, "creative_work": 4, "business_mind": 4, "social_skill": 4, "analysis": 2, "leadership": 3, "detail_work": 4}',
            'preferensi_jurusan'=> '{"BDP": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8295,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 83.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8234,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 82.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8122,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 81.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7747,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 77.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7495,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 75.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.8977,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 89.8% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.574,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.4% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5673,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.7% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5448,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.5% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5297,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [59] WINDI TANDI - BR
        $user = User::create([
            'name'              => 'WINDI TANDI',
            'email'             => 'windi.tandi.8520@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'WINDI TANDI',
            'nisn'              => '0095658520',
            'asal_sekolah'      => 'SMP Kristen Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08477084942',
            'nilai_akademik'    => '{"matematika": 81, "bahasa_indonesia": 89, "bahasa_inggris": 72, "ipa": 73}',
            'minat_bakat'       => '{"bisnis": 4, "kreativitas": 3, "komunikasi": 5, "teknologi": 4, "logika": 3, "sosial": 4, "seni": 4, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 3, "creative_work": 5, "business_mind": 4, "social_skill": 4, "analysis": 3, "leadership": 4, "detail_work": 4}',
            'preferensi_jurusan'=> '{"BDP": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8324,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 83.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8247,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 82.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8207,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 82.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7648,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 76.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7486,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 74.9% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.8924,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 89.2% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5794,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.9% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5748,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.5% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5389,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.9% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5292,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.9% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [60] YULIANTI - BR
        $user = User::create([
            'name'              => 'YULIANTI',
            'email'             => 'yulianti.4665@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'YULIANTI',
            'nisn'              => '0093144665',
            'asal_sekolah'      => 'SMP Negeri 1 Malimbong',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08328766544',
            'nilai_akademik'    => '{"matematika": 82, "bahasa_indonesia": 81, "bahasa_inggris": 87, "ipa": 66}',
            'minat_bakat'       => '{"bisnis": 5, "kreativitas": 4, "komunikasi": 4, "teknologi": 4, "logika": 3, "sosial": 3, "seni": 2, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 3, "creative_work": 5, "business_mind": 5, "social_skill": 5, "analysis": 2, "leadership": 5, "detail_work": 3}',
            'preferensi_jurusan'=> '{"BDP": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8059,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 80.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7821,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 78.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7603,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 76.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7442,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 74.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7326,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 73.3% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.8835,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 88.3% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5493,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.9% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5362,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.6% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5265,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.6% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5196,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [61] YUNIH BIU - BR
        $user = User::create([
            'name'              => 'YUNIH BIU',
            'email'             => 'yunih.biu.4160@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'YUNIH BIU',
            'nisn'              => '0113654160',
            'asal_sekolah'      => 'SMP Negeri 1 Rembon',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08903447550',
            'nilai_akademik'    => '{"matematika": 62, "bahasa_indonesia": 86, "bahasa_inggris": 86, "ipa": 82}',
            'minat_bakat'       => '{"bisnis": 4, "kreativitas": 5, "komunikasi": 5, "teknologi": 4, "logika": 2, "sosial": 5, "seni": 3, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 2, "creative_work": 5, "business_mind": 5, "social_skill": 4, "analysis": 4, "leadership": 3, "detail_work": 4}',
            'preferensi_jurusan'=> '{"BDP": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8254,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 82.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8143,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 81.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8117,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 81.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7395,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 74.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7297,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 73.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.8952,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 89.5% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5686,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.9% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.567,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.7% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5237,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.4% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5178,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.8% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [62] AGEL DANIEL PADANG - MPLB
        $user = User::create([
            'name'              => 'AGEL DANIEL PADANG',
            'email'             => 'agel.padang.2049@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'AGEL DANIEL PADANG',
            'nisn'              => '0103162049',
            'asal_sekolah'      => 'SMP Negeri 1 Rantepao',
            'jenis_kelamin'     => 'Laki-laki',
            'no_hp'             => '08542070132',
            'nilai_akademik'    => '{"matematika": 69, "bahasa_indonesia": 86, "bahasa_inggris": 66, "ipa": 76}',
            'minat_bakat'       => '{"sosial": 4, "detail_work": 5, "komunikasi": 3, "teknologi": 2, "logika": 3, "seni": 2, "bisnis": 4, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 2, "creative_work": 2, "business_mind": 4, "social_skill": 4, "analysis": 4, "leadership": 4, "detail_work": 4}',
            'preferensi_jurusan'=> '{"OTKP": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8242,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 82.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.809,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 80.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8012,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 80.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7564,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 75.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7453,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 74.5% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.8945,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 89.5% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5654,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.5% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5607,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.1% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5338,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.4% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5272,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.7% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [63] BRIGITHA INGGRID MADA - MPLB
        $user = User::create([
            'name'              => 'BRIGITHA INGGRID MADA',
            'email'             => 'brigitha.mada.6498@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'BRIGITHA INGGRID MADA',
            'nisn'              => '0103506498',
            'asal_sekolah'      => 'SMP Negeri 1 Sanggalangi',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08837194815',
            'nilai_akademik'    => '{"matematika": 68, "bahasa_indonesia": 87, "bahasa_inggris": 74, "ipa": 68}',
            'minat_bakat'       => '{"sosial": 3, "detail_work": 4, "komunikasi": 3, "teknologi": 2, "logika": 2, "seni": 3, "bisnis": 4, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 3, "business_mind": 2, "social_skill": 4, "analysis": 4, "leadership": 2, "detail_work": 4}',
            'preferensi_jurusan'=> '{"OTKP": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.8932,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 89.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.3068,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 30.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8482,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 84.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8293,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 82.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8039,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 80.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7711,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 77.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7595,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 75.9% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.8662,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 86.6% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.6203,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 62.0% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5623,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.2% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5427,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.3% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5357,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.6% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [64] CHELSY SILAMBA' BU'TU - MPLB
        $user = User::create([
            'name'              => 'CHELSY SILAMBA\' BU\'TU',
            'email'             => 'chelsy.butu.1085@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'CHELSY SILAMBA\' BU\'TU',
            'nisn'              => '0088461085',
            'asal_sekolah'      => 'SMP Kristen Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08333264702',
            'nilai_akademik'    => '{"matematika": 81, "bahasa_indonesia": 80, "bahasa_inggris": 83, "ipa": 70}',
            'minat_bakat'       => '{"sosial": 5, "detail_work": 4, "komunikasi": 3, "teknologi": 4, "logika": 2, "seni": 2, "bisnis": 2, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 2, "creative_work": 3, "business_mind": 4, "social_skill": 4, "analysis": 4, "leadership": 3, "detail_work": 3}',
            'preferensi_jurusan'=> '{"OTKP": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.7867,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 78.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.4133,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 41.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8162,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 81.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8108,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 81.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7774,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 77.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7696,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 77.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.751,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 75.1% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.8044,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 80.4% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.6518,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 65.2% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5464,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.6% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5418,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.2% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5306,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.1% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [65] ELISABET RAFAEL PALALLO - MPLB
        $user = User::create([
            'name'              => 'ELISABET RAFAEL PALALLO',
            'email'             => 'elisabet.palallo.7488@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'ELISABET RAFAEL PALALLO',
            'nisn'              => '0112867488',
            'asal_sekolah'      => 'SMP Negeri 2 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08207873599',
            'nilai_akademik'    => '{"matematika": 61, "bahasa_indonesia": 73, "bahasa_inggris": 74, "ipa": 73}',
            'minat_bakat'       => '{"sosial": 3, "detail_work": 3, "komunikasi": 3, "teknologi": 4, "logika": 2, "seni": 2, "bisnis": 3, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 3, "business_mind": 4, "social_skill": 3, "analysis": 3, "leadership": 4, "detail_work": 4}',
            'preferensi_jurusan'=> '{"OTKP": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.8939,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 89.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.3061,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 30.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8292,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 82.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7994,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 79.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7849,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 78.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7822,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 78.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7594,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 75.9% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.8551,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 85.5% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.6021,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 60.2% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5509,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.1% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5493,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.9% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5356,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.6% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [66] FRIGIA YUNI SOMBOLAYUK - MPLB
        $user = User::create([
            'name'              => 'FRIGIA YUNI SOMBOLAYUK',
            'email'             => 'frigia.sombolayuk.4895@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'FRIGIA YUNI SOMBOLAYUK',
            'nisn'              => '0102384895',
            'asal_sekolah'      => 'SMP Negeri 1 Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08907932366',
            'nilai_akademik'    => '{"matematika": 61, "bahasa_indonesia": 83, "bahasa_inggris": 71, "ipa": 72}',
            'minat_bakat'       => '{"sosial": 4, "detail_work": 3, "komunikasi": 4, "teknologi": 2, "logika": 3, "seni": 3, "bisnis": 4, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 3, "creative_work": 3, "business_mind": 2, "social_skill": 3, "analysis": 3, "leadership": 2, "detail_work": 5}',
            'preferensi_jurusan'=> '{"OTKP": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.6803,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 68.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.5197,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 52.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8791,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 87.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8764,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 87.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8208,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 82.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.804,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 80.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.778,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 77.8% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.7996,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 80.0% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.7337,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 73.4% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5725,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.2% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5624,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.2% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5468,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.7% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [67] HERLIANTI PADALI - MPLB
        $user = User::create([
            'name'              => 'HERLIANTI PADALI',
            'email'             => 'herlianti.padali.0921@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'HERLIANTI PADALI',
            'nisn'              => '0098130921',
            'asal_sekolah'      => 'SMP Negeri 2 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08733050169',
            'nilai_akademik'    => '{"matematika": 80, "bahasa_indonesia": 92, "bahasa_inggris": 84, "ipa": 58}',
            'minat_bakat'       => '{"sosial": 3, "detail_work": 4, "komunikasi": 3, "teknologi": 2, "logika": 2, "seni": 1, "bisnis": 4, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 2, "creative_work": 3, "business_mind": 2, "social_skill": 5, "analysis": 2, "leadership": 3, "detail_work": 3}',
            'preferensi_jurusan'=> '{"OTKP": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.9469,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 94.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2531,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 25.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8174,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 81.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7998,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 80.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7852,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 78.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7488,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 74.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7328,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 73.3% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.8692,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 86.9% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5811,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 58.1% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5511,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.1% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5293,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.9% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5197,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [68] IIN - MPLB
        $user = User::create([
            'name'              => 'IIN',
            'email'             => 'iin.4366@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'IIN',
            'nisn'              => '0101164366',
            'asal_sekolah'      => 'SMP Negeri 1 Malimbong',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08512351122',
            'nilai_akademik'    => '{"matematika": 77, "bahasa_indonesia": 80, "bahasa_inggris": 70, "ipa": 61}',
            'minat_bakat'       => '{"sosial": 5, "detail_work": 3, "komunikasi": 3, "teknologi": 2, "logika": 3, "seni": 1, "bisnis": 4, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 2, "creative_work": 3, "business_mind": 2, "social_skill": 3, "analysis": 4, "leadership": 3, "detail_work": 5}',
            'preferensi_jurusan'=> '{"OTKP": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.8401,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 84.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.3599,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 36.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8483,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 84.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8424,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 84.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8303,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 83.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.785,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 78.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7777,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 77.8% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.845,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 84.5% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.6494,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 64.9% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5782,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.8% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.551,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.1% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5466,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.7% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [69] IKIN - MPLB
        $user = User::create([
            'name'              => 'IKIN',
            'email'             => 'ikin.8789@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'IKIN',
            'nisn'              => '0084708789',
            'asal_sekolah'      => 'SMP Negeri 3 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08561052655',
            'nilai_akademik'    => '{"matematika": 83, "bahasa_indonesia": 74, "bahasa_inggris": 80, "ipa": 72}',
            'minat_bakat'       => '{"sosial": 4, "detail_work": 5, "komunikasi": 5, "teknologi": 2, "logika": 3, "seni": 3, "bisnis": 2, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 3, "creative_work": 2, "business_mind": 2, "social_skill": 4, "analysis": 3, "leadership": 3, "detail_work": 5}',
            'preferensi_jurusan'=> '{"OTKP": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.6267,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 62.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.5733,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 57.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8669,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 86.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8656,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 86.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.789,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 78.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7613,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 76.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7603,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 76.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.7708,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 77.1% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.7487,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 74.9% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5534,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.3% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5368,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.7% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5362,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.6% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [70] JELSI DATUBUA' - MPLB
        $user = User::create([
            'name'              => 'JELSI DATUBUA\'',
            'email'             => 'jelsi.datubua.3383@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'JELSI DATUBUA\'',
            'nisn'              => '0109863383',
            'asal_sekolah'      => 'SMP Negeri 3 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08949412096',
            'nilai_akademik'    => '{"matematika": 75, "bahasa_indonesia": 86, "bahasa_inggris": 67, "ipa": 60}',
            'minat_bakat'       => '{"sosial": 4, "detail_work": 5, "komunikasi": 3, "teknologi": 2, "logika": 2, "seni": 2, "bisnis": 4, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 3, "creative_work": 3, "business_mind": 4, "social_skill": 5, "analysis": 3, "leadership": 2, "detail_work": 5}',
            'preferensi_jurusan'=> '{"OTKP": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.894,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 89.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.306,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 30.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8302,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 83.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8098,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 81.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8019,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 80.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7495,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 75.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7393,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 73.9% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.8557,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 85.6% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.6083,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 60.8% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5611,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.1% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5297,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5236,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.4% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [71] JESIKA KENDEK - MPLB
        $user = User::create([
            'name'              => 'JESIKA KENDEK',
            'email'             => 'jesika.kendek.9501@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'JESIKA KENDEK',
            'nisn'              => '0119839501',
            'asal_sekolah'      => 'SMP Negeri 1 Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08366058599',
            'nilai_akademik'    => '{"matematika": 80, "bahasa_indonesia": 92, "bahasa_inggris": 82, "ipa": 64}',
            'minat_bakat'       => '{"sosial": 4, "detail_work": 4, "komunikasi": 3, "teknologi": 3, "logika": 3, "seni": 2, "bisnis": 3, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 3, "creative_work": 3, "business_mind": 3, "social_skill": 5, "analysis": 3, "leadership": 3, "detail_work": 3}',
            'preferensi_jurusan'=> '{"OTKP": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8204,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 82.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8086,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 80.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7888,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 78.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7697,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 77.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.759,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 75.9% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.8922,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 89.2% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5652,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.5% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5533,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.3% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5418,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.2% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5354,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.5% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [72] KATHERINE RANTE SELE - MPLB
        $user = User::create([
            'name'              => 'KATHERINE RANTE SELE',
            'email'             => 'katherine.sele.5155@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'KATHERINE RANTE SELE',
            'nisn'              => '0102825155',
            'asal_sekolah'      => 'SMP Negeri 1 Sangalla',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08792156071',
            'nilai_akademik'    => '{"matematika": 62, "bahasa_indonesia": 74, "bahasa_inggris": 67, "ipa": 60}',
            'minat_bakat'       => '{"sosial": 4, "detail_work": 3, "komunikasi": 5, "teknologi": 4, "logika": 3, "seni": 1, "bisnis": 4, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 3, "business_mind": 3, "social_skill": 5, "analysis": 3, "leadership": 4, "detail_work": 3}',
            'preferensi_jurusan'=> '{"OTKP": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.7334,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 73.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.4666,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 46.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8402,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 84.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8277,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 82.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7895,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 79.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7742,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 77.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7651,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 76.5% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.7975,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 79.8% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.6833,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 68.3% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5537,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.4% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5445,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.4% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5391,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.9% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [73] KEISYA LULUN BARA' - MPLB
        $user = User::create([
            'name'              => 'KEISYA LULUN BARA\'',
            'email'             => 'keisya.bara.9663@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'KEISYA LULUN BARA\'',
            'nisn'              => '3094219663',
            'asal_sekolah'      => 'SMP Negeri 2 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08366467312',
            'nilai_akademik'    => '{"matematika": 79, "bahasa_indonesia": 81, "bahasa_inggris": 76, "ipa": 61}',
            'minat_bakat'       => '{"sosial": 5, "detail_work": 5, "komunikasi": 3, "teknologi": 2, "logika": 3, "seni": 1, "bisnis": 2, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 3, "business_mind": 4, "social_skill": 3, "analysis": 3, "leadership": 4, "detail_work": 5}',
            'preferensi_jurusan'=> '{"OTKP": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.8942,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 89.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.3058,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 30.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8273,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 82.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.815,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 81.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8048,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 80.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7746,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 77.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7239,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 72.4% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.8541,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 85.4% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.6113,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 61.1% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5629,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.3% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5448,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.5% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5143,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.4% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [74] KISA RANI - MPLB
        $user = User::create([
            'name'              => 'KISA RANI',
            'email'             => 'kisa.rani.5410@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'KISA RANI',
            'nisn'              => '0109425410',
            'asal_sekolah'      => 'SMP Kristen Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08745317824',
            'nilai_akademik'    => '{"matematika": 79, "bahasa_indonesia": 80, "bahasa_inggris": 65, "ipa": 63}',
            'minat_bakat'       => '{"sosial": 4, "detail_work": 5, "komunikasi": 4, "teknologi": 3, "logika": 3, "seni": 1, "bisnis": 2, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 2, "business_mind": 4, "social_skill": 5, "analysis": 2, "leadership": 2, "detail_work": 5}',
            'preferensi_jurusan'=> '{"OTKP": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.8937,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 89.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.3063,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 30.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8493,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 84.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8257,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 82.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8046,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 80.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7828,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 78.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7407,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 74.1% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.8671,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 86.7% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.6179,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 61.8% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5628,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.3% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5497,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5244,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.4% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [75] LARA MINGGU - MPLB
        $user = User::create([
            'name'              => 'LARA MINGGU',
            'email'             => 'lara.minggu.2240@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'LARA MINGGU',
            'nisn'              => '0108632240',
            'asal_sekolah'      => 'SMP Negeri 1 Sanggalangi',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08874360740',
            'nilai_akademik'    => '{"matematika": 72, "bahasa_indonesia": 85, "bahasa_inggris": 79, "ipa": 68}',
            'minat_bakat'       => '{"sosial": 3, "detail_work": 4, "komunikasi": 4, "teknologi": 4, "logika": 3, "seni": 3, "bisnis": 4, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 2, "creative_work": 2, "business_mind": 4, "social_skill": 3, "analysis": 4, "leadership": 2, "detail_work": 4}',
            'preferensi_jurusan'=> '{"OTKP": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.9467,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 94.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2533,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 25.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8693,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 86.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8487,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 84.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.815,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 81.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8021,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 80.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7918,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 79.2% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.9003,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 90.0% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.6105,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 61.1% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.569,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.9% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5613,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.1% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5551,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.5% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [76] LISA DANDAN PASULLE - MPLB
        $user = User::create([
            'name'              => 'LISA DANDAN PASULLE',
            'email'             => 'lisa.pasulle.2431@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'LISA DANDAN PASULLE',
            'nisn'              => '0105872431',
            'asal_sekolah'      => 'SMP Negeri 1 Sanggalangi',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08405931388',
            'nilai_akademik'    => '{"matematika": 81, "bahasa_indonesia": 85, "bahasa_inggris": 80, "ipa": 77}',
            'minat_bakat'       => '{"sosial": 4, "detail_work": 4, "komunikasi": 4, "teknologi": 2, "logika": 2, "seni": 2, "bisnis": 3, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 3, "creative_work": 3, "business_mind": 2, "social_skill": 3, "analysis": 3, "leadership": 4, "detail_work": 3}',
            'preferensi_jurusan'=> '{"OTKP": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.6802,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 68.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.5198,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 52.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8405,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 84.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8399,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 84.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7725,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 77.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.766,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 76.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7452,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 74.5% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.7764,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 77.6% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.7119,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 71.2% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5435,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.4% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5396,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.0% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5271,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.7% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [77] MARIA WILDA - MPLB
        $user = User::create([
            'name'              => 'MARIA WILDA',
            'email'             => 'maria.wilda.8978@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'MARIA WILDA',
            'nisn'              => '0108848978',
            'asal_sekolah'      => 'SMP Katolik Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08841393046',
            'nilai_akademik'    => '{"matematika": 66, "bahasa_indonesia": 81, "bahasa_inggris": 71, "ipa": 62}',
            'minat_bakat'       => '{"sosial": 4, "detail_work": 4, "komunikasi": 4, "teknologi": 2, "logika": 2, "seni": 2, "bisnis": 4, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 2, "creative_work": 3, "business_mind": 4, "social_skill": 5, "analysis": 2, "leadership": 4, "detail_work": 5}',
            'preferensi_jurusan'=> '{"OTKP": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.7867,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 78.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.4133,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 41.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8318,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 83.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8228,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 82.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.778,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 77.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7487,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 74.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.73,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 73.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.8138,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 81.4% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.659,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 65.9% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5468,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.7% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5292,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.9% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.518,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.8% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [78] MATHILDA DINA MARSYOM - MPLB
        $user = User::create([
            'name'              => 'MATHILDA DINA MARSYOM',
            'email'             => 'mathilda.marsyom.0034@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'MATHILDA DINA MARSYOM',
            'nisn'              => '0081410034',
            'asal_sekolah'      => 'SMP Negeri 1 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08806957378',
            'nilai_akademik'    => '{"matematika": 62, "bahasa_indonesia": 84, "bahasa_inggris": 88, "ipa": 59}',
            'minat_bakat'       => '{"sosial": 4, "detail_work": 3, "komunikasi": 4, "teknologi": 2, "logika": 3, "seni": 3, "bisnis": 3, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 3, "creative_work": 2, "business_mind": 3, "social_skill": 3, "analysis": 3, "leadership": 2, "detail_work": 5}',
            'preferensi_jurusan'=> '{"OTKP": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.68,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 68.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.52,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 52.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.877,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 87.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8754,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 87.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8126,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 81.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7945,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 79.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7791,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 77.9% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.7972,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 79.7% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.7342,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 73.4% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5676,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.8% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5567,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.7% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5475,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.8% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [79] NAOMI KARATTU - MPLB
        $user = User::create([
            'name'              => 'NAOMI KARATTU',
            'email'             => 'naomi.karattu.5385@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'NAOMI KARATTU',
            'nisn'              => '0082835385',
            'asal_sekolah'      => 'SMP Negeri 1 Sangalla',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08320595661',
            'nilai_akademik'    => '{"matematika": 82, "bahasa_indonesia": 83, "bahasa_inggris": 67, "ipa": 71}',
            'minat_bakat'       => '{"sosial": 3, "detail_work": 3, "komunikasi": 4, "teknologi": 4, "logika": 3, "seni": 3, "bisnis": 2, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 3, "creative_work": 2, "business_mind": 3, "social_skill": 3, "analysis": 2, "leadership": 4, "detail_work": 5}',
            'preferensi_jurusan'=> '{"OTKP": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.8407,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 84.1%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.3593,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 35.9%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8645,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 86.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8371,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 83.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8067,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 80.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8016,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 80.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7805,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 78.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.855,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 85.5% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.646,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 64.6% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.564,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.4% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.561,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.1% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5483,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.8% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [80] NATALIA DUA PADANG - MPLB
        $user = User::create([
            'name'              => 'NATALIA DUA PADANG',
            'email'             => 'natalia.padang.1176@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'NATALIA DUA PADANG',
            'nisn'              => '0096691176',
            'asal_sekolah'      => 'SMP Kristen Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08751682766',
            'nilai_akademik'    => '{"matematika": 76, "bahasa_indonesia": 88, "bahasa_inggris": 71, "ipa": 69}',
            'minat_bakat'       => '{"sosial": 4, "detail_work": 5, "komunikasi": 5, "teknologi": 2, "logika": 2, "seni": 1, "bisnis": 2, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 2, "creative_work": 2, "business_mind": 4, "social_skill": 3, "analysis": 2, "leadership": 4, "detail_work": 4}',
            'preferensi_jurusan'=> '{"OTKP": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.7874,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 78.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.4126,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 41.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8491,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 84.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8399,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 84.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7647,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 76.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7386,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 73.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7346,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 73.5% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.8244,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 82.4% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.669,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 66.9% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5388,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.9% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5232,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.3% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5208,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.1% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [81] NISA PUTRI TODING ALLO - MPLB
        $user = User::create([
            'name'              => 'NISA PUTRI TODING ALLO',
            'email'             => 'nisa.allo.9952@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'NISA PUTRI TODING ALLO',
            'nisn'              => '0109359952',
            'asal_sekolah'      => 'SMP Kristen Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08302557660',
            'nilai_akademik'    => '{"matematika": 84, "bahasa_indonesia": 90, "bahasa_inggris": 83, "ipa": 72}',
            'minat_bakat'       => '{"sosial": 5, "detail_work": 5, "komunikasi": 5, "teknologi": 4, "logika": 3, "seni": 3, "bisnis": 3, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 3, "business_mind": 3, "social_skill": 5, "analysis": 3, "leadership": 3, "detail_work": 5}',
            'preferensi_jurusan'=> '{"OTKP": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.8393,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 83.9%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.3607,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 36.1%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8771,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 87.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.87,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 87.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8083,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 80.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7911,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 79.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7904,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 79.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.862,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 86.2% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.6663,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 66.6% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.565,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.5% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5547,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.5% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5542,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.4% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [82] OLIVIA BILO - MPLB
        $user = User::create([
            'name'              => 'OLIVIA BILO',
            'email'             => 'olivia.bilo.0595@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'OLIVIA BILO',
            'nisn'              => '0083590595',
            'asal_sekolah'      => 'SMP Negeri 1 Malimbong',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08520639451',
            'nilai_akademik'    => '{"matematika": 71, "bahasa_indonesia": 88, "bahasa_inggris": 67, "ipa": 67}',
            'minat_bakat'       => '{"sosial": 4, "detail_work": 4, "komunikasi": 3, "teknologi": 2, "logika": 3, "seni": 2, "bisnis": 2, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 3, "creative_work": 2, "business_mind": 3, "social_skill": 5, "analysis": 4, "leadership": 2, "detail_work": 4}',
            'preferensi_jurusan'=> '{"OTKP": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.8405,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 84.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.3595,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 35.9%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8106,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 81.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8008,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 80.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7755,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 77.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7509,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 75.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7261,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 72.6% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.8226,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 82.3% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.6243,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 62.4% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5453,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.5% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5305,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5157,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.6% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [83] RINI TODING LINGGI LAHIR - MPLB
        $user = User::create([
            'name'              => 'RINI TODING LINGGI LAHIR',
            'email'             => 'rini.lahir.7757@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'RINI TODING LINGGI LAHIR',
            'nisn'              => '0097887757',
            'asal_sekolah'      => 'SMP Negeri 1 Sangalla',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08793819512',
            'nilai_akademik'    => '{"matematika": 76, "bahasa_indonesia": 76, "bahasa_inggris": 66, "ipa": 72}',
            'minat_bakat'       => '{"sosial": 3, "detail_work": 4, "komunikasi": 5, "teknologi": 2, "logika": 2, "seni": 1, "bisnis": 2, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 3, "business_mind": 3, "social_skill": 4, "analysis": 3, "leadership": 3, "detail_work": 4}',
            'preferensi_jurusan'=> '{"OTKP": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.7342,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 73.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.4658,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 46.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8352,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 83.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8168,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 81.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7484,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 74.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7319,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 73.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7303,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 73.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.7948,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 79.5% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.6764,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 67.6% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.529,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.9% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5191,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.9% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5182,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.8% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [84] SA'DAN PASAU' - MPLB
        $user = User::create([
            'name'              => 'SA\'DAN PASAU\'',
            'email'             => 'sadan.pasau.9904@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'SA\'DAN PASAU\'',
            'nisn'              => '3096059904',
            'asal_sekolah'      => 'SMP Negeri 1 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08941600554',
            'nilai_akademik'    => '{"matematika": 85, "bahasa_indonesia": 92, "bahasa_inggris": 85, "ipa": 68}',
            'minat_bakat'       => '{"sosial": 3, "detail_work": 4, "komunikasi": 3, "teknologi": 4, "logika": 3, "seni": 2, "bisnis": 3, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 2, "business_mind": 3, "social_skill": 4, "analysis": 4, "leadership": 4, "detail_work": 5}',
            'preferensi_jurusan'=> '{"OTKP": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8385,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 83.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8119,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 81.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8044,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 80.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7951,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 79.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7555,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 75.5% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.9031,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 90.3% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5671,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.7% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5626,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.3% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5571,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.7% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5333,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.3% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [85] SAPIRA - MPLB
        $user = User::create([
            'name'              => 'SAPIRA',
            'email'             => 'sapira.0203@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'SAPIRA',
            'nisn'              => '0106120203',
            'asal_sekolah'      => 'SMP Katolik Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08356990522',
            'nilai_akademik'    => '{"matematika": 64, "bahasa_indonesia": 91, "bahasa_inggris": 87, "ipa": 60}',
            'minat_bakat'       => '{"sosial": 4, "detail_work": 5, "komunikasi": 4, "teknologi": 4, "logika": 3, "seni": 1, "bisnis": 4, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 3, "creative_work": 2, "business_mind": 3, "social_skill": 4, "analysis": 2, "leadership": 2, "detail_work": 4}',
            'preferensi_jurusan'=> '{"OTKP": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.8936,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 89.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.3064,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 30.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8846,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 88.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8586,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 85.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8405,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 84.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8111,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 81.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 80.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.8882,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 88.8% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.6377,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 63.8% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5843,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 58.4% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5667,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.7% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.56,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.0% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [86] SARAH - MPLB
        $user = User::create([
            'name'              => 'SARAH',
            'email'             => 'sarah.1524@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'SARAH',
            'nisn'              => '0075171524',
            'asal_sekolah'      => 'SMP Kristen Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08514341484',
            'nilai_akademik'    => '{"matematika": 66, "bahasa_indonesia": 79, "bahasa_inggris": 69, "ipa": 62}',
            'minat_bakat'       => '{"sosial": 3, "detail_work": 4, "komunikasi": 3, "teknologi": 4, "logika": 2, "seni": 3, "bisnis": 3, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 2, "business_mind": 2, "social_skill": 5, "analysis": 4, "leadership": 2, "detail_work": 5}',
            'preferensi_jurusan'=> '{"OTKP": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.8411,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 84.1%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.3589,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 35.9%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8515,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 85.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8211,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 82.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8058,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 80.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7893,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 78.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7646,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 76.5% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.8473,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 84.7% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.6362,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 63.6% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5635,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.4% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5536,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.4% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5388,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.9% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [87] TABITA - MPLB
        $user = User::create([
            'name'              => 'TABITA',
            'email'             => 'tabita.9586@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'TABITA',
            'nisn'              => '0093939586',
            'asal_sekolah'      => 'SMP Negeri 2 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08358859561',
            'nilai_akademik'    => '{"matematika": 61, "bahasa_indonesia": 85, "bahasa_inggris": 76, "ipa": 79}',
            'minat_bakat'       => '{"sosial": 5, "detail_work": 3, "komunikasi": 4, "teknologi": 4, "logika": 3, "seni": 3, "bisnis": 3, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 3, "creative_work": 3, "business_mind": 2, "social_skill": 4, "analysis": 4, "leadership": 4, "detail_work": 4}',
            'preferensi_jurusan'=> '{"OTKP": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.6266,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 62.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.5734,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 57.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8422,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 84.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8404,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 84.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7828,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 78.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7786,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 77.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7756,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 77.6% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.7549,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 75.5% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.7347,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 73.5% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5497,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.0% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5472,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.7% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5454,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.5% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [88] VIONA LONDONG - MPLB
        $user = User::create([
            'name'              => 'VIONA LONDONG',
            'email'             => 'viona.londong.3414@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'VIONA LONDONG',
            'nisn'              => '0102723414',
            'asal_sekolah'      => 'SMP Kristen Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08785135687',
            'nilai_akademik'    => '{"matematika": 84, "bahasa_indonesia": 81, "bahasa_inggris": 77, "ipa": 74}',
            'minat_bakat'       => '{"sosial": 5, "detail_work": 4, "komunikasi": 3, "teknologi": 2, "logika": 2, "seni": 2, "bisnis": 2, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 2, "business_mind": 3, "social_skill": 3, "analysis": 2, "leadership": 3, "detail_work": 4}',
            'preferensi_jurusan'=> '{"OTKP": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.6272,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 62.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.5728,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 57.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8619,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 86.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8615,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 86.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8129,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 81.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7943,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 79.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7688,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 76.9% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.768,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 76.8% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.746,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 74.6% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5677,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.8% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5566,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.7% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5413,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.1% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [89] VIRANI BARA - MPLB
        $user = User::create([
            'name'              => 'VIRANI BARA',
            'email'             => 'virani.bara.8933@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'VIRANI BARA',
            'nisn'              => '0098828933',
            'asal_sekolah'      => 'SMP Negeri 1 Sanggalangi',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08176248559',
            'nilai_akademik'    => '{"matematika": 73, "bahasa_indonesia": 74, "bahasa_inggris": 72, "ipa": 72}',
            'minat_bakat'       => '{"sosial": 4, "detail_work": 3, "komunikasi": 4, "teknologi": 2, "logika": 3, "seni": 3, "bisnis": 3, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 3, "business_mind": 2, "social_skill": 3, "analysis": 3, "leadership": 2, "detail_work": 5}',
            'preferensi_jurusan'=> '{"OTKP": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.6264,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 62.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.5736,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 57.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8824,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 88.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8821,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 88.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8203,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 82.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7998,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 80.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7896,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 79.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.7798,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 78.0% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.7589,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 75.9% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5722,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.2% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5599,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.0% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5538,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.4% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [90] WELNI AUREL VERGITA - MPLB
        $user = User::create([
            'name'              => 'WELNI AUREL VERGITA',
            'email'             => 'welni.vergita.6534@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'WELNI AUREL VERGITA',
            'nisn'              => '0104406534',
            'asal_sekolah'      => 'SMP Kristen Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08112956853',
            'nilai_akademik'    => '{"matematika": 85, "bahasa_indonesia": 76, "bahasa_inggris": 69, "ipa": 59}',
            'minat_bakat'       => '{"sosial": 4, "detail_work": 4, "komunikasi": 5, "teknologi": 2, "logika": 3, "seni": 2, "bisnis": 4, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 2, "creative_work": 3, "business_mind": 2, "social_skill": 3, "analysis": 4, "leadership": 4, "detail_work": 5}',
            'preferensi_jurusan'=> '{"OTKP": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.6269,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 62.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.5731,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 57.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8587,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 85.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8553,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 85.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7979,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 79.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7773,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 77.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7476,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 74.8% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.766,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 76.6% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.7424,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 74.2% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5587,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.9% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5464,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.6% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5286,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.9% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [91] YELNI - MPLB
        $user = User::create([
            'name'              => 'YELNI',
            'email'             => 'yelni.6656@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'YELNI',
            'nisn'              => '0092876656',
            'asal_sekolah'      => 'SMP Negeri 3 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08439809925',
            'nilai_akademik'    => '{"matematika": 63, "bahasa_indonesia": 81, "bahasa_inggris": 72, "ipa": 67}',
            'minat_bakat'       => '{"sosial": 3, "detail_work": 3, "komunikasi": 3, "teknologi": 3, "logika": 3, "seni": 1, "bisnis": 2, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 2, "creative_work": 2, "business_mind": 3, "social_skill": 4, "analysis": 2, "leadership": 4, "detail_work": 4}',
            'preferensi_jurusan'=> '{"OTKP": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.9467,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 94.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2533,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 25.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8245,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 82.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7971,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 79.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7888,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 78.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7827,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 78.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7418,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 74.2% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.8734,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 87.3% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5796,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 58.0% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5533,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.3% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5496,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5251,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.5% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [92] YENITA - MPLB
        $user = User::create([
            'name'              => 'YENITA',
            'email'             => 'yenita.6655@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'YENITA',
            'nisn'              => '0104576655',
            'asal_sekolah'      => 'SMP Negeri 1 Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08515364404',
            'nilai_akademik'    => '{"matematika": 78, "bahasa_indonesia": 85, "bahasa_inggris": 70, "ipa": 79}',
            'minat_bakat'       => '{"sosial": 5, "detail_work": 3, "komunikasi": 5, "teknologi": 3, "logika": 2, "seni": 3, "bisnis": 4, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 3, "creative_work": 2, "business_mind": 4, "social_skill": 4, "analysis": 3, "leadership": 3, "detail_work": 5}',
            'preferensi_jurusan'=> '{"OTKP": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.627,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 62.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.573,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 57.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8686,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 86.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8656,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 86.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7966,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 79.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7849,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 78.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.759,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 75.9% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.772,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 77.2% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.7486,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 74.9% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.558,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.8% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5509,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.1% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5354,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.5% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [93] YULIANA DESPI TIBARRANG - MPLB
        $user = User::create([
            'name'              => 'YULIANA DESPI TIBARRANG',
            'email'             => 'yuliana.tibarrang.5548@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'YULIANA DESPI TIBARRANG',
            'nisn'              => '3119945548',
            'asal_sekolah'      => 'SMP Negeri 1 Mengkendek',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08710293796',
            'nilai_akademik'    => '{"matematika": 71, "bahasa_indonesia": 74, "bahasa_inggris": 76, "ipa": 65}',
            'minat_bakat'       => '{"sosial": 5, "detail_work": 5, "komunikasi": 5, "teknologi": 2, "logika": 3, "seni": 1, "bisnis": 2, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 3, "business_mind": 4, "social_skill": 4, "analysis": 4, "leadership": 2, "detail_work": 3}',
            'preferensi_jurusan'=> '{"OTKP": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.7341,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 73.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.4659,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 46.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8393,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 83.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8367,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 83.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7653,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 76.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7492,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 74.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.749,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 74.9% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.7957,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 79.6% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.6899,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 69.0% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5392,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.9% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5295,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.9% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5294,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.9% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [94] DEWI MATIUS TODING BUA - MPLB
        $user = User::create([
            'name'              => 'DEWI MATIUS TODING BUA',
            'email'             => 'dewi.bua.1585@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'DEWI MATIUS TODING BUA',
            'nisn'              => '0102591585',
            'asal_sekolah'      => 'MTs Negeri Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08492358645',
            'nilai_akademik'    => '{"matematika": 82, "bahasa_indonesia": 86, "bahasa_inggris": 66, "ipa": 67}',
            'minat_bakat'       => '{"sosial": 3, "detail_work": 3, "komunikasi": 3, "teknologi": 2, "logika": 3, "seni": 2, "bisnis": 4, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 3, "creative_work": 2, "business_mind": 4, "social_skill": 3, "analysis": 3, "leadership": 3, "detail_work": 3}',
            'preferensi_jurusan'=> '{"OTKP": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.8939,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 89.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.3061,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 30.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8287,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 82.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8098,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 81.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8008,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 80.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7768,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 77.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7674,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 76.7% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.8548,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 85.5% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.6083,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 60.8% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5605,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.0% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5461,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.6% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5404,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [95] MIRAHEL MILE - MPLB
        $user = User::create([
            'name'              => 'MIRAHEL MILE',
            'email'             => 'mirahel.mile.1767@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'MIRAHEL MILE',
            'nisn'              => '0107981767',
            'asal_sekolah'      => 'SMP Kristen Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08833303441',
            'nilai_akademik'    => '{"matematika": 68, "bahasa_indonesia": 75, "bahasa_inggris": 76, "ipa": 71}',
            'minat_bakat'       => '{"sosial": 4, "detail_work": 5, "komunikasi": 4, "teknologi": 3, "logika": 3, "seni": 1, "bisnis": 3, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 3, "creative_work": 2, "business_mind": 4, "social_skill": 4, "analysis": 2, "leadership": 3, "detail_work": 5}',
            'preferensi_jurusan'=> '{"OTKP": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.9468,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 94.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2532,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 25.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8616,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 86.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.837,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 83.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8183,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 81.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7941,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 79.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.759,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 75.9% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.8957,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 89.6% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.6035,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 60.4% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.571,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.1% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5565,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.6% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5354,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.5% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [96] MATHILDA DINA MARSYOM - MPLB
        $user = User::create([
            'name'              => 'MATHILDA DINA MARSYOM',
            'email'             => 'mathilda.marsyom.6391@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'MATHILDA DINA MARSYOM',
            'nisn'              => '0108496391',
            'asal_sekolah'      => 'SMP Negeri 1 Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08918970742',
            'nilai_akademik'    => '{"matematika": 77, "bahasa_indonesia": 81, "bahasa_inggris": 75, "ipa": 61}',
            'minat_bakat'       => '{"sosial": 3, "detail_work": 4, "komunikasi": 5, "teknologi": 3, "logika": 3, "seni": 2, "bisnis": 4, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 3, "creative_work": 3, "business_mind": 3, "social_skill": 3, "analysis": 4, "leadership": 3, "detail_work": 5}',
            'preferensi_jurusan'=> '{"OTKP": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.8931,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 89.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.3069,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 30.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8651,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 86.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.844,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 84.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8014,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 80.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7815,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 78.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7644,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 76.4% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.8763,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 87.6% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.6292,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 62.9% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5608,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.1% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5489,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.9% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5386,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.9% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [97] APRILIA PASKALIN - PHTL
        $user = User::create([
            'name'              => 'APRILIA PASKALIN',
            'email'             => 'aprilia.paskalin.3375@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'APRILIA PASKALIN',
            'nisn'              => '0109693375',
            'asal_sekolah'      => 'SMP Kristen Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08927175323',
            'nilai_akademik'    => '{"matematika": 66, "bahasa_indonesia": 88, "bahasa_inggris": 71, "ipa": 57}',
            'minat_bakat'       => '{"sosial": 5, "komunikasi": 5, "detail_work": 4, "teknologi": 3, "logika": 3, "seni": 2, "bisnis": 2, "problem_solving": 1}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 3, "creative_work": 4, "business_mind": 2, "social_skill": 4, "analysis": 1, "leadership": 3, "detail_work": 4}',
            'preferensi_jurusan'=> '{"PH": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.6267,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 62.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.5733,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 57.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8632,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 86.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8589,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 85.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7787,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 77.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7749,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 77.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7607,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 76.1% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.766,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 76.6% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.7472,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 74.7% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5472,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.7% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5449,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.5% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5364,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.6% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [98] ASSEN - PHTL
        $user = User::create([
            'name'              => 'ASSEN',
            'email'             => 'assen.6401@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'ASSEN',
            'nisn'              => '0105346401',
            'asal_sekolah'      => 'SMP Negeri 2 Makale',
            'jenis_kelamin'     => 'Laki-laki',
            'no_hp'             => '08117920106',
            'nilai_akademik'    => '{"matematika": 69, "bahasa_indonesia": 80, "bahasa_inggris": 88, "ipa": 56}',
            'minat_bakat'       => '{"sosial": 4, "komunikasi": 5, "detail_work": 3, "teknologi": 2, "logika": 2, "seni": 2, "bisnis": 4, "problem_solving": 1}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 4, "business_mind": 3, "social_skill": 5, "analysis": 1, "leadership": 3, "detail_work": 2}',
            'preferensi_jurusan'=> '{"PH": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.6272,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 62.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.5728,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 57.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8379,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 83.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8231,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 82.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7798,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 78.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7353,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 73.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7012,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 70.1% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.7536,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 75.4% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.723,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 72.3% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5479,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.8% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5212,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.1% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5007,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.1% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [99] ASTI T. PARE' - PHTL
        $user = User::create([
            'name'              => 'ASTI T. PARE\'',
            'email'             => 'asti.pare.2955@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'ASTI T. PARE\'',
            'nisn'              => '0099972955',
            'asal_sekolah'      => 'SMP Negeri 1 Sanggalangi',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08172512549',
            'nilai_akademik'    => '{"matematika": 73, "bahasa_indonesia": 84, "bahasa_inggris": 82, "ipa": 72}',
            'minat_bakat'       => '{"sosial": 4, "komunikasi": 5, "detail_work": 3, "teknologi": 3, "logika": 2, "seni": 2, "bisnis": 4, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 3, "business_mind": 2, "social_skill": 4, "analysis": 1, "leadership": 4, "detail_work": 2}',
            'preferensi_jurusan'=> '{"PH": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.7863,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 78.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.4137,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 41.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8646,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 86.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8617,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 86.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8158,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 81.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7703,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 77.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7545,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 75.4% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.8315,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 83.2% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.6842,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 68.4% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5695,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.0% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5422,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.2% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5327,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.3% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [100] DEA MARTALISU - PHTL
        $user = User::create([
            'name'              => 'DEA MARTALISU',
            'email'             => 'dea.martalisu.6026@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'DEA MARTALISU',
            'nisn'              => '0108326026',
            'asal_sekolah'      => 'SMP Negeri 1 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08381519299',
            'nilai_akademik'    => '{"matematika": 60, "bahasa_indonesia": 89, "bahasa_inggris": 80, "ipa": 76}',
            'minat_bakat'       => '{"sosial": 5, "komunikasi": 4, "detail_work": 4, "teknologi": 3, "logika": 2, "seni": 3, "bisnis": 2, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 3, "creative_work": 5, "business_mind": 2, "social_skill": 5, "analysis": 3, "leadership": 3, "detail_work": 2}',
            'preferensi_jurusan'=> '{"PH": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.6794,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 67.9%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.5206,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 52.1%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8166,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 81.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8092,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 80.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7494,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 74.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7342,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 73.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7306,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 73.1% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.7573,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 75.7% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.6982,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 69.8% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5296,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.0% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5205,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5184,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.8% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);

        // [101] EZRA JELIA - PHTL
        $user = User::create([
            'name'              => 'EZRA JELIA',
            'email'             => 'ezra.jelia.2723@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'EZRA JELIA',
            'nisn'              => '0103862723',
            'asal_sekolah'      => 'SMP Negeri 2 Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08142763764',
            'nilai_akademik'    => '{"matematika": 62, "bahasa_indonesia": 75, "bahasa_inggris": 85, "ipa": 55}',
            'minat_bakat'       => '{"sosial": 5, "komunikasi": 5, "detail_work": 3, "teknologi": 3, "logika": 1, "seni": 4, "bisnis": 2, "problem_solving": 1}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 2, "creative_work": 5, "business_mind": 4, "social_skill": 5, "analysis": 3, "leadership": 4, "detail_work": 3}',
            'preferensi_jurusan'=> '{"PH": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.8405,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 84.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.3595,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 35.9%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8097,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 81.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7829,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 78.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7299,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 73.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.6777,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 67.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.6697,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 67.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.822,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 82.2% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.6135,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 61.4% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5179,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.8% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.4866,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 48.7% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.4818,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 48.2% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [102] FARIDZ NUR RAMADHAN - PHTL
        $user = User::create([
            'name'              => 'FARIDZ NUR RAMADHAN',
            'email'             => 'faridz.ramadhan.5231@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'FARIDZ NUR RAMADHAN',
            'nisn'              => '0103795231',
            'asal_sekolah'      => 'SMP Negeri 1 Makale',
            'jenis_kelamin'     => 'Laki-laki',
            'no_hp'             => '08947493681',
            'nilai_akademik'    => '{"matematika": 62, "bahasa_indonesia": 78, "bahasa_inggris": 90, "ipa": 57}',
            'minat_bakat'       => '{"sosial": 5, "komunikasi": 5, "detail_work": 4, "teknologi": 3, "logika": 2, "seni": 2, "bisnis": 4, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 1, "creative_work": 3, "business_mind": 3, "social_skill": 4, "analysis": 1, "leadership": 5, "detail_work": 2}',
            'preferensi_jurusan'=> '{"PH": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.7331,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 73.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.4669,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 46.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8639,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 86.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.856,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 85.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.8033,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 80.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7709,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 77.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7517,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 75.2% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.8068,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 80.7% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.7051,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 70.5% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.562,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.2% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5425,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.2% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.531,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.1% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [103] FIBRIANI PATA' ALLO - PHTL
        $user = User::create([
            'name'              => 'FIBRIANI PATA\' ALLO',
            'email'             => 'fibriani.allo.0091@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'FIBRIANI PATA\' ALLO',
            'nisn'              => '0105040091',
            'asal_sekolah'      => 'MTs Negeri Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08643968992',
            'nilai_akademik'    => '{"matematika": 63, "bahasa_indonesia": 73, "bahasa_inggris": 80, "ipa": 77}',
            'minat_bakat'       => '{"sosial": 4, "komunikasi": 5, "detail_work": 4, "teknologi": 2, "logika": 1, "seni": 3, "bisnis": 2, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 3, "business_mind": 4, "social_skill": 5, "analysis": 3, "leadership": 5, "detail_work": 2}',
            'preferensi_jurusan'=> '{"PH": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.7874,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 78.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.4126,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 41.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7983,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 79.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7872,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 78.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7197,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 72.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.6807,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 68.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.6775,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 67.8% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.7939,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 79.4% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.6374,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 63.7% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5118,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.2% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.4884,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 48.8% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.4865,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 48.6% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [104] GLEDISTA OCTECIA JEFRI - PHTL
        $user = User::create([
            'name'              => 'GLEDISTA OCTECIA JEFRI',
            'email'             => 'gledista.jefri.0338@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'GLEDISTA OCTECIA JEFRI',
            'nisn'              => '0098750338',
            'asal_sekolah'      => 'SMP Negeri 1 Sangalla',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08774922644',
            'nilai_akademik'    => '{"matematika": 76, "bahasa_indonesia": 86, "bahasa_inggris": 74, "ipa": 60}',
            'minat_bakat'       => '{"sosial": 5, "komunikasi": 4, "detail_work": 2, "teknologi": 1, "logika": 1, "seni": 4, "bisnis": 4, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 1, "creative_work": 5, "business_mind": 3, "social_skill": 4, "analysis": 2, "leadership": 5, "detail_work": 4}',
            'preferensi_jurusan'=> '{"PH": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.9465,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 94.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2535,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 25.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8219,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 82.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7977,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 79.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7521,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 75.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7211,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 72.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.6761,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 67.6% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.8717,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 87.2% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.58,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 58.0% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5313,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.1% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5127,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.3% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.4857,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 48.6% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [105] HELDAWATI PATO - PHTL
        $user = User::create([
            'name'              => 'HELDAWATI PATO',
            'email'             => 'heldawati.pato.4395@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'HELDAWATI PATO',
            'nisn'              => '0098014395',
            'asal_sekolah'      => 'SMP Negeri 1 Malimbong',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08637997228',
            'nilai_akademik'    => '{"matematika": 78, "bahasa_indonesia": 77, "bahasa_inggris": 85, "ipa": 62}',
            'minat_bakat'       => '{"sosial": 5, "komunikasi": 5, "detail_work": 3, "teknologi": 1, "logika": 3, "seni": 2, "bisnis": 2, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 2, "creative_work": 4, "business_mind": 2, "social_skill": 5, "analysis": 3, "leadership": 3, "detail_work": 3}',
            'preferensi_jurusan'=> '{"PH": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.7341,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 73.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.4659,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 46.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8331,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 83.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8051,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 80.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7426,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 74.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7241,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 72.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.6985,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 69.8% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.7935,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 79.3% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.6694,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 66.9% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5256,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.6% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5145,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.4% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.4991,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.9% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [106] INDAH PABITA - PHTL
        $user = User::create([
            'name'              => 'INDAH PABITA',
            'email'             => 'indah.pabita.3309@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'INDAH PABITA',
            'nisn'              => '0105473309',
            'asal_sekolah'      => 'SMP Katolik Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08546066704',
            'nilai_akademik'    => '{"matematika": 81, "bahasa_indonesia": 79, "bahasa_inggris": 82, "ipa": 59}',
            'minat_bakat'       => '{"sosial": 5, "komunikasi": 4, "detail_work": 3, "teknologi": 1, "logika": 2, "seni": 2, "bisnis": 3, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 1, "tech_interest": 1, "creative_work": 3, "business_mind": 2, "social_skill": 5, "analysis": 2, "leadership": 5, "detail_work": 3}',
            'preferensi_jurusan'=> '{"PH": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.7337,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 73.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.4663,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 46.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8203,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 82.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7929,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 79.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7383,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 73.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7282,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 72.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.6857,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 68.6% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.7857,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 78.6% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.6623,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 66.2% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.523,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.3% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5169,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.7% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.4914,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.1% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [107] IREN PUTRI - PHTL
        $user = User::create([
            'name'              => 'IREN PUTRI',
            'email'             => 'iren.putri.8452@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'IREN PUTRI',
            'nisn'              => '0096248452',
            'asal_sekolah'      => 'MTs Negeri Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08853563434',
            'nilai_akademik'    => '{"matematika": 63, "bahasa_indonesia": 78, "bahasa_inggris": 88, "ipa": 78}',
            'minat_bakat'       => '{"sosial": 5, "komunikasi": 4, "detail_work": 2, "teknologi": 2, "logika": 3, "seni": 3, "bisnis": 3, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 1, "creative_work": 3, "business_mind": 3, "social_skill": 5, "analysis": 1, "leadership": 3, "detail_work": 4}',
            'preferensi_jurusan'=> '{"PH": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.7326,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 73.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.4674,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 46.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8618,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 86.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8397,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 84.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7864,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 78.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7719,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 77.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7518,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 75.2% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.8101,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 81.0% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.6908,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 69.1% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5518,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.2% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5431,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.3% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5311,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.1% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [108] IRENE TANDIBUA' - PHTL
        $user = User::create([
            'name'              => 'IRENE TANDIBUA\'',
            'email'             => 'irene.tandibua.4702@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'IRENE TANDIBUA\'',
            'nisn'              => '0099494702',
            'asal_sekolah'      => 'MTs Negeri Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08188506190',
            'nilai_akademik'    => '{"matematika": 59, "bahasa_indonesia": 69, "bahasa_inggris": 79, "ipa": 70}',
            'minat_bakat'       => '{"sosial": 5, "komunikasi": 5, "detail_work": 4, "teknologi": 1, "logika": 1, "seni": 3, "bisnis": 2, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 4, "business_mind": 3, "social_skill": 4, "analysis": 2, "leadership": 3, "detail_work": 4}',
            'preferensi_jurusan'=> '{"PH": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.8938,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 89.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.3062,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 30.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8519,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 85.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8274,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 82.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7345,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 73.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7186,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 71.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.6895,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 69.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.8687,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 86.9% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.6189,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 61.9% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5207,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.1% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5112,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.1% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.4937,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.4% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [109] JESSIKA NUR CAHYANI - PHTL
        $user = User::create([
            'name'              => 'JESSIKA NUR CAHYANI',
            'email'             => 'jessika.cahyani.6296@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'JESSIKA NUR CAHYANI',
            'nisn'              => '0109676296',
            'asal_sekolah'      => 'SMP Negeri 1 Rembon',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08676132087',
            'nilai_akademik'    => '{"matematika": 69, "bahasa_indonesia": 85, "bahasa_inggris": 79, "ipa": 57}',
            'minat_bakat'       => '{"sosial": 5, "komunikasi": 5, "detail_work": 4, "teknologi": 2, "logika": 3, "seni": 4, "bisnis": 4, "problem_solving": 1}',
            'jawaban_tes_minat' => '{"problem_solving": 1, "tech_interest": 1, "creative_work": 4, "business_mind": 3, "social_skill": 5, "analysis": 3, "leadership": 4, "detail_work": 2}',
            'preferensi_jurusan'=> '{"PH": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.6801,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 68.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.5199,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 52.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8482,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 84.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.819,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 81.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7803,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 78.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7411,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 74.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 70.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.781,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 78.1% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.6994,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 69.9% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5482,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.8% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5247,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.5% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [110] JULIANA SAKKA' - PHTL
        $user = User::create([
            'name'              => 'JULIANA SAKKA\'',
            'email'             => 'juliana.sakka.6986@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'JULIANA SAKKA\'',
            'nisn'              => '0101316986',
            'asal_sekolah'      => 'SMP Kristen Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08761475488',
            'nilai_akademik'    => '{"matematika": 77, "bahasa_indonesia": 84, "bahasa_inggris": 82, "ipa": 71}',
            'minat_bakat'       => '{"sosial": 4, "komunikasi": 4, "detail_work": 2, "teknologi": 1, "logika": 3, "seni": 3, "bisnis": 3, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 1, "creative_work": 5, "business_mind": 4, "social_skill": 4, "analysis": 2, "leadership": 5, "detail_work": 3}',
            'preferensi_jurusan'=> '{"PH": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.733,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 73.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.467,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 46.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7944,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 79.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.778,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 77.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7366,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 73.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7175,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 71.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.6911,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 69.1% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.7698,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 77.0% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.6536,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 65.4% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.522,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.2% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5105,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.0% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.4947,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.5% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [111] LILIS - PHTL
        $user = User::create([
            'name'              => 'LILIS',
            'email'             => 'lilis.9002@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'LILIS',
            'nisn'              => '0086049002',
            'asal_sekolah'      => 'SMP Negeri 1 Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08397928718',
            'nilai_akademik'    => '{"matematika": 70, "bahasa_indonesia": 87, "bahasa_inggris": 79, "ipa": 73}',
            'minat_bakat'       => '{"sosial": 5, "komunikasi": 5, "detail_work": 4, "teknologi": 3, "logika": 2, "seni": 3, "bisnis": 2, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 3, "creative_work": 3, "business_mind": 3, "social_skill": 5, "analysis": 3, "leadership": 5, "detail_work": 4}',
            'preferensi_jurusan'=> '{"PH": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.7333,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 73.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.4667,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 46.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8275,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 82.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8178,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 81.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7408,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 74.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7294,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 72.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7177,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 71.8% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.7898,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 79.0% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.6774,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 67.7% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5245,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.4% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5176,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.8% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5106,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.1% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [112] MAYA - PHTL
        $user = User::create([
            'name'              => 'MAYA',
            'email'             => 'maya.3556@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'MAYA',
            'nisn'              => '0101713556',
            'asal_sekolah'      => 'SMP Negeri 2 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08432759989',
            'nilai_akademik'    => '{"matematika": 77, "bahasa_indonesia": 83, "bahasa_inggris": 78, "ipa": 75}',
            'minat_bakat'       => '{"sosial": 4, "komunikasi": 4, "detail_work": 4, "teknologi": 2, "logika": 1, "seni": 4, "bisnis": 4, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 3, "business_mind": 4, "social_skill": 4, "analysis": 1, "leadership": 5, "detail_work": 4}',
            'preferensi_jurusan'=> '{"PH": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.6263,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 62.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.5737,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 57.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8337,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 83.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8328,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 83.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7626,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 76.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7573,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 75.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7211,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 72.1% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.7502,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 75.0% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.7297,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 73.0% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5376,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.8% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5344,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.4% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5127,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.3% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [113] NURMALIKA PASINO - PHTL
        $user = User::create([
            'name'              => 'NURMALIKA PASINO',
            'email'             => 'nurmalika.pasino.3817@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'NURMALIKA PASINO',
            'nisn'              => '0098253817',
            'asal_sekolah'      => 'SMP Negeri 2 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08649009234',
            'nilai_akademik'    => '{"matematika": 64, "bahasa_indonesia": 68, "bahasa_inggris": 84, "ipa": 65}',
            'minat_bakat'       => '{"sosial": 5, "komunikasi": 4, "detail_work": 3, "teknologi": 3, "logika": 1, "seni": 3, "bisnis": 4, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 3, "creative_work": 5, "business_mind": 2, "social_skill": 4, "analysis": 3, "leadership": 3, "detail_work": 4}',
            'preferensi_jurusan'=> '{"PH": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.7336,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 73.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.4664,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 46.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8401,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 84.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8308,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 83.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7738,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 77.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7563,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 75.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7349,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 73.5% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.7975,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 79.8% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.685,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 68.5% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5443,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.4% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5338,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.4% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5209,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.1% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [114] PUTRI DANIEL - PHTL
        $user = User::create([
            'name'              => 'PUTRI DANIEL',
            'email'             => 'putri.daniel.1720@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'PUTRI DANIEL',
            'nisn'              => '0106091720',
            'asal_sekolah'      => 'SMP Negeri 2 Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08967647911',
            'nilai_akademik'    => '{"matematika": 79, "bahasa_indonesia": 83, "bahasa_inggris": 86, "ipa": 67}',
            'minat_bakat'       => '{"sosial": 5, "komunikasi": 4, "detail_work": 3, "teknologi": 3, "logika": 2, "seni": 4, "bisnis": 3, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 3, "creative_work": 5, "business_mind": 4, "social_skill": 5, "analysis": 3, "leadership": 4, "detail_work": 2}',
            'preferensi_jurusan'=> '{"PH": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.68,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 68.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.52,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 52.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8079,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 80.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7939,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 79.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7592,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 75.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7227,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 72.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7204,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 72.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.7567,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 75.7% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.6843,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 68.4% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5355,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.5% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5136,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.4% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5122,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.2% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [115] RENITA - PHTL
        $user = User::create([
            'name'              => 'RENITA',
            'email'             => 'renita.2572@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'RENITA',
            'nisn'              => '0105612572',
            'asal_sekolah'      => 'SMP Negeri 1 Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08675944565',
            'nilai_akademik'    => '{"matematika": 66, "bahasa_indonesia": 85, "bahasa_inggris": 79, "ipa": 62}',
            'minat_bakat'       => '{"sosial": 5, "komunikasi": 5, "detail_work": 4, "teknologi": 1, "logika": 3, "seni": 4, "bisnis": 3, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 2, "creative_work": 5, "business_mind": 4, "social_skill": 5, "analysis": 2, "leadership": 3, "detail_work": 4}',
            'preferensi_jurusan'=> '{"PH": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.7337,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 73.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.4663,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 46.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.84,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 84.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8163,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 81.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7482,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 74.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7385,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 73.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.695,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 69.5% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.7975,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 79.8% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.6763,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 67.6% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5289,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.9% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5231,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.3% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.497,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.7% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [116] RISNA KATA - PHTL
        $user = User::create([
            'name'              => 'RISNA KATA',
            'email'             => 'risna.kata.9978@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'RISNA KATA',
            'nisn'              => '0103429978',
            'asal_sekolah'      => 'SMP Negeri 3 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08519544755',
            'nilai_akademik'    => '{"matematika": 70, "bahasa_indonesia": 79, "bahasa_inggris": 74, "ipa": 64}',
            'minat_bakat'       => '{"sosial": 4, "komunikasi": 5, "detail_work": 4, "teknologi": 1, "logika": 2, "seni": 3, "bisnis": 4, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 3, "business_mind": 2, "social_skill": 5, "analysis": 3, "leadership": 5, "detail_work": 3}',
            'preferensi_jurusan'=> '{"PH": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.6801,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 68.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.5199,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 52.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8316,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 83.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8196,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 82.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7566,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 75.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7372,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 73.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.6902,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 69.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.771,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 77.1% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.6997,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 70.0% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.534,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.4% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5223,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.2% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.4941,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.4% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [117] RONALDO SAPUTRA JONI BONE - PHTL
        $user = User::create([
            'name'              => 'RONALDO SAPUTRA JONI BONE',
            'email'             => 'ronaldo.bone.3478@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'RONALDO SAPUTRA JONI BONE',
            'nisn'              => '0094833478',
            'asal_sekolah'      => 'SMP Negeri 1 Sanggalangi',
            'jenis_kelamin'     => 'Laki-laki',
            'no_hp'             => '08781068259',
            'nilai_akademik'    => '{"matematika": 61, "bahasa_indonesia": 87, "bahasa_inggris": 88, "ipa": 62}',
            'minat_bakat'       => '{"sosial": 4, "komunikasi": 4, "detail_work": 4, "teknologi": 3, "logika": 1, "seni": 4, "bisnis": 2, "problem_solving": 1}',
            'jawaban_tes_minat' => '{"problem_solving": 1, "tech_interest": 2, "creative_work": 4, "business_mind": 4, "social_skill": 5, "analysis": 1, "leadership": 5, "detail_work": 2}',
            'preferensi_jurusan'=> '{"PH": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.6813,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 68.1%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.5187,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 51.9%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7874,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 78.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7691,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 76.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7146,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 71.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.6769,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 67.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.6643,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 66.4% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.745,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 74.5% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.6689,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 66.9% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5088,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.9% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.4861,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 48.6% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.4786,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 47.9% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [118] ROSALINA TIKU PADANG - PHTL
        $user = User::create([
            'name'              => 'ROSALINA TIKU PADANG',
            'email'             => 'rosalina.padang.7262@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'ROSALINA TIKU PADANG',
            'nisn'              => '0088597262',
            'asal_sekolah'      => 'SMP Katolik Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08996065974',
            'nilai_akademik'    => '{"matematika": 75, "bahasa_indonesia": 73, "bahasa_inggris": 83, "ipa": 75}',
            'minat_bakat'       => '{"sosial": 5, "komunikasi": 5, "detail_work": 4, "teknologi": 1, "logika": 2, "seni": 3, "bisnis": 3, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 1, "tech_interest": 1, "creative_work": 5, "business_mind": 4, "social_skill": 4, "analysis": 3, "leadership": 5, "detail_work": 4}',
            'preferensi_jurusan'=> '{"PH": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.734,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 73.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.466,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 46.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8188,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 81.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7963,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 79.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7244,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 72.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7159,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 71.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.6792,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 67.9% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.7849,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 78.5% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.6642,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 66.4% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5146,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.5% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5095,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.9% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.4875,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 48.8% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [119] SARA SARATU' - PHTL
        $user = User::create([
            'name'              => 'SARA SARATU\'',
            'email'             => 'sara.saratu.6445@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'SARA SARATU\'',
            'nisn'              => '3117606445',
            'asal_sekolah'      => 'SMP Negeri 1 Rembon',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08831277972',
            'nilai_akademik'    => '{"matematika": 63, "bahasa_indonesia": 81, "bahasa_inggris": 75, "ipa": 56}',
            'minat_bakat'       => '{"sosial": 5, "komunikasi": 5, "detail_work": 2, "teknologi": 3, "logika": 2, "seni": 2, "bisnis": 2, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 3, "creative_work": 3, "business_mind": 3, "social_skill": 5, "analysis": 2, "leadership": 5, "detail_work": 4}',
            'preferensi_jurusan'=> '{"PH": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.84,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 84.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.36,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 36.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8222,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 82.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.812,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 81.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.75,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 75.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7215,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 72.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7175,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 71.8% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.8293,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 82.9% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.6312,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 63.1% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.53,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.0% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5129,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.3% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5105,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [120] SELI - PHTL
        $user = User::create([
            'name'              => 'SELI',
            'email'             => 'seli.2413@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'SELI',
            'nisn'              => '0074032413',
            'asal_sekolah'      => 'SMP Negeri 1 Rembon',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08170990535',
            'nilai_akademik'    => '{"matematika": 62, "bahasa_indonesia": 84, "bahasa_inggris": 84, "ipa": 63}',
            'minat_bakat'       => '{"sosial": 4, "komunikasi": 4, "detail_work": 3, "teknologi": 1, "logika": 3, "seni": 3, "bisnis": 4, "problem_solving": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 1, "creative_work": 3, "business_mind": 4, "social_skill": 5, "analysis": 2, "leadership": 5, "detail_work": 4}',
            'preferensi_jurusan'=> '{"PH": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.6268,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 62.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.5732,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 57.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8172,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 81.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.808,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 80.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7536,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 75.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7503,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 75.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7055,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 70.5% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.741,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 74.1% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.7141,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 71.4% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5322,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.2% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5302,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.0% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5033,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.3% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [121] SELIA - PHTL
        $user = User::create([
            'name'              => 'SELIA',
            'email'             => 'selia.3806@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'SELIA',
            'nisn'              => '0091823806',
            'asal_sekolah'      => 'SMP Negeri 1 Sangalla',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08850197517',
            'nilai_akademik'    => '{"matematika": 63, "bahasa_indonesia": 87, "bahasa_inggris": 90, "ipa": 67}',
            'minat_bakat'       => '{"sosial": 5, "komunikasi": 5, "detail_work": 2, "teknologi": 2, "logika": 3, "seni": 2, "bisnis": 2, "problem_solving": 1}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 2, "creative_work": 3, "business_mind": 2, "social_skill": 5, "analysis": 2, "leadership": 3, "detail_work": 3}',
            'preferensi_jurusan'=> '{"PH": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.7876,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 78.8%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.4124,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 41.2%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8517,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 85.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8224,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 82.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7688,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 76.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7298,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 73.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7162,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 71.6% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.8261,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 82.6% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.6584,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 65.8% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5413,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.1% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5179,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.8% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5097,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [122] SHINTIA PASANDE' - PHTL
        $user = User::create([
            'name'              => 'SHINTIA PASANDE\'',
            'email'             => 'shintia.pasande.0855@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'SHINTIA PASANDE\'',
            'nisn'              => '0095360855',
            'asal_sekolah'      => 'MTs Negeri Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08883786839',
            'nilai_akademik'    => '{"matematika": 68, "bahasa_indonesia": 77, "bahasa_inggris": 88, "ipa": 78}',
            'minat_bakat'       => '{"sosial": 4, "komunikasi": 5, "detail_work": 4, "teknologi": 2, "logika": 3, "seni": 2, "bisnis": 2, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 1, "tech_interest": 2, "creative_work": 4, "business_mind": 2, "social_skill": 5, "analysis": 3, "leadership": 5, "detail_work": 4}',
            'preferensi_jurusan'=> '{"PH": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.7335,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 73.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.4665,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 46.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8092,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 80.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8037,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 80.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7271,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 72.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7206,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 72.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7086,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 70.9% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.7756,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 77.6% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.6721,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 67.2% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5163,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.6% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5124,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.2% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5052,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.5% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [123] SINTIKE JONI - PHTL
        $user = User::create([
            'name'              => 'SINTIKE JONI',
            'email'             => 'sintike.joni.5381@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'SINTIKE JONI',
            'nisn'              => '0093305381',
            'asal_sekolah'      => 'SMP Negeri 1 Mengkendek',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08356234948',
            'nilai_akademik'    => '{"matematika": 80, "bahasa_indonesia": 71, "bahasa_inggris": 90, "ipa": 64}',
            'minat_bakat'       => '{"sosial": 5, "komunikasi": 4, "detail_work": 2, "teknologi": 1, "logika": 2, "seni": 2, "bisnis": 3, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 3, "tech_interest": 2, "creative_work": 4, "business_mind": 4, "social_skill": 5, "analysis": 3, "leadership": 5, "detail_work": 2}',
            'preferensi_jurusan'=> '{"PH": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.6813,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 68.1%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.5187,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 51.9%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.782,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 78.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7573,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 75.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7248,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 72.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.6927,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 69.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.6758,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 67.6% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.7417,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 74.2% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.6619,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 66.2% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5149,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.5% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.4956,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.6% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.4855,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 48.5% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [124] TOPING DANDA - PHTL
        $user = User::create([
            'name'              => 'TOPING DANDA',
            'email'             => 'toping.danda.4066@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'TOPING DANDA',
            'nisn'              => '0092334066',
            'asal_sekolah'      => 'SMP Negeri 1 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08362508142',
            'nilai_akademik'    => '{"matematika": 79, "bahasa_indonesia": 87, "bahasa_inggris": 72, "ipa": 71}',
            'minat_bakat'       => '{"sosial": 5, "komunikasi": 5, "detail_work": 2, "teknologi": 3, "logika": 1, "seni": 2, "bisnis": 4, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 1, "tech_interest": 3, "creative_work": 5, "business_mind": 2, "social_skill": 4, "analysis": 2, "leadership": 5, "detail_work": 3}',
            'preferensi_jurusan'=> '{"PH": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.7338,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 73.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.4662,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 46.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8195,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 82.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8069,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 80.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7669,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 76.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7177,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 71.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.6993,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 69.9% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.7852,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 78.5% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.6706,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 67.1% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5401,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.0% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5106,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.1% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.4996,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [125] TRIHANDAYANI MANDI - PHTL
        $user = User::create([
            'name'              => 'TRIHANDAYANI MANDI',
            'email'             => 'trihandayani.mandi.0465@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'TRIHANDAYANI MANDI',
            'nisn'              => '0102040465',
            'asal_sekolah'      => 'SMP Negeri 2 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08566523205',
            'nilai_akademik'    => '{"matematika": 79, "bahasa_indonesia": 74, "bahasa_inggris": 92, "ipa": 73}',
            'minat_bakat'       => '{"sosial": 5, "komunikasi": 4, "detail_work": 4, "teknologi": 2, "logika": 1, "seni": 3, "bisnis": 2, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 2, "tech_interest": 2, "creative_work": 5, "business_mind": 2, "social_skill": 5, "analysis": 3, "leadership": 4, "detail_work": 4}',
            'preferensi_jurusan'=> '{"PH": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.787,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 78.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.413,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 41.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8103,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 81.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7959,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 79.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7173,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 71.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7162,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 71.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7002,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 70.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.801,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 80.1% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.6427,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 64.3% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5104,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.0% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5097,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.0% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5001,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);

        // [126] YUNITA BULUNG - PHTL
        $user = User::create([
            'name'              => 'YUNITA BULUNG',
            'email'             => 'yunita.bulung.4133@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'YUNITA BULUNG',
            'nisn'              => '0078874133',
            'asal_sekolah'      => 'SMP Negeri 2 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08586804311',
            'nilai_akademik'    => '{"matematika": 70, "bahasa_indonesia": 76, "bahasa_inggris": 70, "ipa": 78}',
            'minat_bakat'       => '{"sosial": 4, "komunikasi": 4, "detail_work": 2, "teknologi": 2, "logika": 2, "seni": 4, "bisnis": 2, "problem_solving": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 1, "tech_interest": 1, "creative_work": 4, "business_mind": 2, "social_skill": 5, "analysis": 2, "leadership": 3, "detail_work": 2}',
            'preferensi_jurusan'=> '{"PH": 2, "TKJ": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.7335,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 73.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.4665,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 46.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.8245,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 82.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7999,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 80.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7613,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 76.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7072,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 70.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7067,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 70.7% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.7881,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 78.8% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.6665,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 66.6% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5368,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.7% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.5043,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.4% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.504,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.4% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);

        // [127] ABIGAEL - TJKT
        $user = User::create([
            'name'              => 'ABIGAEL',
            'email'             => 'abigael.3107@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'ABIGAEL',
            'nisn'              => '0102693107',
            'asal_sekolah'      => 'SMP Negeri 1 Sanggalangi',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08753728820',
            'nilai_akademik'    => '{"matematika": 83, "bahasa_indonesia": 77, "bahasa_inggris": 79, "ipa": 80}',
            'minat_bakat'       => '{"teknologi": 5, "logika": 4, "problem_solving": 4, "detail_work": 5, "sosial": 3, "seni": 1, "bisnis": 1}',
            'jawaban_tes_minat' => '{"problem_solving": 5, "tech_interest": 4, "creative_work": 3, "business_mind": 1, "social_skill": 2, "analysis": 4, "leadership": 3, "detail_work": 4}',
            'preferensi_jurusan'=> '{"TKJ": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8661,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 86.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8305,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 83.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7845,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 78.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7182,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 71.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6971,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 69.7% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.9197,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 92.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5783,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.8% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5507,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.1% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5109,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.1% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4983,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.8% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [128] ABRAHAM WILLSON KARANGAN - TJKT
        $user = User::create([
            'name'              => 'ABRAHAM WILLSON KARANGAN',
            'email'             => 'abraham.karangan.3287@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'ABRAHAM WILLSON KARANGAN',
            'nisn'              => '0102213287',
            'asal_sekolah'      => 'SMP Negeri 1 Makale',
            'jenis_kelamin'     => 'Laki-laki',
            'no_hp'             => '08432097676',
            'nilai_akademik'    => '{"matematika": 89, "bahasa_indonesia": 77, "bahasa_inggris": 72, "ipa": 75}',
            'minat_bakat'       => '{"teknologi": 5, "logika": 5, "problem_solving": 4, "detail_work": 4, "sosial": 2, "seni": 1, "bisnis": 1}',
            'jawaban_tes_minat' => '{"problem_solving": 5, "tech_interest": 4, "creative_work": 1, "business_mind": 1, "social_skill": 2, "analysis": 4, "leadership": 4, "detail_work": 3}',
            'preferensi_jurusan'=> '{"TKJ": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8627,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 86.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8175,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 81.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7614,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 76.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6977,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 69.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.6897,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 69.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.9176,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 91.8% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5705,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.0% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5368,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.7% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4986,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.9% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.4938,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.4% antara profil siswa dengan jurusan Perhotelan.']);

        // [129] AGNES BRITNEY PAIRUNAN - TJKT
        $user = User::create([
            'name'              => 'AGNES BRITNEY PAIRUNAN',
            'email'             => 'agnes.pairunan.4805@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'AGNES BRITNEY PAIRUNAN',
            'nisn'              => '0101704805',
            'asal_sekolah'      => 'SMP Negeri 1 Rembon',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08896387342',
            'nilai_akademik'    => '{"matematika": 91, "bahasa_indonesia": 86, "bahasa_inggris": 87, "ipa": 69}',
            'minat_bakat'       => '{"teknologi": 4, "logika": 4, "problem_solving": 5, "detail_work": 4, "sosial": 2, "seni": 1, "bisnis": 1}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 5, "creative_work": 1, "business_mind": 3, "social_skill": 4, "analysis": 5, "leadership": 4, "detail_work": 5}',
            'preferensi_jurusan'=> '{"TKJ": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7895,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 79.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.773,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 77.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7272,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 72.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.6633,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 66.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6448,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 64.5% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.8737,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 87.4% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5438,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.4% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5163,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.6% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.478,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 47.8% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4669,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 46.7% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [130] AGUSTINA DIRGA TAMBING - TJKT
        $user = User::create([
            'name'              => 'AGUSTINA DIRGA TAMBING',
            'email'             => 'agustina.tambing.9495@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'AGUSTINA DIRGA TAMBING',
            'nisn'              => '0098599495',
            'asal_sekolah'      => 'SMP Negeri 1 Rembon',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08895275666',
            'nilai_akademik'    => '{"matematika": 79, "bahasa_indonesia": 74, "bahasa_inggris": 69, "ipa": 89}',
            'minat_bakat'       => '{"teknologi": 4, "logika": 5, "problem_solving": 5, "detail_work": 4, "sosial": 2, "seni": 1, "bisnis": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 5, "tech_interest": 5, "creative_work": 1, "business_mind": 2, "social_skill": 4, "analysis": 5, "leadership": 4, "detail_work": 4}',
            'preferensi_jurusan'=> '{"TKJ": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.82,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 82.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8057,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 80.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7486,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 74.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6881,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 68.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.6824,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 68.2% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.892,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 89.2% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5634,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.3% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5292,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.9% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4929,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.3% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.4894,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 48.9% antara profil siswa dengan jurusan Perhotelan.']);

        // [131] AGUSTINA HERMIN - TJKT
        $user = User::create([
            'name'              => 'AGUSTINA HERMIN',
            'email'             => 'agustina.hermin.8879@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'AGUSTINA HERMIN',
            'nisn'              => '0085918879',
            'asal_sekolah'      => 'SMP Negeri 1 Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08228250953',
            'nilai_akademik'    => '{"matematika": 85, "bahasa_indonesia": 69, "bahasa_inggris": 74, "ipa": 80}',
            'minat_bakat'       => '{"teknologi": 4, "logika": 5, "problem_solving": 4, "detail_work": 3, "sosial": 3, "seni": 1, "bisnis": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 5, "creative_work": 2, "business_mind": 3, "social_skill": 4, "analysis": 4, "leadership": 3, "detail_work": 3}',
            'preferensi_jurusan'=> '{"TKJ": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8203,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 82.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7921,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 79.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.737,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 73.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6946,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 69.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.6907,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 69.1% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.8922,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 89.2% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5553,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.5% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5222,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.2% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4968,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.7% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.4944,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.4% antara profil siswa dengan jurusan Perhotelan.']);

        // [132] ANITA YULI BATO ARUNG - TJKT
        $user = User::create([
            'name'              => 'ANITA YULI BATO ARUNG',
            'email'             => 'anita.arung.3929@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'ANITA YULI BATO ARUNG',
            'nisn'              => '0102103929',
            'asal_sekolah'      => 'SMP Negeri 1 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08860102491',
            'nilai_akademik'    => '{"matematika": 78, "bahasa_indonesia": 75, "bahasa_inggris": 85, "ipa": 70}',
            'minat_bakat'       => '{"teknologi": 5, "logika": 5, "problem_solving": 4, "detail_work": 5, "sosial": 4, "seni": 1, "bisnis": 1}',
            'jawaban_tes_minat' => '{"problem_solving": 5, "tech_interest": 5, "creative_work": 3, "business_mind": 3, "social_skill": 4, "analysis": 4, "leadership": 2, "detail_work": 3}',
            'preferensi_jurusan'=> '{"TKJ": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8434,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 84.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8078,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 80.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7608,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 76.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7135,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 71.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6965,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 69.7% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.906,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 90.6% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5647,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.5% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5365,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.6% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5081,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.8% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4979,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.8% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [133] ARIPA - TJKT
        $user = User::create([
            'name'              => 'ARIPA',
            'email'             => 'aripa.8377@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'ARIPA',
            'nisn'              => '0101688377',
            'asal_sekolah'      => 'SMP Negeri 1 Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08853229478',
            'nilai_akademik'    => '{"matematika": 87, "bahasa_indonesia": 71, "bahasa_inggris": 75, "ipa": 77}',
            'minat_bakat'       => '{"teknologi": 4, "logika": 4, "problem_solving": 4, "detail_work": 5, "sosial": 2, "seni": 2, "bisnis": 1}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 5, "creative_work": 1, "business_mind": 3, "social_skill": 3, "analysis": 5, "leadership": 3, "detail_work": 4}',
            'preferensi_jurusan'=> '{"TKJ": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8063,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 80.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7852,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 78.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.742,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 74.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.6824,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 68.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6593,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 65.9% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.8838,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 88.4% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5511,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.1% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5252,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.5% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.4894,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 48.9% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4756,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 47.6% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [134] ASMIATI DATU SAMMA - TJKT
        $user = User::create([
            'name'              => 'ASMIATI DATU SAMMA',
            'email'             => 'asmiati.samma.8029@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'ASMIATI DATU SAMMA',
            'nisn'              => '0106368029',
            'asal_sekolah'      => 'SMP Negeri 1 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08275913951',
            'nilai_akademik'    => '{"matematika": 81, "bahasa_indonesia": 73, "bahasa_inggris": 76, "ipa": 84}',
            'minat_bakat'       => '{"teknologi": 5, "logika": 5, "problem_solving": 4, "detail_work": 5, "sosial": 3, "seni": 2, "bisnis": 1}',
            'jawaban_tes_minat' => '{"problem_solving": 5, "tech_interest": 5, "creative_work": 2, "business_mind": 1, "social_skill": 4, "analysis": 4, "leadership": 4, "detail_work": 3}',
            'preferensi_jurusan'=> '{"TKJ": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8417,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 84.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8012,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 80.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7577,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 75.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7038,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 70.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6927,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 69.3% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.905,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 90.5% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5607,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.1% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5346,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.5% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5023,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.2% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4956,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.6% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [135] BIRGYTA CEYSIA - TJKT
        $user = User::create([
            'name'              => 'BIRGYTA CEYSIA',
            'email'             => 'birgyta.ceysia.3605@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'BIRGYTA CEYSIA',
            'nisn'              => '0096833605',
            'asal_sekolah'      => 'SMP Kristen Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08472271797',
            'nilai_akademik'    => '{"matematika": 80, "bahasa_indonesia": 82, "bahasa_inggris": 83, "ipa": 86}',
            'minat_bakat'       => '{"teknologi": 5, "logika": 5, "problem_solving": 4, "detail_work": 3, "sosial": 3, "seni": 1, "bisnis": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 5, "creative_work": 3, "business_mind": 3, "social_skill": 4, "analysis": 5, "leadership": 3, "detail_work": 4}',
            'preferensi_jurusan'=> '{"TKJ": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8198,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 82.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7896,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 79.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7406,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 74.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6907,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 69.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.6886,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 68.9% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.8919,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 89.2% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5538,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.4% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5244,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.4% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4944,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.4% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.4932,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.3% antara profil siswa dengan jurusan Perhotelan.']);

        // [136] BRILLIYAN TRIFOSA - TJKT
        $user = User::create([
            'name'              => 'BRILLIYAN TRIFOSA',
            'email'             => 'brilliyan.trifosa.2566@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'BRILLIYAN TRIFOSA',
            'nisn'              => '0105092566',
            'asal_sekolah'      => 'SMP Kristen Rantepao',
            'jenis_kelamin'     => 'Laki-laki',
            'no_hp'             => '08655363795',
            'nilai_akademik'    => '{"matematika": 86, "bahasa_indonesia": 70, "bahasa_inggris": 88, "ipa": 79}',
            'minat_bakat'       => '{"teknologi": 4, "logika": 4, "problem_solving": 5, "detail_work": 3, "sosial": 4, "seni": 1, "bisnis": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 4, "creative_work": 3, "business_mind": 1, "social_skill": 2, "analysis": 5, "leadership": 2, "detail_work": 5}',
            'preferensi_jurusan'=> '{"TKJ": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8595,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 86.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.849,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 84.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7967,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 79.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7502,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 75.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7349,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 73.5% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.9157,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 91.6% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5894,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 58.9% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.558,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.8% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5301,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.0% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5209,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.1% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [137] BUNGA SALEMPANG - TJKT
        $user = User::create([
            'name'              => 'BUNGA SALEMPANG',
            'email'             => 'bunga.salempang.7466@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'BUNGA SALEMPANG',
            'nisn'              => '0084477466',
            'asal_sekolah'      => 'SMP Katolik Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08983160026',
            'nilai_akademik'    => '{"matematika": 74, "bahasa_indonesia": 87, "bahasa_inggris": 69, "ipa": 68}',
            'minat_bakat'       => '{"teknologi": 4, "logika": 5, "problem_solving": 5, "detail_work": 3, "sosial": 4, "seni": 2, "bisnis": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 5, "tech_interest": 4, "creative_work": 1, "business_mind": 3, "social_skill": 4, "analysis": 5, "leadership": 2, "detail_work": 3}',
            'preferensi_jurusan'=> '{"TKJ": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.9468,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 94.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2532,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 25.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8459,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 84.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8313,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 83.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7843,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 78.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.748,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 74.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7427,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 74.3% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.8863,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 88.6% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.6001,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 60.0% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5506,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.1% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5288,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.9% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5256,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.6% antara profil siswa dengan jurusan Perhotelan.']);

        // [138] CANTIKA KABI - TJKT
        $user = User::create([
            'name'              => 'CANTIKA KABI',
            'email'             => 'cantika.kabi.3798@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'CANTIKA KABI',
            'nisn'              => '0102133798',
            'asal_sekolah'      => 'SMP Negeri 1 Malimbong',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08378364310',
            'nilai_akademik'    => '{"matematika": 89, "bahasa_indonesia": 74, "bahasa_inggris": 65, "ipa": 84}',
            'minat_bakat'       => '{"teknologi": 5, "logika": 4, "problem_solving": 4, "detail_work": 3, "sosial": 4, "seni": 1, "bisnis": 1}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 5, "creative_work": 2, "business_mind": 2, "social_skill": 3, "analysis": 4, "leadership": 3, "detail_work": 4}',
            'preferensi_jurusan'=> '{"TKJ": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8445,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 84.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8001,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 80.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7572,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 75.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7092,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 70.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6972,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 69.7% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.9067,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 90.7% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5601,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.0% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5343,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.4% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5055,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.5% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4983,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.8% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [139] ELSA SARIRI - TJKT
        $user = User::create([
            'name'              => 'ELSA SARIRI',
            'email'             => 'elsa.sariri.9062@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'ELSA SARIRI',
            'nisn'              => '0107279062',
            'asal_sekolah'      => 'SMP Negeri 1 Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08499291766',
            'nilai_akademik'    => '{"matematika": 90, "bahasa_indonesia": 72, "bahasa_inggris": 87, "ipa": 75}',
            'minat_bakat'       => '{"teknologi": 5, "logika": 4, "problem_solving": 4, "detail_work": 3, "sosial": 3, "seni": 2, "bisnis": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 5, "tech_interest": 4, "creative_work": 3, "business_mind": 1, "social_skill": 4, "analysis": 4, "leadership": 2, "detail_work": 4}',
            'preferensi_jurusan'=> '{"TKJ": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8578,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 85.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8228,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 82.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7815,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 78.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7281,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 72.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7278,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 72.8% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.9147,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 91.5% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5737,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.4% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5489,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.9% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5169,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.7% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5167,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.7% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [140] ENJEL PURNAMA BAKTI - TJKT
        $user = User::create([
            'name'              => 'ENJEL PURNAMA BAKTI',
            'email'             => 'enjel.bakti.1608@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'ENJEL PURNAMA BAKTI',
            'nisn'              => '0102001608',
            'asal_sekolah'      => 'SMP Negeri 1 Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08905066256',
            'nilai_akademik'    => '{"matematika": 92, "bahasa_indonesia": 75, "bahasa_inggris": 83, "ipa": 71}',
            'minat_bakat'       => '{"teknologi": 4, "logika": 4, "problem_solving": 4, "detail_work": 5, "sosial": 4, "seni": 2, "bisnis": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 4, "creative_work": 3, "business_mind": 2, "social_skill": 4, "analysis": 4, "leadership": 2, "detail_work": 4}',
            'preferensi_jurusan'=> '{"TKJ": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.8933,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 89.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.3067,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 30.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8451,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 84.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8362,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 83.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7902,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 79.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7482,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 74.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7172,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 71.7% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.8644,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 86.4% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.6244,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 62.4% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5541,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.4% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5289,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.9% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5103,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.0% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [141] FRISIA PATA' - TJKT
        $user = User::create([
            'name'              => 'FRISIA PATA\'',
            'email'             => 'frisia.pata.3560@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'FRISIA PATA\'',
            'nisn'              => '0106113560',
            'asal_sekolah'      => 'SMP Katolik Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08388583671',
            'nilai_akademik'    => '{"matematika": 78, "bahasa_indonesia": 83, "bahasa_inggris": 69, "ipa": 92}',
            'minat_bakat'       => '{"teknologi": 5, "logika": 4, "problem_solving": 5, "detail_work": 3, "sosial": 4, "seni": 1, "bisnis": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 5, "tech_interest": 5, "creative_work": 2, "business_mind": 3, "social_skill": 2, "analysis": 4, "leadership": 4, "detail_work": 5}',
            'preferensi_jurusan'=> '{"TKJ": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8544,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 85.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8312,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 83.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7866,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 78.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7305,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 73.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7264,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 72.6% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.9126,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 91.3% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5787,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.9% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.552,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.2% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5183,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.8% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5158,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.6% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [142] FURNAWANTHI WINDI TONAPA - TJKT
        $user = User::create([
            'name'              => 'FURNAWANTHI WINDI TONAPA',
            'email'             => 'furnawanthi.tonapa.7189@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'FURNAWANTHI WINDI TONAPA',
            'nisn'              => '0104667189',
            'asal_sekolah'      => 'SMP Negeri 1 Malimbong',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08226762436',
            'nilai_akademik'    => '{"matematika": 73, "bahasa_indonesia": 68, "bahasa_inggris": 78, "ipa": 75}',
            'minat_bakat'       => '{"teknologi": 4, "logika": 5, "problem_solving": 5, "detail_work": 4, "sosial": 2, "seni": 2, "bisnis": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 5, "tech_interest": 4, "creative_work": 2, "business_mind": 3, "social_skill": 3, "analysis": 5, "leadership": 2, "detail_work": 5}',
            'preferensi_jurusan'=> '{"TKJ": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8449,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 84.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8273,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 82.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7755,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 77.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7109,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 71.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6989,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 69.9% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.9069,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 90.7% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5764,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.6% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5453,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.5% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5065,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.6% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4993,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.9% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [143] GIVA AMELIA PAYUK - TJKT
        $user = User::create([
            'name'              => 'GIVA AMELIA PAYUK',
            'email'             => 'giva.payuk.4157@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'GIVA AMELIA PAYUK',
            'nisn'              => '0103344157',
            'asal_sekolah'      => 'SMP Katolik Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08131521039',
            'nilai_akademik'    => '{"matematika": 74, "bahasa_indonesia": 84, "bahasa_inggris": 74, "ipa": 75}',
            'minat_bakat'       => '{"teknologi": 4, "logika": 4, "problem_solving": 5, "detail_work": 3, "sosial": 3, "seni": 1, "bisnis": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 5, "tech_interest": 5, "creative_work": 2, "business_mind": 1, "social_skill": 2, "analysis": 4, "leadership": 3, "detail_work": 4}',
            'preferensi_jurusan'=> '{"TKJ": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8527,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 85.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8397,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 84.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7902,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 79.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.733,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 73.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7301,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 73.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.9116,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 91.2% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5838,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 58.4% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5541,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.4% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5198,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.0% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5181,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.8% antara profil siswa dengan jurusan Perhotelan.']);

        // [144] HERAWATI PASANG - TJKT
        $user = User::create([
            'name'              => 'HERAWATI PASANG',
            'email'             => 'herawati.pasang.3476@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'HERAWATI PASANG',
            'nisn'              => '0107803476',
            'asal_sekolah'      => 'SMP Negeri 3 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08966625455',
            'nilai_akademik'    => '{"matematika": 80, "bahasa_indonesia": 68, "bahasa_inggris": 69, "ipa": 70}',
            'minat_bakat'       => '{"teknologi": 4, "logika": 5, "problem_solving": 5, "detail_work": 5, "sosial": 4, "seni": 2, "bisnis": 1}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 4, "creative_work": 2, "business_mind": 3, "social_skill": 2, "analysis": 5, "leadership": 3, "detail_work": 3}',
            'preferensi_jurusan'=> '{"TKJ": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8484,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 84.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8197,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 82.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7726,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 77.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7311,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 73.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7063,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 70.6% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.909,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 90.9% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5718,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.2% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5436,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.4% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5187,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.9% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5038,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.4% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [145] INDRIANI PONNOBUA' - TJKT
        $user = User::create([
            'name'              => 'INDRIANI PONNOBUA\'',
            'email'             => 'indriani.ponnobua.8970@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'INDRIANI PONNOBUA\'',
            'nisn'              => '0097938970',
            'asal_sekolah'      => 'MTs Negeri Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08392036942',
            'nilai_akademik'    => '{"matematika": 85, "bahasa_indonesia": 77, "bahasa_inggris": 89, "ipa": 70}',
            'minat_bakat'       => '{"teknologi": 4, "logika": 4, "problem_solving": 5, "detail_work": 3, "sosial": 2, "seni": 2, "bisnis": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 5, "tech_interest": 5, "creative_work": 1, "business_mind": 1, "social_skill": 2, "analysis": 5, "leadership": 3, "detail_work": 4}',
            'preferensi_jurusan'=> '{"TKJ": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8327,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 83.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8089,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 80.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7665,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 76.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7069,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 70.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7059,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 70.6% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.8996,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 90.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5653,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.5% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5399,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.0% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5041,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.4% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5035,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.3% antara profil siswa dengan jurusan Perhotelan.']);

        // [146] JESICA ANGELI ARRANG - TJKT
        $user = User::create([
            'name'              => 'JESICA ANGELI ARRANG',
            'email'             => 'jesica.arrang.6379@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'JESICA ANGELI ARRANG',
            'nisn'              => '0105646379',
            'asal_sekolah'      => 'SMP Kristen Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08168582026',
            'nilai_akademik'    => '{"matematika": 87, "bahasa_indonesia": 67, "bahasa_inggris": 76, "ipa": 76}',
            'minat_bakat'       => '{"teknologi": 4, "logika": 5, "problem_solving": 4, "detail_work": 4, "sosial": 2, "seni": 1, "bisnis": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 5, "creative_work": 2, "business_mind": 3, "social_skill": 3, "analysis": 5, "leadership": 3, "detail_work": 4}',
            'preferensi_jurusan'=> '{"TKJ": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8149,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 81.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7978,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 79.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7378,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 73.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.6773,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 67.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6739,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 67.4% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.8889,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 88.9% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5587,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.9% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5227,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.3% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.4864,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 48.6% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4843,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 48.4% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [147] JESIKA RAMMA - TJKT
        $user = User::create([
            'name'              => 'JESIKA RAMMA',
            'email'             => 'jesika.ramma.2068@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'JESIKA RAMMA',
            'nisn'              => '0107852068',
            'asal_sekolah'      => 'SMP Negeri 1 Sangalla',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08864851260',
            'nilai_akademik'    => '{"matematika": 92, "bahasa_indonesia": 84, "bahasa_inggris": 69, "ipa": 77}',
            'minat_bakat'       => '{"teknologi": 5, "logika": 4, "problem_solving": 5, "detail_work": 4, "sosial": 2, "seni": 2, "bisnis": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 5, "tech_interest": 5, "creative_work": 3, "business_mind": 1, "social_skill": 3, "analysis": 5, "leadership": 3, "detail_work": 4}',
            'preferensi_jurusan'=> '{"TKJ": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8327,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 83.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8049,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 80.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7627,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 76.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6979,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 69.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.6933,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 69.3% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.8996,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 90.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5629,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.3% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5376,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.8% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4987,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.9% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.496,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.6% antara profil siswa dengan jurusan Perhotelan.']);

        // [148] JULIA JEMMY - TJKT
        $user = User::create([
            'name'              => 'JULIA JEMMY',
            'email'             => 'julia.jemmy.8966@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'JULIA JEMMY',
            'nisn'              => '0103078966',
            'asal_sekolah'      => 'SMP Negeri 1 Sanggalangi',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08773808249',
            'nilai_akademik'    => '{"matematika": 75, "bahasa_indonesia": 83, "bahasa_inggris": 71, "ipa": 86}',
            'minat_bakat'       => '{"teknologi": 4, "logika": 4, "problem_solving": 5, "detail_work": 5, "sosial": 2, "seni": 2, "bisnis": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 5, "creative_work": 3, "business_mind": 2, "social_skill": 2, "analysis": 5, "leadership": 2, "detail_work": 4}',
            'preferensi_jurusan'=> '{"TKJ": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.9468,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 94.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2532,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 25.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8247,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 82.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8115,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 81.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7685,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 76.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7024,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 70.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6869,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 68.7% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.8735,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 87.4% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5882,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 58.8% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5411,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.1% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5014,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.1% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4921,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.2% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [149] L.MENA' - TJKT
        $user = User::create([
            'name'              => 'L.MENA\'',
            'email'             => 'l.mena.7251@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'L.MENA\'',
            'nisn'              => '0088907251',
            'asal_sekolah'      => 'SMP Negeri 2 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08632734398',
            'nilai_akademik'    => '{"matematika": 94, "bahasa_indonesia": 78, "bahasa_inggris": 90, "ipa": 80}',
            'minat_bakat'       => '{"teknologi": 4, "logika": 5, "problem_solving": 5, "detail_work": 5, "sosial": 3, "seni": 2, "bisnis": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 5, "creative_work": 3, "business_mind": 3, "social_skill": 4, "analysis": 4, "leadership": 2, "detail_work": 3}',
            'preferensi_jurusan'=> '{"TKJ": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.9464,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 94.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2536,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 25.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8362,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 83.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8279,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 82.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7739,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 77.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7249,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 72.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7202,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 72.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.8803,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 88.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5982,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 59.8% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5443,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.4% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5149,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.5% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5121,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.2% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [150] RANTIANI PANGGALO - TJKT
        $user = User::create([
            'name'              => 'RANTIANI PANGGALO',
            'email'             => 'rantiani.panggalo.9120@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'RANTIANI PANGGALO',
            'nisn'              => '0104569120',
            'asal_sekolah'      => 'SMP Kristen Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08648447868',
            'nilai_akademik'    => '{"matematika": 77, "bahasa_indonesia": 85, "bahasa_inggris": 84, "ipa": 69}',
            'minat_bakat'       => '{"teknologi": 5, "logika": 5, "problem_solving": 5, "detail_work": 3, "sosial": 2, "seni": 1, "bisnis": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 4, "creative_work": 2, "business_mind": 2, "social_skill": 3, "analysis": 5, "leadership": 4, "detail_work": 5}',
            'preferensi_jurusan'=> '{"TKJ": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8389,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 83.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8158,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 81.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7617,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 76.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.697,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 69.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.6928,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 69.3% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.9033,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 90.3% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5695,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 57.0% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.537,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.7% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4982,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.8% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.4957,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.6% antara profil siswa dengan jurusan Perhotelan.']);

        // [151] RENITA LEPONG BULAN - TJKT
        $user = User::create([
            'name'              => 'RENITA LEPONG BULAN',
            'email'             => 'renita.bulan.9530@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'RENITA LEPONG BULAN',
            'nisn'              => '0104349530',
            'asal_sekolah'      => 'SMP Negeri 3 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08159527291',
            'nilai_akademik'    => '{"matematika": 83, "bahasa_indonesia": 65, "bahasa_inggris": 80, "ipa": 71}',
            'minat_bakat'       => '{"teknologi": 5, "logika": 5, "problem_solving": 4, "detail_work": 3, "sosial": 4, "seni": 1, "bisnis": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 5, "tech_interest": 5, "creative_work": 2, "business_mind": 1, "social_skill": 4, "analysis": 5, "leadership": 3, "detail_work": 4}',
            'preferensi_jurusan'=> '{"TKJ": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8472,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 84.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8132,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 81.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7618,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 76.2% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7169,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 71.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7142,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 71.4% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.9083,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 90.8% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5679,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.8% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5371,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.7% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5101,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.0% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5085,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.8% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [152] RENSI PASONDONG - TJKT
        $user = User::create([
            'name'              => 'RENSI PASONDONG',
            'email'             => 'rensi.pasondong.4357@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'RENSI PASONDONG',
            'nisn'              => '0098884357',
            'asal_sekolah'      => 'SMP Kristen Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08708689346',
            'nilai_akademik'    => '{"matematika": 86, "bahasa_indonesia": 88, "bahasa_inggris": 87, "ipa": 82}',
            'minat_bakat'       => '{"teknologi": 5, "logika": 4, "problem_solving": 5, "detail_work": 3, "sosial": 4, "seni": 1, "bisnis": 1}',
            'jawaban_tes_minat' => '{"problem_solving": 5, "tech_interest": 4, "creative_work": 3, "business_mind": 1, "social_skill": 4, "analysis": 4, "leadership": 4, "detail_work": 3}',
            'preferensi_jurusan'=> '{"TKJ": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8393,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 83.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7903,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 79.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7551,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 75.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7081,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 70.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7043,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 70.4% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.9036,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 90.4% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5542,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.4% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5331,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.3% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5049,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.5% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5026,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.3% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [153] REVALDI ARIES RATU - TJKT
        $user = User::create([
            'name'              => 'REVALDI ARIES RATU',
            'email'             => 'revaldi.ratu.7820@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'REVALDI ARIES RATU',
            'nisn'              => '0101997820',
            'asal_sekolah'      => 'SMP Negeri 1 Rantepao',
            'jenis_kelamin'     => 'Laki-laki',
            'no_hp'             => '08494801749',
            'nilai_akademik'    => '{"matematika": 82, "bahasa_indonesia": 82, "bahasa_inggris": 78, "ipa": 82}',
            'minat_bakat'       => '{"teknologi": 4, "logika": 5, "problem_solving": 4, "detail_work": 3, "sosial": 4, "seni": 2, "bisnis": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 4, "creative_work": 2, "business_mind": 3, "social_skill": 3, "analysis": 5, "leadership": 2, "detail_work": 5}',
            'preferensi_jurusan'=> '{"TKJ": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8492,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 84.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8337,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 83.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7841,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 78.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7439,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 74.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7231,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 72.3% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.9095,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 91.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5802,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 58.0% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5505,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.0% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5263,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.6% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5139,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.4% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [154] RISKA - TJKT
        $user = User::create([
            'name'              => 'RISKA',
            'email'             => 'riska.6132@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'RISKA',
            'nisn'              => '0105346132',
            'asal_sekolah'      => 'SMP Negeri 1 Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08373928805',
            'nilai_akademik'    => '{"matematika": 78, "bahasa_indonesia": 73, "bahasa_inggris": 89, "ipa": 90}',
            'minat_bakat'       => '{"teknologi": 4, "logika": 4, "problem_solving": 4, "detail_work": 4, "sosial": 3, "seni": 1, "bisnis": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 5, "creative_work": 3, "business_mind": 2, "social_skill": 4, "analysis": 5, "leadership": 4, "detail_work": 4}',
            'preferensi_jurusan'=> '{"TKJ": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.7956,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 79.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.7768,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 77.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7332,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 73.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.685,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 68.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6679,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 66.8% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.8774,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 87.7% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5461,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.6% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5199,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.0% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.491,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.1% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4807,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 48.1% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [155] RITA - TJKT
        $user = User::create([
            'name'              => 'RITA',
            'email'             => 'rita.3389@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'RITA',
            'nisn'              => '0104473389',
            'asal_sekolah'      => 'SMP Katolik Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08210493305',
            'nilai_akademik'    => '{"matematika": 90, "bahasa_indonesia": 68, "bahasa_inggris": 76, "ipa": 79}',
            'minat_bakat'       => '{"teknologi": 5, "logika": 4, "problem_solving": 5, "detail_work": 5, "sosial": 4, "seni": 1, "bisnis": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 5, "creative_work": 1, "business_mind": 1, "social_skill": 3, "analysis": 4, "leadership": 2, "detail_work": 4}',
            'preferensi_jurusan'=> '{"TKJ": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.8937,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 89.4%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.3063,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 30.6%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8799,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 88.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8629,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 86.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.8091,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 80.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.753,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 75.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7402,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 74.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.8854,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 88.5% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.6403,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 64.0% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5655,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.5% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5318,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.2% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5241,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.4% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [156] ROSVITA PAULUS POLLA - TJKT
        $user = User::create([
            'name'              => 'ROSVITA PAULUS POLLA',
            'email'             => 'rosvita.polla.0465@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'ROSVITA PAULUS POLLA',
            'nisn'              => '0102410465',
            'asal_sekolah'      => 'SMP Negeri 1 Sanggalangi',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08823831302',
            'nilai_akademik'    => '{"matematika": 88, "bahasa_indonesia": 77, "bahasa_inggris": 78, "ipa": 87}',
            'minat_bakat'       => '{"teknologi": 4, "logika": 5, "problem_solving": 5, "detail_work": 3, "sosial": 3, "seni": 1, "bisnis": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 5, "creative_work": 2, "business_mind": 1, "social_skill": 2, "analysis": 5, "leadership": 3, "detail_work": 5}',
            'preferensi_jurusan'=> '{"TKJ": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8499,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 85.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8393,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 83.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7782,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 77.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7212,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 72.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7184,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 71.8% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.9099,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 91.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5836,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 58.4% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5469,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.7% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5127,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.3% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.511,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.1% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [157] SILVIA ELA' SALEWA' - TJKT
        $user = User::create([
            'name'              => 'SILVIA ELA\' SALEWA\'',
            'email'             => 'silvia.salewa.8377@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'SILVIA ELA\' SALEWA\'',
            'nisn'              => '0108248377',
            'asal_sekolah'      => 'SMP Negeri 1 Malimbong',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08223838514',
            'nilai_akademik'    => '{"matematika": 83, "bahasa_indonesia": 65, "bahasa_inggris": 80, "ipa": 72}',
            'minat_bakat'       => '{"teknologi": 4, "logika": 5, "problem_solving": 5, "detail_work": 4, "sosial": 4, "seni": 2, "bisnis": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 5, "tech_interest": 5, "creative_work": 1, "business_mind": 1, "social_skill": 4, "analysis": 4, "leadership": 2, "detail_work": 4}',
            'preferensi_jurusan'=> '{"TKJ": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8636,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 86.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8405,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 84.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7904,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 79.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7474,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 74.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7296,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 73.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.9182,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 91.8% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5843,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 58.4% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5542,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 55.4% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5284,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 52.8% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5178,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.8% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [158] TRIJEIN FELISIA - TJKT
        $user = User::create([
            'name'              => 'TRIJEIN FELISIA',
            'email'             => 'trijein.felisia.8761@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'TRIJEIN FELISIA',
            'nisn'              => '0104218761',
            'asal_sekolah'      => 'SMP Negeri 2 Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08895406424',
            'nilai_akademik'    => '{"matematika": 80, "bahasa_indonesia": 72, "bahasa_inggris": 82, "ipa": 77}',
            'minat_bakat'       => '{"teknologi": 4, "logika": 5, "problem_solving": 5, "detail_work": 5, "sosial": 4, "seni": 1, "bisnis": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 4, "tech_interest": 5, "creative_work": 3, "business_mind": 2, "social_skill": 4, "analysis": 4, "leadership": 4, "detail_work": 4}',
            'preferensi_jurusan'=> '{"TKJ": 2, "BDP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.9466,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 94.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2534,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 25.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8355,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 83.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8306,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 83.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7741,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 77.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7283,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 72.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.7107,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 71.1% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.8799,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 88.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5997,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 60.0% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5445,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.4% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.517,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 51.7% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.5064,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.6% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [159] VERONIKA FEBI - TJKT
        $user = User::create([
            'name'              => 'VERONIKA FEBI',
            'email'             => 'veronika.febi.0525@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'VERONIKA FEBI',
            'nisn'              => '0104730525',
            'asal_sekolah'      => 'SMP Kristen Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08102757916',
            'nilai_akademik'    => '{"matematika": 85, "bahasa_indonesia": 68, "bahasa_inggris": 88, "ipa": 88}',
            'minat_bakat'       => '{"teknologi": 4, "logika": 5, "problem_solving": 4, "detail_work": 4, "sosial": 3, "seni": 2, "bisnis": 1}',
            'jawaban_tes_minat' => '{"problem_solving": 5, "tech_interest": 4, "creative_work": 1, "business_mind": 1, "social_skill": 4, "analysis": 5, "leadership": 4, "detail_work": 5}',
            'preferensi_jurusan'=> '{"TKJ": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>1.0,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 100.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.833,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 83.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8049,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 80.5% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7576,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 75.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7077,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 70.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6801,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 68.0% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.8998,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 90.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5629,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 56.3% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5346,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.5% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5046,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.5% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4881,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 48.8% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [160] YUKYANI PUTRI SITULUNG - TJKT
        $user = User::create([
            'name'              => 'YUKYANI PUTRI SITULUNG',
            'email'             => 'yukyani.situlung.2617@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'YUKYANI PUTRI SITULUNG',
            'nisn'              => '0094692617',
            'asal_sekolah'      => 'SMP Negeri 1 Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08113194223',
            'nilai_akademik'    => '{"matematika": 77, "bahasa_indonesia": 84, "bahasa_inggris": 69, "ipa": 74}',
            'minat_bakat'       => '{"teknologi": 4, "logika": 4, "problem_solving": 5, "detail_work": 5, "sosial": 3, "seni": 1, "bisnis": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 5, "tech_interest": 5, "creative_work": 3, "business_mind": 2, "social_skill": 4, "analysis": 4, "leadership": 2, "detail_work": 4}',
            'preferensi_jurusan'=> '{"TKJ": 2, "AKL": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.9468,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 94.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2532,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 25.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8326,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 83.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8205,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 82.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.773,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 77.3% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7099,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 71.0% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6923,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 69.2% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.8783,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 87.8% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5936,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 59.4% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5438,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.4% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5059,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.6% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4954,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.5% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [161] YUS ANGEL PRATHIWIK - TJKT
        $user = User::create([
            'name'              => 'YUS ANGEL PRATHIWIK',
            'email'             => 'yus.prathiwik.2238@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'YUS ANGEL PRATHIWIK',
            'nisn'              => '0101602238',
            'asal_sekolah'      => 'SMP Negeri 2 Rantepao',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08149372289',
            'nilai_akademik'    => '{"matematika": 80, "bahasa_indonesia": 85, "bahasa_inggris": 69, "ipa": 90}',
            'minat_bakat'       => '{"teknologi": 4, "logika": 4, "problem_solving": 4, "detail_work": 5, "sosial": 3, "seni": 1, "bisnis": 3}',
            'jawaban_tes_minat' => '{"problem_solving": 5, "tech_interest": 5, "creative_work": 1, "business_mind": 3, "social_skill": 4, "analysis": 5, "leadership": 4, "detail_work": 4}',
            'preferensi_jurusan'=> '{"TKJ": 2, "PH": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.8401,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 84.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.3599,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 36.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8106,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 81.1% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8067,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 80.7% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7579,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 75.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.6993,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 69.9% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6871,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 68.7% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.8224,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 82.2% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.628,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 62.8% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.5347,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 53.5% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.4996,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.0% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4923,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.2% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        // [162] YUSPINA TIBAYAN - TJKT
        $user = User::create([
            'name'              => 'YUSPINA TIBAYAN',
            'email'             => 'yuspina.tibayan.7090@smkn1toraja.sch.id',
            'password'          => Hash::make('password123'),
            'is_admin'          => false,
            'email_verified_at' => now(),
        ]);
        $siswa = Siswa::create([
            'user_id'           => $user->id,
            'nama_lengkap'      => 'YUSPINA TIBAYAN',
            'nisn'              => '0106777090',
            'asal_sekolah'      => 'SMP Kristen Makale',
            'jenis_kelamin'     => 'Perempuan',
            'no_hp'             => '08490816787',
            'nilai_akademik'    => '{"matematika": 86, "bahasa_indonesia": 67, "bahasa_inggris": 85, "ipa": 92}',
            'minat_bakat'       => '{"teknologi": 4, "logika": 5, "problem_solving": 5, "detail_work": 5, "sosial": 3, "seni": 2, "bisnis": 2}',
            'jawaban_tes_minat' => '{"problem_solving": 5, "tech_interest": 4, "creative_work": 3, "business_mind": 1, "social_skill": 4, "analysis": 5, "leadership": 4, "detail_work": 5}',
            'preferensi_jurusan'=> '{"TKJ": 2, "OTKP": 1}',
        ]);
        // CF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CF','skor'=>0.9468,'ranking'=>1,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Teknik Komputer dan Jaringan, tingkat kemiripan mencapai 94.7%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CF','skor'=>0.2532,'ranking'=>2,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Akuntansi Keuangan dan Lembaga, tingkat kemiripan mencapai 25.3%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CF','skor'=>0.2,'ranking'=>3,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Otomatisasi dan Tata Kelola Perkantoran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CF','skor'=>0.2,'ranking'=>4,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Bisnis Daring dan Pemasaran, tingkat kemiripan mencapai 20.0%.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CF','skor'=>0.2,'ranking'=>5,'alasan'=>'Berdasarkan kesamaan profil dengan siswa-siswa yang memilih jurusan Perhotelan, tingkat kemiripan mencapai 20.0%.']);
        // CBF Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'CBF','skor'=>0.8358,'ranking'=>1,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Teknik Komputer dan Jaringan memiliki kesesuaian sebesar 83.6% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'CBF','skor'=>0.8184,'ranking'=>2,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Akuntansi Keuangan dan Lembaga memiliki kesesuaian sebesar 81.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'CBF','skor'=>0.7683,'ranking'=>3,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Otomatisasi dan Tata Kelola Perkantoran memiliki kesesuaian sebesar 76.8% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'CBF','skor'=>0.7137,'ranking'=>4,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Perhotelan memiliki kesesuaian sebesar 71.4% dengan kondisi siswa.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'CBF','skor'=>0.6887,'ranking'=>5,'alasan'=>'Berdasarkan analisis profil akademik dan minat siswa, jurusan Bisnis Daring dan Pemasaran memiliki kesesuaian sebesar 68.9% dengan kondisi siswa.']);
        // HYBRID Recommendations
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>1,'metode'=>'HYBRID','skor'=>0.8802,'ranking'=>1,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 88.0% antara profil siswa dengan jurusan Teknik Komputer dan Jaringan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>2,'metode'=>'HYBRID','skor'=>0.5923,'ranking'=>2,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 59.2% antara profil siswa dengan jurusan Akuntansi Keuangan dan Lembaga.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>3,'metode'=>'HYBRID','skor'=>0.541,'ranking'=>3,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 54.1% antara profil siswa dengan jurusan Otomatisasi dan Tata Kelola Perkantoran.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>5,'metode'=>'HYBRID','skor'=>0.5082,'ranking'=>4,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 50.8% antara profil siswa dengan jurusan Perhotelan.']);
        Rekomendasi::create(['siswa_id'=>$siswa->id,'jurusan_id'=>4,'metode'=>'HYBRID','skor'=>0.4932,'ranking'=>5,'alasan'=>'Rekomendasi hybrid CF+CBF menunjukkan kesesuaian 49.3% antara profil siswa dengan jurusan Bisnis Daring dan Pemasaran.']);

        $this->command->info('Seeded 162 siswa dari dataset SMKN 1 Toraja.');
        $this->command->info('CF + CBF + Hybrid recommendations generated.');
    }
}
