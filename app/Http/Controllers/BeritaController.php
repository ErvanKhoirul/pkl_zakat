<?php
namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    /**
     * Tampilkan semua berita
     */
    public function index()
    {
        $beritas = Berita::latest()->paginate(10);
        return view('beritas.index', compact('beritas'));
    }

    /**
     * Form tambah berita
     */
    public function create()
    {
        return view('beritas.create');
    }

    /**
     * Simpan berita baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'   => 'required|string|max:255',
            'penulis' => 'required|string|max:100',
            'tanggal' => 'required|date',
            'status'  => 'required|in:publish,draft',
            'isi'     => 'required|string',
            'gambar'  => 'nullable|mimes:jpg,jpeg,png|max:2048',
            'video'   => 'nullable|mimes:mp4,mov,avi,wmv|max:50000',
        ]);

        $berita = new Berita;

        // Upload Gambar
        if ($request->hasFile('gambar')) {
            $name = uniqid() . '.' . $request->gambar->extension();
            $request->gambar->storeAs('public/foto_berita', $name);
            $berita->gambar = $name;
        }

        // Upload Video
        if ($request->hasFile('video')) {
            $videoName = uniqid() . '.' . $request->video->extension();
            $request->video->storeAs('public/video_berita', $videoName);
            $berita->video = $videoName;
        }

        $berita->judul   = $request->judul;
        $berita->penulis = $request->penulis;
        $berita->tanggal = $request->tanggal;
        $berita->status  = $request->status;
        $berita->isi     = $request->isi;
        $berita->save();

        return redirect()->route('beritas.index')->with('success', 'Berita berhasil ditambahkan');
    }

    /**
     * Detail berita
     */
    public function show($id)
    {
        $berita = Berita::findOrFail($id);
        return view('beritas.show', compact('berita'));
    }

    /**
     * Form edit berita
     */
    public function edit($id)
    {
        $berita = Berita::findOrFail($id);
        return view('beritas.edit', compact('berita'));
    }

    /**
     * Update berita
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'judul'   => 'required|string|max:255',
            'penulis' => 'required|string|max:100',
            'tanggal' => 'required|date',
            'status'  => 'required|in:publish,draft',
            'isi'     => 'required|string',
            'gambar'  => 'nullable|mimes:jpg,jpeg,png|max:2048',
            'video'   => 'nullable|mimes:mp4,mov,avi,wmv|max:50000',
        ]);

        $berita = Berita::findOrFail($id);

        // Update Gambar
        if ($request->hasFile('gambar')) {

            if ($berita->gambar && Storage::exists('public/foto_berita/' . $berita->gambar)) {
                Storage::delete('public/foto_berita/' . $berita->gambar);
            }

            $name = uniqid() . '.' . $request->gambar->extension();
            $request->gambar->storeAs('public/foto_berita', $name);
            $berita->gambar = $name;
        }

        // Update Video
        if ($request->hasFile('video')) {

            if ($berita->video && Storage::exists('public/video_berita/' . $berita->video)) {
                Storage::delete('public/video_berita/' . $berita->video);
            }

            $videoName = uniqid() . '.' . $request->video->extension();
            $request->video->storeAs('public/video_berita', $videoName);
            $berita->video = $videoName;
        }

        $berita->judul   = $request->judul;
        $berita->penulis = $request->penulis;
        $berita->tanggal = $request->tanggal;
        $berita->status  = $request->status;
        $berita->isi     = $request->isi;
        $berita->save();

        return redirect()->route('beritas.index')->with('success', 'Berita berhasil diperbarui');
    }

    /**
     * Hapus berita
     */
    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);

        if ($berita->gambar && Storage::exists('public/foto_berita/' . $berita->gambar)) {
            Storage::delete('public/foto_berita/' . $berita->gambar);
        }

        if ($berita->video && Storage::exists('public/video_berita/' . $berita->video)) {
            Storage::delete('public/video_berita/' . $berita->video);
        }

        $berita->delete();

        return redirect()->route('beritas.index')->with('success', 'Berita berhasil dihapus');
    }
}
