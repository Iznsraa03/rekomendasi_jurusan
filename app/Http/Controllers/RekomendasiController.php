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