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