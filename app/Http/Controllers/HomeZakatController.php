<?php
namespace App\Http\Controllers;

use App\Models\Mustahik;
use App\Models\Muzakki;
use App\Models\Zakat;

class HomeZakatController extends Controller
{
    public function index()
    {
        $totalZakat    = Zakat::sum('jumlah');
        $totalMustahik = Mustahik::count();
        $totalMuzakki  = Muzakki::count();
        $zakatTerbaru  = Zakat::latest()->take(5)->get();

        return view('beranda', compact(
            'totalZakat',
            'totalMustahik',
            'totalMuzakki',
            'zakatTerbaru'
        ));
    }
}
