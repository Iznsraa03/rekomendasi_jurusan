@extends('layouts.app')

@section('title', 'Laporan Sistem')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Laporan Sistem</h1>
                <p class="text-gray-600">Analisis dan statistik sistem rekomendasi</p>
            </div>
            <div>
                <button onclick="window.print()" 
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                    <i class="fas fa-print mr-2"></i>Cetak Laporan
                </button>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-blue-100 p-3 rounded-lg mr-4">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Total Siswa</p>
                    <p class="text-2xl font-semibold text-gray-800">{{ \App\Models\Siswa::count() }}</p>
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
                    <p class="text-2xl font-semibold text-gray-800">{{ \App\Models\Jurusan::where('status', true)->count() }}</p>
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
                    <p class="text-2xl font-semibold text-gray-800">{{ \App\Models\Rekomendasi::count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-orange-100 p-3 rounded-lg mr-4">
                    <i class="fas fa-user-check text-orange-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Siswa Aktif</p>
                    <p class="text-2xl font-semibold text-gray-800">
                        {{ \App\Models\Rekomendasi::distinct('siswa_id')->count('siswa_id') }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Top Jurusan Chart -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Top 5 Jurusan Terpopuler</h3>
            <div class="h-64">
                <canvas id="jurusanChart"></canvas>
            </div>
        </div>

        <!-- Method Distribution Chart -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Distribusi Metode Rekomendasi</h3>
            <div class="h-64">
                <canvas id="methodChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Monthly Activity -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Aktivitas Bulanan</h3>
        <div class="h-64">
            <canvas id="monthlyChart"></canvas>
        </div>
    </div>

    <!-- Top Jurusan Table -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Statistik Jurusan</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Jurusan
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Kode
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Total Rekomendasi
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Persentase
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($jurusanStats as $jurusan)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $jurusan->nama_jurusan }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm text-gray-900">{{ $jurusan->kode_jurusan }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-medium text-gray-900">{{ $jurusan->rekomendasis_count }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $totalRekomendasi = \App\Models\Rekomendasi::count();
                                $percentage = $totalRekomendasi > 0 ? ($jurusan->rekomendasis_count / $totalRekomendasi) * 100 : 0;
                            @endphp
                            <span class="text-sm text-gray-900">{{ number_format($percentage, 1) }}%</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $jurusan->status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $jurusan->status ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Method Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($methodStats as $method)
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="text-center">
                @php
                    $methodColors = [
                        'CF' => 'text-blue-600 bg-blue-100',
                        'CBF' => 'text-green-600 bg-green-100', 
                        'HYBRID' => 'text-purple-600 bg-purple-100'
                    ];
                    $methodIcons = [
                        'CF' => 'fas fa-users',
                        'CBF' => 'fas fa-user-check',
                        'HYBRID' => 'fas fa-robot'
                    ];
                    $methodLabels = [
                        'CF' => 'Collaborative',
                        'CBF' => 'Content-Based',
                        'HYBRID' => 'Hybrid'
                    ];
                @endphp
                <div class="mx-auto w-16 h-16 {{ $methodColors[$method->metode] ?? 'bg-gray-100 text-gray-600' }} rounded-full flex items-center justify-center mb-4">
                    <i class="{{ $methodIcons[$method->metode] ?? 'fas fa-chart-bar' }} text-xl"></i>
                </div>
                <h4 class="text-lg font-semibold text-gray-800 mb-2">
                    {{ $methodLabels[$method->metode] ?? $method->metode }}
                </h4>
                <p class="text-3xl font-bold text-gray-900 mb-2">{{ $method->total }}</p>
                <p class="text-sm text-gray-600">rekomendasi</p>
            </div>
        </div>
        @endforeach
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Jurusan Chart
        const jurusanCtx = document.getElementById('jurusanChart').getContext('2d');
        const jurusanLabels = @json($jurusanStats->pluck('nama_jurusan'));
        const jurusanData = @json($jurusanStats->pluck('rekomendasis_count'));

        new Chart(jurusanCtx, {
            type: 'bar',
            data: {
                labels: jurusanLabels,
                datasets: [{
                    label: 'Jumlah Rekomendasi',
                    data: jurusanData,
                    backgroundColor: 'rgba(59, 130, 246, 0.8)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Method Chart
        const methodCtx = document.getElementById('methodChart').getContext('2d');
        const methodData = @json($methodStats->pluck('total'));
        const methodLabels = @json($methodStats->pluck('metode'));

        const methodLabelMap = {
            'CF': 'Collaborative',
            'CBF': 'Content-Based', 
            'HYBRID': 'Hybrid'
        };

        const formattedLabels = methodLabels.map(label => methodLabelMap[label] || label);

        new Chart(methodCtx, {
            type: 'doughnut',
            data: {
                labels: formattedLabels,
                datasets: [{
                    data: methodData,
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(139, 92, 246, 0.8)'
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

        // Monthly Chart
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        const monthlyData = @json($monthlyData->pluck('total'));
        const monthlyLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        // Fill in missing months
        const monthlyValues = monthlyLabels.map((month, index) => {
            const monthData = $monthlyData->where('month', index + 1)->first();
            return monthData ? monthData->total : 0;
        });

        new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: monthlyLabels,
                datasets: [{
                    label: 'Rekomendasi per Bulan',
                    data: monthlyValues,
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    borderColor: 'rgba(79, 70, 229, 1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
@endsection