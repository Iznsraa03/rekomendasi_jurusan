# Project structure overview
```
// Structure of documents
└── resources/
    └── views/
        └── admin/
            ├── dashboard.blade.php
            ├── jurusan/
            │   ├── create.blade.php
            │   ├── edit.blade.php
            │   ├── index.blade.php
            ├── rekomendasi/
            │   ├── index.blade.php
            ├── reports.blade.php
            ├── siswa/
            │   └── index.blade.php
        └── auth/
            ├── login.blade.php
            ├── register.blade.php
        └── dashboard.blade.php
        └── layouts/
            ├── app.blade.php
        └── rekomendasi/
            ├── export-pdf.blade.php
            ├── form.blade.php
            ├── hasil.blade.php
            ├── history.blade.php
        └── welcome.blade.php

```
###  Path: `/resources/views/admin/dashboard.blade.php`

```php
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
```
###  Path: `/resources/views/admin/jurusan/create.blade.php`

```php
@extends('layouts.app')

@section('title', 'Tambah Jurusan')

@section('content')
<div class="max-w-4xl mx-auto py-6 px-4">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Tambah Jurusan Baru</h1>
                <p class="text-gray-600">Tambahkan data jurusan baru ke sistem</p>
            </div>
            <div>
                <a href="{{ route('admin.jurusan.index') }}" 
                   class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('admin.jurusan.store') }}" method="POST" id="jurusanForm">
            @csrf

            <!-- Alert Messages -->
            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li class="text-sm">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Basic Information -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Dasar</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kode Jurusan *</label>
                        <input type="text" name="kode_jurusan" value="{{ old('kode_jurusan') }}" 
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Contoh: RPL" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Jurusan *</label>
                        <input type="text" name="nama_jurusan" value="{{ old('nama_jurusan') }}" 
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Contoh: Rekayasa Perangkat Lunak" required>
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi *</label>
                    <textarea name="deskripsi" rows="3" 
                              class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                              placeholder="Deskripsi lengkap tentang jurusan..." required>{{ old('deskripsi') }}</textarea>
                </div>
            </div>

            <!-- Mata Pelajaran Utama -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Mata Pelajaran Utama *</h3>
                    <button type="button" id="addMataPelajaran" 
                            class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">
                        <i class="fas fa-plus mr-1"></i>Tambah
                    </button>
                </div>
                <div id="mataPelajaranContainer">
                    <div class="flex items-center space-x-2 mb-2">
                        <input type="text" name="mata_pelajaran_utama[]" 
                               class="flex-1 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Nama mata pelajaran" required>
                        <button type="button" class="remove-field text-red-600 hover:text-red-800">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Prospek Kerja -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Prospek Kerja *</h3>
                    <button type="button" id="addProspekKerja" 
                            class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">
                        <i class="fas fa-plus mr-1"></i>Tambah
                    </button>
                </div>
                <div id="prospekKerjaContainer">
                    <div class="flex items-center space-x-2 mb-2">
                        <input type="text" name="prospek_kerja[]" 
                               class="flex-1 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Jenis pekerjaan" required>
                        <button type="button" class="remove-field text-red-600 hover:text-red-800">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Kriteria -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Kriteria Penerimaan</h3>
                
                <!-- Kriteria Minat -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kriteria Minat (Skala 1-5)</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Teknologi</label>
                            <input type="number" name="kriteria_minat[teknologi]" min="1" max="5" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   value="{{ old('kriteria_minat.teknologi', 3) }}" required>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Logika</label>
                            <input type="number" name="kriteria_minat[logika]" min="1" max="5" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   value="{{ old('kriteria_minat.logika', 3) }}" required>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Seni</label>
                            <input type="number" name="kriteria_minat[seni]" min="1" max="5" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   value="{{ old('kriteria_minat.seni', 3) }}" required>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Bisnis</label>
                            <input type="number" name="kriteria_minat[bisnis]" min="1" max="5" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   value="{{ old('kriteria_minat.bisnis', 3) }}" required>
                        </div>
                    </div>
                </div>

                <!-- Kriteria Nilai -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kriteria Nilai Minimum (0-100)</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Matematika</label>
                            <input type="number" name="kriteria_nilai[matematika]" min="0" max="100" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   value="{{ old('kriteria_nilai.matematika', 70) }}" required>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Bahasa Indonesia</label>
                            <input type="number" name="kriteria_nilai[bahasa_indonesia]" min="0" max="100" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   value="{{ old('kriteria_nilai.bahasa_indonesia', 70) }}" required>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Bahasa Inggris</label>
                            <input type="number" name="kriteria_nilai[bahasa_inggris]" min="0" max="100" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   value="{{ old('kriteria_nilai.bahasa_inggris', 65) }}" required>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">IPA</label>
                            <input type="number" name="kriteria_nilai[ipa]" min="0" max="100" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   value="{{ old('kriteria_nilai.ipa', 70) }}" required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tags -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Tags *</h3>
                    <button type="button" id="addTag" 
                            class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">
                        <i class="fas fa-plus mr-1"></i>Tambah
                    </button>
                </div>
                <div id="tagsContainer">
                    <div class="flex items-center space-x-2 mb-2">
                        <input type="text" name="tags[]" 
                               class="flex-1 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Contoh: teknologi, programming" required>
                        <button type="button" class="remove-field text-red-600 hover:text-red-800">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Status -->
            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="status" value="1" 
                           class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                           {{ old('status', true) ? 'checked' : '' }}>
                    <span class="ml-2 text-sm text-gray-700">Aktifkan jurusan ini</span>
                </label>
                <p class="text-xs text-gray-500 mt-1">Jurusan nonaktif tidak akan muncul dalam rekomendasi</p>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.jurusan.index') }}" 
                   class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition duration-200">
                    Batal
                </a>
                <button type="submit" 
                        class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-200 font-semibold">
                    <i class="fas fa-save mr-2"></i>Simpan Jurusan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Dynamic field management
    document.addEventListener('DOMContentLoaded', function() {
        // Add mata pelajaran field
        document.getElementById('addMataPelajaran').addEventListener('click', function() {
            const container = document.getElementById('mataPelajaranContainer');
            const div = document.createElement('div');
            div.className = 'flex items-center space-x-2 mb-2';
            div.innerHTML = `
                <input type="text" name="mata_pelajaran_utama[]" 
                       class="flex-1 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="Nama mata pelajaran" required>
                <button type="button" class="remove-field text-red-600 hover:text-red-800">
                    <i class="fas fa-times"></i>
                </button>
            `;
            container.appendChild(div);
        });

        // Add prospek kerja field
        document.getElementById('addProspekKerja').addEventListener('click', function() {
            const container = document.getElementById('prospekKerjaContainer');
            const div = document.createElement('div');
            div.className = 'flex items-center space-x-2 mb-2';
            div.innerHTML = `
                <input type="text" name="prospek_kerja[]" 
                       class="flex-1 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="Jenis pekerjaan" required>
                <button type="button" class="remove-field text-red-600 hover:text-red-800">
                    <i class="fas fa-times"></i>
                </button>
            `;
            container.appendChild(div);
        });

        // Add tag field
        document.getElementById('addTag').addEventListener('click', function() {
            const container = document.getElementById('tagsContainer');
            const div = document.createElement('div');
            div.className = 'flex items-center space-x-2 mb-2';
            div.innerHTML = `
                <input type="text" name="tags[]" 
                       class="flex-1 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="Contoh: teknologi, programming" required>
                <button type="button" class="remove-field text-red-600 hover:text-red-800">
                    <i class="fas fa-times"></i>
                </button>
            `;
            container.appendChild(div);
        });

        // Remove field
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-field') || 
                e.target.parentElement.classList.contains('remove-field')) {
                const button = e.target.classList.contains('remove-field') ? e.target : e.target.parentElement;
                button.parentElement.remove();
            }
        });

        // Form validation
        document.getElementById('jurusanForm').addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('input[required], textarea[required]');
            let valid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    valid = false;
                    field.classList.add('border-red-500');
                } else {
                    field.classList.remove('border-red-500');
                }
            });

            if (!valid) {
                e.preventDefault();
                alert('Harap lengkapi semua field yang wajib diisi.');
            }
        });
    });
</script>
@endpush
@endsection
```
###  Path: `/resources/views/admin/jurusan/edit.blade.php`

```php
@extends('layouts.app')

@section('title', 'Edit Jurusan')

@section('content')
<div class="max-w-4xl mx-auto py-6 px-4">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Edit Jurusan</h1>
                <p class="text-gray-600">Edit data jurusan {{ $jurusan->nama_jurusan }}</p>
            </div>
            <div>
                <a href="{{ route('admin.jurusan.index') }}" 
                   class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('admin.jurusan.update', $jurusan->id) }}" method="POST" id="jurusanForm">
            @csrf
            @method('PUT')

            <!-- Alert Messages -->
            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li class="text-sm">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Basic Information -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Dasar</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kode Jurusan *</label>
                        <input type="text" name="kode_jurusan" value="{{ old('kode_jurusan', $jurusan->kode_jurusan) }}" 
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Contoh: RPL" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Jurusan *</label>
                        <input type="text" name="nama_jurusan" value="{{ old('nama_jurusan', $jurusan->nama_jurusan) }}" 
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Contoh: Rekayasa Perangkat Lunak" required>
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi *</label>
                    <textarea name="deskripsi" rows="3" 
                              class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                              placeholder="Deskripsi lengkap tentang jurusan..." required>{{ old('deskripsi', $jurusan->deskripsi) }}</textarea>
                </div>
            </div>

            <!-- Mata Pelajaran Utama -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Mata Pelajaran Utama *</h3>
                    <button type="button" id="addMataPelajaran" 
                            class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">
                        <i class="fas fa-plus mr-1"></i>Tambah
                    </button>
                </div>
                <div id="mataPelajaranContainer">
                    @foreach(old('mata_pelajaran_utama', $jurusan->mata_pelajaran_utama ?? []) as $mapel)
                    <div class="flex items-center space-x-2 mb-2">
                        <input type="text" name="mata_pelajaran_utama[]" value="{{ $mapel }}" 
                               class="flex-1 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Nama mata pelajaran" required>
                        <button type="button" class="remove-field text-red-600 hover:text-red-800">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Prospek Kerja -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Prospek Kerja *</h3>
                    <button type="button" id="addProspekKerja" 
                            class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">
                        <i class="fas fa-plus mr-1"></i>Tambah
                    </button>
                </div>
                <div id="prospekKerjaContainer">
                    @foreach(old('prospek_kerja', $jurusan->prospek_kerja ?? []) as $prospek)
                    <div class="flex items-center space-x-2 mb-2">
                        <input type="text" name="prospek_kerja[]" value="{{ $prospek }}" 
                               class="flex-1 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Jenis pekerjaan" required>
                        <button type="button" class="remove-field text-red-600 hover:text-red-800">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Kriteria -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Kriteria Penerimaan</h3>
                
                <!-- Kriteria Minat -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kriteria Minat (Skala 1-5)</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @php
                            $kriteriaMinat = old('kriteria_minat', $jurusan->kriteria_minat ?? []);
                        @endphp
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Teknologi</label>
                            <input type="number" name="kriteria_minat[teknologi]" min="1" max="5" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   value="{{ $kriteriaMinat['teknologi'] ?? 3 }}" required>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Logika</label>
                            <input type="number" name="kriteria_minat[logika]" min="1" max="5" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   value="{{ $kriteriaMinat['logika'] ?? 3 }}" required>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Seni</label>
                            <input type="number" name="kriteria_minat[seni]" min="1" max="5" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   value="{{ $kriteriaMinat['seni'] ?? 3 }}" required>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Bisnis</label>
                            <input type="number" name="kriteria_minat[bisnis]" min="1" max="5" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   value="{{ $kriteriaMinat['bisnis'] ?? 3 }}" required>
                        </div>
                    </div>
                </div>

                <!-- Kriteria Nilai -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kriteria Nilai Minimum (0-100)</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @php
                            $kriteriaNilai = old('kriteria_nilai', $jurusan->kriteria_nilai ?? []);
                        @endphp
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Matematika</label>
                            <input type="number" name="kriteria_nilai[matematika]" min="0" max="100" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   value="{{ $kriteriaNilai['matematika'] ?? 70 }}" required>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Bahasa Indonesia</label>
                            <input type="number" name="kriteria_nilai[bahasa_indonesia]" min="0" max="100" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   value="{{ $kriteriaNilai['bahasa_indonesia'] ?? 70 }}" required>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Bahasa Inggris</label>
                            <input type="number" name="kriteria_nilai[bahasa_inggris]" min="0" max="100" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   value="{{ $kriteriaNilai['bahasa_inggris'] ?? 65 }}" required>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">IPA</label>
                            <input type="number" name="kriteria_nilai[ipa]" min="0" max="100" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   value="{{ $kriteriaNilai['ipa'] ?? 70 }}" required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tags -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Tags *</h3>
                    <button type="button" id="addTag" 
                            class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">
                        <i class="fas fa-plus mr-1"></i>Tambah
                    </button>
                </div>
                <div id="tagsContainer">
                    @foreach(old('tags', $jurusan->tags ?? []) as $tag)
                    <div class="flex items-center space-x-2 mb-2">
                        <input type="text" name="tags[]" value="{{ $tag }}" 
                               class="flex-1 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Contoh: teknologi, programming" required>
                        <button type="button" class="remove-field text-red-600 hover:text-red-800">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Status -->
            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="status" value="1" 
                           class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                           {{ old('status', $jurusan->status) ? 'checked' : '' }}>
                    <span class="ml-2 text-sm text-gray-700">Aktifkan jurusan ini</span>
                </label>
                <p class="text-xs text-gray-500 mt-1">Jurusan nonaktif tidak akan muncul dalam rekomendasi</p>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.jurusan.index') }}" 
                   class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition duration-200">
                    Batal
                </a>
                <button type="submit" 
                        class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-200 font-semibold">
                    <i class="fas fa-save mr-2"></i>Update Jurusan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Dynamic field management
    document.addEventListener('DOMContentLoaded', function() {
        // Add mata pelajaran field
        document.getElementById('addMataPelajaran').addEventListener('click', function() {
            const container = document.getElementById('mataPelajaranContainer');
            const div = document.createElement('div');
            div.className = 'flex items-center space-x-2 mb-2';
            div.innerHTML = `
                <input type="text" name="mata_pelajaran_utama[]" 
                       class="flex-1 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="Nama mata pelajaran" required>
                <button type="button" class="remove-field text-red-600 hover:text-red-800">
                    <i class="fas fa-times"></i>
                </button>
            `;
            container.appendChild(div);
        });

        // Add prospek kerja field
        document.getElementById('addProspekKerja').addEventListener('click', function() {
            const container = document.getElementById('prospekKerjaContainer');
            const div = document.createElement('div');
            div.className = 'flex items-center space-x-2 mb-2';
            div.innerHTML = `
                <input type="text" name="prospek_kerja[]" 
                       class="flex-1 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="Jenis pekerjaan" required>
                <button type="button" class="remove-field text-red-600 hover:text-red-800">
                    <i class="fas fa-times"></i>
                </button>
            `;
            container.appendChild(div);
        });

        // Add tag field
        document.getElementById('addTag').addEventListener('click', function() {
            const container = document.getElementById('tagsContainer');
            const div = document.createElement('div');
            div.className = 'flex items-center space-x-2 mb-2';
            div.innerHTML = `
                <input type="text" name="tags[]" 
                       class="flex-1 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="Contoh: teknologi, programming" required>
                <button type="button" class="remove-field text-red-600 hover:text-red-800">
                    <i class="fas fa-times"></i>
                </button>
            `;
            container.appendChild(div);
        });

        // Remove field
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-field') || 
                e.target.parentElement.classList.contains('remove-field')) {
                const button = e.target.classList.contains('remove-field') ? e.target : e.target.parentElement;
                const parent = button.parentElement;
                if (parent.parentElement.children.length > 1) {
                    parent.remove();
                }
            }
        });
    });
</script>
@endpush
@endsection
```
###  Path: `/resources/views/admin/jurusan/index.blade.php`

