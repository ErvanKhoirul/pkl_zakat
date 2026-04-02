<?php
namespace App\Http\Controllers;

use App\Models\Distribution;
use App\Models\JenisZakat;
use App\Models\Program;
use App\Models\Recipient;
use Illuminate\Http\Request;

class DistributionController extends Controller
{
    public function index()
    {
        $distributions = Distribution::with(['recipient', 'program', 'jenisZakat'])->latest()->paginate(10);
        return view('distributions.index', compact('distributions'));
    }

    public function create()
    {
        $recipients = Recipient::all();
        $programs   = Program::all();
        $jenisZakat = JenisZakat::all();
        return view('distributions.create', compact('recipients', 'programs', 'jenisZakat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'recipient_id'   => 'required|exists:recipients,id',
            'program_id'     => 'nullable|exists:programs,id',
            'jenis_zakat_id' => 'required|exists:jenis_zakats,id',
            'amount'         => 'required|numeric|min:0',
            'date'           => 'required|date',
            'description'    => 'nullable|string',
        ]);

        Distribution::create($request->all());

        return redirect()->route('distributions.index')->with('success', 'Distribusi berhasil ditambahkan.');
    }

    public function show(Distribution $distribution)
    {
        return view('distributions.show', compact('distribution'));
    }

    public function edit(Distribution $distribution)
    {
        $recipients = Recipient::all();
        $programs   = Program::all();
        $jenisZakat = JenisZakat::all();
        return view('distributions.edit', compact('distribution', 'recipients', 'programs', 'jenisZakat'));
    }

    public function update(Request $request, Distribution $distribution)
    {
        $request->validate([
            'recipient_id'   => 'required|exists:recipients,id',
            'program_id'     => 'nullable|exists:programs,id',
            'jenis_zakat_id' => 'required|exists:jenis_zakats,id',
            'amount'         => 'required|numeric|min:0',
            'date'           => 'required|date',
            'description'    => 'nullable|string',
        ]);

        $distribution->update($request->all());

        return redirect()->route('distributions.index')->with('success', 'Distribusi berhasil diperbarui.');
    }

    public function destroy(Distribution $distribution)
    {
        $distribution->delete();
        return redirect()->route('distributions.index')->with('success', 'Distribusi berhasil dihapus.');
    }
}
