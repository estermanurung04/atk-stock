<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\Stok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StokKeluarController extends Controller
{
    public function index()
    {
        $barangs = Barang::with('stok')->orderBy('nama_barang')->get();
        $riwayat = Transaksi::with('barang')
            ->where('jenis', 'keluar')
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();
            
        return view('stok_keluar', compact('barangs', 'riwayat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_barang' => 'required|exists:barangs,id',
            'jumlah' => 'required|numeric|min:1',
            'tanggal' => 'required|date',
            'tujuan' => 'required|string',
        ]);

        // Cek stok mencukupi
        $stok = Stok::find($request->id_barang);
        if (!$stok || $stok->jumlah < $request->jumlah) {
            return back()->with('error', 'Stok tidak mencukupi! Sisa stok: ' . ($stok->jumlah ?? 0))->withInput();
        }

        // Simpan transaksi
        Transaksi::create([
            'id_barang' => $request->id_barang,
            'jenis' => 'keluar',
            'jumlah' => $request->jumlah,
            'tanggal' => $request->tanggal,
            'tujuan_keterangan' => $request->tujuan,
            'id_user' => Auth::id(),
        ]);

        // Update stok
        $stok->decrement('jumlah', $request->jumlah);

        return redirect()->route('stok-keluar')->with('success', 'Stok keluar berhasil dicatat');
    }
}