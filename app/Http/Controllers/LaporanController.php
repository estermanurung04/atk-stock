<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Barang;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.index');
    }

    public function cetakPDF(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;

        // Data mutasi
        $mutasi = Transaksi::with('barang')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal', 'asc')
            ->get();

        // Data stok akhir
        $stokAkhir = DB::table('barangs')
            ->leftJoin('stoks', 'barangs.id', '=', 'stoks.id_barang')
            ->select('barangs.nama_barang', 'barangs.satuan', DB::raw('COALESCE(stoks.jumlah, 0) as stok_akhir'))
            ->orderBy('barangs.nama_barang')
            ->get();

        $data = [
            'bulan' => $bulan,
            'tahun' => $tahun,
            'nama_bulan' => $this->getNamaBulan($bulan),
            'mutasi' => $mutasi,
            'stokAkhir' => $stokAkhir,
            'tanggal_cetak' => date('d F Y')
        ];

        $pdf = Pdf::loadView('laporan.cetak', $data);
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->stream("laporan_stok_{$bulan}_{$tahun}.pdf");
    }

    private function getNamaBulan($bulan)
    {
        $nama = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        return $nama[$bulan];
    }
}