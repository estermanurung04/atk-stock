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
    .card-success { background: linear-gradient(135deg, #0f4c3a, #1b5e4a); color: white; }
    .card-warning { background: linear-gradient(135deg, #e68a00, #f9b81b); color: #0a3a5c; }
    .card-danger { background: linear-gradient(135deg, #c0392b, #e74c3c); color: white; }
    .btn-backup {
        background: #6c5ce7;
        color: white;
        border-radius: 10px;
        padding: 10px 20px;
        border: none;
        transition: all 0.3s ease;
    }
    .btn-backup:hover {
        background: #5b4bc4;
        color: white;
        transform: translateY(-2px);
    }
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
    .menu-card:hover h6,
    .menu-card:hover small {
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
    .menu-card small {
        color: #888;
        font-size: 11px;
    }
</style>

<div class="row">
    <!-- Kartu Total Barang -->
    <div class="col-md-3 mb-4">
        <div class="card stat-card card-primary">
            <div class="card-body">
                <div class="stat-number">{{ $totalBarang }}</div>
                <div>Total Barang</div>
                <i class="fas fa-boxes float-end" style="font-size: 45px; opacity: 0.3;"></i>
            </div>
        </div>
    </div>

    <!-- Kartu Stok Masuk Bulan Ini -->
    <div class="col-md-3 mb-4">
        <div class="card stat-card card-success">
            <div class="card-body">
                <div class="stat-number">{{ number_format($masukBulanIni) }}</div>
                <div>Stok Masuk (Bulan Ini)</div>
                <i class="fas fa-arrow-down float-end" style="font-size: 45px; opacity: 0.3;"></i>
            </div>
        </div>
    </div>

    <!-- Kartu Stok Keluar Bulan Ini -->
    <div class="col-md-3 mb-4">
        <div class="card stat-card card-warning">
            <div class="card-body">
                <div class="stat-number">{{ number_format($keluarBulanIni) }}</div>
                <div>Stok Keluar (Bulan Ini)</div>
                <i class="fas fa-arrow-up float-end" style="font-size: 45px; opacity: 0.3;"></i>
            </div>
        </div>
    </div>

    <!-- Kartu Barang Menipis -->
    <div class="col-md-3 mb-4">
        <div class="card stat-card card-danger">
            <div class="card-body">
                <div class="stat-number">{{ $barangMenipis }}</div>
                <div>Barang Stok Menipis</div>
                <i class="fas fa-exclamation-triangle float-end" style="font-size: 45px; opacity: 0.3;"></i>
            </div>
        </div>
    </div>
</div>

<!-- Tombol Backup Database -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card" style="border-radius: 15px;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-database" style="font-size: 28px; color: #6c5ce7;"></i>
                    <strong class="ms-2">Backup Database</strong>
                    <p class="text-muted mb-0 small">Ekspor semua data ke format CSV/ZIP</p>
                </div>
                <a href="{{ url('/backup') }}" class="btn btn-backup">
                    <i class="fas fa-download"></i> Backup Sekarang
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Menu Aksi Cepat -->
<div class="row mb-4">
    <div class="col-md-12">
        <h5 class="mb-3" style="color: #0a3a5c; font-weight: 700;">
            <i class="fas fa-bolt" style="color: #f9b81b;"></i> Aksi Cepat
        </h5>
    </div>
    <div class="col-md-3 mb-3">
        <a href="{{ url('/stok-masuk') }}" class="menu-card">
            <i class="fas fa-arrow-down"></i>
            <h6>Stok Masuk</h6>
            <small>Tambah barang masuk</small>
        </a>
    </div>
    <div class="col-md-3 mb-3">
        <a href="{{ url('/stok-keluar') }}" class="menu-card">
            <i class="fas fa-arrow-up"></i>
            <h6>Stok Keluar</h6>
            <small>Catat pemakaian barang</small>
        </a>
    </div>
    <div class="col-md-3 mb-3">
        <a href="{{ url('/permintaan/create') }}" class="menu-card">
            <i class="fas fa-shopping-cart"></i>
            <h6>Buat PO Pembelian</h6>
            <small>Pesan ke CV. Pratama Mandiri</small>
        </a>
    </div>
    <div class="col-md-3 mb-3">
        <a href="{{ url('/pemantauan') }}" class="menu-card">
            <i class="fas fa-chart-line"></i>
            <h6>Pemantauan Stok</h6>
            <small>Lihat status stok terkini</small>
        </a>
    </div>
</div>

<!-- Grafik Statistik Bulanan -->
<div class="row">
    <div class="col-md-12">
        <div class="card" style="border-radius: 20px; border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.05);">
            <div class="card-header bg-white" style="border-radius: 20px 20px 0 0; border-bottom: 2px solid #f9b81b;">
                <h6 class="mb-0" style="color: #0a3a5c; font-weight: 700;">
                    <i class="fas fa-chart-bar" style="color: #f9b81b;"></i> Statistik 6 Bulan Terakhir
                </h6>
            </div>
            <div class="card-body">
                <canvas id="stokChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Permintaan Pembelian Terbaru -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-shopping-cart"></i> Permintaan Pembelian Terbaru
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>No. PO</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($permintaanTerbaru as $p)
                            <tr>
                                <td>{{ $p->nomor_po }}</td>
                                <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($p->status == 'menunggu_approval')
                                        <span class="badge bg-warning text-dark">Menunggu Approval</span>
                                    @elseif($p->status == 'disetujui')
                                        <span class="badge bg-success">Disetujui</span>
                                    @elseif($p->status == 'ditolak')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $p->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ url('/permintaan/' . $p->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                    @if($p->status == 'disetujui')
                                    <a href="{{ url('/permintaan/' . $p->id . '/cetak') }}" class="btn btn-sm btn-danger" target="_blank">
                                        <i class="fas fa-print"></i> Cetak PDF
                                    </a>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center">Belum ada permintaan pembelian</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('stokChart').getContext('2d');
        
        // Data dari controller
        const labels = {!! json_encode(array_column($chartData, 'bulan')) !!};
        const masukData = {!! json_encode(array_column($chartData, 'masuk')) !!};
        const keluarData = {!! json_encode(array_column($chartData, 'keluar')) !!};
        
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Stok Masuk',
                        data: masukData,
                        backgroundColor: 'rgba(26, 93, 122, 0.8)',
                        borderRadius: 8,
                        barPercentage: 0.6
                    },
                    {
                        label: 'Stok Keluar',
                        data: keluarData,
                        backgroundColor: 'rgba(249, 184, 27, 0.8)',
                        borderRadius: 8,
                        barPercentage: 0.6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.dataset.label}: ${context.raw.toLocaleString()} unit`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Jumlah (Unit)'
                        }
                    }
                }
            }
        });
    });
</script>
@endsection