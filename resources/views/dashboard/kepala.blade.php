@extends('layouts.app')

@section('content')
<style>
    .stat-card {
        border-radius: 20px;
        border: none;
        transition: transform 0.3s ease;
        overflow: hidden;
    }
    .stat-card:hover {
        transform: translateY(-5px);
    }
    .stat-number {
        font-size: 32px;
        font-weight: 800;
    }
    .card-primary { background: linear-gradient(135deg, #0a3a5c, #1a5d7a); color: white; }
    .card-warning { background: linear-gradient(135deg, #e68a00, #f9b81b); color: #0a3a5c; }
    .card-success { background: linear-gradient(135deg, #0f4c3a, #1b5e4a); color: white; }
    .card-info { background: linear-gradient(135deg, #2980b9, #3498db); color: white; }
    .menu-card {
        border-radius: 15px;
        border: none;
        transition: all 0.3s ease;
        text-align: center;
        padding: 20px;
        background: white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        text-decoration: none;
        display: block;
    }
    .menu-card:hover {
        transform: translateY(-5px);
        background: linear-gradient(135deg, #f9b81b 0%, #f4a100 100%);
    }
    .menu-card:hover i,
    .menu-card:hover h6 {
        color: #0a3a5c;
    }
    .menu-card i {
        font-size: 35px;
        color: #f9b81b;
        margin-bottom: 10px;
        display: block;
    }
    .menu-card h6 {
        font-weight: 600;
        color: #333;
        margin-bottom: 5px;
    }
    .alert-warning-custom {
        background: linear-gradient(135deg, #fff8e1 0%, #ffecb3 100%);
        border-left: 5px solid #f9b81b;
        border-radius: 12px;
    }
</style>

<!-- BARIS 1: 4 KARTU STATISTIK UNTUK KEPALA -->
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card stat-card card-primary">
            <div class="card-body">
                <div class="stat-number">{{ $totalBarang }}</div>
                <div>Total Barang</div>
                <i class="fas fa-boxes float-end" style="font-size: 45px; opacity: 0.3;"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card stat-card card-warning">
            <div class="card-body">
                <div class="stat-number">{{ $menungguApproval }}</div>
                <div>Menunggu Approval</div>
                <i class="fas fa-clock float-end" style="font-size: 45px; opacity: 0.3;"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card stat-card card-success">
            <div class="card-body">
                <div class="stat-number">{{ $permintaanBulanIni }}</div>
                <div>Permintaan Bulan Ini</div>
                <i class="fas fa-shopping-cart float-end" style="font-size: 45px; opacity: 0.3;"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card stat-card card-info">
            <div class="card-body">
                <div class="stat-number">{{ $barangMenipis }}</div>
                <div>Barang Stok Menipis</div>
                <i class="fas fa-exclamation-triangle float-end" style="font-size: 45px; opacity: 0.3;"></i>
            </div>
        </div>
    </div>
</div>

<!-- BARIS 2: MENU KEPALA (TANPA INPUT STOK) -->
<div class="row mb-4">
    <div class="col-md-12">
        <h5 class="mb-3" style="color: #0a3a5c; font-weight: 700;">
            <i class="fas fa-bolt" style="color: #f9b81b;"></i> Menu Kepala
        </h5>
    </div>
    <div class="col-md-3 mb-3">
        <a href="{{ url('/permintaan') }}" class="menu-card">
            <i class="fas fa-check-circle"></i>
            <h6>Approve Permintaan</h6>
        </a>
    </div>
    <div class="col-md-3 mb-3">
        <a href="{{ url('/pemantauan') }}" class="menu-card">
            <i class="fas fa-chart-line"></i>
            <h6>Pemantauan Stok</h6>
        </a>
    </div>
    <div class="col-md-3 mb-3">
        <a href="{{ url('/laporan') }}" class="menu-card">
            <i class="fas fa-file-alt"></i>
            <h6>Cetak Laporan</h6>
        </a>
    </div>
    <div class="col-md-3 mb-3">
        <a href="{{ url('/permintaan') }}" class="menu-card">
            <i class="fas fa-history"></i>
            <h6>Riwayat Permintaan</h6>
        </a>
    </div>
</div>

<!-- BARIS 3: PERINGATAN STOK MENIPIS -->
@if($barangMenipis > 0)
<div class="row mb-4">
    <div class="col-md-12">
        <div class="alert alert-warning-custom">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>Peringatan!</strong> Terdapat <strong>{{ $barangMenipis }}</strong> barang dengan stok menipis.
            Silakan instruksikan petugas untuk segera melakukan pembelian.
        </div>
    </div>
</div>
@endif

<!-- BARIS 4: DAFTAR PERMINTAAN MENUNGGU APPROVAL -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-clock"></i> Permintaan Menunggu Persetujuan Anda
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr><th>No. PO</th><th>Tanggal</th><th>Diajukan Oleh</th><th>Jumlah Item</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            @php $menunggu = $permintaanTerbaru->where('status', 'menunggu_approval'); @endphp
                            @forelse($menunggu as $p)
                            <tr>
                                <td>{{ $p->nomor_po }}</td>
                                <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $p->pembuat->name ?? '-' }}</td>
                                <td>{{ count($p->daftar_barang) }} item</td>
                                <td><a href="{{ url('/permintaan/' . $p->id) }}" class="btn btn-sm btn-warning"><i class="fas fa-check"></i> Proses</a></td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center">✅ Tidak ada permintaan yang menunggu approval</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- BARIS 5: RIWAYAT PERMINTAAN -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <i class="fas fa-history"></i> Riwayat Permintaan Terakhir
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr><th>No. PO</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            @php $riwayat = $permintaanTerbaru->where('status', '!=', 'menunggu_approval')->take(5); @endphp
                            @forelse($riwayat as $p)
                            <tr>
                                <td>{{ $p->nomor_po }}</td>
                                <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($p->status == 'disetujui')
                                        <span class="badge bg-success">✅ Disetujui</span>
                                    @elseif($p->status == 'ditolak')
                                        <span class="badge bg-danger">❌ Ditolak</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $p->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ url('/permintaan/' . $p->id) }}" class="btn btn-sm btn-info">Detail</a>
                                    @if($p->status == 'disetujui')
                                    <a href="{{ url('/permintaan/' . $p->id . '/cetak') }}" class="btn btn-sm btn-danger" target="_blank">Cetak PDF</a>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center">Belum ada riwayat permintaan</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection