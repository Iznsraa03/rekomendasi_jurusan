@extends('layouts.app')

@section('title', 'Hasil Rekomendasi')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Hasil Rekomendasi Jurusan</h1>
                <p class="text-gray-600">Berdasarkan analisis minat, bakat, dan nilai akademik Anda</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-500">Nama: <span class="font-semibold">{{ $siswa->nama_lengkap }}</span></p>
                <p class="text-sm text-gray-500">Tanggal Tes: <span class="font-semibold">{{ now()->format('d F Y') }}</span></p>
            </div>
        </div>
    </div>

    <!-- Comparison Chart -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Perbandingan Metode Rekomendasi</h2>
        <div class="h-64">
            <canvas id="comparisonChart"></canvas>
        </div>
    </div>

    <!-- Hybrid Recommendations (Main Result) -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-purple-800">
                <i class="fas fa-robot mr-2"></i>Rekomendasi Hybrid (Terbaik)
            </h2>
            <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-semibold">
                Kombinasi CF + CBF
            </span>
        </div>

        <div class="space-y-4">
            @foreach($hybridRekomendasi as $rekomendasi)
            <div class="border-l-4 border-purple-500 bg-purple-50 rounded-r-lg p-4">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center mb-2">
                            <h3 class="text-lg font-semibold text-gray-800 mr-3">
                                {{ $rekomendasi->ranking }}. {{ $rekomendasi->jurusan->nama_jurusan }}
                            </h3>
                            <span class="bg-purple-500 text-white px-2 py-1 rounded text-xs font-semibold">
                                {{ $rekomendasi->skor_persen }}% Match
                            </span>
                        </div>
                        <p class="text-gray-600 text-sm mb-2">{{ $rekomendasi->jurusan->deskripsi }}</p>
                        <p class="text-blue-600 text-sm mb-1"><strong>Alasan:</strong> {{ $rekomendasi->alasan }}</p>
                        
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach($rekomendasi->jurusan->mata_pelajaran_utama as $mapel)
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">
                                {{ $mapel }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Two Columns for CF and CBF -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- CF Recommendations -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-blue-800">
                    <i class="fas fa-users mr-2"></i>Collaborative Filtering
                </h2>
                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">
                    Berbasis Similaritas Pengguna
                </span>
            </div>

            <div class="space-y-3">
                @foreach($cfRekomendasi as $rekomendasi)
                <div class="border border-blue-200 rounded-lg p-3">
                    <div class="flex justify-between items-start mb-2">
                        <h4 class="font-semibold text-gray-800">{{ $rekomendasi->jurusan->nama_jurusan }}</h4>
                        <span class="bg-blue-500 text-white px-2 py-1 rounded text-xs">
                            {{ $rekomendasi->skor_persen }}%
                        </span>
                    </div>
                    <p class="text-gray-600 text-xs mb-1">
                        @php
                            $alasan = $rekomendasi->alasan;
                            if(strlen($alasan) > 80) {
                                $alasan = substr($alasan, 0, 80) . '...';
                            }
                        @endphp
                        {{ $alasan }}
                    </p>
                    <div class="text-right">
                        <span class="text-gray-500 text-xs">Ranking #{{ $rekomendasi->ranking }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- CBF Recommendations -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-green-800">
                    <i class="fas fa-user-check mr-2"></i>Content-Based Filtering
                </h2>
                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">
                    Berbasis Profil Individu
                </span>
            </div>

            <div class="space-y-3">
                @foreach($cbfRekomendasi as $rekomendasi)
                <div class="border border-green-200 rounded-lg p-3">
                    <div class="flex justify-between items-start mb-2">
                        <h4 class="font-semibold text-gray-800">{{ $rekomendasi->jurusan->nama_jurusan }}</h4>
                        <span class="bg-green-500 text-white px-2 py-1 rounded text-xs">
                            {{ $rekomendasi->skor_persen }}%
                        </span>
                    </div>
                    <p class="text-gray-600 text-xs mb-1">{{ Str::limit($rekomendasi->alasan, 80) }}</p>
                    <div class="text-right">
                        <span class="text-gray-500 text-xs">Ranking #{{ $rekomendasi->ranking }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex flex-col sm:flex-row justify-center space-y-3 sm:space-y-0 sm:space-x-4">
            <button id="exportPdfBtn" 
               class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition duration-200 font-semibold text-center flex items-center justify-center">
            <i class="fas fa-file-pdf mr-2"></i>
            <span id="exportText">PDF</span>
            <span id="exportLoading" class="hidden">
                <i class="fas fa-spinner fa-spin mr-2"></i>Memproses...
            </span>
        </button>
            <a href="{{ route('rekomendasi.history') }}" 
               class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-200 font-semibold text-center">
                <i class="fas fa-history mr-2"></i>Lihat Riwayat
            </a>
            <a href="{{ route('rekomendasi.form') }}" 
               class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition duration-200 font-semibold text-center">
                <i class="fas fa-redo mr-2"></i>Ulangi Tes
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('comparisonChart').getContext('2d');
        
        const labels = @json($hybridRekomendasi->pluck('jurusan.nama_jurusan'));
        const hybridData = @json($hybridRekomendasi->pluck('skor'));
        const cfData = @json($cfRekomendasi->pluck('skor'));
        const cbfData = @json($cbfRekomendasi->pluck('skor'));

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Hybrid',
                        data: hybridData,
                        backgroundColor: 'rgba(147, 51, 234, 0.8)',
                        borderColor: 'rgba(147, 51, 234, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Collaborative Filtering',
                        data: cfData,
                        backgroundColor: 'rgba(59, 130, 246, 0.8)',
                        borderColor: 'rgba(59, 130, 246, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Content-Based Filtering',
                        data: cbfData,
                        backgroundColor: 'rgba(16, 185, 129, 0.8)',
                        borderColor: 'rgba(16, 185, 129, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 1,
                        title: {
                            display: true,
                            text: 'Similarity Score'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Jurusan'
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + (context.raw * 100).toFixed(1) + '%';
                            }
                        }
                    }
                }
            }
        });

        // PDF Export dengan loading state
        document.getElementById('exportPdfBtn').addEventListener('click', function() {
            const btn = this;
            const exportText = document.getElementById('exportText');
            const exportLoading = document.getElementById('exportLoading');
            
            // Show loading state
            exportText.classList.add('hidden');
            exportLoading.classList.remove('hidden');
            btn.disabled = true;
            
            // Create a hidden iframe for download
            const iframe = document.createElement('iframe');
            iframe.style.display = 'none';
            iframe.src = "{{ route('rekomendasi.export-pdf') }}";
            document.body.appendChild(iframe);
            
            // Reset button after 3 seconds (in case download dialog doesn't trigger reset)
            setTimeout(() => {
                exportText.classList.remove('hidden');
                exportLoading.classList.add('hidden');
                btn.disabled = false;
                document.body.removeChild(iframe);
            }, 3000);
            
            // Alternative: redirect directly (simpler approach)
        });
        
        // Alternative approach using fetch (more modern)
        async function exportPdf() {
            const btn = document.getElementById('exportPdfBtn');
            const exportText = document.getElementById('exportText');
            const exportLoading = document.getElementById('exportLoading');
            
            try {
                // Show loading state
                exportText.classList.add('hidden');
                exportLoading.classList.remove('hidden');
                btn.disabled = true;
                
                // Fetch the PDF
                const response = await fetch("{{ route('rekomendasi.export-pdf') }}");
                const blob = await response.blob();
                
                // Create download link
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.style.display = 'none';
                a.href = url;
                a.download = 'rekomendasi-jurusan-{{ $siswa->nama_lengkap }}.pdf';
                document.body.appendChild(a);
                a.click();
                
                // Cleanup
                window.URL.revokeObjectURL(url);
                document.body.removeChild(a);
                
            } catch (error) {
                console.error('Export failed:', error);
                alert('Terjadi kesalahan saat mengeksport PDF');
            } finally {
                // Reset button
                exportText.classList.remove('hidden');
                exportLoading.classList.add('hidden');
                btn.disabled = false;
            }
        }
        document.getElementById('exportPdfBtn').addEventListener('click', exportPdf);
    });
</script>
@endpush
@endsection