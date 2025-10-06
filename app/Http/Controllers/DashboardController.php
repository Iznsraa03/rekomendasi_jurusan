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