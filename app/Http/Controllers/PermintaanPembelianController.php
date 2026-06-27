<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\PermintaanPembelian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class PermintaanPembelianController extends Controller
{
    // Halaman buat permintaan (Admin)
    public function create()
    {
        $barangMenipis = DB::table('barangs')
            ->leftJoin('stoks', 'barangs.id', '=', 'stoks.id_barang')
            ->whereRaw('COALESCE(stoks.jumlah, 0) <= barangs.stok_minimal')
            ->select('barangs.*', DB::raw('COALESCE(stoks.jumlah, 0) as stok_saat_ini'))
            ->get();
            
        $semuaBarang = Barang::orderBy('nama_barang')->get();
        
        return view('permintaan_pembelian.create', compact('barangMenipis', 'semuaBarang'));
    }
    
    // Simpan permintaan
   public function store(Request $request)
{
    // Validasi
    $request->validate([
        'barang' => 'required|array',
    ]);
    
    // Filter barang yang jumlahnya > 0
    $barangDipilih = [];
    if ($request->has('barang')) {
        foreach ($request->barang as $item) {
            if (isset($item['jumlah']) && $item['jumlah'] > 0) {
                $barang = Barang::find($item['id']);
                if ($barang) {
                    $barangDipilih[] = [
                        'id' => $barang->id,
                        'kode' => $barang->kode_barang,
                        'nama' => $barang->nama_barang,
                        'jumlah' => (int)$item['jumlah'],
                        'satuan' => $barang->satuan
                    ];
                }
            }
        }
    }
    
    // Cek apakah ada barang yang dipilih
    if (empty($barangDipilih)) {
        return redirect()->back()->with('error', 'Pilih minimal 1 barang dengan jumlah lebih dari 0');
    }
    
    // Generate Nomor PO
    $count = PermintaanPembelian::count();
    $nomorPO = 'PO/BBWS/' . date('Ymd') . '/' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);
    
    // Simpan ke database
    $permintaan = PermintaanPembelian::create([
        'nomor_po' => $nomorPO,
        'tanggal_permintaan' => now(),
        'daftar_barang' => $barangDipilih,
        'status' => 'menunggu_approval',
        'dibuat_oleh' => Auth::id(),
    ]);
    
    if ($permintaan) {
        return redirect()->route('permintaan.index')->with('success', 'Permintaan pembelian berhasil dibuat! No. PO: ' . $nomorPO);
    } else {
        return redirect()->back()->with('error', 'Gagal menyimpan permintaan. Silakan coba lagi.');
    }
}
    
    // Daftar permintaan
    public function index()
    {
        if (Auth::user()->role == 'kepala') {
            $permintaans = PermintaanPembelian::orderBy('created_at', 'desc')->get();
        } else {
            $permintaans = PermintaanPembelian::where('dibuat_oleh', Auth::id())
                ->orderBy('created_at', 'desc')
                ->get();
        }
        
        return view('permintaan_pembelian.index', compact('permintaans'));
    }
    
    // Detail permintaan
    public function show($id)
    {
        $permintaan = PermintaanPembelian::with('pembuat', 'penyetuju')->findOrFail($id);
        
        if (Auth::user()->role != 'kepala' && $permintaan->dibuat_oleh != Auth::id()) {
            abort(403);
        }
        
        return view('permintaan_pembelian.show', compact('permintaan'));
    }
    
    // Approve permintaan (Kepala)
public function approve($id)
{
    try {
        $permintaan = PermintaanPembelian::findOrFail($id);
        
        if ($permintaan->status != 'menunggu_approval') {
            return redirect()->route('permintaan.index')->with('error', 'Permintaan sudah diproses sebelumnya.');
        }
        
        // Update status
        $permintaan->update([
            'status' => 'disetujui',
            'disetujui_oleh' => Auth::id(),
            'tanggal_disetujui' => now()
        ]);
        
        // Generate PDF
        try {
            $daftarBarang = $permintaan->daftar_barang;
            
            $pdf = Pdf::loadView('permintaan_pembelian.pdf', [
                'permintaan' => $permintaan,
                'daftarBarang' => $daftarBarang,
                'tanggal' => now()
            ]);
            
            $pdfPath = storage_path('app/public/PO_' . $permintaan->nomor_po . '.pdf');
            
            // Buat folder jika belum ada
            if (!is_dir(storage_path('app/public'))) {
                mkdir(storage_path('app/public'), 0777, true);
            }
            
            $pdf->save($pdfPath);
            
        } catch (\Exception $e) {
            // PDF gagal dibuat tapi data tetap tersimpan
            // Tidak perlu redirect error, hanya catat
        }
        
        return redirect()->route('permintaan.index')->with('success', 'Permintaan pembelian disetujui.');
        
    } catch (\Exception $e) {
        return redirect()->route('permintaan.index')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}
    
    // Tolak permintaan (Kepala)
public function reject(Request $request, $id)
{
    try {
        $request->validate([
            'alasan' => 'required|string'
        ]);
        
        $permintaan = PermintaanPembelian::findOrFail($id);
        
        if ($permintaan->status != 'menunggu_approval') {
            return redirect()->route('permintaan.index')->with('error', 'Permintaan sudah diproses sebelumnya.');
        }
        
        $permintaan->update([
            'status' => 'ditolak',
            'keterangan_penolakan' => $request->alasan
        ]);
        
        return redirect()->route('permintaan.index')->with('success', 'Permintaan pembelian ditolak.');
        
    } catch (\Exception $e) {
        return redirect()->route('permintaan.index')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}
    
    // Cetak PDF
public function cetakPDF($id)
{
    $permintaan = PermintaanPembelian::with('pembuat', 'penyetuju')->findOrFail($id);
    $daftarBarang = $permintaan->daftar_barang;
    
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('permintaan_pembelian.pdf', [
        'permintaan' => $permintaan,
        'daftarBarang' => $daftarBarang,
        'tanggal' => now()
    ]);
    
    // Ganti karakter / dengan _ untuk nama file
    $namaFile = 'PO_' . str_replace('/', '_', $permintaan->nomor_po) . '.pdf';
    
    return $pdf->stream($namaFile);
}
}