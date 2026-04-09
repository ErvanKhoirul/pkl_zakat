<?php
namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\Program;
use Illuminate\Http\Request;

class DonasiController extends Controller
{
    // ================================
    // DONASI UMUM
    // ================================
    public function index()
    {
        $total_donasi = Donasi::sum('nominal');
        $target       = 1000000; // target umum 1 juta

        $progress = $target > 0 ? ($total_donasi / $target) * 100 : 0;
        $progress = min(100, $progress);

        return view('donasi.index', [
            'total_donasi' => $total_donasi,
            'target'       => $target,
            'progress'     => $progress,
        ]);
    }

    // Donasi umum kirim
    public function kirim(Request $request)
    {
        $request->validate([
            'nama'    => 'required|string|max:100',
            'email'   => 'required|email',
            'nominal' => 'required|numeric|min:1000',
            'pesan'   => 'nullable|string|max:1000',
        ]);

        Donasi::create([
            'nama'       => $request->nama,
            'email'      => $request->email,
            'nominal'    => $request->nominal,
            'pesan'      => $request->pesan,
            'program_id' => null, // donasi umum
        ]);

        return back()->with('success', 'Terima kasih atas donasi Anda!');
    }

    // ================================
    // DONASI USER (Form & Store)
    // ================================
    public function userForm($id)
    {

    $program = Program::findOrFail($id);

    return view('donasi.userForm', compact('program'));

    }

    public function userStore(Request $request)
    {
        $request->validate([
            'nama'           => 'required|string|max:100',
            'email'          => 'required|email',
            'nominal'        => 'required|numeric|min:1000',
            'payment_method' => 'required|in:cash,transfer,online',
            'bank_name'      => 'nullable|required_if:payment_method,transfer|in:mandiri,bca,bni',
            'ewallet_name'   => 'nullable|required_if:payment_method,online|in:dana,ovo,gopay',
            'pesan'          => 'nullable|string|max:1000',
        ]);

        Donasi::create([
            'nama'           => $request->nama,
            'email'          => $request->email,
            'nominal'        => $request->nominal,
            'payment_method' => $request->payment_method,
            'bank_name'      => $request->bank_name,
            'ewallet_name'   => $request->ewallet_name,
            'pesan'          => $request->pesan,
            'program_id'     => $request->program_id,
        ]);
        // Tambah saldo program umum
    $program = Program::find($request->program_id);

     if ($program) {
       $program->dana_terkumpul += $request->nominal;
      $program->save();
}

        return back()->with('success', 'Donasi Anda berhasil dikirim!');

    }

    // ================================
    // DONASI PROGRAM (user)
    // ================================
    public function formProgram($id)
    {
        $program = Program::findOrFail($id);

        return view('program.donasi', compact('program'));
    }

    public function storeProgram(Request $request, $id)
    {
        $request->validate([
            'nominal' => 'required|numeric|min:1000',
            'nama'    => 'nullable|string|max:255',
        ]);

        $program = Program::findOrFail($id);

        // Simpan donasi ke tabel donasi + relasi program
        Donasi::create([
            'program_id' => $program->id,
            'nama'       => $request->nama ?? 'Hamba Allah',
            'nominal'    => $request->nominal,
            'email'      => null,
            'pesan'      => null,
        ]);

        // Update dana program
        $program->dana_terkumpul += $request->nominal;
        $program->save();

        return redirect()
            ->route('program.show', $program->id)
            ->with('success', 'Donasi berhasil, terima kasih!');
    }
}
