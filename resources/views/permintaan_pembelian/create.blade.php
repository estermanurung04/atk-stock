@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white">
        <h5><i class="fas fa-shopping-cart"></i> Buat Permintaan Pembelian ATK</h5>
        <small>Ke CV. Pratama Mandiri</small>
    </div>
    <div class="card-body">
        <!-- Peringatan Stok Menipis -->
        @if($barangMenipis->count() > 0)
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>Barang dengan stok menipis:</strong>
            <ul class="mb-0 mt-2">
                @foreach($barangMenipis as $barang)
                <li>{{ $barang->nama_barang }} (Stok: {{ $barang->stok_saat_ini }} {{ $barang->satuan }}, 
                    Minimal: {{ $barang->stok_minimal }})</li>
                @endforeach
            </ul>
        </div>
        @endif
        @if($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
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

@if($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

        <form method="POST" action="{{ route('permintaan.store') }}" id="formPermintaan">
            @csrf
            
            <div class="table-responsive">
                <table class="table table-bordered" id="tabelBarang">
                    <thead class="table-dark">
                        <tr>
                            <th width="50">No</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Satuan</th>
                            <th>Stok Saat Ini</th>
                            <th>Jumlah Beli</th>
                            <th width="50">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($semuaBarang as $index => $barang)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $barang->kode_barang }}</td>
                            <td>{{ $barang->nama_barang }}</td>
                            <td>{{ $barang->satuan }}</td>
                            <td>{{ $barang->stok->jumlah ?? 0 }}</td>
                            <td>
                                <input type="number" name="barang[{{ $index }}][jumlah]" 
                                       class="form-control jumlah-beli" 
                                       data-id="{{ $barang->id }}"
                                       style="width: 100px;" min="0" value="0">
                                <input type="hidden" name="barang[{{ $index }}][id]" value="{{ $barang->id }}">
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-danger hapus-baris" style="display: none;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-secondary">
                        <tr>
                            <td colspan="7" class="text-end">
                                <strong>Total Barang Dipesan: </strong>
                                <span id="totalBarangDipesan">0</span>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            <div class="mt-3">
                <button type="submit" class="btn btn-success" id="btnSubmit">
                    <i class="fas fa-paper-plane"></i> Kirim Permintaan ke Kepala
                </button>
                <a href="{{ url('/dashboard') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const jumlahInputs = document.querySelectorAll('.jumlah-beli');
        const totalSpan = document.getElementById('totalBarangDipesan');
        const btnSubmit = document.getElementById('btnSubmit');
        
        function hitungTotal() {
            let total = 0;
            jumlahInputs.forEach(input => {
                let val = parseInt(input.value) || 0;
                if (val > 0) total++;
                
                // Tampilkan tombol hapus jika jumlah > 0
                let row = input.closest('tr');
                let hapusBtn = row.querySelector('.hapus-baris');
                if (hapusBtn) {
                    hapusBtn.style.display = val > 0 ? 'inline-block' : 'none';
                }
            });
            totalSpan.textContent = total;
            
            // Nonaktifkan submit jika tidak ada barang yang dipesan
            btnSubmit.disabled = (total === 0);
        }
        
        jumlahInputs.forEach(input => {
            input.addEventListener('change', hitungTotal);
            input.addEventListener('keyup', hitungTotal);
        });
        
        // Tombol hapus baris
        document.querySelectorAll('.hapus-baris').forEach(btn => {
            btn.addEventListener('click', function() {
                let row = this.closest('tr');
                let input = row.querySelector('.jumlah-beli');
                if (input) input.value = 0;
                hitungTotal();
            });
        });
        
        hitungTotal();
    });
</script>
@endsection