```php
@extends('layouts.app')

@section('title', 'Kelola Jurusan')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Kelola Data Jurusan</h1>
                <p class="text-gray-600">Manajemen data jurusan SMKN 1 Toraja Utara</p>
            </div>
            <div class="mt-4 lg:mt-0">
                <a href="{{ route('admin.jurusan.create') }}" 
                   class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                    <i class="fas fa-plus mr-2"></i>Tambah Jurusan
                </a>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <form method="GET" action="{{ route('admin.jurusan.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Cari Jurusan</label>
                <input type="text" name="search" value="{{ $search }}" 
                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="Nama atau kode jurusan...">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Status</option>
                    <option value="1" {{ $status === '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ $status === '0' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="flex items-end space-x-2">
                <button type="submit" 
                        class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200 w-full">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>
                <a href="{{ route('admin.jurusan.index') }}" 
                   class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition duration-200">
                    <i class="fas fa-refresh"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Jurusan Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        @if($jurusan->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Kode
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Nama Jurusan
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Total Rekomendasi
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Dibuat
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($jurusan as $item)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-medium text-gray-900">{{ $item->kode_jurusan }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $item->nama_jurusan }}</div>
                                <div class="text-sm text-gray-500 truncate max-w-xs">{{ Str::limit($item->deskripsi, 50) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $item->status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $item->status ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-900">{{ $item->rekomendasis_count }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $item->created_at->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <a href="{{ route('admin.jurusan.edit', $item->id) }}" 
                                       class="text-blue-600 hover:text-blue-900">
                                        <i class="fas fa-edit mr-1"></i>Edit
                                    </a>
                                    <form action="{{ route('admin.jurusan.toggle-status', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" 
                                                class="text-{{ $item->status ? 'yellow' : 'green' }}-600 hover:text-{{ $item->status ? 'yellow' : 'green' }}-900">
                                            <i class="fas fa-{{ $item->status ? 'pause' : 'play' }} mr-1"></i>
                                            {{ $item->status ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.jurusan.destroy', $item->id) }}" method="POST" 
                                          onsubmit="return confirm('Hapus jurusan ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">
                                            <i class="fas fa-trash mr-1"></i>Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                {{ $jurusan->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-12">
                <div class="mx-auto h-24 w-24 text-gray-400 mb-4">
                    <i class="fas fa-book text-6xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Data Jurusan</h3>
                <p class="text-gray-500 mb-6">Mulai dengan menambahkan jurusan pertama Anda.</p>
                <a href="{{ route('admin.jurusan.create') }}" 
                   class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-200 font-semibold">
                    <i class="fas fa-plus mr-2"></i>Tambah Jurusan Pertama
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
```
###  Path: `/resources/views/admin/rekomendasi/index.blade.php`

```php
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
```
###  Path: `/resources/views/admin/reports.blade.php`

```php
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
```
###  Path: `/resources/views/admin/siswa/index.blade.php`

```php
@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Data Siswa</h1>
                <p class="text-gray-600">Manajemen data siswa terdaftar</p>
            </div>
            <div class="mt-4 lg:mt-0">
                <form method="GET" action="{{ route('admin.siswa.index') }}" class="flex space-x-2">
                    <input type="text" name="search" value="{{ $search }}" 
                           class="border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Cari siswa...">
                    <button type="submit" 
                            class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                        <i class="fas fa-search mr-2"></i>Cari
                    </button>
                    <a href="{{ route('admin.siswa.index') }}" 
                       class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition duration-200">
                        <i class="fas fa-refresh"></i>
                    </a>
                </form>
            </div>
        </div>
    </div>

    <!-- Siswa Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        @if($siswa->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Nama Siswa
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                NISN
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Asal Sekolah
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Jenis Kelamin
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Total Tes
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Bergabung
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($siswa as $item)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $item->nama_lengkap }}</div>
                                <div class="text-sm text-gray-500">{{ $item->user->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-900">{{ $item->nisn }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-gray-900">{{ $item->asal_sekolah }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-900">{{ $item->jenis_kelamin }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                    {{ $item->rekomendasis->count() }} tes
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $item->created_at->format('d M Y') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                {{ $siswa->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-12">
                <div class="mx-auto h-24 w-24 text-gray-400 mb-4">
                    <i class="fas fa-users text-6xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Data Siswa</h3>
                <p class="text-gray-500 mb-6">Siswa yang mendaftar akan muncul di sini.</p>
            </div>
        @endif
    </div>
</div>
@endsection
```
###  Path: `/resources/views/auth/login.blade.php`

```php
@extends('layouts.app')

@section('title', 'Login Siswa')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div>
            <div class="mx-auto h-12 w-12 bg-blue-500 rounded-full flex items-center justify-center">
                <i class="fas fa-graduation-cap text-white text-xl"></i>
            </div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                Login ke Sistem
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                SMKN 1 Toraja Utara - Sistem Rekomendasi Jurusan
            </p>
        </div>
        
        <form class="mt-8 space-y-6" action="{{ route('login') }}" method="POST">
            @csrf
            
            <!-- Alert Messages -->
            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li class="text-sm">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white p-6 rounded-lg shadow">
                <div class="space-y-4">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input id="email" name="email" type="email" required 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                               placeholder="Masukkan email" value="{{ old('email') }}">
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <input id="password" name="password" type="password" required 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                               placeholder="Masukkan password">
                    </div>
                </div>
            </div>

            <div>
                <button type="submit" 
                        class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <i class="fas fa-sign-in-alt text-blue-300"></i>
                    </span>
                    Login
                </button>
            </div>

            <div class="text-center">
                <p class="text-sm text-gray-600">
                    Belum punya akun? 
                    <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-500">
                        Daftar di sini
                    </a>
                </p>
            </div>

            <!-- Demo Accounts -->
            <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <h4 class="text-sm font-medium text-yellow-800 mb-2">Akun Demo:</h4>
                <div class="space-y-1 text-xs text-yellow-700">
                    <p><strong>Admin:</strong> admin@smkn1toraja.sch.id / password123</p>
                    <p><strong>Siswa:</strong> budi@example.com / password123</p>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
```
###  Path: `/resources/views/auth/register.blade.php`

```php
@extends('layouts.app')

@section('title', 'Registrasi Siswa')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div>
            <div class="mx-auto h-12 w-12 bg-blue-500 rounded-full flex items-center justify-center">
                <i class="fas fa-user-graduate text-white text-xl"></i>
            </div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                Daftar Akun Siswa
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                SMKN 1 Toraja Utara
            </p>
        </div>
        
        <form class="mt-8 space-y-6" action="{{ route('register') }}" method="POST">
            @csrf
            
            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li class="text-sm">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Data Pribadi</h3>
                
                <div class="space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                        <input id="name" name="name" type="text" required 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                               placeholder="Masukkan nama lengkap" value="{{ old('name') }}">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input id="email" name="email" type="email" required 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                               placeholder="Masukkan email" value="{{ old('email') }}">
                    </div>

                    <div>
                        <label for="nisn" class="block text-sm font-medium text-gray-700">NISN</label>
                        <input id="nisn" name="nisn" type="text" required 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                               placeholder="Masukkan NISN" value="{{ old('nisn') }}">
                    </div>

                    <div>
                        <label for="asal_sekolah" class="block text-sm font-medium text-gray-700">Asal Sekolah</label>
                        <input id="asal_sekolah" name="asal_sekolah" type="text" required 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                               placeholder="Masukkan asal sekolah" value="{{ old('asal_sekolah') }}">
                    </div>

                    <div>
                        <label for="jenis_kelamin" class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" required 
                                class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm">
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div>
                        <label for="no_hp" class="block text-sm font-medium text-gray-700">Nomor HP</label>
                        <input id="no_hp" name="no_hp" type="text" required 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                               placeholder="Masukkan nomor HP" value="{{ old('no_hp') }}">
                    </div>
                </div>
            </div>

            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Data Akun</h3>
                
                <div class="space-y-4">
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <input id="password" name="password" type="password" required 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                               placeholder="Masukkan password">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                               placeholder="Konfirmasi password">
                    </div>
                </div>
            </div>

            <div>
                <button type="submit" 
                        class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <i class="fas fa-user-plus text-blue-300"></i>
                    </span>
                    Daftar Sekarang
                </button>
            </div>

            <div class="text-center">
                <p class="text-sm text-gray-600">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-500">
                        Login di sini
                    </a>
                </p>
            </div>
        </form>
    </div>
</div>
@endsection
```
###  Path: `/resources/views/dashboard.blade.php`

```php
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
```
###  Path: `/resources/views/layouts/app.blade.php`

```php
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SMKN 1 Toraja Utara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @stack('styles')
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('dashboard') }}" class="text-xl font-bold">
                        <i class="fas fa-graduation-cap mr-2"></i>
                        SMKN 1 Toraja Utara
                    </a>
                </div>
                
                <div class="flex items-center space-x-4">
                    @auth
                        <!-- Di dalam navigation, bagian untuk admin -->
@if(auth()->user()->is_admin)
    <div class="relative group">
        <button class="flex items-center space-x-2 hover:text-blue-200">
            <i class="fas fa-cogs"></i>
            <span>Admin</span>
            <i class="fas fa-chevron-down text-xs"></i>
        </button>
        <div class="absolute left-0 mt-2 w-48 bg-white rounded-md shadow-lg py-2 text-gray-800 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 hover:bg-gray-100">
                <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
            </a>
            <a href="{{ route('admin.jurusan.index') }}" class="block px-4 py-2 hover:bg-gray-100">
                <i class="fas fa-book mr-2"></i>Kelola Jurusan
            </a>
            <a href="{{ route('admin.siswa.index') }}" class="block px-4 py-2 hover:bg-gray-100">
                <i class="fas fa-users mr-2"></i>Data Siswa
            </a>
            <a href="{{ route('admin.rekomendasi.index') }}" class="block px-4 py-2 hover:bg-gray-100">
                <i class="fas fa-chart-bar mr-2"></i>Rekomendasi
            </a>
            <a href="{{ route('admin.reports') }}" class="block px-4 py-2 hover:bg-gray-100">
                <i class="fas fa-chart-pie mr-2"></i>Laporan
            </a>
        </div>
    </div>
@else
    <!-- Menu untuk siswa -->
    <a href="{{ route('dashboard') }}" class="hover:text-blue-200">
        <i class="fas fa-home mr-1"></i>Dashboard
    </a>
    <a href="{{ route('rekomendasi.form') }}" class="hover:text-blue-200">
        <i class="fas fa-clipboard-list mr-1"></i>Tes Minat
    </a>
    <a href="{{ route('rekomendasi.history') }}" class="hover:text-blue-200">
        <i class="fas fa-history mr-1"></i>Riwayat
    </a>
@endif
                        
                        <div class="relative group">
                            <button class="flex items-center space-x-2 hover:text-blue-200">
                                <i class="fas fa-user-circle"></i>
                                <span>{{ auth()->user()->name }}</span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            <div class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-2 text-gray-800 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 hover:bg-gray-100">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-blue-200">Login</a>
                        <a href="{{ route('register') }}" class="bg-blue-500 px-4 py-2 rounded hover:bg-blue-400">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h3 class="text-lg font-semibold mb-4">SMKN 1 Toraja Utara</h3>
            <p class="text-gray-400">Sistem Rekomendasi Jurusan Berbasis Collaborative Filtering dan Content-Based Filtering</p>
            <div class="mt-4 text-gray-400">
                <p>&copy; 2024 SMKN 1 Toraja Utara. All rights reserved.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
```
###  Path: `/resources/views/rekomendasi/export-pdf.blade.php`

