<?php
namespace App\Http\Controllers;

use App\Models\Donor;
use App\Models\JenisZakat;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Tampilkan daftar transaksi zakat + filter tahun.
     */
    public function index(Request $request)
    {
        // Ambil tahun dari request, default tahun sekarang
        $tahunDipilih = $request->get('tahun', now()->year);

        // Ambil transaksi hanya untuk tahun yang dipilih
        $transaksis = Transaksi::with(['donor', 'jenisZakat'])
            ->whereYear('date', $tahunDipilih)
            ->latest()
            ->paginate(10);

        // Hitung total zakat tahun yang dipilih
        $totalTahunDipilih = Transaksi::whereYear('date', $tahunDipilih)->sum('amount');

        // Ambil daftar tahun yang ada di data transaksi (untuk filter dropdown)
        $tahunTersedia = Transaksi::selectRaw('YEAR(date) as tahun')
            ->groupBy('tahun')
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');

        return view('transaksis.index', compact(
            'transaksis',
            'totalTahunDipilih',
            'tahunDipilih',
            'tahunTersedia'
        ));
    }

    /**
     * Form tambah transaksi baru.
     */
    public function create()
    {
        $donors     = Donor::all();
        $jenisZakat = JenisZakat::all();
        return view('transaksis.create', compact('donors', 'jenisZakat'));
    }

    /**
     * Simpan transaksi baru ke database.
     */
 public function store(Request $request)
{
    $request->validate([
        'donor_id'       => 'required|exists:donors,id',
        'jenis_zakat_id' => 'required|exists:jenis_zakats,id',
        'amount'         => 'required|numeric|min:1',
        'date'           => 'nullable|date',
        'payment_method' => 'required|in:cash,transfer,online',
        'status'         => 'required|in:pending,confirmed,rejected',
        'description'    => 'nullable|string',
    ]);

    Transaksi::create([
        'donor_id'       => $request->donor_id,
        'jenis_zakat_id' => $request->jenis_zakat_id, 
        'amount'         => $request->amount,
        'date'           => $request->date ?? now(),
        'payment_method' => $request->payment_method,
        'status'         => $request->status,
        'description'    => $request->description,
    ]);

    return redirect()->route('transaksis.index')
        ->with('success', 'Transaksi berhasil ditambahkan.');
}



    /**
     * Detail transaksi tertentu.
     */
    public function show(Transaksi $transaksi)
    {
        return view('transaksis.show', compact('transaksi'));
    }

    /**
     * Form edit transaksi.
     */
    public function edit(Transaksi $transaksi)
    {
        $donors     = Donor::all();
        $jenisZakat = JenisZakat::all();
        return view('transaksis.edit', compact('transaksi', 'donors', 'jenisZakat'));
    }

    /**
     * Update transaksi di database.
     */
    public function update(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'donor_id'       => 'required|exists:donors,id',
            'jenis_zakat_id' => 'required|exists:jenis_zakats,id',
            'amount'         => 'required|numeric|min:1',
            'date'           => 'required|date',
            'payment_method' => 'required|in:cash,transfer,online',
            'status'         => 'required|in:pending,confirmed,rejected',
            'description'    => 'nullable|string',
        ]);

        $transaksi->update($request->only([
            'donor_id',
            'jenis_zakat_id',
            'amount',
            'date',
            'payment_method',
            'status',
            'description',
        ]));

        return redirect()->route('transaksis.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    /**
     * Hapus transaksi dari database.
     */
    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();
        return redirect()->route('transaksis.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}
