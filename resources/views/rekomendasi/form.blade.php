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