```php
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekomendasi Jurusan - {{ $siswa->nama_lengkap }}</title>
    <style>
        @page {
            margin: 20px;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            line-height: 1.4;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #3B82F6;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #1F2937;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            color: #6B7280;
            margin: 5px 0;
        }
        .student-info {
            background: #F3F4F6;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .section {
            margin-bottom: 25px;
        }
        .section-title {
            background: #3B82F6;
            color: white;
            padding: 8px 12px;
            border-radius: 3px;
            font-size: 16px;
            margin-bottom: 10px;
        }
        .recommendation-item {
            margin-bottom: 15px;
            padding: 12px;
            border-left: 4px solid #3B82F6;
            background: #F8FAFC;
        }
        .ranking {
            font-weight: bold;
            color: #3B82F6;
            font-size: 16px;
        }
        .jurusan-name {
            font-weight: bold;
            color: #1F2937;
            font-size: 14px;
        }
        .score {
            background: #10B981;
            color: white;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 12px;
            float: right;
        }
        .description {
            color: #6B7280;
            font-size: 12px;
            margin: 5px 0;
        }
        .reason {
            color: #3B82F6;
            font-size: 12px;
            font-style: italic;
        }
        .mata-pelajaran {
            margin-top: 8px;
        }
        .mata-pelajaran span {
            background: #E5E7EB;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            margin-right: 5px;
            display: inline-block;
            margin-bottom: 3px;
        }
        .comparison-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        .comparison-table th,
        .comparison-table td {
            border: 1px solid #D1D5DB;
            padding: 6px;
            text-align: left;
        }
        .comparison-table th {
            background: #F3F4F6;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #E5E7EB;
            color: #6B7280;
            font-size: 10px;
        }
        .method-badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        .cf-badge { background: #DBEAFE; color: #1E40AF; }
        .cbf-badge { background: #D1FAE5; color: #065F46; }
        .hybrid-badge { background: #EDE9FE; color: #5B21B6; }
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>HASIL REKOMENDASI JURUSAN</h1>
        <p>Sistem Rekomendasi Jurusan - SMKN 1 Toraja Utara</p>
        <p>Dicetak pada: {{ $tanggal }} pukul {{ $waktu }}</p>
    </div>

    <!-- Student Information -->
    <div class="student-info">
        <table width="100%">
            <tr>
                <td width="50%"><strong>Nama Siswa:</strong> {{ $siswa->nama_lengkap }}</td>
                <td width="50%"><strong>NISN:</strong> {{ $siswa->nisn }}</td>
            </tr>
            <tr>
                <td><strong>Asal Sekolah:</strong> {{ $siswa->asal_sekolah }}</td>
                <td><strong>Jenis Kelamin:</strong> {{ $siswa->jenis_kelamin }}</td>
            </tr>
            <tr>
                <td><strong>No. HP:</strong> {{ $siswa->no_hp }}</td>
                <td><strong>Email:</strong> {{ auth()->user()->email }}</td>
            </tr>
        </table>
    </div>

    <!-- Hybrid Recommendations -->
    <div class="section">
        <div class="section-title">
            REKOMENDASI HYBRID (TERBAIK) - Kombinasi CF + CBF
        </div>
        
        @foreach($hybridRekomendasi as $rekomendasi)
        <div class="recommendation-item">
            <div style="display: flex; justify-content: between; align-items: center; margin-bottom: 8px;">
                <div>
                    <span class="ranking">#{{ $rekomendasi->ranking }}</span>
                    <span class="jurusan-name">{{ $rekomendasi->jurusan->nama_jurusan }} ({{ $rekomendasi->jurusan->kode_jurusan }})</span>
                </div>
                <span class="score">{{ number_format($rekomendasi->skor * 100, 1) }}% Match</span>
            </div>
            
            <div class="description">
                {{ $rekomendasi->jurusan->deskripsi }}
            </div>
            
            <div class="reason">
                <strong>Alasan:</strong> {{ $rekomendasi->alasan }}
            </div>
            
            <div class="mata-pelajaran">
                <strong>Mata Pelajaran Utama:</strong><br>
                @foreach($rekomendasi->jurusan->mata_pelajaran_utama as $mapel)
                <span>{{ $mapel }}</span>
                @endforeach
            </div>
            
            @if($rekomendasi->jurusan->prospek_kerja)
            <div class="mata-pelajaran" style="margin-top: 5px;">
                <strong>Prospek Kerja:</strong><br>
                @foreach(array_slice($rekomendasi->jurusan->prospek_kerja, 0, 3) as $prospek)
                <span>{{ $prospek }}</span>
                @endforeach
            </div>
            @endif
        </div>
        @endforeach
    </div>

    <!-- Comparison Section -->
    <div class="section">
        <div class="section-title">
            PERBANDINGAN METODE REKOMENDASI
        </div>
        
        <table class="comparison-table">
            <thead>
                <tr>
                    <th width="5%">Rank</th>
                    <th width="35%">Jurusan</th>
                    <th width="15%">Hybrid</th>
                    <th width="15%">CF</th>
                    <th width="15%">CBF</th>
                    <th width="15%">Metode Terbaik</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $allJurusan = collect();
                    
                    // Collect all unique jurusan from all methods
                    foreach ($hybridRekomendasi as $rec) {
                        $allJurusan->put($rec->jurusan_id, [
                            'jurusan' => $rec->jurusan,
                            'hybrid' => $rec->skor,
                            'cf' => 0,
                            'cbf' => 0
                        ]);
                    }
                    
                    // Add CF scores
                    foreach ($cfRekomendasi as $rec) {
                        if ($allJurusan->has($rec->jurusan_id)) {
                            $allJurusan[$rec->jurusan_id]['cf'] = $rec->skor;
                        }
                    }
                    
                    // Add CBF scores
                    foreach ($cbfRekomendasi as $rec) {
                        if ($allJurusan->has($rec->jurusan_id)) {
                            $allJurusan[$rec->jurusan_id]['cbf'] = $rec->skor;
                        }
                    }
                @endphp
                
                @foreach($allJurusan as $jurusanData)
                @php
                    $scores = [
                        'hybrid' => $jurusanData['hybrid'],
                        'cf' => $jurusanData['cf'],
                        'cbf' => $jurusanData['cbf']
                    ];
                    $bestMethod = array_search(max($scores), $scores);
                    $methodColors = [
                        'hybrid' => 'hybrid-badge',
                        'cf' => 'cf-badge',
                        'cbf' => 'cbf-badge'
                    ];
                    $methodLabels = [
                        'hybrid' => 'HYBRID',
                        'cf' => 'CF',
                        'cbf' => 'CBF'
                    ];
                @endphp
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td>{{ $jurusanData['jurusan']->nama_jurusan }}</td>
                    <td style="text-align: center;">{{ number_format($jurusanData['hybrid'] * 100, 1) }}%</td>
                    <td style="text-align: center;">{{ number_format($jurusanData['cf'] * 100, 1) }}%</td>
                    <td style="text-align: center;">{{ number_format($jurusanData['cbf'] * 100, 1) }}%</td>
                    <td style="text-align: center;">
                        <span class="method-badge {{ $methodColors[$bestMethod] }}">
                            {{ $methodLabels[$bestMethod] }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Method Details -->
    <div class="page-break"></div>
    
    <!-- CF Recommendations -->
    <div class="section">
        <div class="section-title">
            COLLABORATIVE FILTERING (CF) RECOMMENDATIONS
        </div>
        <p style="font-size: 12px; color: #6B7280; margin-bottom: 10px;">
            Berbasis similaritas dengan pengguna lain yang memiliki profil serupa
        </p>
        
        @foreach($cfRekomendasi as $rekomendasi)
        <div class="recommendation-item" style="border-left-color: #3B82F6;">
            <div style="display: flex; justify-content: between; align-items: center; margin-bottom: 5px;">
                <div>
                    <span class="ranking">#{{ $rekomendasi->ranking }}</span>
                    <span class="jurusan-name">{{ $rekomendasi->jurusan->nama_jurusan }}</span>
                </div>
                <span class="score" style="background: #3B82F6;">{{ number_format($rekomendasi->skor * 100, 1) }}%</span>
            </div>
            <div class="reason" style="font-size: 11px;">
                {{ $rekomendasi->alasan }}
            </div>
        </div>
        @endforeach
    </div>

    <!-- CBF Recommendations -->
    <div class="section">
        <div class="section-title">
            CONTENT-BASED FILTERING (CBF) RECOMMENDATIONS
        </div>
        <p style="font-size: 12px; color: #6B7280; margin-bottom: 10px;">
            Berbasis kecocokan profil individu dengan karakteristik jurusan
        </p>
        
        @foreach($cbfRekomendasi as $rekomendasi)
        <div class="recommendation-item" style="border-left-color: #10B981;">
            <div style="display: flex; justify-content: between; align-items: center; margin-bottom: 5px;">
                <div>
                    <span class="ranking">#{{ $rekomendasi->ranking }}</span>
                    <span class="jurusan-name">{{ $rekomendasi->jurusan->nama_jurusan }}</span>
                </div>
                <span class="score" style="background: #10B981;">{{ number_format($rekomendasi->skor * 100, 1) }}%</span>
            </div>
            <div class="reason" style="font-size: 11px;">
                {{ $rekomendasi->alasan }}
            </div>
        </div>
        @endforeach
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Dokumen ini dicetak secara otomatis dari Sistem Rekomendasi Jurusan SMKN 1 Toraja Utara</p>
        <p>Hasil rekomendasi bersifat sebagai panduan dan pertimbangan dalam memilih jurusan</p>
        <p>© {{ date('Y') }} SMKN 1 Toraja Utara - All Rights Reserved</p>
    </div>
</body>
</html>
```
###  Path: `/resources/views/rekomendasi/form.blade.php`

