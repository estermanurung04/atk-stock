<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sistem Manajemen Stok ATK - Balai Besar WS Sumatera II</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/custom-theme.css') }}">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container-fluid">
            <div class="d-flex align-items-center">
                <!-- TOMBOL PANAH KEMBALI (hanya tampil jika bukan di dashboard) -->
                @if(url()->current() != url('/dashboard'))
                <a href="javascript:history.back()" class="btn btn-sm btn-outline-light me-3" title="Kembali ke halaman sebelumnya">
                    <i class="fas fa-arrow-left"></i>
                </a>
                @endif
                
                <!-- LOGO / BRAND -->
                <a class="navbar-brand" href="{{ url('/dashboard') }}">
                    <i class="fas fa-boxes"></i> Sistem Stok ATK
                </a>
            </div>
            
            <div class="text-white">
                <i class="fas fa-user"></i> {{ Auth::user()->name ?? Auth::user()->username }}
                <a href="{{ url('/logout') }}" class="btn btn-sm btn-light ms-2" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
                <form id="logout-form" action="{{ url('/logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-3">
        <div class="row">
            <div class="col-md-2">
                <div class="card sidebar-card">
                    <div class="list-group list-group-flush">
                        <a href="{{ url('/dashboard') }}" class="list-group-item list-group-item-action {{ request()->is('dashboard') ? 'active' : '' }}">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                        
                        @if(Auth::user()->role == 'admin')
                        <a href="{{ url('/barang') }}" class="list-group-item list-group-item-action {{ request()->is('barang*') ? 'active' : '' }}">
                            <i class="fas fa-box"></i> Data Barang
                        </a>
                        <a href="{{ url('/stok-masuk') }}" class="list-group-item list-group-item-action {{ request()->is('stok-masuk*') ? 'active' : '' }}">
                            <i class="fas fa-arrow-down"></i> Stok Masuk
                        </a>
                        <a href="{{ url('/stok-keluar') }}" class="list-group-item list-group-item-action {{ request()->is('stok-keluar*') ? 'active' : '' }}">
                            <i class="fas fa-arrow-up"></i> Stok Keluar
                        </a>
                        <a href="{{ url('/permintaan/create') }}" class="list-group-item list-group-item-action {{ request()->is('permintaan/create') ? 'active' : '' }}">
                            <i class="fas fa-shopping-cart"></i> Buat PO Pembelian
                        </a>
                        @endif
                        
                        <a href="{{ url('/permintaan') }}" class="list-group-item list-group-item-action {{ request()->is('permintaan*') ? 'active' : '' }}">
                            <i class="fas fa-list"></i> Daftar Permintaan
                        </a>
                        
                        <a href="{{ url('/pemantauan') }}" class="list-group-item list-group-item-action {{ request()->is('pemantauan*') ? 'active' : '' }}">
                            <i class="fas fa-chart-line"></i> Pemantauan Stok
                        </a>
                        
                        <a href="{{ url('/laporan') }}" class="list-group-item list-group-item-action {{ request()->is('laporan*') ? 'active' : '' }}">
                            <i class="fas fa-file-alt"></i> Laporan
                        </a>
                        
                        @if(Auth::user()->role == 'admin')
                        <a href="{{ url('/riwayat') }}" class="list-group-item list-group-item-action {{ request()->is('riwayat*') ? 'active' : '' }}">
                            <i class="fas fa-history"></i> Riwayat Transaksi
                        </a>
                        <a href="{{ url('/backup') }}" class="list-group-item list-group-item-action {{ request()->is('backup*') ? 'active' : '' }}">
                            <i class="fas fa-database"></i> Backup Database
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-10">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                <div class="content-area">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    @stack('scripts')
</body>
</html>