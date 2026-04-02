<?php
namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Donasi;
use App\Models\Program;
use App\Models\Recipient;
use App\Models\WakafAsset;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    // Halaman Home
    public function index()
    {
        $programs = Program::where('status', 'aktif')->latest()->get();
        $beritas  = Berita::where('status', 'publish')->latest()->take(3)->get();
        return view('front.index', compact('programs', 'beritas'));
    }

    // Halaman About
    public function about()
    {
        $programs = Program::where('status', 'aktif')->get();
        return view('about', compact('programs'));
    }

    // ===============================
    // 🟦 MUSTAHIK (LIST + FILTER)
    // ===============================
    public function mustahik(Request $request)
    {
       $recipients = Recipient::query()

    ->when($request->q, function ($query) use ($request) {
        $query->where('name', 'like', '%' . $request->q . '%');
    })

    ->when($request->category, function ($query) use ($request) {
        $query->where('category', $request->category);
    })

    ->orderBy('name', 'asc')
    ->paginate(9)        // ⬅️ 9 card per halaman (3x3)
    ->withQueryString(); // ⬅️ supaya filter ga hilang

    return view('mustahik.index', compact('recipients'));

    }

    // ===============================
    // 🟦 MUSTAHIK (DETAIL / SHOW)
    // ===============================
    public function mustahikShow($id)
    {
        $recipient = Recipient::findOrFail($id);
        return view('mustahik.show', compact('recipient'));
    }

    // ===============================
    // 🟧 BERITA
    // ===============================
  public function frontindex()
{
    $programs = Program::where('status', 'aktif')->latest()->get();
    $beritas  = Berita::latest()->take(6)->get();

    return view('front.index', compact('programs', 'beritas'));
}


    
    public function beritaShow($id)
    {
        $berita = Berita::where('status', 'publish')->findOrFail($id);
        return view('berita.show', compact('berita'));
    }

    // ===============================
    // 🟩 PROGRAM
    // ===============================
    public function donasiUser(Request $request, $id)
{
    $request->validate([
        'nominal' => 'required|numeric|min:1000',
    ]);

    // Ambil program
    $program = Program::findOrFail($id);

    // Tambahkan donasi user
    $program->dana_terkumpul += $request->nominal;
    $program->save();

    return back()->with('success', 'Donasi berhasil! Terima kasih atas kontribusi Anda.');
}

 public function programShow($id)
{
    $program = Program::where('status', 'aktif')->findOrFail($id);

    // Total donasi dari relasi atau field
    $total_donasi = $program->dana_terkumpul ?? 0;

    // Target anggaran
    $target = $program->target ?? 0;

    // Hitung persen progress
    $persen = $target > 0 ? ($total_donasi / $target * 100) : 0;

    return view('program.show', compact('program', 'total_donasi', 'target', 'persen'));
}


    // Form donasi
    public function donasiForm($id)
    {
        $program = Program::where('status', 'aktif')->findOrFail($id);
        return view('program.donasi', compact('program'));
    }

    // Simpan donasi
    public function donasiStore(Request $request, $id)
    {
        $program = Program::where('status', 'aktif')->findOrFail($id);

        $validated = $request->validate([
            'nama'    => 'required|string|max:100',
            'email'   => 'required|email',
            'nominal' => 'required|numeric|min:1000',
            'metode'  => 'required|in:transfer,cash',
        ]);

        Donasi::create([
            'program_id' => $program->id,
            'nama'       => $validated['nama'],
            'email'      => $validated['email'],
            'nominal'    => $validated['nominal'],
            'metode'     => $validated['metode'],
        ]);

        return redirect()->route('programs.show', $program->id)
            ->with('success', 'Terima kasih, donasi Anda berhasil dicatat.');
    }

    // ===============================
    // 🟪 WAKAF (LIST + FILTER)
    // ===============================
    public function wakaf(Request $request)
    {
        $assetType = $request->input('asset_type');
        $location  = $request->input('location');
        $dateFrom  = $request->input('date_from');
        $dateTo    = $request->input('date_to');

        $query = WakafAsset::query();

        if (! empty($assetType)) {
            $query->where('asset_type', 'like', '%' . $assetType . '%');
        }

        if (! empty($location)) {
            $query->where('location', 'like', '%' . $location . '%');
        }

        if (! empty($dateFrom) && ! empty($dateTo)) {
            $query->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);
        } elseif (! empty($dateFrom)) {
            $query->whereDate('created_at', '>=', $dateFrom);
        } elseif (! empty($dateTo)) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $wakaf_assets = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('wakaf.index', compact('wakaf_assets'));
    }

    // Detail wakaf
    public function wakafShow($id)
    {
        $wakaf = WakafAsset::findOrFail($id);
        return view('wakaf.show', compact('wakaf'));
    }
}