```php
@extends('layouts.app')

@section('title', 'Tes Minat & Bakat')

@section('content')
<div class="max-w-6xl mx-auto py-6 px-4">
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Tes Minat & Bakat</h1>
            <p class="text-gray-600">Isi form berikut untuk mendapatkan rekomendasi jurusan yang sesuai dengan minat, bakat, dan kemampuan Anda.</p>
        </div>

        <form action="{{ route('rekomendasi.proses') }}" method="POST" id="tesForm">
            @csrf

            <!-- Section 1: Nilai Akademik -->
            <div class="mb-8 p-6 border-2 border-blue-100 rounded-lg">
                <h2 class="text-xl font-semibold text-blue-800 mb-4 flex items-center">
                    <i class="fas fa-book mr-3"></i>Nilai Akademik
                </h2>
                <p class="text-gray-600 mb-4">Masukkan nilai rata-rata rapor semester akhir (skala 0-100)</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Matematika</label>
                        <input type="number" name="nilai_akademik[matematika]" min="0" max="100" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Bahasa Indonesia</label>
                        <input type="number" name="nilai_akademik[bahasa_indonesia]" min="0" max="100" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Bahasa Inggris</label>
                        <input type="number" name="nilai_akademik[bahasa_inggris]" min="0" max="100" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">IPA</label>
                        <input type="number" name="nilai_akademik[ipa]" min="0" max="100" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               required>
                    </div>
                </div>
            </div>

            <!-- Section 2: Minat & Bakat -->
            <div class="mb-8 p-6 border-2 border-green-100 rounded-lg">
                <h2 class="text-xl font-semibold text-green-800 mb-4 flex items-center">
                    <i class="fas fa-heart mr-3"></i>Minat & Bakat
                </h2>
                <p class="text-gray-600 mb-4">Beri penilaian untuk setiap bidang minat (1 = Sangat Tidak Suka, 5 = Sangat Suka)</p>
                
                <div class="space-y-4">
                    @php
                        $minatOptions = [
                            'teknologi' => ['Teknologi & Komputer', 'fas fa-laptop-code'],
                            'logika' => ['Berpikir Logis & Analitis', 'fas fa-calculator'],
                            'seni' => ['Seni & Kreativitas', 'fas fa-palette'],
                            'bisnis' => ['Bisnis & Entrepreneurship', 'fas fa-chart-line'],
                            'sosial' => ['Sosial & Komunikasi', 'fas fa-users']
                        ];
                    @endphp
                    
                    @foreach($minatOptions as $key => $minat)
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <label class="block text-sm font-medium text-gray-700 mb-2 items-center">
                            <i class="{{ $minat[1] }} mr-2 text-green-600"></i>{{ $minat[0] }}
                        </label>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">Sangat Tidak Suka</span>
                            <div class="flex space-x-2">
                                @for($i = 1; $i <= 5; $i++)
                                <label class="inline-flex items-center">
                                    <input type="radio" name="minat_bakat[{{ $key }}]" value="{{ $i }}" 
                                           class="h-5 w-5 text-green-600 focus:ring-green-500" required>
                                    <span class="ml-1 text-sm">{{ $i }}</span>
                                </label>
                                @endfor
                            </div>
                            <span class="text-sm text-gray-500">Sangat Suka</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Section 3: Preferensi Jurusan -->
            <div class="mb-8 p-6 border-2 border-purple-100 rounded-lg">
                <h2 class="text-xl font-semibold text-purple-800 mb-4 flex items-center">
                    <i class="fas fa-star mr-3"></i>Preferensi Jurusan
                </h2>
                <p class="text-gray-600 mb-4">Pilih bidang jurusan yang paling menarik perhatian Anda (bisa lebih dari satu)</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @php
                        $preferensiOptions = [
                            'teknologi' => 'Teknologi & IT',
                            'rekayasa' => 'Rekayasa & Teknik',
                            'bisnis' => 'Bisnis & Manajemen',
                            'seni' => 'Seni & Kreatif',
                            'sosial' => 'Sosial & Humaniora',
                            'kesehatan' => 'Kesehatan',
                            'pertanian' => 'Pertanian & Perkebunan',
                            'kelautan' => 'Kelautan & Perikanan'
                        ];
                    @endphp
                    
                    @foreach($preferensiOptions as $key => $label)
                    <label class="flex items-center p-3 border border-gray-300 rounded-lg hover:bg-purple-50 cursor-pointer">
                        <input type="checkbox" name="preferensi_jurusan[{{ $key }}]" value="3" 
                               class="h-4 w-4 text-purple-600 focus:ring-purple-500">
                        <span class="ml-3 text-sm font-medium text-gray-700">{{ $label }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            <!-- Section 4: Tes Minat -->
            <div class="mb-8 p-6 border-2 border-orange-100 rounded-lg">
                <h2 class="text-xl font-semibold text-orange-800 mb-4 flex items-center">
                    <i class="fas fa-clipboard-list mr-3"></i>Tes Minat
                </h2>
                <p class="text-gray-600 mb-4">Jawab pertanyaan berikut sesuai dengan diri Anda (1 = Sangat Tidak Setuju, 5 = Sangat Setuju)</p>
                
                <div class="space-y-6">
                    @php
                        $questions = [
                            'problem_solving' => ['Saya senang memecahkan masalah yang rumit dan menantang', 'fas fa-puzzle-piece'],
                            'tech_interest' => ['Saya tertarik dengan perkembangan teknologi terbaru', 'fas fa-microchip'],
                            'creative_work' => ['Saya suka membuat karya seni atau desain yang kreatif', 'fas fa-paint-brush'],
                            'business_mind' => ['Saya memiliki jiwa wirausaha dan senang berbisnis', 'fas fa-store'],
                            'social_skill' => ['Saya senang berinteraksi dan bekerja sama dengan banyak orang', 'fas fa-handshake'],
                            'analysis' => ['Saya teliti dalam menganalisis data dan informasi', 'fas fa-chart-bar'],
                            'leadership' => ['Saya percaya diri memimpin dan mengorganisir kegiatan', 'fas fa-flag'],
                            'detail_work' => ['Saya perhatian terhadap detail dalam mengerjakan sesuatu', 'fas fa-search']
                        ];
                    @endphp
                    
                    @foreach($questions as $key => $question)
                    <div class="bg-white p-4 border border-gray-200 rounded-lg">
                        <p class="text-sm font-medium text-gray-700 mb-3 flex items-center">
                            <i class="{{ $question[1] }} mr-2 text-orange-600"></i>{{ $question[0] }}
                        </p>
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-gray-500">Sangat TS</span>
                            <div class="flex space-x-1">
                                @for($i = 1; $i <= 5; $i++)
                                <label class="inline-flex items-center">
                                    <input type="radio" name="jawaban_tes_minat[{{ $key }}]" value="{{ $i }}" 
                                           class="h-4 w-4 text-orange-600 focus:ring-orange-500" required>
                                    <span class="ml-1 text-xs">{{ $i }}</span>
                                </label>
                                @endfor
                            </div>
                            <span class="text-xs text-gray-500">Sangat S</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Submit Button -->
            <div class="text-center">
                <button type="submit" 
                        class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition duration-200 font-semibold text-lg">
                    <i class="fas fa-paper-plane mr-2"></i>Dapatkan Rekomendasi
                </button>
                <p class="text-gray-500 text-sm mt-2">Proses mungkin membutuhkan waktu beberapa detik</p>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('tesForm').addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';
    });

    // Add validation feedback
    const inputs = document.querySelectorAll('input[required]');
    inputs.forEach(input => {
        input.addEventListener('invalid', function() {
            this.classList.add('border-red-500');
        });
        input.addEventListener('input', function() {
            if (this.checkValidity()) {
                this.classList.remove('border-red-500');
                this.classList.add('border-green-500');
            }
        });
    });
</script>
@endpush
@endsection
```
###  Path: `/resources/views/rekomendasi/hasil.blade.php`

```php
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
```
###  Path: `/resources/views/rekomendasi/history.blade.php`

```php
@extends('layouts.app')

@section('title', 'Riwayat Rekomendasi')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Riwayat Tes & Rekomendasi</h1>
                <p class="text-gray-600">Lihat semua hasil tes rekomendasi jurusan yang telah Anda ikuti</p>
            </div>
            <div class="mt-4 lg:mt-0 flex space-x-3">
                <a href="{{ route('rekomendasi.form') }}" 
                   class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                    <i class="fas fa-plus mr-2"></i>Tes Baru
                </a>
                @if($riwayat->count() > 0)
                <form action="{{ route('rekomendasi.history.clear') }}" method="POST" 
                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus semua riwayat?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition duration-200">
                        <i class="fas fa-trash mr-2"></i>Hapus Semua
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-blue-100 p-3 rounded-lg mr-4">
                    <i class="fas fa-clipboard-list text-blue-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Total Tes</p>
                    <p class="text-2xl font-semibold text-gray-800">{{ $statistik['total_tes'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-green-100 p-3 rounded-lg mr-4">
                    <i class="fas fa-calendar-day text-green-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Tes Hari Ini</p>
                    <p class="text-2xl font-semibold text-gray-800">{{ $statistik['tes_hari_ini'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-purple-100 p-3 rounded-lg mr-4">
                    <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Rata-rata Skor</p>
                    <p class="text-2xl font-semibold text-gray-800">
                        {{ number_format($statistik['rata_rata_skor'] * 100, 1) }}%
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-orange-100 p-3 rounded-lg mr-4">
                    <i class="fas fa-trophy text-orange-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Tes Terbanyak</p>
                    <p class="text-lg font-semibold text-gray-800">
                        @if($statistik['jurusan_terpopuler'])
                            {{ $statistik['jurusan_terpopuler']->total }}x
                        @else
                            0x
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Monthly Test Chart -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Aktivitas Tes Bulanan</h3>
            <div class="h-64">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>

        <!-- Method Distribution Chart -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Distribusi Metode</h3>
            <div class="h-64">
                <canvas id="methodChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Filter Riwayat</h3>
        <form method="GET" action="{{ route('rekomendasi.history') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Metode</label>
                <select name="metode" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="all" {{ $metode == 'all' ? 'selected' : '' }}>Semua Metode</option>
                    <option value="CF" {{ $metode == 'CF' ? 'selected' : '' }}>Collaborative Filtering</option>
                    <option value="CBF" {{ $metode == 'CBF' ? 'selected' : '' }}>Content-Based Filtering</option>
                    <option value="HYBRID" {{ $metode == 'HYBRID' ? 'selected' : '' }}>Hybrid</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
                <input type="date" name="tanggal" value="{{ $tanggal }}" 
                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Cari Jurusan</label>
                <input type="text" name="search" value="{{ $search }}" 
                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="Nama atau kode jurusan...">
            </div>
            <div class="flex items-end space-x-2">
                <button type="submit" 
                        class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200 w-full">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>
                <a href="{{ route('rekomendasi.history') }}" 
                   class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition duration-200">
                    <i class="fas fa-refresh"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- History Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        @if($riwayat->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Tanggal Tes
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
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($riwayat as $item)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    {{ $item->created_at->format('d M Y') }}
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ $item->created_at->format('H:i') }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $item->jurusan->nama_jurusan }}
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ $item->jurusan->kode_jurusan }}
                                </div>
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
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <a href="{{ route('rekomendasi.hasil') }}?ref={{ $item->id }}" 
                                       class="text-blue-600 hover:text-blue-900">
                                        <i class="fas fa-eye mr-1"></i>Lihat
                                    </a>
                                    <form action="{{ route('rekomendasi.history.delete', $item->id) }}" method="POST" 
                                          onsubmit="return confirm('Hapus riwayat ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">
                                            <i class="fas fa-trash mr-1"></i>Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                {{ $riwayat->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-12">
                <div class="mx-auto h-24 w-24 text-gray-400 mb-4">
                    <i class="fas fa-history text-6xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Riwayat Tes</h3>
                <p class="text-gray-500 mb-6">Anda belum melakukan tes rekomendasi jurusan.</p>
                <a href="{{ route('rekomendasi.form') }}" 
                   class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-200 font-semibold">
                    <i class="fas fa-plus mr-2"></i>Lakukan Tes Pertama
                </a>
            </div>
        @endif
    </div>

    <!-- Top Jurusan Section -->
    @if($chartData['top_jurusan']->count() > 0)
    <div class="bg-white rounded-lg shadow-md p-6 mt-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Jurusan Paling Sering Direkomendasikan</h3>
        <div class="space-y-3">
            @foreach($chartData['top_jurusan'] as $item)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div class="flex items-center">
                    <div class="bg-blue-100 text-blue-800 w-8 h-8 rounded-full flex items-center justify-center mr-3 font-semibold">
                        {{ $loop->iteration }}
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-800">{{ $item->jurusan->nama_jurusan }}</h4>
                        <p class="text-sm text-gray-600">{{ $item->jurusan->kode_jurusan }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm font-medium text-gray-800">{{ $item->count }}x direkomendasikan</p>
                    <p class="text-sm text-gray-600">Rata-rata skor: {{ number_format($item->avg_skor * 100, 1) }}%</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Monthly Test Chart
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        const monthlyData = @json($chartData['monthly']);
        
        // Fill in missing months with 0
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const monthlyValues = months.map((month, index) => monthlyData[index + 1] || 0);

        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: months,
                datasets: [{
                    label: 'Jumlah Tes',
                    data: monthlyValues,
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

        // Method Distribution Chart
        const methodCtx = document.getElementById('methodChart').getContext('2d');
        const methodData = @json($chartData['methods']);
        
        const methodLabels = {
            'CF': 'Collaborative Filtering',
            'CBF': 'Content-Based Filtering', 
            'HYBRID': 'Hybrid'
        };

        const chartData = {
            labels: Object.keys(methodData).map(key => methodLabels[key] || key),
            datasets: [{
                data: Object.values(methodData),
                backgroundColor: [
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(16, 185, 129, 0.8)',
                    'rgba(139, 92, 246, 0.8)'
                ],
                borderWidth: 1
            }]
        };

        new Chart(methodCtx, {
            type: 'doughnut',
            data: chartData,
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
```
###  Path: `/resources/views/welcome.blade.php`

