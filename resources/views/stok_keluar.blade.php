@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5><i class="fas fa-arrow-up"></i> Tambah Stok Keluar</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('stok-keluar') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Pilih Barang</label>
                        <select name="id_barang" class="form-control" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barangs as $barang)
                            <option value="{{ $barang->id }}">
                                {{ $barang->kode_barang }} - {{ $barang->nama_barang }} 
                                (Stok: {{ $barang->stok->jumlah ?? 0 }} {{ $barang->satuan }})
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Jumlah Keluar</label>
                        <input type="number" name="jumlah" class="form-control" required min="1">
                    </div>
                    <div class="mb-3">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label>Tujuan Pemakaian</label>
                        <textarea name="tujuan" class="form-control" rows="2" placeholder="Contoh: Laporan bulanan, Kegiatan operasional" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Simpan Stok Keluar</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5><i class="fas fa-history"></i> Riwayat Stok Keluar</h5>
            </div>
            <div class="card-body" style="max-height: 500px; overflow-y: auto;">
                <table class="table table-bordered table-sm">
                    <thead>
                        <tr><th>Tanggal</th><th>Barang</th><th>Jumlah</th><th>Tujuan</th></tr>
                    </thead>
                    <tbody>
                        @foreach($riwayat as $r)
                        <tr>
                            <td>{{ $r->tanggal }}</td>
                            <td>{{ $r->barang->nama_barang }}</td>
                            <td>{{ $r->jumlah }} {{ $r->barang->satuan }}</td>
                            <td>{{ $r->tujuan_keterangan }}</td>
                        </tr>
                        @endforeach
                        @if($riwayat->isEmpty())
                        <tr><td colspan="4" class="text-center">Belum ada data</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection