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