```php
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Rekomendasi Jurusan - SMKN 1 Toraja Utara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-3">
                    <div class="bg-blue-600 text-white p-2 rounded-lg">
                        <i class="fas fa-graduation-cap text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">SMKN 1 Toraja Utara</h1>
                        <p class="text-sm text-gray-600">Sistem Rekomendasi Jurusan</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600 font-medium">Login</a>
                    <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200 font-medium">
                        Daftar Sekarang
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold text-gray-800 mb-6">
                Temukan Jurusan yang 
                <span class="text-blue-600">Tepat</span> 
                untuk Masa Depanmu
            </h1>
            <p class="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
                Sistem rekomendasi jurusan SMKN 1 Toraja Utara membantu Anda menemukan jurusan yang paling sesuai 
                dengan minat, bakat, dan kemampuan akademik menggunakan teknologi AI modern.
            </p>
            
            <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                <a href="{{ route('register') }}" 
                   class="bg-blue-600 text-white px-8 py-4 rounded-lg hover:bg-blue-700 transition duration-200 font-semibold text-lg">
                    <i class="fas fa-rocket mr-2"></i>Mulai Sekarang
                </a>
                <a href="#features" 
                   class="bg-white text-blue-600 px-8 py-4 rounded-lg hover:bg-gray-50 transition duration-200 font-semibold text-lg border border-blue-600">
                    <i class="fas fa-info-circle mr-2"></i>Pelajari Lebih Lanjut
                </a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Mengapa Memilih Sistem Kami?</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="text-center p-6">
                    <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-brain text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">AI Recommendation</h3>
                    <p class="text-gray-600">
                        Menggunakan algoritma Collaborative Filtering dan Content-Based Filtering 
                        untuk rekomendasi yang akurat dan personal.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="text-center p-6">
                    <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-chart-line text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Analisis Komprehensif</h3>
                    <p class="text-gray-600">
                        Menganalisis minat, bakat, nilai akademik, dan preferensi untuk memberikan 
                        rekomendasi yang holistik.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="text-center p-6">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-user-graduate text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Hasil Terpercaya</h3>
                    <p class="text-gray-600">
                        Ribuan siswa telah berhasil menemukan jurusan yang tepat melalui sistem 
                        rekomendasi kami.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Cara Kerja Sistem</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="text-center p-6">
                    <div class="bg-blue-500 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 font-bold text-lg">
                        1
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Registrasi</h3>
                    <p class="text-gray-600 text-sm">Daftar akun dan lengkapi profil siswa</p>
                </div>

                <div class="text-center p-6">
                    <div class="bg-blue-500 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 font-bold text-lg">
                        2
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Tes Minat</h3>
                    <p class="text-gray-600 text-sm">Isi tes minat, bakat, dan nilai akademik</p>
                </div>

                <div class="text-center p-6">
                    <div class="bg-blue-500 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 font-bold text-lg">
                        3
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Analisis AI</h3>
                    <p class="text-gray-600 text-sm">Sistem menganalisis data dengan algoritma canggih</p>
                </div>

                <div class="text-center p-6">
                    <div class="bg-blue-500 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 font-bold text-lg">
                        4
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Hasil Rekomendasi</h3>
                    <p class="text-gray-600 text-sm">Dapatkan rekomendasi jurusan terbaik untuk Anda</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Available Majors -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Jurusan yang Tersedia</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $jurusans = [
                        ['RPL', 'Rekayasa Perangkat Lunak', 'bg-blue-500', 'fas fa-laptop-code'],
                        ['TKJ', 'Teknik Komputer & Jaringan', 'bg-green-500', 'fas fa-network-wired'],
                        ['AKL', 'Akuntansi & Keuangan', 'bg-purple-500', 'fas fa-calculator'],
                        ['TBG', 'Tata Boga', 'bg-red-500', 'fas fa-utensils'],
                        ['BDP', 'Bisnis Daring & Pemasaran', 'bg-orange-500', 'fas fa-chart-line'],
                        ['PH', 'Perhotelan', 'bg-pink-500', 'fas fa-hotel'],
                        ['TPTU', 'Teknik Pengolahan Ternak', 'bg-indigo-500', 'fas fa-egg']
                    ];
                @endphp
                
                @foreach($jurusans as $jurusan)
                <div class="bg-white rounded-lg shadow-md p-6 text-center border border-gray-200">
                    <div class="{{ $jurusan[2] }} w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="{{ $jurusan[3] }} text-white text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $jurusan[0] }}</h3>
                    <p class="text-gray-600 text-sm">{{ $jurusan[1] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-blue-600">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">
                Siap Menemukan Jurusan Terbaik Anda?
            </h2>
            <p class="text-blue-100 text-xl mb-8">
                Bergabunglah dengan ribuan siswa yang telah berhasil menentukan jurusan 
                melalui sistem rekomendasi kami.
            </p>
            <a href="{{ route('register') }}" 
               class="bg-white text-blue-600 px-8 py-4 rounded-lg hover:bg-gray-100 transition duration-200 font-semibold text-lg inline-block">
                <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang - Gratis!
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <div class="flex items-center justify-center mb-4">
                <div class="bg-blue-500 p-2 rounded-lg mr-3">
                    <i class="fas fa-graduation-cap text-white text-xl"></i>
                </div>
                <h3 class="text-xl font-bold">SMKN 1 Toraja Utara</h3>
            </div>
            <p class="text-gray-400 mb-4">Sistem Rekomendasi Jurusan Berbasis AI</p>
            <div class="text-gray-400 text-sm">
                <p>Jl. Pendidikan No. 123, Toraja Utara, Sulawesi Selatan</p>
                <p>Email: info@smkn1toraja.sch.id | Telp: (0421) 12345</p>
                <p class="mt-4">&copy; 2024 SMKN 1 Toraja Utara. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
```
```
// Structure of documents
└── app/
    └── Console/
        ├── Commands/
        │   └── CheckRegistration.php
    └── Http/
        ├── Controllers/
        │   ├── AdminController.php
        │   ├── AuthController.php
        │   ├── Controller.php
        │   ├── DashboardController.php
        │   ├── RekomendasiController.php
        ├── Kernel.php
        ├── Middleware/
        │   └── AdminMiddleware.php
    └── Models/
        ├── Jurusan.php
        ├── Rekomendasi.php
        ├── Siswa.php
        ├── User.php
    └── Providers/
        ├── AppServiceProvider.php
    └── Services/
        └── BaseRecommendationService.php
        └── CollaborativeFilteringService.php
        └── ContentBasedFilteringService.php
        └── HybridRecommendationService.php

```
###  Path: `/app/Console/Commands/CheckRegistration.php`

