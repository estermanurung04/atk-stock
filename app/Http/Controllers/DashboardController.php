<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Barang::count();
        
        $masukBulanIni = Transaksi::where('jenis', 'masuk')
            ->whereMonth('tanggal', date('m'))
            ->whereYear('tanggal', date('Y'))
            ->sum('jumlah');
            
        $keluarBulanIni = Transaksi::where('jenis', 'keluar')
            ->whereMonth('tanggal', date('m'))
            ->whereYear('tanggal', date('Y'))
            ->sum('jumlah');
            
        $barangMenipis = DB::table('barangs')
            ->leftJoin('stoks', 'barangs.id', '=', 'stoks.id_barang')
            ->whereRaw('COALESCE(stoks.jumlah, 0) <= barangs.stok_minimal')
            ->count();

        return view('dashboard', compact('totalBarang', 'masukBulanIni', 'keluarBulanIni', 'barangMenipis'));
    }
}