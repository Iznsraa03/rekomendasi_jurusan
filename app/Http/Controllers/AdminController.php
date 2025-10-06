<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Siswa;
use App\Models\Jurusan;
use App\Models\Rekomendasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function dashboard()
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

    public function siswaIndex()
    {
        $siswa = Siswa::with('user', 'rekomendasis')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.siswa.index', compact('siswa'));
    }

    public function jurusanIndex()
    {
        $jurusan = Jurusan::withCount('rekomendasis')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.jurusan.index', compact('jurusan'));
    }

    public function jurusanCreate()
    {
        return view('admin.jurusan.create');
    }

    public function jurusanStore(Request $request)
    {
        $request->validate([
            'kode_jurusan' => 'required|unique:jurusans',
            'nama_jurusan' => 'required',
            'deskripsi' => 'required',
            'mata_pelajaran_utama' => 'required|array',
            'prospek_kerja' => 'required|array',
            'kriteria_minat' => 'required|array',
            'kriteria_nilai' => 'required|array',
            'tags' => 'required|array'
        ]);

        Jurusan::create($request->all());

        return redirect()->route('admin.jurusan.index')->with('success', 'Jurusan berhasil ditambahkan.');
    }

    public function jurusanEdit(Jurusan $jurusan)
    {
        return view('admin.jurusan.edit', compact('jurusan'));
    }

    public function jurusanUpdate(Request $request, Jurusan $jurusan)
    {
        $request->validate([
            'kode_jurusan' => 'required|unique:jurusans,kode_jurusan,' . $jurusan->id,
            'nama_jurusan' => 'required',
            'deskripsi' => 'required',
            'mata_pelajaran_utama' => 'required|array',
            'prospek_kerja' => 'required|array',
            'kriteria_minat' => 'required|array',
            'kriteria_nilai' => 'required|array',
            'tags' => 'required|array'
        ]);

        $jurusan->update($request->all());

        return redirect()->route('admin.jurusan.index')->with('success', 'Jurusan berhasil diperbarui.');
    }

    public function jurusanDestroy(Jurusan $jurusan)
    {
        $jurusan->delete();
        return redirect()->route('admin.jurusan.index')->with('success', 'Jurusan berhasil dihapus.');
    }

    public function rekomendasiIndex()
    {
        $rekomendasi = Rekomendasi::with('siswa.user', 'jurusan')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.rekomendasi.index', compact('rekomendasi'));
    }

    public function reports()
    {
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

        return view('admin.reports', compact('jurusanStats', 'monthlyData'));
    }
}