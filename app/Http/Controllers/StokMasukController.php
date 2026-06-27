<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\Stok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StokMasukController extends Controller
{
    public function index()
    {
        $barangs = Barang::orderBy('nama_barang')->get();
        $riwayat = Transaksi::with('barang')
            ->where('jenis', 'masuk')
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();
            
        return view('stok_masuk', compact('barangs', 'riwayat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_barang' => 'required|exists:barangs,id',
            'jumlah' => 'required|numeric|min:1',
            'tanggal' => 'required|date',
        ]);

        // Simpan transaksi
        $transaksi = Transaksi::create([
            'id_barang' => $request->id_barang,
            'jenis' => 'masuk',
            'jumlah' => $request->jumlah,
            'tanggal' => $request->tanggal,
            'tujuan_keterangan' => $request->keterangan,
            'id_user' => Auth::id(),
        ]);

        // Update stok
        $stok = Stok::find($request->id_barang);
        if ($stok) {
            $stok->increment('jumlah', $request->jumlah);
        } else {
            Stok::create([
                'id_barang' => $request->id_barang,
                'jumlah' => $request->jumlah
            ]);
        }

        return redirect()->route('stok-masuk')->with('success', 'Stok masuk berhasil ditambahkan');
    }
}