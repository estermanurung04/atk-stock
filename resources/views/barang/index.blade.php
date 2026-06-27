@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white">
        <h5><i class="fas fa-box"></i> Data Barang ATK</h5>
    </div>
    <div class="card-body">
        <a href="{{ route('barang.create') }}" class="btn btn-success mb-3">
            <i class="fas fa-plus"></i> Tambah Barang
        </a>
        <table class="table table-bordered table-striped" id="tabelBarang">
            <thead>
                <tr><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Satuan</th><th>Harga</th><th>Stok Minimal</th><th>Stok Saat Ini</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @foreach($barangs as $barang)
                <tr>
                    <td>{{ $barang->kode_barang }}</td>
                    <td>{{ $barang->nama_barang }}</td>
                    <td>{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                    <td>{{ $barang->satuan }}</td>
                    <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                    <td>{{ $barang->stok_minimal }}</td>
                    <td>{{ $barang->stok->jumlah ?? 0 }}</td>
                    <td>
                        <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#tabelBarang').DataTable();
    });
</script>
@endpush