<?php
namespace App\Http\Controllers;

use App\Models\Distribution;
use App\Models\Donor;
use App\Models\JenisZakat;
use App\Models\Recipient;
use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // ========================
        // FILTER BULAN
        // ========================
        $bulan         = $request->get('bulan', Carbon::now()->format('Y-m'));
        [$tahun, $bln] = explode('-', $bulan);

        // ========================
        // DATA MASTER
        // ========================
        $jenisZakatList  = JenisZakat::orderBy('created_at', 'desc')->get();
        $totalJenisZakat = JenisZakat::count();

        $totalMuzzaki  = Donor::count();
        $totalMustahik = Recipient::count();

        // ========================
        // TOTAL DISTRIBUSI BULAN INI
        // ========================
        $totalDistribusi = Distribution::whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bln)
            ->sum('amount');

        // ========================
        // TOTAL TERKUMPUL BULAN INI
        // ========================
        $totalTerkumpul = Transaksi::whereYear('date', $tahun)
            ->whereMonth('date', $bln)
            ->sum('amount');

        // ========================
        // HITUNG PERSENTASE
        // ========================
        $persenTerkumpul = $totalTerkumpul > 0 ? 100 : 0;

        $persenTersalurkan = $totalTerkumpul > 0
            ? round(($totalDistribusi / $totalTerkumpul) * 100)
            : 0;

        // ========================
        // MUSTAHIK BELUM DIBANTU
        // ========================
        $mustahikBelumDibantu = Recipient::whereDoesntHave('distributions', function ($q) use ($tahun, $bln) {
            $q->whereYear('created_at', $tahun)
                ->whereMonth('created_at', $bln);
        })
            ->orderBy('name', 'asc')
            ->paginate(10);

        // ========================
        // TRANSAKSI TERBARU
        // ========================
        $latestTransaksis = Transaksi::with(['donor', 'jenisZakat'])
            ->orderBy('date', 'desc')
            ->take(5)
            ->get();

        // ========================
        // KIRIM KE VIEW
        // ========================
        return view('dashboard.index', compact(
            'jenisZakatList',
            'totalJenisZakat',
            'totalMuzzaki',
            'totalMustahik',
            'totalDistribusi',
            'totalTerkumpul',
            'persenTerkumpul',
            'persenTersalurkan',
            'bulan',
            'mustahikBelumDibantu',
            'latestTransaksis'
        ));
    }

    // ========================
    // EXPORT PDF
    // ========================
    public function exportPdf(Request $request)
    {
        $bulan = $request->get('bulan', Carbon::now()->format('Y-m'));

        $jenisZakatList = JenisZakat::orderBy('created_at', 'desc')->get();

        $pdf = Pdf::loadView(
            'dashboard.jenis_zakat_pdf',
            compact('jenisZakatList', 'bulan')
        );

        return $pdf->download('laporan_jenis_zakat.pdf');
    }
}
