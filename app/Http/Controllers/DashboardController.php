<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pertandingan;
use App\Models\Pemesanan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
  //Tampilkan halaman dashboard//

    public function index()
    {
        $penggunaLogin = Auth::user();
        
        // Statistik untuk dashboard
        $totalPertandingan = Pertandingan::count();
        $pertandinganTersedia = Pertandingan::where('status', 'tersedia')->count();
        
        if ($penggunaLogin->peran === 'admin') {
            $totalPemesanan = Pemesanan::count();
            $pemesananDibayar = Pemesanan::where('status_pembayaran', 'dibayar')->count();
        } else {
            $totalPemesanan = Pemesanan::where('id_pengguna', $penggunaLogin->id_pengguna)->count();
            $pemesananDibayar = Pemesanan::where('id_pengguna', $penggunaLogin->id_pengguna)
                                        ->where('status_pembayaran', 'dibayar')
                                        ->count();
        }

        //Pertandingan mendatang (5 terdekat)//
        $pertandinganMendatang = Pertandingan::where('status', 'tersedia')
                                            ->where('tanggal_waktu_pertandingan', '>', now())
                                            ->orderBy('tanggal_waktu_pertandingan', 'asc')
                                            ->limit(5)
                                            ->get();

        return view('dashboard', compact(
            'penggunaLogin',
            'totalPertandingan',
            'pertandinganTersedia',
            'totalPemesanan',
            'pemesananDibayar',
            'pertandinganMendatang'
        ));
    }
}