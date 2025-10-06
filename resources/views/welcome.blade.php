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