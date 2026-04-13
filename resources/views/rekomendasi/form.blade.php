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
                        <div class="flex items-center justify-between mb-3">
                            <label class="text-sm font-medium text-gray-700 flex items-center">
                                <i class="{{ $minat[1] }} mr-2 text-green-600"></i>{{ $minat[0] }}
                            </label>
                            <div id="indicator-minat-{{ $key }}" class="flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-gray-200 text-gray-500 transition-all duration-300">
                                <span class="indicator-emoji">—</span>
                                <span class="indicator-label">Belum dipilih</span>
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-gray-400">Sangat Tidak Suka</span>
                            <div class="flex space-x-3">
                                @for($i = 1; $i <= 5; $i++)
                                <label class="flex flex-col items-center cursor-pointer group">
                                    <input type="radio" name="minat_bakat[{{ $key }}]" value="{{ $i }}"
                                           class="sr-only minat-radio"
                                           data-group="minat-{{ $key }}" required>
                                    <div class="w-10 h-10 rounded-full border-2 border-gray-300 flex items-center justify-center text-sm font-bold text-gray-500 group-hover:border-green-400 group-hover:text-green-600 transition-all duration-200 radio-circle">
                                        {{ $i }}
                                    </div>
                                </label>
                                @endfor
                            </div>
                            <span class="text-xs text-gray-400">Sangat Suka</span>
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
                    @foreach($jurusanList as $jurusan)
                    <label class="flex items-center p-3 border-2 border-gray-200 rounded-lg hover:bg-purple-50 hover:border-purple-300 cursor-pointer transition-all duration-200 preferensi-card">
                        <input type="checkbox" name="preferensi_jurusan[{{ $jurusan->kode_jurusan }}]" value="3"
                               class="sr-only preferensi-checkbox">
                        <div class="w-5 h-5 rounded border-2 border-gray-300 flex items-center justify-center mr-3 flex-shrink-0 check-box transition-all duration-200">
                            <i class="fas fa-check text-white text-xs hidden check-icon"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <span class="block text-sm font-semibold text-gray-700 leading-tight">{{ $jurusan->nama_jurusan }}</span>
                            <span class="block text-xs text-gray-400 mt-0.5">{{ $jurusan->kode_jurusan }}</span>
                        </div>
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
                
                @php
                    $questionGroups = [
                        [
                            'label'  => 'Teknologi & Jaringan',
                            'icon'   => 'fas fa-network-wired',
                            'color'  => 'blue',
                            'items'  => [
                                'tkj_hardware'  => ['Saya tertarik merakit, memperbaiki, atau mengkonfigurasi perangkat komputer dan jaringan', 'fas fa-server'],
                                'tkj_troubleshoot' => ['Saya menikmati proses troubleshooting dan mencari solusi ketika sistem atau jaringan bermasalah', 'fas fa-tools'],
                                'tkj_security'  => ['Saya ingin mempelajari keamanan siber, proteksi data, dan administrasi server', 'fas fa-shield-alt'],
                            ]
                        ],
                        [
                            'label'  => 'Akuntansi & Keuangan',
                            'icon'   => 'fas fa-calculator',
                            'color'  => 'green',
                            'items'  => [
                                'akl_pembukuan'  => ['Saya teliti dan senang mencatat transaksi keuangan serta menyusun laporan secara sistematis', 'fas fa-book-open'],
                                'akl_pajak'      => ['Saya tertarik memahami aturan perpajakan, audit, dan pengelolaan keuangan perusahaan', 'fas fa-file-invoice-dollar'],
                                'akl_analisis'   => ['Saya suka menganalisis angka dan data keuangan untuk mengambil keputusan bisnis', 'fas fa-chart-bar'],
                            ]
                        ],
                        [
                            'label'  => 'Administrasi Perkantoran',
                            'icon'   => 'fas fa-briefcase',
                            'color'  => 'purple',
                            'items'  => [
                                'otkp_kearsipan'   => ['Saya rapi dan terorganisir dalam mengelola dokumen, arsip, dan administrasi kantor', 'fas fa-folder-open'],
                                'otkp_korespondensi' => ['Saya senang menulis surat resmi, membuat laporan, dan berkomunikasi secara profesional', 'fas fa-envelope-open-text'],
                                'otkp_koordinasi'  => ['Saya nyaman mengkoordinasikan jadwal, rapat, dan pekerjaan administratif sehari-hari', 'fas fa-calendar-check'],
                            ]
                        ],
                        [
                            'label'  => 'Bisnis & Pemasaran',
                            'icon'   => 'fas fa-store',
                            'color'  => 'yellow',
                            'items'  => [
                                'bdp_marketing'  => ['Saya tertarik merancang strategi promosi, iklan, dan pemasaran produk secara digital maupun offline', 'fas fa-bullhorn'],
                                'bdp_jualan'     => ['Saya percaya diri dalam menawarkan, menegosiasikan, dan menjual produk kepada pelanggan', 'fas fa-handshake'],
                                'bdp_ecommerce'  => ['Saya senang mengelola toko online, konten media sosial, dan mengikuti tren bisnis digital', 'fas fa-shopping-cart'],
                            ]
                        ],
                        [
                            'label'  => 'Perhotelan & Pariwisata',
                            'icon'   => 'fas fa-concierge-bell',
                            'color'  => 'red',
                            'items'  => [
                                'ph_pelayanan'   => ['Saya senang melayani tamu dengan ramah, sabar, dan memberikan pengalaman terbaik', 'fas fa-smile'],
                                'ph_fnb'         => ['Saya tertarik dunia food and beverage, mulai dari penyajian makanan hingga manajemen restoran', 'fas fa-utensils'],
                                'ph_hospitality' => ['Saya menikmati bekerja di lingkungan hotel, resort, atau industri pariwisata secara umum', 'fas fa-hotel'],
                            ]
                        ],
                    ];

                    $colorMap = [
                        'blue'   => ['header' => 'bg-blue-50 border-blue-200',   'title' => 'text-blue-700',   'icon' => 'text-blue-500',   'radio' => 'border-orange-400 group-hover:border-blue-400 group-hover:text-blue-600'],
                        'green'  => ['header' => 'bg-green-50 border-green-200',  'title' => 'text-green-700',  'icon' => 'text-green-500',  'radio' => 'group-hover:border-green-400 group-hover:text-green-600'],
                        'purple' => ['header' => 'bg-purple-50 border-purple-200','title' => 'text-purple-700', 'icon' => 'text-purple-500', 'radio' => 'group-hover:border-purple-400 group-hover:text-purple-600'],
                        'yellow' => ['header' => 'bg-yellow-50 border-yellow-200','title' => 'text-yellow-700', 'icon' => 'text-yellow-500', 'radio' => 'group-hover:border-yellow-400 group-hover:text-yellow-600'],
                        'red'    => ['header' => 'bg-red-50 border-red-200',      'title' => 'text-red-700',    'icon' => 'text-red-500',    'radio' => 'group-hover:border-red-400 group-hover:text-red-600'],
                    ];
                @endphp

                <div class="space-y-6">
                    @foreach($questionGroups as $group)
                    @php $c = $colorMap[$group['color']]; @endphp

                    {{-- Group header --}}
                    <div class="border-2 {{ $c['header'] }} rounded-xl overflow-hidden">
                        <div class="px-4 py-3 flex items-center gap-2 border-b {{ $c['header'] }}">
                            <i class="{{ $group['icon'] }} {{ $c['icon'] }}"></i>
                            <span class="text-sm font-bold {{ $c['title'] }}">{{ $group['label'] }}</span>
                        </div>

                        <div class="divide-y divide-gray-100">
                            @foreach($group['items'] as $key => $question)
                            <div class="bg-white px-4 py-4">
                                <div class="flex items-start justify-between gap-3 mb-3">
                                    <p class="text-sm font-medium text-gray-700 flex items-start gap-2">
                                        <i class="{{ $question[1] }} mt-0.5 {{ $c['icon'] }} flex-shrink-0"></i>
                                        {{ $question[0] }}
                                    </p>
                                    <div id="indicator-tes-{{ $key }}" class="flex-shrink-0 flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-gray-200 text-gray-500 transition-all duration-300">
                                        <span class="indicator-emoji">—</span>
                                        <span class="indicator-label">Belum dipilih</span>
                                    </div>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-xs text-gray-400">Sangat TS</span>
                                    <div class="flex space-x-3">
                                        @for($i = 1; $i <= 5; $i++)
                                        <label class="flex flex-col items-center cursor-pointer group">
                                            <input type="radio" name="jawaban_tes_minat[{{ $key }}]" value="{{ $i }}"
                                                   class="sr-only tes-radio"
                                                   data-group="tes-{{ $key }}" required>
                                            <div class="w-10 h-10 rounded-full border-2 border-gray-300 flex items-center justify-center text-sm font-bold text-gray-500 group-hover:border-orange-400 group-hover:text-orange-600 transition-all duration-200 radio-circle">
                                                {{ $i }}
                                            </div>
                                        </label>
                                        @endfor
                                    </div>
                                    <span class="text-xs text-gray-400">Sangat S</span>
                                </div>
                            </div>
                            @endforeach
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
    // ── Submit handler ──────────────────────────────────────────────
    document.getElementById('tesForm').addEventListener('submit', function() {
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';
    });

    // ── Rating indicator config ─────────────────────────────────────
    const ratingConfig = {
        1: { emoji: '😞', label: 'Sangat Tidak Suka', bg: 'bg-red-100',    text: 'text-red-600',    border: 'border-red-400',    circle: 'bg-red-500 text-white border-red-500' },
        2: { emoji: '😕', label: 'Tidak Suka',        bg: 'bg-orange-100', text: 'text-orange-600', border: 'border-orange-400', circle: 'bg-orange-400 text-white border-orange-400' },
        3: { emoji: '😐', label: 'Netral',             bg: 'bg-yellow-100', text: 'text-yellow-700', border: 'border-yellow-400', circle: 'bg-yellow-400 text-white border-yellow-400' },
        4: { emoji: '🙂', label: 'Suka',               bg: 'bg-green-100',  text: 'text-green-600',  border: 'border-green-400',  circle: 'bg-green-400 text-white border-green-400' },
        5: { emoji: '😄', label: 'Sangat Suka',        bg: 'bg-green-200',  text: 'text-green-700',  border: 'border-green-500',  circle: 'bg-green-600 text-white border-green-600' },
    };

    const ratingConfigTes = {
        1: { emoji: '😞', label: 'Sangat Tidak Setuju', bg: 'bg-red-100',    text: 'text-red-600',    border: 'border-red-400',    circle: 'bg-red-500 text-white border-red-500' },
        2: { emoji: '😕', label: 'Tidak Setuju',         bg: 'bg-orange-100', text: 'text-orange-600', border: 'border-orange-400', circle: 'bg-orange-400 text-white border-orange-400' },
        3: { emoji: '😐', label: 'Netral',                bg: 'bg-yellow-100', text: 'text-yellow-700', border: 'border-yellow-400', circle: 'bg-yellow-400 text-white border-yellow-400' },
        4: { emoji: '🙂', label: 'Setuju',                bg: 'bg-green-100',  text: 'text-green-600',  border: 'border-green-400',  circle: 'bg-green-400 text-white border-green-400' },
        5: { emoji: '😄', label: 'Sangat Setuju',         bg: 'bg-green-200',  text: 'text-green-700',  border: 'border-green-500',  circle: 'bg-green-600 text-white border-green-600' },
    };

    const allBg    = ['bg-gray-200','bg-red-100','bg-orange-100','bg-yellow-100','bg-green-100','bg-green-200'];
    const allText  = ['text-gray-500','text-red-600','text-orange-600','text-yellow-700','text-green-600','text-green-700'];
    const allCircle = ['bg-red-500','bg-orange-400','bg-yellow-400','bg-green-400','bg-green-600'];

    function updateIndicator(indicatorEl, value, config) {
        const cfg = config[value];
        const emoji = indicatorEl.querySelector('.indicator-emoji');
        const label = indicatorEl.querySelector('.indicator-label');

        // reset classes
        indicatorEl.classList.remove(...allBg, ...allText);
        indicatorEl.classList.add(cfg.bg, cfg.text);
        emoji.textContent = cfg.emoji;
        label.textContent = cfg.label;
    }

    function updateCircles(radioInputs, selectedValue, circleClass) {
        radioInputs.forEach(input => {
            const circle = input.closest('label').querySelector('.radio-circle');
            // reset
            circle.classList.remove(...allCircle, 'text-white', 'bg-gray-200', 'text-gray-500', 'border-gray-300');
            if (parseInt(input.value) === selectedValue) {
                const cfg = circleClass[selectedValue];
                cfg.circle.split(' ').forEach(c => circle.classList.add(c));
            } else {
                circle.classList.add('border-gray-300', 'text-gray-500');
            }
        });
    }

    // ── Minat & Bakat radios ────────────────────────────────────────
    document.querySelectorAll('.minat-radio').forEach(radio => {
        radio.addEventListener('change', function() {
            const group    = this.dataset.group;
            const value    = parseInt(this.value);
            const indicator = document.getElementById('indicator-' + group);
            const siblings = document.querySelectorAll(`input[data-group="${group}"]`);

            updateIndicator(indicator, value, ratingConfig);
            updateCircles(siblings, value, ratingConfig);
        });
    });

    // ── Tes Minat radios ────────────────────────────────────────────
    document.querySelectorAll('.tes-radio').forEach(radio => {
        radio.addEventListener('change', function() {
            const group    = this.dataset.group;
            const value    = parseInt(this.value);
            const indicator = document.getElementById('indicator-' + group);
            const siblings = document.querySelectorAll(`input[data-group="${group}"]`);

            updateIndicator(indicator, value, ratingConfigTes);
            updateCircles(siblings, value, ratingConfigTes);
        });
    });

    // ── Preferensi Jurusan checkboxes ───────────────────────────────
    document.querySelectorAll('.preferensi-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const card     = this.closest('.preferensi-card');
            const box      = card.querySelector('.check-box');
            const icon     = card.querySelector('.check-icon');
            const nameEl   = card.querySelector('span.font-semibold');
            const codeEl   = card.querySelector('span.text-gray-400');

            if (this.checked) {
                card.classList.add('border-purple-500', 'bg-purple-50');
                card.classList.remove('border-gray-200');
                box.classList.add('bg-purple-600', 'border-purple-600');
                box.classList.remove('border-gray-300');
                icon.classList.remove('hidden');
                nameEl.classList.add('text-purple-700');
                nameEl.classList.remove('text-gray-700');
                codeEl.classList.add('text-purple-400');
                codeEl.classList.remove('text-gray-400');
            } else {
                card.classList.remove('border-purple-500', 'bg-purple-50');
                card.classList.add('border-gray-200');
                box.classList.remove('bg-purple-600', 'border-purple-600');
                box.classList.add('border-gray-300');
                icon.classList.add('hidden');
                nameEl.classList.remove('text-purple-700');
                nameEl.classList.add('text-gray-700');
                codeEl.classList.remove('text-purple-400');
                codeEl.classList.add('text-gray-400');
            }
        });
    });
</script>
@endpush
@endsection