```php
<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Siswa;
use Illuminate\Console\Command;

class CheckRegistration extends Command
{
    protected $signature = 'check:registration';
    protected $description = 'Check user registration and siswa data';

    public function handle()
    {
        $users = User::with('siswa')->get();

        $this->info('Total Users: ' . $users->count());
        
        $tableData = [];
        foreach ($users as $user) {
            $tableData[] = [
                'User ID' => $user->id,
                'Name' => $user->name,
                'Email' => $user->email,
                'Is Admin' => $user->is_admin ? 'Yes' : 'No',
                'Has Siswa' => $user->siswa ? 'Yes' : 'No',
                'Siswa ID' => $user->siswa ? $user->siswa->id : 'NULL',
                'Siswa Name' => $user->siswa ? $user->siswa->nama_lengkap : 'NULL'
            ];
        }

        $this->table([
            'User ID', 'Name', 'Email', 'Is Admin', 'Has Siswa', 'Siswa ID', 'Siswa Name'
        ], $tableData);

        // Check for users without siswa
        $usersWithoutSiswa = User::whereDoesntHave('siswa')->where('is_admin', false)->get();
        
        if ($usersWithoutSiswa->count() > 0) {
            $this->error('Found ' . $usersWithoutSiswa->count() . ' users without siswa data:');
            foreach ($usersWithoutSiswa as $user) {
                $this->line("- {$user->name} ({$user->email})");
            }
            
            if ($this->confirm('Fix missing siswa data?')) {
                $this->fixMissingSiswa($usersWithoutSiswa);
            }
        }
    }

    private function fixMissingSiswa($users)
    {
        foreach ($users as $user) {
            try {
                Siswa::create([
                    'user_id' => $user->id,
                    'nama_lengkap' => $user->name,
                    'nisn' => 'TEMP_' . $user->id,
                    'asal_sekolah' => 'Belum diisi',
                    'jenis_kelamin' => 'Laki-laki',
                    'no_hp' => '08123456789',
                    'nilai_akademik' => [],
                    'minat_bakat' => [],
                    'jawaban_tes_minat' => [],
                    'preferensi_jurusan' => []
                ]);
                $this->info("Fixed siswa data for user: {$user->name}");
            } catch (\Exception $e) {
                $this->error("Failed to fix user {$user->name}: " . $e->getMessage());
            }
        }
    }
}
```
###  Path: `/app/Http/Controllers/AdminController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Siswa;
use App\Models\Jurusan;
use App\Models\Rekomendasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    private function checkAdmin()
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            abort(403, 'Unauthorized access.');
        }
    }

    public function dashboard()
    {
        $this->checkAdmin();
        $stats = [
            'total_siswa' => Siswa::count(),
            'total_jurusan' => Jurusan::where('status', true)->count(),
            'total_rekomendasi' => Rekomendasi::count(),
            'siswa_baru' => Siswa::whereDate('created_at', today())->count()
        ];

        $topJurusan = Jurusan::withCount('rekomendasis')
            ->orderBy('rekomendasis_count', 'desc')
            ->limit(5)
            ->get();

        $recentSiswa = Siswa::with(['user', 'rekomendasis'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'topJurusan', 'recentSiswa'));
    }

    public function siswaIndex(Request $request)
    {
        $search = $request->get('search');

        $query = Siswa::with(['user', 'rekomendasis']);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%")
                  ->orWhere('asal_sekolah', 'like', "%{$search}%");
            });
        }

        $siswa = $query->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.siswa.index', compact('siswa', 'search'));
    }

    public function jurusanIndex(Request $request)
    {
        $this->checkAdmin();
        $search = $request->get('search');
        $status = $request->get('status');

        $query = Jurusan::withCount('rekomendasis');

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_jurusan', 'like', "%{$search}%")
                  ->orWhere('kode_jurusan', 'like', "%{$search}%");
            });
        }

        if ($status !== null) {
            $query->where('status', $status);
        }

        $jurusan = $query->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.jurusan.index', compact('jurusan', 'search', 'status'));
    }

    public function jurusanCreate()
    {
        return view('admin.jurusan.create');
    }

    public function jurusanStore(Request $request)
    {
        $this->checkAdmin();
        $validator = Validator::make($request->all(), [
            'kode_jurusan' => 'required|unique:jurusans,kode_jurusan',
            'nama_jurusan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'mata_pelajaran_utama' => 'required|array|min:1',
            'mata_pelajaran_utama.*' => 'required|string',
            'prospek_kerja' => 'required|array|min:1',
            'prospek_kerja.*' => 'required|string',
            'kriteria_minat' => 'required|array',
            'kriteria_nilai' => 'required|array',
            'tags' => 'required|array|min:1',
            'tags.*' => 'required|string',
            'status' => 'required|boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            Jurusan::create([
                'kode_jurusan' => $request->kode_jurusan,
                'nama_jurusan' => $request->nama_jurusan,
                'deskripsi' => $request->deskripsi,
                'mata_pelajaran_utama' => $request->mata_pelajaran_utama,
                'prospek_kerja' => $request->prospek_kerja,
                'kriteria_minat' => $request->kriteria_minat,
                'kriteria_nilai' => $request->kriteria_nilai,
                'tags' => $request->tags,
                'status' => $request->status
            ]);

            return redirect()->route('admin.jurusan.index')
                ->with('success', 'Jurusan berhasil ditambahkan.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function jurusanEdit(Jurusan $jurusan)
    {
        return view('admin.jurusan.edit', compact('jurusan'));
    }

    public function jurusanUpdate(Request $request, Jurusan $jurusan)
    {
        $this->checkAdmin();
        $validator = Validator::make($request->all(), [
            'kode_jurusan' => 'required|unique:jurusans,kode_jurusan,' . $jurusan->id,
            'nama_jurusan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'mata_pelajaran_utama' => 'required|array|min:1',
            'mata_pelajaran_utama.*' => 'required|string',
            'prospek_kerja' => 'required|array|min:1',
            'prospek_kerja.*' => 'required|string',
            'kriteria_minat' => 'required|array',
            'kriteria_nilai' => 'required|array',
            'tags' => 'required|array|min:1',
            'tags.*' => 'required|string',
            'status' => 'required|boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $jurusan->update([
                'kode_jurusan' => $request->kode_jurusan,
                'nama_jurusan' => $request->nama_jurusan,
                'deskripsi' => $request->deskripsi,
                'mata_pelajaran_utama' => $request->mata_pelajaran_utama,
                'prospek_kerja' => $request->prospek_kerja,
                'kriteria_minat' => $request->kriteria_minat,
                'kriteria_nilai' => $request->kriteria_nilai,
                'tags' => $request->tags,
                'status' => $request->status
            ]);

            return redirect()->route('admin.jurusan.index')
                ->with('success', 'Jurusan berhasil diperbarui.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function jurusanDestroy(Jurusan $jurusan)
    {
        $this->checkAdmin();
        try {
            // Cek apakah jurusan memiliki rekomendasi
            if ($jurusan->rekomendasis()->count() > 0) {
                return redirect()->back()
                    ->with('error', 'Tidak dapat menghapus jurusan yang sudah memiliki rekomendasi.');
            }

            $jurusan->delete();

            return redirect()->route('admin.jurusan.index')
                ->with('success', 'Jurusan berhasil dihapus.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function jurusanToggleStatus(Jurusan $jurusan)
    {
        $this->checkAdmin();
        try {
            $jurusan->update([
                'status' => !$jurusan->status
            ]);

            $status = $jurusan->status ? 'diaktifkan' : 'dinonaktifkan';
            return redirect()->back()
                ->with('success', "Jurusan berhasil {$status}.");

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function rekomendasiIndex(Request $request)
    {
        $this->checkAdmin();
        $search = $request->get('search');
        $metode = $request->get('metode');

        $query = Rekomendasi::with(['siswa.user', 'jurusan']);

        if ($search) {
            $query->whereHas('siswa', function($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%");
            })->orWhereHas('jurusan', function($q) use ($search) {
                $q->where('nama_jurusan', 'like', "%{$search}%");
            });
        }

        if ($metode && $metode !== 'all') {
            $query->where('metode', $metode);
        }

        $rekomendasi = $query->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.rekomendasi.index', compact('rekomendasi', 'search', 'metode'));
    }

    public function reports()
    {
        $this->checkAdmin();
        $jurusanStats = Jurusan::withCount('rekomendasis')
            ->orderBy('rekomendasis_count', 'desc')
            ->get();

        $monthlyData = Rekomendasi::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as total'),
                DB::raw('COUNT(DISTINCT siswa_id) as unique_siswa')
            )
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->get();

        $methodStats = Rekomendasi::select('metode')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('metode')
            ->get();

        return view('admin.reports', compact('jurusanStats', 'monthlyData', 'methodStats'));
    }
}
```
###  Path: `/app/Http/Controllers/AuthController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $credentials = $request->only('email', 'password');

        // Debug: Cek apakah user ada
        $user = User::where('email', $credentials['email'])->first();
        
        if (!$user) {
            Log::error('Login failed: User not found', ['email' => $credentials['email']]);
            return redirect()->back()->with('error', 'Email tidak ditemukan.')->withInput();
        }

        // Debug: Cek password
        if (!Hash::check($credentials['password'], $user->password)) {
            Log::error('Login failed: Password mismatch', ['email' => $credentials['email']]);
            return redirect()->back()->with('error', 'Password salah.')->withInput();
        }

        // Debug: Cek attempt login
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            Log::info('Login successful', ['user_id' => $user->id, 'email' => $user->email]);
            return redirect()->intended('/dashboard')->with('success', 'Login berhasil! Selamat datang kembali.');
        }

        Log::error('Login failed: Auth attempt failed', ['email' => $credentials['email']]);
        return redirect()->back()->with('error', 'Login gagal. Silakan coba lagi.')->withInput();
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
        'nisn' => 'required|string|unique:siswas,nisn',
        'asal_sekolah' => 'required|string|max:255',
        'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
        'no_hp' => 'required|string|max:15'
    ]);

    if ($validator->fails()) {
        \Log::error('Validation failed', ['errors' => $validator->errors()->toArray()]);
        return redirect()->back()->withErrors($validator)->withInput();
    }

    try {
        \DB::beginTransaction();

        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => false,
        ]);

        \Log::info('User created', ['user_id' => $user->id, 'email' => $user->email]);

        // Create siswa profile
        $siswa = Siswa::create([
            'user_id' => $user->id,
            'nama_lengkap' => $request->name,
            'nisn' => $request->nisn,
            'asal_sekolah' => $request->asal_sekolah,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_hp' => $request->no_hp,
            // Default values untuk field JSON
            'nilai_akademik' => [],
            'minat_bakat' => [],
            'jawaban_tes_minat' => [],
            'preferensi_jurusan' => []
        ]);

        \Log::info('Siswa created', ['siswa_id' => $siswa->id, 'user_id' => $user->id]);

        \DB::commit();

        // Login user
        Auth::login($user);

        \Log::info('Registration completed successfully');

        return redirect()->route('dashboard')->with('success', 'Registrasi berhasil! Selamat datang di sistem rekomendasi jurusan.');

    } catch (\Exception $e) {
        \DB::rollBack();
        \Log::error('Registration failed', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return redirect()->back()
            ->with('error', 'Terjadi kesalahan saat registrasi: ' . $e->getMessage())
            ->withInput();
    }
}

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logout berhasil.');
    }
}
```
###  Path: `/app/Http/Controllers/Controller.php`

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}
```
###  Path: `/app/Http/Controllers/DashboardController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Jurusan;
use App\Models\Rekomendasi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $siswa = $user->siswa;
        
        if ($user->is_admin) {
            return $this->adminDashboard();
        }
        
        return $this->studentDashboard($siswa);
    }

    private function adminDashboard()
    {
        $stats = [
            'total_siswa' => Siswa::count(),
            'total_jurusan' => Jurusan::where('status', true)->count(),
            'total_rekomendasi' => Rekomendasi::count(),
            'siswa_baru' => Siswa::whereDate('created_at', today())->count()
        ];

        $topJurusan = Jurusan::withCount('rekomendasis')
            ->orderBy('rekomendasis_count', 'desc')
            ->limit(5)
            ->get();

        $recentSiswa = Siswa::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'topJurusan', 'recentSiswa'));
    }

    private function studentDashboard($siswa)
    {
        $rekomendasiTerbaru = null;
        $totalTes = 0;

        if ($siswa) {
            $rekomendasiTerbaru = Rekomendasi::with('jurusan')
                ->where('siswa_id', $siswa->id)
                ->orderBy('created_at', 'desc')
                ->first();

            $totalTes = Rekomendasi::where('siswa_id', $siswa->id)->count();
        }
        
        return view('dashboard', compact('siswa', 'rekomendasiTerbaru', 'totalTes'));
    }
}
```
###  Path: `/app/Http/Controllers/RekomendasiController.php`

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use App\Models\Siswa;
use App\Models\Jurusan;
use App\Models\Rekomendasi;
use App\Services\CollaborativeFilteringService;
use App\Services\ContentBasedFilteringService;
use App\Services\HybridRecommendationService;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

class RekomendasiController extends Controller
{
    protected $cfService;
    protected $cbfService;
    protected $hybridService;

    public function __construct()
    {
        $this->cfService = new CollaborativeFilteringService();
        $this->cbfService = new ContentBasedFilteringService();
        $this->hybridService = new HybridRecommendationService();
    }

    public function showForm()
    {
        $siswa = auth()->user()->siswa;
        $jurusanList = Jurusan::where('status', true)->get();
        
        return view('rekomendasi.form', compact('siswa', 'jurusanList'));
    }

    public function processRecommendation(Request $request)
    {
        $request->validate([
            'nilai_akademik.matematika' => 'required|numeric|min:0|max:100',
            'nilai_akademik.bahasa_indonesia' => 'required|numeric|min:0|max:100',
            'nilai_akademik.bahasa_inggris' => 'required|numeric|min:0|max:100',
            'nilai_akademik.ipa' => 'required|numeric|min:0|max:100',
            'minat_bakat.teknologi' => 'required|numeric|min:1|max:5',
            'minat_bakat.logika' => 'required|numeric|min:1|max:5',
            'minat_bakat.seni' => 'required|numeric|min:1|max:5',
            'minat_bakat.bisnis' => 'required|numeric|min:1|max:5',
            'minat_bakat.sosial' => 'required|numeric|min:1|max:5',
            'preferensi_jurusan' => 'required|array|min:1',
            'jawaban_tes_minat' => 'required|array'
        ]);

        try {
            $user = auth()->user();
            $siswa = $user->siswa;

            if (!$siswa) {
                return redirect()->back()->with('error', 'Profil siswa tidak ditemukan.');
            }

            // Update data siswa
            $siswa->update([
                'nilai_akademik' => $request->nilai_akademik,
                'minat_bakat' => $request->minat_bakat,
                'jawaban_tes_minat' => $request->jawaban_tes_minat,
                'preferensi_jurusan' => $request->preferensi_jurusan
            ]);

            // Hapus rekomendasi lama
            Rekomendasi::where('siswa_id', $siswa->id)->delete();

            // Generate rekomendasi dengan semua metode
            $this->generateCFRecommendations($siswa);
            $this->generateCBFRecommendations($siswa);
            $this->generateHybridRecommendations($siswa);

            return redirect()->route('rekomendasi.hasil')->with('success', 'Rekomendasi berhasil dihasilkan!');

        } catch (\Exception $e) {
            Log::error('Error processing recommendation: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan dalam memproses rekomendasi.');
        }
    }

    private function generateCFRecommendations($siswa)
    {
        $recommendations = $this->cfService->getRecommendations($siswa->id, 10);
        
        foreach ($recommendations as $rec) {
            Rekomendasi::create([
                'siswa_id' => $siswa->id,
                'jurusan_id' => $rec['jurusan']->id,
                'metode' => 'CF',
                'skor' => $rec['skor'],
                'ranking' => $rec['ranking'],
                'alasan' => $rec['alasan']
            ]);
        }
    }

    private function generateCBFRecommendations($siswa)
    {
        $recommendations = $this->cbfService->getRecommendations($siswa->id, 10);
        
        foreach ($recommendations as $rec) {
            Rekomendasi::create([
                'siswa_id' => $siswa->id,
                'jurusan_id' => $rec['jurusan']->id,
                'metode' => 'CBF',
                'skor' => $rec['skor'],
                'ranking' => $rec['ranking'],
                'alasan' => $rec['alasan']
            ]);
        }
    }

    private function generateHybridRecommendations($siswa)
    {
        $recommendations = $this->hybridService->getRecommendations($siswa->id, 10);
        
        foreach ($recommendations as $rec) {
            Rekomendasi::create([
                'siswa_id' => $siswa->id,
                'jurusan_id' => $rec['jurusan']->id,
                'metode' => 'HYBRID',
                'skor' => $rec['skor'],
                'ranking' => $rec['ranking'],
                'alasan' => $rec['alasan']
            ]);
        }
    }

    public function showResult()
    {
        $siswa = auth()->user()->siswa;
        
        if (!$siswa) {
            return redirect()->route('rekomendasi.form')->with('error', 'Silakan lengkapi data diri terlebih dahulu.');
        }
        
        $cfRekomendasi = Rekomendasi::with('jurusan')
            ->where('siswa_id', $siswa->id)
            ->where('metode', 'CF')
            ->orderBy('ranking')
            ->limit(5)
            ->get();

        $cbfRekomendasi = Rekomendasi::with('jurusan')
            ->where('siswa_id', $siswa->id)
            ->where('metode', 'CBF')
            ->orderBy('ranking')
            ->limit(5)
            ->get();

        $hybridRekomendasi = Rekomendasi::with('jurusan')
            ->where('siswa_id', $siswa->id)
            ->where('metode', 'HYBRID')
            ->orderBy('ranking')
            ->limit(5)
            ->get();

        if ($cfRekomendasi->isEmpty() && $cbfRekomendasi->isEmpty() && $hybridRekomendasi->isEmpty()) {
            return redirect()->route('rekomendasi.form')->with('info', 'Silakan isi form tes terlebih dahulu.');
        }

        return view('rekomendasi.hasil', compact('cfRekomendasi', 'cbfRekomendasi', 'hybridRekomendasi', 'siswa'));
    }

    public function history(Request $request)
    {
        try {
            $siswa = auth()->user()->siswa;
            
            if (!$siswa) {
                return redirect()->route('rekomendasi.form')->with('error', 'Silakan lengkapi profil siswa terlebih dahulu.');
            }

            // Get filter parameters
            $metode = $request->get('metode');
            $tanggal = $request->get('tanggal');
            $search = $request->get('search');

            // Base query
            $query = Rekomendasi::with('jurusan')
                ->where('siswa_id', $siswa->id);

            // Apply filters
            if ($metode && $metode !== 'all') {
                $query->where('metode', $metode);
            }

            if ($tanggal) {
                $query->whereDate('created_at', $tanggal);
            }

            if ($search) {
                $query->whereHas('jurusan', function($q) use ($search) {
                    $q->where('nama_jurusan', 'like', "%{$search}%")
                      ->orWhere('kode_jurusan', 'like', "%{$search}%");
                });
            }

            // Get paginated results
            $riwayat = $query->orderBy('created_at', 'desc')
                ->paginate(10)
                ->withQueryString();

            // Statistics for dashboard
            $statistik = [
                'total_tes' => Rekomendasi::where('siswa_id', $siswa->id)->count(),
                'tes_hari_ini' => Rekomendasi::where('siswa_id', $siswa->id)
                    ->whereDate('created_at', today())->count(),
                'rata_rata_skor' => Rekomendasi::where('siswa_id', $siswa->id)
                    ->avg('skor'),
                'jurusan_terpopuler' => Rekomendasi::where('siswa_id', $siswa->id)
                    ->select('jurusan_id')
                    ->selectRaw('COUNT(*) as total')
                    ->groupBy('jurusan_id')
                    ->orderBy('total', 'desc')
                    ->first()
            ];

            // Chart data for history
            $chartData = $this->getChartData($siswa->id);

            return view('rekomendasi.history', compact(
                'riwayat', 
                'statistik', 
                'chartData',
                'metode',
                'tanggal',
                'search'
            ));

        } catch (\Exception $e) {
            Log::error('Error accessing history: ' . $e->getMessage());
            return redirect()->route('dashboard')->with('error', 'Terjadi kesalahan saat mengakses riwayat.');
        }
    }

    private function getChartData($siswaId)
    {
        // Data for monthly test count
        $monthlyData = Rekomendasi::where('siswa_id', $siswaId)
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('count', 'month')
            ->toArray();

        // Data for method distribution
        $methodData = Rekomendasi::where('siswa_id', $siswaId)
            ->selectRaw('metode, COUNT(*) as count')
            ->groupBy('metode')
            ->get()
            ->pluck('count', 'metode')
            ->toArray();

        // Data for top jurusan
        $topJurusan = Rekomendasi::with('jurusan')
            ->where('siswa_id', $siswaId)
            ->selectRaw('jurusan_id, COUNT(*) as count, AVG(skor) as avg_skor')
            ->groupBy('jurusan_id')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();

        return [
            'monthly' => $monthlyData,
            'methods' => $methodData,
            'top_jurusan' => $topJurusan
        ];
    }

    public function deleteHistory($id)
    {
        try {
            $rekomendasi = Rekomendasi::where('id', $id)
                ->where('siswa_id', auth()->user()->siswa->id)
                ->firstOrFail();

            $rekomendasi->delete();

            return redirect()->route('rekomendasi.history')
                ->with('success', 'Riwayat tes berhasil dihapus.');

        } catch (\Exception $e) {
            Log::error('Error deleting history: ' . $e->getMessage());
            return redirect()->route('rekomendasi.history')
                ->with('error', 'Gagal menghapus riwayat tes.');
        }
    }

    public function clearAllHistory()
    {
        try {
            $siswa = auth()->user()->siswa;
            
            Rekomendasi::where('siswa_id', $siswa->id)->delete();

            return redirect()->route('rekomendasi.history')
                ->with('success', 'Semua riwayat tes berhasil dihapus.');

        } catch (\Exception $e) {
            Log::error('Error clearing all history: ' . $e->getMessage());
            return redirect()->route('rekomendasi.history')
                ->with('error', 'Gagal menghapus semua riwayat tes.');
        }
    }

    public function exportPDF()
    {
        try {
            $siswa = auth()->user()->siswa;
            
            if (!$siswa) {
                return redirect()->back()->with('error', 'Data siswa tidak ditemukan.');
            }
            
            // Get all recommendations for PDF
            $hybridRekomendasi = Rekomendasi::with('jurusan')
                ->where('siswa_id', $siswa->id)
                ->where('metode', 'HYBRID')
                ->orderBy('ranking')
                ->get();

            $cfRekomendasi = Rekomendasi::with('jurusan')
                ->where('siswa_id', $siswa->id)
                ->where('metode', 'CF')
                ->orderBy('ranking')
                ->limit(5)
                ->get();

            $cbfRekomendasi = Rekomendasi::with('jurusan')
                ->where('siswa_id', $siswa->id)
                ->where('metode', 'CBF')
                ->orderBy('ranking')
                ->limit(5)
                ->get();

            if ($hybridRekomendasi->isEmpty()) {
                return redirect()->back()->with('error', 'Tidak ada data rekomendasi untuk diexport.');
            }

            $data = [
                'siswa' => $siswa,
                'hybridRekomendasi' => $hybridRekomendasi,
                'cfRekomendasi' => $cfRekomendasi,
                'cbfRekomendasi' => $cbfRekomendasi,
                'tanggal' => now()->format('d F Y'),
                'waktu' => now()->format('H:i:s')
            ];

            $pdf = Pdf::loadView('rekomendasi.export-pdf', $data);
            
            // Set paper size and orientation
            $pdf->setPaper('A4', 'portrait');
            
            // Set options for better rendering
            $pdf->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'sans-serif'
            ]);

            return $pdf->download('rekomendasi-jurusan-' . $siswa->nama_lengkap . '.pdf');

        } catch (\Exception $e) {
            Log::error('Error exporting PDF: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan dalam mengeksport PDF: ' . $e->getMessage());
        }
    }
}
```
###  Path: `/app/Http/Kernel.php`

