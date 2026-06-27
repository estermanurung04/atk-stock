@extends('layouts.app')

@section('content')
<style>
    .stat-card {
        border-radius: 20px;
        border: none;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
        position: relative;
    }
    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 35px -10px rgba(0,0,0,0.2);
    }
    .stat-card .card-body {
        padding: 25px;
        position: relative;
        z-index: 1;
    }
    .stat-icon {
        position: absolute;
        right: 20px;
        bottom: 15px;
        font-size: 60px;
        opacity: 0.15;
        z-index: 0;
    }
    .card-primary-gradient {
        background: linear-gradient(135deg, #0a3a5c 0%, #1a5d7a 100%);
        color: white;
    }
    .card-success-gradient {
        background: linear-gradient(135deg, #0f4c3a 0%, #1b5e4a 100%);
        color: white;
    }
    .card-warning-gradient {
        background: linear-gradient(135deg, #e68a00 0%, #f9b81b 100%);
        color: #0a3a5c;
    }
    .card-info-gradient {
        background: linear-gradient(135deg, #1a3a5c 0%, #2a4a7a 100%);
        color: white;
    }
    .stat-number {
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 5px;
    }
    .stat-label {
        font-size: 14px;
        opacity: 0.9;
        margin-bottom: 0;
    }
    .menu-card {
        border-radius: 15px;
        border: none;
        transition: all 0.3s ease;
        cursor: pointer;
        text-align: center;
        padding: 20px;
        background: white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    .menu-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        background: linear-gradient(135deg, #f9b81b 0%, #f4a100 100%);
        color: #0a3a5c;
    }
    .menu-card:hover i,
    .menu-card:hover h6 {
        color: #0a3a5c;
    }
    .menu-card i {
        font-size: 40px;
        color: #f9b81b;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }
    .menu-card h6 {
        font-weight: 600;
        color: #333;
        transition: all 0.3s ease;
    }
    .alert-warning-custom {
        background: linear-gradient(135deg, #fff8e1 0%, #ffecb3 100%);
        border-left: 5px solid #f9b81b;
        border-radius: 12px;
        color: #0a3a5c;
    }
    .badge-danger-custom {
        background: #dc3545;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 14px;
    }
</style>

<div class="row">
    <!-- Kartu Total Barang -->
    <div class="col-md-3 mb-4">
        <div class="card stat-card card-primary-gradient">
            <div class="card-body">
                <div class="stat-number">{{ $totalBarang }}</div>
                <div class="stat-label">Total Barang</div>
                <i class="fas fa-boxes stat-icon"></i>
            </div>
        </div>
    </div>

    <!-- Kartu Stok Masuk Bulan Ini -->
    <div class="col-md-3 mb-4">
        <div class="card stat-card card-success-gradient">
            <div class="card-body">
                <div class="stat-number">{{ number_format($masukBulanIni) }}</div>
                <div class="stat-label">Stok Masuk (Bulan Ini)</div>
                <i class="fas fa-arrow-down stat-icon"></i>
            </div>
        </div>
    </div>

    <!-- Kartu Stok Keluar Bulan Ini -->
    <div class="col-md-3 mb-4">
        <div class="card stat-card card-warning-gradient">
            <div class="card-body">
                <div class="stat-number">{{ number_format($keluarBulanIni) }}</div>
                <div class="stat-label">Stok Keluar (Bulan Ini)</div>
                <i class="fas fa-arrow-up stat-icon"></i>
            </div>
        </div>
    </div>

    <!-- Kartu Barang Menipis -->
    <div class="col-md-3 mb-4">
        <div class="card stat-card card-info-gradient">
            <div class="card-body">
                <div class="stat-number">{{ $barangMenipis }}</div>
                <div class="stat-label">Barang Stok Menipis</div>
                <i class="fas fa-exclamation-triangle stat-icon"></i>
            </div>
        </div>
    </div>
</div>

<!-- Peringatan Stok Menipis -->
<div class="row mb-4">
    <div class="col-md-12">
        @if($barangMenipis > 0)
            <div class="alert alert-warning-custom d-flex align-items-center" role="alert">
                <i class="fas fa-exclamation-circle" style="font-size: 24px; margin-right: 15px; color: #f9b81b;"></i>
                <div>
                    <strong>⚠️ Peringatan!</strong> Terdapat <span class="">{{ $barangMenipis }}</span> barang dengan stok di bawah batas minimal.
                    Silakan segera lakukan pengadaan atau cek menu <a href="{{ url('/pemantauan') }}" style="color: #0a3a5c; font-weight: bold;">Pemantauan Stok</a>.
                </div>
            </div>
        @else
            <div class="alert alert-success d-flex align-items-center" role="alert" style="border-radius: 12px;">
                <i class="fas fa-check-circle" style="font-size: 24px; margin-right: 15px;"></i>
                <div>Semua stok barang dalam kondisi aman. Tidak ada barang dengan stok menipis.</div>
            </div>
        @endif
    </div>
</div>

<!-- Menu Aksi Cepat -->
<div class="row mb-4">
    <div class="col-md-12">
        <h5 class="mb-3" style="color: #0a3a5c; font-weight: 700;">
            <i class="fas fa-bolt" style="color: #f9b81b;"></i> Aksi Cepat
        </h5>
    </div>
    <div class="col-md-4 mb-3">
        <a href="{{ url('/stok-masuk') }}" style="text-decoration: none;">
            <div class="menu-card">
                <i class="fas fa-arrow-down"></i>
                <h6>Stok Masuk</h6>
                <small class="text-muted">Tambah barang masuk</small>
            </div>
        </a>
    </div>
    <div class="col-md-4 mb-3">
        <a href="{{ url('/stok-keluar') }}" style="text-decoration: none;">
            <div class="menu-card">
                <i class="fas fa-arrow-up"></i>
                <h6>Stok Keluar</h6>
                <small class="text-muted">Catat pemakaian barang</small>
            </div>
        </a>
    </div>
    <div class="col-md-4 mb-3">
        <a href="{{ url('/pemantauan') }}" style="text-decoration: none;">
            <div class="menu-card">
                <i class="fas fa-chart-line"></i>
                <h6>Pemantauan Stok</h6>
                <small class="text-muted">Lihat status stok terkini</small>
            </div>
        </a>
    </div>
</div>

<!-- Grafik Statistik -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card" style="border-radius: 20px; border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); background: white;">
            <div class="card-header bg-white" style="border-radius: 20px 20px 0 0; border-bottom: 2px solid #f9b81b; padding: 15px 20px;">
                <h6 class="mb-0" style="color: #0a3a5c; font-weight: 700;">
                    <i class="fas fa-chart-bar" style="color: #f9b81b; margin-right: 8px;"></i> Statistik Bulanan
                </h6>
            </div>
            <div class="card-body" style="padding: 20px;">
                <canvas id="stokChart" height="120" style="background: white; border-radius: 12px;"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('stokChart').getContext('2d');
        
        // Data dari controller
        const stokMasuk = {{ $masukBulanIni ?? 0 }};
        const stokKeluar = {{ $keluarBulanIni ?? 0 }};
        
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['📥 Stok Masuk', '📤 Stok Keluar'],
                datasets: [{
                    label: 'Jumlah (Unit)',
                    data: [stokMasuk, stokKeluar],
                    backgroundColor: [
                        'rgba(26, 93, 122, 0.85)',  // Biru mewah
                        'rgba(249, 184, 27, 0.85)'   // Kuning emas
                    ],
                    borderColor: [
                        '#1a5d7a',
                        '#f9b81b'
                    ],
                    borderWidth: 2,
                    borderRadius: 10,
                    barPercentage: 0.5,
                    categoryPercentage: 0.7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: {
                                size: 12,
                                weight: 'bold'
                            },
                            usePointStyle: true,
                            boxWidth: 10
                        }
                    },
                    tooltip: {
                        backgroundColor: '#0a3a5c',
                        titleColor: '#f9b81b',
                        bodyColor: 'white',
                        callbacks: {
                            label: function(context) {
                                return `Jumlah: ${context.raw.toLocaleString()} unit`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)',
                            drawBorder: true,
                            borderDash: [5, 5]
                        },
                        title: {
                            display: true,
                            text: 'Jumlah (Unit)',
                            color: '#292828',
                            font: {
                                size: 11
                            }
                        },
                        ticks: {
                            stepSize: 1,
                            callback: function(value) {
                                return value.toLocaleString();
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                size: 12,
                                weight: 'bold'
                            },
                            color: '#0a3a5c'
                        }
                    }
                },
                layout: {
                    padding: {
                        top: 10,
                        bottom: 10,
                        left: 5,
                        right: 5
                    }
                }
            }
        });
    });
</script>
@endsection