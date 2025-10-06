@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Admin Dashboard</h1>
        <p class="text-gray-600">Selamat datang di panel administrasi Sistem Rekomendasi Jurusan</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-blue-100 p-3 rounded-lg mr-4">
                    <i class="fas fa-user-graduate text-blue-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Total Siswa</p>
                    <p class="text-2xl font-semibold text-gray-800">{{ $stats['total_siswa'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-green-100 p-3 rounded-lg mr-4">
                    <i class="fas fa-book text-green-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Total Jurusan</p>
                    <p class="text-2xl font-semibold text-gray-800">{{ $stats['total_jurusan'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-purple-100 p-3 rounded-lg mr-4">
                    <i class="fas fa-chart-bar text-purple-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Total Rekomendasi</p>
                    <p class="text-2xl font-semibold text-gray-800">{{ $stats['total_rekomendasi'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-orange-100 p-3 rounded-lg mr-4">
                    <i class="fas fa-user-plus text-orange-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Siswa Baru Hari Ini</p>
                    <p class="text-2xl font-semibold text-gray-800">{{ $stats['siswa_baru'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Recent Data -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Top Jurusan Chart -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Top 5 Jurusan Terpopuler</h3>
            <div class="h-64">
                <canvas id="jurusanChart"></canvas>
            </div>
        </div>

        <!-- Recent Students -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Siswa Terbaru</h3>
            <div class="space-y-3">
                @foreach($recentSiswa as $siswa)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div>
                        <p class="font-medium text-gray-800">{{ $siswa->nama_lengkap }}</p>
                        <p class="text-sm text-gray-600">{{ $siswa->asal_sekolah }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500">{{ $siswa->created_at->format('d M') }}</p>
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">
                            {{ $siswa->rekomendasis_count ?? 0 }} tes
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('admin.jurusan.index') }}" 
               class="bg-blue-500 text-white p-4 rounded-lg hover:bg-blue-600 transition duration-200 text-center">
                <i class="fas fa-book text-2xl mb-2"></i>
                <p class="font-semibold">Kelola Jurusan</p>
            </a>
            <a href="{{ route('admin.siswa.index') }}" 
               class="bg-green-500 text-white p-4 rounded-lg hover:bg-green-600 transition duration-200 text-center">
                <i class="fas fa-users text-2xl mb-2"></i>
                <p class="font-semibold">Data Siswa</p>
            </a>
            <a href="{{ route('admin.rekomendasi.index') }}" 
               class="bg-purple-500 text-white p-4 rounded-lg hover:bg-purple-600 transition duration-200 text-center">
                <i class="fas fa-chart-bar text-2xl mb-2"></i>
                <p class="font-semibold">Rekomendasi</p>
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Jurusan Chart
        const jurusanCtx = document.getElementById('jurusanChart').getContext('2d');
        const jurusanLabels = @json($topJurusan->pluck('nama_jurusan'));
        const jurusanData = @json($topJurusan->pluck('rekomendasis_count'));

        new Chart(jurusanCtx, {
            type: 'doughnut',
            data: {
                labels: jurusanLabels,
                datasets: [{
                    data: jurusanData,
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(139, 92, 246, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(239, 68, 68, 0.8)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    });
</script>
@endpush
@endsection