```php
<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * Global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array<int, class-string|string>
     */
    protected $middleware = [
        // Laravel default middleware
        \Illuminate\Foundation\Http\Middleware\CheckForMaintenanceMode::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        \App\Http\Middleware\TrimStrings::class,
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
        \App\Http\Middleware\TrustProxies::class,
    ];

    /**
     * The application's route middleware groups.
     *
     * @var array<string, array<int, class-string|string>>
     */
    protected $middlewareGroups = [
        'web' => [
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],

        'api' => [
            'throttle:api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],
    ];

    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array<string, class-string|string>
     */
    protected $routeMiddleware = [
        'auth' => \App\Http\Middleware\Authenticate::class,
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
        'signed' => \Illuminate\Routing\Middleware\ValidateSignature::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
        'admin' => \App\Http\Middleware\AdminMiddleware::class,
    ];
}
```
###  Path: `/app/Http/Middleware/AdminMiddleware.php`

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
```
###  Path: `/app/Models/Jurusan.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_jurusan',
        'nama_jurusan',
        'deskripsi',
        'mata_pelajaran_utama',
        'prospek_kerja',
        'kriteria_minat',
        'kriteria_nilai',
        'tags',
        'status'
    ];

    protected $casts = [
        'mata_pelajaran_utama' => 'array',
        'prospek_kerja' => 'array',
        'kriteria_minat' => 'array',
        'kriteria_nilai' => 'array',
        'tags' => 'array',
        'status' => 'boolean'
    ];

    public function rekomendasis()
    {
        return $this->hasMany(Rekomendasi::class);
    }

    public function getTotalRekomendasiAttribute()
    {
        return $this->rekomendasis()->count();
    }
}
```
###  Path: `/app/Models/Rekomendasi.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rekomendasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'siswa_id',
        'jurusan_id',
        'metode',
        'skor',
        'ranking',
        'alasan'
    ];

    protected $casts = [
        'skor' => 'decimal:3'
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function getSkorPersenAttribute()
    {
        return round($this->skor * 100, 1);
    }

    
}
```
###  Path: `/app/Models/Siswa.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'nisn',
        'asal_sekolah',
        'jenis_kelamin',
        'no_hp',
        'nilai_akademik',
        'minat_bakat',
        'jawaban_tes_minat',
        'preferensi_jurusan'
    ];

    protected $casts = [
        'nilai_akademik' => 'array',
        'minat_bakat' => 'array',
        'jawaban_tes_minat' => 'array',
        'preferensi_jurusan' => 'array'
    ];

    // Relationship dengan User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship dengan Rekomendasi
    public function rekomendasis()
    {
        return $this->hasMany(Rekomendasi::class);
    }

    // Method helper
    public function getRataRataNilaiAttribute()
    {
        $nilai = $this->nilai_akademik ?? [];
        return count($nilai) > 0 ? array_sum($nilai) / count($nilai) : 0;
    }

    public function getTotalTesAttribute()
    {
        return $this->rekomendasis()->count();
    }
}
```
###  Path: `/app/Models/User.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'avatar'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    // Relationship dengan Siswa
    public function siswa()
    {
        return $this->hasOne(Siswa::class);
    }

    public function isAdmin()
    {
        return $this->is_admin === true;
    }

    // Method untuk create siswa otomatis
    public function createSiswaProfile($data)
    {
        return $this->siswa()->create([
            'nama_lengkap' => $data['nama_lengkap'] ?? $this->name,
            'nisn' => $data['nisn'],
            'asal_sekolah' => $data['asal_sekolah'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            'no_hp' => $data['no_hp'],
            'nilai_akademik' => $data['nilai_akademik'] ?? [],
            'minat_bakat' => $data['minat_bakat'] ?? [],
            'jawaban_tes_minat' => $data['jawaban_tes_minat'] ?? [],
            'preferensi_jurusan' => $data['preferensi_jurusan'] ?? []
        ]);
    }
}
```
###  Path: `/app/Providers/AppServiceProvider.php`

```php
<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}

```
###  Path: `/app/Services/BaseRecommendationService.php`

```php
<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class BaseRecommendationService
{
    protected function cosineSimilarity($vector1, $vector2)
    {
        $dotProduct = 0.0;
        $magnitude1 = 0.0;
        $magnitude2 = 0.0;

        $allKeys = array_unique(array_merge(array_keys($vector1), array_keys($vector2)));

        foreach ($allKeys as $key) {
            $val1 = $vector1[$key] ?? 0.0;
            $val2 = $vector2[$key] ?? 0.0;

            $dotProduct += $val1 * $val2;
            $magnitude1 += $val1 * $val1;
            $magnitude2 += $val2 * $val2;
        }

        $magnitude1 = sqrt($magnitude1);
        $magnitude2 = sqrt($magnitude2);

        if ($magnitude1 == 0 || $magnitude2 == 0) {
            return 0.0;
        }

        return $dotProduct / ($magnitude1 * $magnitude2);
    }

    protected function euclideanDistance($vector1, $vector2)
    {
        $sum = 0.0;
        $allKeys = array_unique(array_merge(array_keys($vector1), array_keys($vector2)));

        foreach ($allKeys as $key) {
            $val1 = $vector1[$key] ?? 0.0;
            $val2 = $vector2[$key] ?? 0.0;
            $sum += pow($val1 - $val2, 2);
        }

        return 1 / (1 + sqrt($sum));
    }

    protected function normalizeFeatures($features, $maxValues = [])
    {
        $normalized = [];
        foreach ($features as $key => $value) {
            $max = $maxValues[$key] ?? 100.0;
            $normalized[$key] = min(1.0, max(0.0, (float) $value / $max));
        }
        return $normalized;
    }
}
```
###  Path: `/app/Services/CollaborativeFilteringService.php`

```php
<?php

namespace App\Services;

use App\Models\Siswa;
use App\Models\Jurusan;
use App\Models\Rekomendasi;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class CollaborativeFilteringService extends BaseRecommendationService
{
    public function getRecommendations($siswaId, $limit = 5)
    {
        try {
            $targetSiswa = Siswa::with('rekomendasis.jurusan')->find($siswaId);
            
            if (!$targetSiswa) {
                return $this->getDefaultRecommendations($limit);
            }

            // Dapatkan semua siswa lain yang sudah memiliki rekomendasi
            $otherSiswa = Siswa::with('rekomendasis.jurusan')
                ->where('id', '!=', $siswaId)
                ->whereHas('rekomendasis')
                ->get();

            if ($otherSiswa->isEmpty()) {
                return $this->getDefaultRecommendations($limit);
            }

            // Hitung similarity dengan setiap siswa
            $similarities = [];
            foreach ($otherSiswa as $siswa) {
                $similarity = $this->calculateSimilarity($targetSiswa, $siswa);
                if ($similarity > 0.2) { // Threshold similarity
                    $similarities[$siswa->id] = $similarity;
                }
            }

            if (empty($similarities)) {
                return $this->getDefaultRecommendations($limit);
            }

            // Dapatkan rekomendasi berdasarkan similarity
            $recommendations = $this->generateWeightedRecommendations($similarities, $limit);

            return $recommendations;

        } catch (\Exception $e) {
            Log::error('Error in CF: ' . $e->getMessage());
            return $this->getDefaultRecommendations($limit);
        }
    }

    private function calculateSimilarity($siswa1, $siswa2)
    {
        $profile1 = $this->buildStudentProfile($siswa1);
        $profile2 = $this->buildStudentProfile($siswa2);

        return $this->cosineSimilarity($profile1, $profile2);
    }

    private function buildStudentProfile($siswa)
    {
        $profile = [];

        // Minat dan bakat (scale 1-5)
        $minat = $siswa->minat_bakat ?? [];
        foreach ($minat as $key => $value) {
            $profile["minat_{$key}"] = $value / 5.0;
        }

        // Nilai akademik (scale 0-100)
        $nilai = $siswa->nilai_akademik ?? [];
        foreach ($nilai as $key => $value) {
            $profile["nilai_{$key}"] = $value / 100.0;
        }

        // Preferensi jurusan
        $preferensi = $siswa->preferensi_jurusan ?? [];
        foreach ($preferensi as $key => $value) {
            $profile["pref_{$key}"] = $value / 5.0;
        }

        return $profile;
    }

    private function generateWeightedRecommendations($similarities, $limit)
    {
        $jurusanScores = [];
        $totalSimilarity = array_sum($similarities);

        foreach ($similarities as $siswaId => $similarity) {
            $siswa = Siswa::with('rekomendasis')->find($siswaId);
            
            foreach ($siswa->rekomendasis as $rekom) {
                $jurusanId = $rekom->jurusan_id;
                $weight = $rekom->skor * $similarity;

                if (!isset($jurusanScores[$jurusanId])) {
                    $jurusanScores[$jurusanId] = 0;
                }

                $jurusanScores[$jurusanId] += $weight;
            }
        }

        // Normalize scores
        foreach ($jurusanScores as $jurusanId => $score) {
            $jurusanScores[$jurusanId] = $totalSimilarity > 0 ? $score / $totalSimilarity : 0;
        }

        arsort($jurusanScores);

        $recommendations = [];
        $ranking = 1;
        foreach (array_slice($jurusanScores, 0, $limit, true) as $jurusanId => $score) {
            $jurusan = Jurusan::find($jurusanId);
            if ($jurusan) {
                $recommendations[] = [
                    'jurusan' => $jurusan,
                    'skor' => min(1.0, $score),
                    'ranking' => $ranking++,
                    'alasan' => 'Berdasarkan kesamaan dengan siswa lain yang memiliki profil serupa'
                ];
            }
        }

        return $recommendations;
    }

    private function getDefaultRecommendations($limit)
    {
        $jurusan = Jurusan::where('status', true)
            ->inRandomOrder()
            ->limit($limit)
            ->get();

        $recommendations = [];
        foreach ($jurusan as $index => $j) {
            $recommendations[] = [
                'jurusan' => $j,
                'skor' => 0.5,
                'ranking' => $index + 1,
                'alasan' => 'Rekomendasi default berdasarkan ketersediaan jurusan'
            ];
        }

        return $recommendations;
    }
}
```
###  Path: `/app/Services/ContentBasedFilteringService.php`

```php
<?php

