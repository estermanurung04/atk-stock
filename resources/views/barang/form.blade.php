@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white">
        <h5><i class="fas fa-{{ isset($barang) ? 'edit' : 'plus' }}"></i> {{ isset($barang) ? 'Edit' : 'Tambah' }} Barang</h5>
    </div>
    <div class="card-body">
        <form action="{{ isset($barang) ? route('barang.update', $barang->id) : route('barang.store') }}" method="POST">
            @csrf
            @if(isset($barang)) @method('PUT') @endif
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Kode Barang</label>
                    <input type="text" name="kode_barang" class="form-control" value="{{ old('kode_barang', $barang->kode_barang ?? '') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" value="{{ old('nama_barang', $barang->nama_barang ?? '') }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Kategori</label>
                    <select name="id_kategori" class="form-control" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" {{ (old('id_kategori', $barang->id_kategori ?? '') == $kategori->id) ? 'selected' : '' }}>
                            {{ $kategori->nama_kategori }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Satuan</label>
                    <select name="satuan" class="form-control" required>
                        <option value="">Pilih Satuan</option>
                        <option {{ old('satuan', $barang->satuan ?? '') == 'Buah' ? 'selected' : '' }}>Buah</option>
                        <option {{ old('satuan', $barang->satuan ?? '') == 'Rim' ? 'selected' : '' }}>Rim</option>
                        <option {{ old('satuan', $barang->satuan ?? '') == 'Lusin' ? 'selected' : '' }}>Lusin</option>
                        <option {{ old('satuan', $barang->satuan ?? '') == 'Kotak' ? 'selected' : '' }}>Kotak</option>
                        <option {{ old('satuan', $barang->satuan ?? '') == 'Botol' ? 'selected' : '' }}>Botol</option>
                        <option {{ old('satuan', $barang->satuan ?? '') == 'Pak' ? 'selected' : '' }}>Pak</option>
                        <option {{ old('satuan', $barang->satuan ?? '') == 'Pcs' ? 'selected' : '' }}>Pcs</option>
                        <option {{ old('satuan', $barang->satuan ?? '') == 'Rol' ? 'selected' : '' }}>Rol</option>
                        <option {{ old('satuan', $barang->satuan ?? '') == 'Keping' ? 'selected' : '' }}>Keping</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" value="{{ old('harga', $barang->harga ?? 0) }}">
                </div>
                <div class="col-md-12 mb-3">
                    <label>Stok Minimal (Peringatan)</label>
                    <input type="number" name="stok_minimal" class="form-control" value="{{ old('stok_minimal', $barang->stok_minimal ?? 0) }}">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('barang.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection