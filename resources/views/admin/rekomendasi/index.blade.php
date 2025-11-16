@extends('layouts.app')

@section('title', 'Data Rekomendasi')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Data Rekomendasi</h1>
                <p class="text-gray-600">Monitoring semua hasil rekomendasi jurusan</p>
            </div>
            <div class="mt-4 lg:mt-0 text-sm text-gray-600">
                Total: <span class="font-semibold">{{ $rekomendasi->total() }}</span> rekomendasi
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <form method="GET" action="{{ route('admin.rekomendasi.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Cari Siswa/Jurusan</label>
                <input type="text" name="search" value="{{ $search }}" 
                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="Nama siswa atau jurusan...">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Metode</label>
                <select name="metode" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="all" {{ $metode == 'all' ? 'selected' : '' }}>Semua Metode</option>
                    <option value="CF" {{ $metode == 'CF' ? 'selected' : '' }}>Collaborative Filtering</option>
                    <option value="CBF" {{ $metode == 'CBF' ? 'selected' : '' }}>Content-Based Filtering</option>
                    <option value="HYBRID" {{ $metode == 'HYBRID' ? 'selected' : '' }}>Hybrid</option>
                </select>
            </div>
            <div class="flex items-end space-x-2">
                <button type="submit" 
                        class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200 w-full">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>
                <a href="{{ route('admin.rekomendasi.index') }}" 
                   class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition duration-200">
                    <i class="fas fa-refresh"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Rekomendasi Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        @if($rekomendasi->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Siswa
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Jurusan
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Metode
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Skor
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Ranking
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Tanggal
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($rekomendasi as $item)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $item->siswa->nama_lengkap }}</div>
                                <div class="text-sm text-gray-500">{{ $item->siswa->asal_sekolah }}</div>
                                <div class="text-xs text-gray-400">{{ $item->siswa->user->email }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $item->jurusan->nama_jurusan }}</div>
                                <div class="text-sm text-gray-500">{{ $item->jurusan->kode_jurusan }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $methodColors = [
                                        'CF' => 'bg-blue-100 text-blue-800',
                                        'CBF' => 'bg-green-100 text-green-800', 
                                        'HYBRID' => 'bg-purple-100 text-purple-800'
                                    ];
                                    $methodLabels = [
                                        'CF' => 'Collaborative',
                                        'CBF' => 'Content-Based',
                                        'HYBRID' => 'Hybrid'
                                    ];
                                @endphp
                                <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $methodColors[$item->metode] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ $methodLabels[$item->metode] ?? $item->metode }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                        <div class="bg-blue-600 h-2 rounded-full" 
                                             style="width: {{ $item->skor * 100 }}%"></div>
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">
                                        {{ number_format($item->skor * 100, 1) }}%
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                    {{ $item->ranking <= 3 ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    #{{ $item->ranking }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div>{{ $item->created_at->format('d M Y') }}</div>
                                <div class="text-gray-400">{{ $item->created_at->format('H:i') }}</div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                {{ $rekomendasi->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-12">
                <div class="mx-auto h-24 w-24 text-gray-400 mb-4">
                    <i class="fas fa-chart-bar text-6xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Data Rekomendasi</h3>
                <p class="text-gray-500 mb-6">Data rekomendasi akan muncul setelah siswa melakukan tes.</p>
            </div>
        @endif
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-blue-100 p-3 rounded-lg mr-4">
                    <i class="fas fa-chart-line text-blue-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Total Rekomendasi</p>
                    <p class="text-2xl font-semibold text-gray-800">{{ $rekomendasi->total() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-green-100 p-3 rounded-lg mr-4">
                    <i class="fas fa-users text-green-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Siswa Unik</p>
                    <p class="text-2xl font-semibold text-gray-800">
                        {{ \App\Models\Rekomendasi::distinct('siswa_id')->count('siswa_id') }}
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-purple-100 p-3 rounded-lg mr-4">
                    <i class="fas fa-book text-purple-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Jurusan Direkomendasikan</p>
                    <p class="text-2xl font-semibold text-gray-800">
                        {{ \App\Models\Rekomendasi::distinct('jurusan_id')->count('jurusan_id') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection