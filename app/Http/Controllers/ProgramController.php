<?php
namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProgramController extends Controller
{
    /**
     * Tampilkan semua data program
     */
    public function index()
    {
        $programs = Program::latest()->get();
        return view('programs.index', compact('programs'));
    }

    /**
     * Form tambah program
     */
    public function create()
    {
        return view('programs.create');
    }

    /**
     * Simpan program baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'foto'            => 'required|mimes:jpg,png,jpeg|max:2048',
            'nama_program'    => 'required|unique:programs',
            'deskripsi'       => 'required|string',
            'anggaran'        => 'required|numeric',
            'dana_terkumpul'  => 'nullable|numeric',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'status'          => 'required|in:aktif,nonaktif',
        ]);

        $program = new Program;

        if ($request->hasFile('foto')) {
            $name = uniqid() . '.' . $request->foto->extension();
            $request->foto->storeAs('public/foto_program', $name);
            $program->foto = $name;
        }

        $program->nama_program    = $request->nama_program;
        $program->deskripsi       = $request->deskripsi;
        $program->anggaran        = $request->anggaran;
        $program->dana_terkumpul  = $request->dana_terkumpul ?? 0;
        $program->tanggal_mulai   = $request->tanggal_mulai;
        $program->tanggal_selesai = $request->tanggal_selesai;
        $program->status          = $request->status;
        $program->save();

        return redirect()->route('programs.index')->with('success', 'Program berhasil ditambahkan');
    }

    /**
     * Detail program
     */
    public function show($id)
    {
        $program = Program::findOrFail($id);
        return view('programs.show', compact('program'));
    }

    /**
     * Form edit program
     */
    public function edit($id)
    {
        $program = Program::findOrFail($id);
        return view('programs.edit', compact('program'));
    }

    /**
     * Update program
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'foto'            => 'nullable|mimes:jpg,png,jpeg|max:2048',
            'nama_program'    => 'required',
            'deskripsi'       => 'required|string',
            'anggaran'        => 'required|numeric',
            'dana_terkumpul'  => 'nullable|numeric',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'status'          => 'required|in:aktif,nonaktif',
        ]);

        $program = Program::findOrFail($id);

        if ($request->hasFile('foto')) {
            // Hapus foto lama
            if ($program->foto && Storage::exists('public/foto_program/' . $program->foto)) {
                Storage::delete('public/foto_program/' . $program->foto);
            }

            // Simpan foto baru
            $name = uniqid() . '.' . $request->foto->extension();
            $request->foto->storeAs('public/foto_program', $name);
            $program->foto = $name;
        }

        $program->nama_program    = $request->nama_program;
        $program->deskripsi       = $request->deskripsi;
        $program->anggaran        = $request->anggaran;
        $program->dana_terkumpul  = $request->dana_terkumpul ?? 0;
        $program->tanggal_mulai   = $request->tanggal_mulai;
        $program->tanggal_selesai = $request->tanggal_selesai;
        $program->status          = $request->status;
        $program->save();

        return redirect()->route('programs.index')->with('success', 'Program berhasil diperbarui');
    }

    /**
     * Hapus program
     */
    public function destroy($id)
    {
        $program = Program::findOrFail($id);

        // Hapus foto dari storage
        if ($program->foto && Storage::exists('public/foto_program/' . $program->foto)) {
            Storage::delete('public/foto_program/' . $program->foto);
        }

        $program->delete();
        return redirect()->route('programs.index')->with('success', 'Program berhasil dihapus');
    }
}
