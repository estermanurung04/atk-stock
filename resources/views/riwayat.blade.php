@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white">
        <h5><i class="fas fa-history"></i> Riwayat Transaksi Stok ATK</h5>
    </div>
    <div class="card-body">
        <!-- FORM FILTER -->
        <form method="GET" action="{{ url('/riwayat') }}" class="mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-2">
                    <label class="form-label">Jenis Transaksi</label>
                    <select name="jenis" class="form-select">
                        <option value="semua" {{ request('jenis') == 'semua' ? 'selected' : '' }}>Semua</option>
                        <option value="masuk" {{ request('jenis') == 'masuk' ? 'selected' : '' }}>Stok Masuk</option>
                        <option value="keluar" {{ request('jenis') == 'keluar' ? 'selected' : '' }}>Stok Keluar</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="dari_tanggal" class="form-control" value="{{ request('dari_tanggal') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="sampai_tanggal" class="form-control" value="{{ request('sampai_tanggal') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Cari Barang/Keterangan</label>
                    <input type="text" name="search" class="form-control" placeholder="Nama barang atau keterangan..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Filter
                    </button>
                </div>
            </div>
        </form>

        <!-- RESET FILTER -->
        @if(request()->anyFilled(['jenis', 'dari_tanggal', 'sampai_tanggal', 'search']))
            <div class="mb-3">
                <a href="{{ url('/riwayat') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-undo"></i> Reset Filter
                </a>
            </div>
        @endif

        <!-- TABEL RIWAYAT -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Satuan</th>
                        <th>Keterangan/Tujuan</th>
                        <th>Dicatat Oleh</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $index => $t)
                    <tr>
                        <td>{{ $transaksis->firstItem() + $index }}</td>
                        <td>{{ \Carbon\Carbon::parse($t->tanggal)->format('d/m/Y') }}</td>
                        <td>{{ $t->barang->kode_barang ?? '-' }}</td>
                        <td>{{ $t->barang->nama_barang ?? '-' }}</td>
                        <td>
                            @if($t->jenis == 'masuk')
                                <span class="badge bg-success">MASUK</span>
                            @else
                                <span class="badge bg-warning text-dark">KELUAR</span>
                            @endif
                        </td>
                        <td class="text-end">{{ number_format($t->jumlah, 0, ',', '.') }}</td>
                        <td>{{ $t->barang->satuan ?? '-' }}</td>
                        <td>{{ $t->tujuan_keterangan ?? '-' }}</td>
                        <td>{{ $t->user->name ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center">Tidak ada data transaksi</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        <div class="d-flex justify-content-end mt-3">
            {{ $transaksis->appends(request()->query())->links() }}
        </div>

        <!-- STATISTIK -->
        @if($transaksis->count() > 0)
        <div class="alert alert-info mt-3">
            <i class="fas fa-chart-bar"></i> <strong>Statistik:</strong>
            Menampilkan {{ $transaksis->firstItem() }} - {{ $transaksis->lastItem() }} dari {{ $transaksis->total() }} transaksi
        </div>
        @endif
    </div>
</div>
@endsection