<?php
namespace App\Http\Controllers;

use App\Models\JenisZakat;
use Illuminate\Http\Request;

class JenisZakatController extends Controller
{
    public function index()
    {
        $jenisZakat = JenisZakat::latest()->paginate(10);
        return view('jenis_zakat.index', compact('jenisZakat'));
    }

    public function create()
    {
        return view('jenis_zakat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_zakat' => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);

        JenisZakat::create($request->all());

        return redirect()->route('jenis_zakat.index')->with('success', 'Jenis zakat berhasil ditambahkan.');
    }

    public function show(JenisZakat $jenisZakat)
    {
        return view('jenis_zakat.show', compact('jenisZakat'));
    }

    public function edit(JenisZakat $jenisZakat)
    {
        return view('jenis_zakat.edit', compact('jenisZakat'));
    }

    public function update(Request $request, JenisZakat $jenisZakat)
    {
        $request->validate([
            'jenis_zakat' => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);

        $jenisZakat->update($request->all());

        return redirect()->route('jenis_zakat.index')->with('success', 'Jenis zakat berhasil diperbarui.');
    }

    public function destroy(JenisZakat $jenisZakat)
    {
        $jenisZakat->delete();
        return redirect()->route('jenis_zakat.index')->with('success', 'Jenis zakat berhasil dihapus.');
    }
}