namespace App\Services;

use App\Models\Siswa;
use App\Models\Jurusan;
use Illuminate\Support\Facades\Log;

class ContentBasedFilteringService extends BaseRecommendationService
{
    public function getRecommendations($siswaId, $limit = 5)
    {
        try {
            $siswa = Siswa::find($siswaId);
            
            if (!$siswa) {
                return $this->getDefaultRecommendations($limit);
            }

            $jurusanList = Jurusan::where('status', true)->get();
            
            $scores = [];
            foreach ($jurusanList as $jurusan) {
                $score = $this->calculateMatchScore($siswa, $jurusan);
                $scores[$jurusan->id] = $score;
            }

            arsort($scores);

            $recommendations = [];
            $ranking = 1;
            foreach (array_slice($scores, 0, $limit, true) as $jurusanId => $score) {
                $jurusan = Jurusan::find($jurusanId);
                if ($jurusan) {
                    $recommendations[] = [
                        'jurusan' => $jurusan,
                        'skor' => $score,
                        'ranking' => $ranking++,
                        'alasan' => $this->generateReason($siswa, $jurusan, $score)
                    ];
                }
            }

            return $recommendations;

        } catch (\Exception $e) {
            Log::error('Error in CBF: ' . $e->getMessage());
            return $this->getDefaultRecommendations($limit);
        }
    }

    private function calculateMatchScore($siswa, $jurusan)
    {
        $siswaProfile = $this->buildSiswaProfile($siswa);
        $jurusanProfile = $this->buildJurusanProfile($jurusan);

        // Cosine similarity untuk kecocokan profil
        $similarity = $this->cosineSimilarity($siswaProfile, $jurusanProfile);

        // Tambahkan bonus untuk preferensi siswa
        $preferenceBonus = $this->calculatePreferenceBonus($siswa, $jurusan);

        return min(1.0, $similarity + $preferenceBonus);
    }

    private function buildSiswaProfile($siswa)
    {
        $profile = [];

        // Minat dan bakat
        $minat = $siswa->minat_bakat ?? [];
        foreach ($minat as $key => $value) {
            $profile["minat_{$key}"] = $value / 5.0;
        }

        // Nilai akademik
        $nilai = $siswa->nilai_akademik ?? [];
        foreach ($nilai as $mata_pelajaran => $nilai) {
            $profile["nilai_{$mata_pelajaran}"] = $nilai / 100.0;
        }

        // Jawaban tes minat
        $tes = $siswa->jawaban_tes_minat ?? [];
        foreach ($tes as $key => $value) {
            $profile["tes_{$key}"] = $value / 5.0;
        }

        return $profile;
    }

    private function buildJurusanProfile($jurusan)
    {
        $profile = [];

        // Kriteria minat yang dibutuhkan jurusan
        $kriteriaMinat = $jurusan->kriteria_minat ?? [];
        foreach ($kriteriaMinat as $minat => $bobot) {
            $profile["minat_{$minat}"] = $bobot / 5.0;
        }

        // Kriteria nilai minimum
        $kriteriaNilai = $jurusan->kriteria_nilai ?? [];
        foreach ($kriteriaNilai as $mapel => $batas) {
            $profile["nilai_{$mapel}"] = $batas / 100.0;
        }

        // Tags jurusan
        $tags = $jurusan->tags ?? [];
        foreach ($tags as $tag) {
            $profile["tag_{$tag}"] = 1.0;
        }

        return $profile;
    }

    private function calculatePreferenceBonus($siswa, $jurusan)
    {
        $preferensi = $siswa->preferensi_jurusan ?? [];
        $jurusanTags = $jurusan->tags ?? [];
        
        $bonus = 0.0;
        foreach ($preferensi as $pref => $value) {
            if (in_array($pref, $jurusanTags)) {
                $bonus += ($value / 5.0) * 0.1; // Bonus maksimal 0.1 per preferensi
            }
        }

        return min(0.3, $bonus); // Maksimal bonus 0.3
    }

    private function generateReason($siswa, $jurusan, $score)
    {
        $reasons = [];
        
        // Cek kecocokan minat
        $minatSiswa = $siswa->minat_bakat ?? [];
        $kriteriaJurusan = $jurusan->kriteria_minat ?? [];
        
        foreach ($kriteriaJurusan as $minat => $bobot) {
            if (isset($minatSiswa[$minat]) && $minatSiswa[$minat] >= 4) {
                $reasons[] = "Memiliki minat yang kuat dalam {$minat}";
            }
        }

        // Cek kecocokan nilai
        $nilaiSiswa = $siswa->nilai_akademik ?? [];
        $kriteriaNilai = $jurusan->kriteria_nilai ?? [];
        
        foreach ($kriteriaNilai as $mapel => $batas) {
            if (isset($nilaiSiswa[$mapel]) && $nilaiSiswa[$mapel] >= $batas) {
                $reasons[] = "Nilai {$mapel} memenuhi kriteria";
            }
        }

        if (empty($reasons)) {
            return "Profil Anda cukup sesuai dengan karakteristik jurusan ini";
        }

        return implode(', ', array_slice($reasons, 0, 3));
    }

    private function getDefaultRecommendations($limit)
    {
        $jurusan = Jurusan::where('status', true)
            ->inRandomOrder()
            ->limit($limit)
            ->get();

        $recommendations = [];
        foreach ($jurusan as $index => $j) {
            $recommendations[] = [
                'jurusan' => $j,
                'skor' => 0.5,
                'ranking' => $index + 1,
                'alasan' => 'Rekomendasi berdasarkan ketersediaan jurusan'
            ];
        }

        return $recommendations;
    }
}
```
###  Path: `/app/Services/HybridRecommendationService.php`

```php
<?php

namespace App\Services;

use App\Models\Siswa;
use App\Models\Jurusan;

class HybridRecommendationService
{
    protected $cfService;
    protected $cbfService;

    public function __construct()
    {
        $this->cfService = new CollaborativeFilteringService();
        $this->cbfService = new ContentBasedFilteringService();
    }

    public function getRecommendations($siswaId, $limit = 5)
    {
        $cfRecommendations = $this->cfService->getRecommendations($siswaId, $limit * 2);
        $cbfRecommendations = $this->cbfService->getRecommendations($siswaId, $limit * 2);

        $combinedScores = [];

        // Kombinasi skor dari kedua metode
        foreach ($cfRecommendations as $rec) {
            $jurusanId = $rec['jurusan']->id;
            $combinedScores[$jurusanId] = [
                'jurusan' => $rec['jurusan'],
                'cf_score' => $rec['skor'],
                'cbf_score' => 0,
                'alasan' => $rec['alasan']
            ];
        }

        foreach ($cbfRecommendations as $rec) {
            $jurusanId = $rec['jurusan']->id;
            if (isset($combinedScores[$jurusanId])) {
                $combinedScores[$jurusanId]['cbf_score'] = $rec['skor'];
                // Gabungkan alasan
                $combinedScores[$jurusanId]['alasan'] .= " | " . $rec['alasan'];
            } else {
                $combinedScores[$jurusanId] = [
                    'jurusan' => $rec['jurusan'],
                    'cf_score' => 0,
                    'cbf_score' => $rec['skor'],
                    'alasan' => $rec['alasan']
                ];
            }
        }

        // Hitung skor hybrid (weighted average)
        $finalScores = [];
        foreach ($combinedScores as $jurusanId => $data) {
            $hybridScore = ($data['cf_score'] * 0.4) + ($data['cbf_score'] * 0.6);
            $finalScores[$jurusanId] = [
                'jurusan' => $data['jurusan'],
                'skor' => min(1.0, $hybridScore),
                'alasan' => $data['alasan']
            ];
        }

        // Urutkan berdasarkan skor hybrid
        uasort($finalScores, function($a, $b) {
            return $b['skor'] <=> $a['skor'];
        });

        $recommendations = [];
        $ranking = 1;
        foreach (array_slice($finalScores, 0, $limit, true) as $jurusanId => $data) {
            $recommendations[] = [
                'jurusan' => $data['jurusan'],
                'skor' => $data['skor'],
                'ranking' => $ranking++,
                'alasan' => $data['alasan'],
                'metode' => 'HYBRID'
            ];
        }

        return $recommendations;
    }
}
```
```
// Structure of documents
└── database/
    └── migrations/
        └── 0001_01_01_000000_create_users_table.php
        └── 0001_01_01_000001_create_cache_table.php
        └── 0001_01_01_000002_create_jobs_table.php
        └── 2025_10_06_021646_create_jurusans_table.php
        └── 2025_10_06_021712_create_siswas_table.php
        └── 2025_10_06_021730_create_rekomendasis_table.php
        └── 2025_10_06_021801_add_is_admin_to_users_table.php

```
###  Path: `/database/migrations/0001_01_01_000000_create_users_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};

```
###  Path: `/database/migrations/0001_01_01_000001_create_cache_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cache');
        Schema::dropIfExists('cache_locks');
    }
};

```
###  Path: `/database/migrations/0001_01_01_000002_create_jobs_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });

        Schema::create('job_batches', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name');
            $table->integer('total_jobs');
            $table->integer('pending_jobs');
            $table->integer('failed_jobs');
            $table->longText('failed_job_ids');
            $table->mediumText('options')->nullable();
            $table->integer('cancelled_at')->nullable();
            $table->integer('created_at');
            $table->integer('finished_at')->nullable();
        });

        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('failed_jobs');
    }
};

```
###  Path: `/database/migrations/2025_10_06_021646_create_jurusans_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jurusans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_jurusan')->unique();
            $table->string('nama_jurusan');
            $table->text('deskripsi');
            $table->json('mata_pelajaran_utama');
            $table->json('prospek_kerja');
            $table->json('kriteria_minat');
            $table->json('kriteria_nilai');
            $table->json('tags');
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jurusans');
    }
};
```
###  Path: `/database/migrations/2025_10_06_021712_create_siswas_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nama_lengkap');
            $table->string('nisn')->unique();
            $table->string('asal_sekolah');
            $table->string('jenis_kelamin');
            $table->string('no_hp');
            $table->json('nilai_akademik');
            $table->json('minat_bakat');
            $table->json('jawaban_tes_minat');
            $table->json('preferensi_jurusan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswas');
    }
};
```
###  Path: `/database/migrations/2025_10_06_021730_create_rekomendasis_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekomendasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained()->onDelete('cascade');
            $table->foreignId('jurusan_id')->constrained()->onDelete('cascade');
            $table->enum('metode', ['CF', 'CBF', 'HYBRID']);
            $table->decimal('skor', 5, 3);
            $table->integer('ranking');
            $table->text('alasan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekomendasis');
    }
};
```
###  Path: `/database/migrations/2025_10_06_021801_add_is_admin_to_users_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false);
            $table->string('avatar')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_admin', 'avatar']);
        });
    }
};
```
```
// Structure of documents
└── database/
    └── seeders/
        └── DatabaseSeeder.php
        └── JurusanSeeder.php
        └── UserSeeder.php

```
###  Path: `/database/seeders/DatabaseSeeder.php`

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            JurusanSeeder::class,
        ]);
    }
}
```
###  Path: `/database/seeders/JurusanSeeder.php`

```php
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
```
###  Path: `/database/seeders/UserSeeder.php`

```php
<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Siswa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        User::truncate();
        Siswa::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Create Admin User
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@smkn1toraja.sch.id',
            'password' => Hash::make('password123'),
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);

        echo "Admin user created:\n";
        echo "Email: admin@smkn1toraja.sch.id\n";
        echo "Password: password123\n";
        echo "Is Admin: " . ($admin->is_admin ? 'Yes' : 'No') . "\n\n";

        // Create Sample Student
        $user = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => Hash::make('password123'),
            'is_admin' => false,
            'email_verified_at' => now(),
        ]);

        $siswa = Siswa::create([
            'user_id' => $user->id,
            'nama_lengkap' => 'Budi Santoso',
            'nisn' => '1234567890',
            'asal_sekolah' => 'SMP Negeri 1 Toraja Utara',
            'jenis_kelamin' => 'Laki-laki',
            'no_hp' => '081234567890',
            'nilai_akademik' => [
                'matematika' => 85,
                'bahasa_indonesia' => 78,
                'bahasa_inggris' => 82,
                'ipa' => 79
            ],
            'minat_bakat' => [
                'teknologi' => 4,
                'logika' => 5,
                'seni' => 2,
                'bisnis' => 3,
                'sosial' => 4
            ],
            'jawaban_tes_minat' => [
                'problem_solving' => 5,
                'tech_interest' => 4,
                'creative_work' => 2,
                'business_mind' => 3,
                'social_skill' => 4,
                'analysis' => 5,
                'leadership' => 3,
                'detail_work' => 4
            ],
            'preferensi_jurusan' => [
                'teknologi' => 3,
                'rekayasa' => 3
            ]
        ]);

        echo "Student user created:\n";
        echo "Email: budi@example.com\n";
        echo "Password: password123\n";
        echo "Is Admin: " . ($user->is_admin ? 'Yes' : 'No') . "\n\n";

        // Create more sample students
        User::factory(5)->create()->each(function ($user) {
            Siswa::factory()->create(['user_id' => $user->id]);
            echo "Created student: {$user->email}\n";
        });
    }
}
```