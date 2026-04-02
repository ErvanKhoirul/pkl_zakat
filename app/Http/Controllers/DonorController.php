<?php
namespace App\Http\Controllers;

use App\Models\Donor;
use Illuminate\Http\Request;

class DonorController extends Controller
{
    /**
     * Tampilkan daftar donor dengan fitur filter.
     */
    public function index(Request $request)
    {
        $query = Donor::query();

        // Filter: Nama Donor
        if ($request->filled('nama')) {
            $query->where('nama', 'like', '%' . $request->nama . '%');
        }

        // Filter: Nama Keluarga
        if ($request->filled('nama_keluarga')) {
            $query->where('nama_keluarga', 'like', '%' . $request->nama_keluarga . '%');
        }

        // Filter: Alamat
        if ($request->filled('address')) {
            $query->where('address', 'like', '%' . $request->address . '%');
        }

        // Filter: Sosial Media
        if ($request->filled('sosmed')) {
            $query->where('sosmed', 'like', '%' . $request->sosmed . '%');
        }

        // Filter: Tipe Donatur
        if ($request->filled('tipe_donatur')) {
            $query->where('tipe_donatur', 'like', '%' . $request->tipe_donatur . '%');
        }

        // Filter: Donatur
        if ($request->filled('donatur')) {
            $query->where('donatur', 'like', '%' . $request->donatur . '%');
        }

        // Ambil data dengan pagination
        $donors = $query->orderBy('nama', 'asc')->paginate(10);

        return view('donors.index', compact('donors'));
    }

    /**
     * Tampilkan form tambah donor.
     */
    public function create()
    {
        return view('donors.create');
    }

    /**
     * Simpan data donor baru.
     */
   public function store(Request $request)
{
    $request->validate([
        'nama'          => 'required|string|max:255',
        'nama_keluarga' => 'nullable|string|max:255',
        'alamat'        => 'nullable|string',
        'no_telepon'    => 'nullable|string|max:20',
        'sosial_media'  => 'nullable|string|max:255',
        'tipe_donatur'  => 'nullable|string|max:255',
        'donatur'       => 'nullable|string|max:255',
    ]);

    Donor::create([
        'nama'          => $request->nama,
        'nama_keluarga' => $request->nama_keluarga,
        'alamat'        => $request->alamat,
        'no_telepon'    => $request->no_telepon,
        'sosial_media'  => $request->sosial_media,
        'tipe_donatur'  => $request->tipe_donatur,
        'donatur'       => $request->donatur,
        'user_id'       => auth()->id(),
    ]);

    return redirect()->route('donors.index')
        ->with('success', 'Data donor berhasil ditambahkan.');
}
    /**
     * Tampilkan detail donor.
     */
    public function show($id)
    {
        $donor = Donor::findOrFail($id);
        return view('donors.show', compact('donor'));
    }

    /**
     * Tampilkan form edit donor.
     */
    public function edit($id)
    {
        $donor = Donor::findOrFail($id);
        return view('donors.edit', compact('donor'));
    }

    /**
     * Update data donor.
     */
   public function update(Request $request, $id)
{
    $request->validate([
        'nama'          => 'required|string|max:255',
        'nama_keluarga' => 'nullable|string|max:255',
        'alamat'        => 'nullable|string',
        'no_telepon'    => 'nullable|string|max:20',
        'sosial_media'  => 'nullable|string|max:255',
        'tipe_donatur'  => 'nullable|string|max:255',
        'donatur'       => 'nullable|string|max:255',
    ]);

    $donor = Donor::findOrFail($id);

    $donor->update([
        'nama'          => $request->nama,
        'nama_keluarga' => $request->nama_keluarga,
        'alamat'        => $request->alamat,
        'no_telepon'    => $request->no_telepon,
        'sosial_media'  => $request->sosial_media,
        'tipe_donatur'  => $request->tipe_donatur,
        'donatur'       => $request->donatur,
    ]);

    return redirect()->route('donors.index')
        ->with('success', 'Data donor berhasil diperbarui.');
}

    /**
     * Hapus donor.
     */
    public function destroy($id)
    {
        $donor = Donor::findOrFail($id);
        $donor->delete();

        return redirect()->route('donors.index')->with('success', 'Data donor berhasil dihapus.');
    }
}
