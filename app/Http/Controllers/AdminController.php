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