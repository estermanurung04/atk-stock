@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white">
        <h5><i class="fas fa-file-invoice"></i> Detail Permintaan Pembelian</h5>
        <small>No. PO: {{ $permintaan->nomor_po }}</small>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <table class="table table-sm">
                    <tr>
                        <th width="150">Tanggal Permintaan</th>
                        <td>{{ $permintaan->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Diajukan Oleh</th>
                        <td>{{ $permintaan->pembuat->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($permintaan->status == 'menunggu_approval')
                                <span class="badge bg-warning text-dark">Menunggu Approval</span>
                            @elseif($permintaan->status == 'disetujui')
                                <span class="badge bg-success">Disetujui</span>
                            @elseif($permintaan->status == 'ditolak')
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                    </tr>
                    @if($permintaan->status == 'disetujui')
                    <tr>
                        <th>Disetujui Oleh</th>
                        <td>{{ $permintaan->penyetuju->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Disetujui</th>
                        <td>{{ $permintaan->tanggal_disetujui ? \Carbon\Carbon::parse($permintaan->tanggal_disetujui)->format('d/m/Y H:i') : '-' }}</td>
                    </tr>
                    @endif
                    @if($permintaan->status == 'ditolak')
                    <tr>
                        <th>Alasan Penolakan</th>
                        <td class="text-danger">{{ $permintaan->keterangan_penolakan }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
        
        <h6>Daftar Barang yang Dipesan:</h6>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-secondary">
                    <tr><th>No</th><th>Kode</th><th>Nama Barang</th><th>Jumlah</th><th>Satuan</th></tr>
                </thead>
                <tbody>
                    @foreach($permintaan->daftar_barang as $index => $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item['kode'] }}</td>
                        <td>{{ $item['nama'] }}</td>
                        <td>{{ number_format($item['jumlah']) }}</td>
                        <td>{{ $item['satuan'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            @if(Auth::user()->role == 'kepala' && $permintaan->status == 'menunggu_approval')
                <form method="POST" action="{{ route('permintaan.approve', $permintaan->id) }}" style="display: inline-block;">
                    @csrf
                    <button type="submit" class="btn btn-success" onclick="return confirm('Setujui permintaan ini?')">
                        <i class="fas fa-check"></i> Setujui
                    </button>
                </form>
                
                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalTolak">
                    <i class="fas fa-times"></i> Tolak
                </button>
                
                <!-- Modal Tolak -->
                <div class="modal fade" id="modalTolak" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST" action="{{ route('permintaan.reject', $permintaan->id) }}">
                                @csrf
                                <div class="modal-header bg-danger text-white">
                                    <h5 class="modal-title">Tolak Permintaan</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <label>Alasan Penolakan:</label>
                                    <textarea name="alasan" class="form-control" rows="3" required></textarea>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-danger">Ya, Tolak</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
            
            @if($permintaan->status == 'disetujui')
                <a href="{{ route('permintaan.cetak', $permintaan->id) }}" class="btn btn-danger" target="_blank">
                    <i class="fas fa-print"></i> Cetak PDF Pesanan
                </a>
            @endif
            
            <a href="{{ route('permintaan.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>
@endsection