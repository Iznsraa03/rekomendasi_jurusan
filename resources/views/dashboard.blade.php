@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4">
    <!-- Welcome Section -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Selamat Datang, {{ $siswa->nama_lengkap ?? auth()->user()->name }}!</h1>
                <p class="text-gray-600 mt-2">Sistem rekomendasi jurusan SMKN 1 Toraja Utara siap membantumu menemukan jurusan yang tepat.</p>
            </div>
            <div class="bg-blue-100 p-4 rounded-lg">
                <i class="fas fa-graduation-cap text-blue-600 text-3xl"></i>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-green-100 p-3 rounded-lg mr-4">
                    <i class="fas fa-user-graduate text-green-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Status Profil</p>
                    <p class="text-xl font-semibold text-gray-800">
                        {{ $siswa ? 'Lengkap' : 'Belum Lengkap' }}
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-blue-100 p-3 rounded-lg mr-4">
                    <i class="fas fa-clipboard-check text-blue-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Total Tes</p>
                    <p class="text-xl font-semibold text-gray-800">{{ $totalTes }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-purple-100 p-3 rounded-lg mr-4">
                    <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Rata-rata Nilai</p>
                    <p class="text-xl font-semibold text-gray-800">
                        {{ $siswa ? number_format($siswa->rata_rata_nilai, 1) : '0' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Tes Minat Card -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-start justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Tes Minat & Bakat</h3>
                <i class="fas fa-brain text-yellow-500 text-xl"></i>
            </div>
            <p class="text-gray-600 mb-4">Ikuti tes minat dan bakat untuk mendapatkan rekomendasi jurusan yang sesuai dengan potensimu.</p>
            <a href="{{ route('rekomendasi.form') }}" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition duration-200 inline-block">
                <i class="fas fa-play mr-2"></i>Mulai Tes
            </a>
        </div>

        <!-- Riwayat Card -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-start justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Riwayat Rekomendasi</h3>
                <i class="fas fa-history text-blue-500 text-xl"></i>
            </div>
            <p class="text-gray-600 mb-4">Lihat hasil rekomendasi jurusan dari tes yang telah kamu ikuti sebelumnya.</p>
            <a href="{{ route('rekomendasi.history') }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition duration-200 inline-block">
                <i class="fas fa-list mr-2"></i>Lihat Riwayat
            </a>
        </div>
    </div>

    <!-- Recent Recommendation -->
    @if($rekomendasiTerbaru)
    <div class="bg-white rounded-lg shadow-md p-6 mt-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Rekomendasi Terbaru</h3>
        <div class="bg-blue-50 rounded-lg p-4">
            <div class="flex items-center justify-between">
                <div>
                    <h4 class="font-semibold text-blue-800">{{ $rekomendasiTerbaru->jurusan->nama_jurusan }}</h4>
                    <p class="text-blue-600 text-sm">Skor: {{ $rekomendasiTerbaru->skor_persen }}%</p>
                    <p class="text-gray-600 text-sm mt-1">{{ $rekomendasiTerbaru->alasan }}</p>
                </div>
                <div class="text-right">
                    <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm">
                        Ranking #{{ $rekomendasiTerbaru->ranking }}
                    </span>
                    <p class="text-gray-500 text-sm mt-2">{{ $rekomendasiTerbaru->created_at->format('d M Y') }}</p>
                </div>
            </div>
        </div>
        <div class="mt-4 text-center">
            <a href="{{ route('rekomendasi.hasil') }}" class="text-blue-600 hover:text-blue-800 text-sm">
                <i class="fas fa-eye mr-1"></i>Lihat Semua Hasil
            </a>
        </div>
    </div>
    @endif
</div>
@endsection