<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function index()
    {
        return view('kontak.index');
    }

    public function kirim(Request $request)
    {
        $request->validate([
            'nama'  => 'required|string|max:100',
            'email' => 'required|email',
            'pesan' => 'required|string|max:1000',
        ]);

        // Contoh: Simpan ke database atau kirim email
        // Mail::to('info@zakatyatim.or.id')->send(new PesanKontakMail($request->all()));

        return back()->with('success', 'Pesan Anda berhasil dikirim. Terima kasih sudah menghubungi kami!');
    }
}
