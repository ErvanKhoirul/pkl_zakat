<?php
namespace App\Http\Controllers;

use App\Models\WakafAsset;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class WakafAssetController extends Controller
{
    /**
     * Menampilkan daftar aset wakaf dengan filter.
     */
    public function index(Request $request)
    {
        // Mulai query dasar
        $query = WakafAsset::query()->with('transaksi.muzakki');

        // Filter: Jenis Aset
        if ($request->filled('asset_type')) {
            $query->where('asset_type', 'like', '%' . $request->asset_type . '%');
        }

        // Filter: Lokasi
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        // Filter: Dari Tanggal
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        // Filter: Sampai Tanggal
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Ambil data dengan pagination dan pertahankan query filter di link
        $wakafAssets = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('wakaf_assets.index', compact('wakafAssets'));
    }

    /**
     * Form tambah aset.
     */
 public function create()
{
    $transaksis = Transaksi::with('muzakki')->get();
    
    return view('wakaf_assets.create', compact('transaksis'));
}


    /**
     * Simpan data aset baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'transaksi_id' => 'required|exists:transaksis,id',
            'nama_aset' => 'required|string|max:255',
            'asset_type' => 'required|string|max:255',
            'value'      => 'required|numeric|min:0',
            'location'   => 'required|string|max:255',
        ]);

        WakafAsset::create($request->all());

        return redirect()->route('wakaf_assets.index')->with('success', 'Aset wakaf berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail aset.
     */
    public function show($id)
    {
        $asset = WakafAsset::with('transaksi.muzakki')->findOrFail($id);
        return view('wakaf_assets.show', compact('asset'));
    }

    /**
     * Form edit aset.
     */
  public function edit($id)
{
    $wakafAsset = WakafAsset::findOrFail($id);

    $incomingDonations = Transaksi::with('muzakki')->get();

    return view('wakaf_assets.edit', compact('wakafAsset', 'incomingDonations'));
}

    /**
     * Update data aset.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'transaksi_id' => 'required|exists:transaksis,id',
            'nama_aset' => 'required|string|max:255',
            'asset_type' => 'required|string|max:255',
            'value'      => 'required|numeric|min:0',
            'location'   => 'required|string|max:255',
        ]);

        $asset = WakafAsset::findOrFail($id);
        $asset->update($request->all());

        return redirect()->route('wakaf_assets.index')->with('success', 'Aset wakaf berhasil diperbarui.');
    }

    /**
     * Hapus aset.
     */
    public function destroy($id)
    {
        $asset = WakafAsset::findOrFail($id);
        $asset->delete();

        return redirect()->route('wakaf_assets.index')->with('success', 'Aset wakaf berhasil dihapus.');
    }
}
