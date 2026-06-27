@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white">
        <h5><i class="fas fa-database"></i> Backup Database</h5>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            <strong>Informasi:</strong> Backup akan mengekspor semua data dari tabel berikut:
            <ul class="mt-2 mb-0">
                <li>Kategori Barang</li>
                <li>Data Barang ATK</li>
                <li>Stok Saat Ini</li>
                <li>Riwayat Transaksi (Stok Masuk & Keluar)</li>
                <li>Data User (Petugas & Kepala)</li>
                <li>Permintaan Pembelian</li>
            </ul>
        </div>
        
        <div class="text-center py-5">
            <i class="fas fa-database" style="font-size: 80px; color: #6c5ce7;"></i>
            <h4 class="mt-3">Backup Database</h4>
            <p class="text-muted">Klik tombol di bawah untuk mengekspor semua data ke file ZIP (format CSV)</p>
            
            <form method="POST" action="{{ route('backup.export') }}" style="display: inline-block;">
                @csrf
                <button type="submit" class="btn btn-success btn-lg px-5 py-3" onclick="return confirm('Yakin ingin melakukan backup database?')">
                    <i class="fas fa-download"></i> Download Backup Sekarang
                </button>
            </form>
        </div>
        
        <div class="alert alert-warning mt-4">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>Catatan:</strong> Backup hanya untuk data, tidak termasuk struktur database. 
            File backup akan otomatis terhapus setelah diunduh.
        </div>
    </div>
</div>
@endsection