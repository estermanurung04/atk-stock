<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with('barang', 'user');

        // Filter berdasarkan jenis (masuk/keluar)
        if ($request->filled('jenis') && $request->jenis != 'semua') {
            $query->where('jenis', $request->jenis);
        }

        // Filter berdasarkan rentang tanggal
        if ($request->filled('dari_tanggal')) {
            $query->whereDate('tanggal', '>=', $request->dari_tanggal);
        }
        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('tanggal', '<=', $request->sampai_tanggal);
        }

        // Pencarian berdasarkan nama barang atau keterangan
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('barang', function($barang) use ($search) {
                    $barang->where('nama_barang', 'like', "%{$search}%")
                           ->orWhere('kode_barang', 'like', "%{$search}%");
                })->orWhere('tujuan_keterangan', 'like', "%{$search}%");
            });
        }

        $transaksis = $query->orderBy('tanggal', 'desc')
                            ->orderBy('created_at', 'desc')
                            ->paginate(20);

        return view('riwayat', compact('transaksis'));
    }
}