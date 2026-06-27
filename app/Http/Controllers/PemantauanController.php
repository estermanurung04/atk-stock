<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Support\Facades\DB;

class PemantauanController extends Controller
{
    public function index()
    {
        $data = DB::table('barangs')
            ->leftJoin('kategoris', 'barangs.id_kategori', '=', 'kategoris.id')
            ->leftJoin('stoks', 'barangs.id', '=', 'stoks.id_barang')
            ->select(
                'barangs.kode_barang',
                'barangs.nama_barang',
                'kategoris.nama_kategori',
                'barangs.satuan',
                'barangs.stok_minimal',
                DB::raw('COALESCE(stoks.jumlah, 0) as stok')
            )
            ->orderBy('barangs.nama_barang')
            ->get();

        return view('pemantauan', compact('data'));
    }
}