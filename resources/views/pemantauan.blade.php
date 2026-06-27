@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-info text-white">
        <h5><i class="fas fa-chart-line"></i> Pemantauan Stok ATK</h5>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped" id="tabelPemantauan">
            <thead>
                <tr><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Satuan</th><th>Stok Saat Ini</th><th>Stok Minimal</th><th>Status</th></tr>
            </thead>
            <tbody>
                @foreach($data as $d)
                @php
                    $status = ($d->stok <= $d->stok_minimal) ? '<span class="badge bg-danger">Stok Menipis</span>' : '<span class="badge bg-success">Aman</span>';
                @endphp
                <tr>
                    <td>{{ $d->kode_barang }}</td>
                    <td>{{ $d->nama_barang }}</td>
                    <td>{{ $d->nama_kategori ?? '-' }}</td>
                    <td>{{ $d->satuan }}</td>
                    <td class="{{ $d->stok <= $d->stok_minimal ? 'bg-danger text-white' : '' }}">
                        <strong>{{ $d->stok }}</strong>
                    </td>
                    <td>{{ $d->stok_minimal }}</td>
                    <td>{!! $status !!}</td>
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
        $('#tabelPemantauan').DataTable({
            order: [[4, 'asc']] // Urutkan berdasarkan stok dari terkecil
        });
    });
</script>
@endpush