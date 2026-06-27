@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white">
        <h5><i class="fas fa-list"></i> Daftar Permintaan Pembelian</h5>
    </div>
    <div class="card-body">
        @if(Auth::user()->role == 'admin')
        <a href="{{ route('permintaan.create') }}" class="btn btn-success mb-3">
            <i class="fas fa-plus"></i> Buat Permintaan Baru
        </a>
        @endif
        
        <div class="table-responsive">
            <table class="table table-bordered" id="tabelPermintaan">
                <thead class="table-dark">
                    <tr>
                        <th>No. PO</th>
                        <th>Tanggal</th>
                        <th>Diajukan Oleh</th>
                        <th>Status</th>
                        <th>Disetujui Oleh</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($permintaans as $p)
                    <tr>
                        <td>{{ $p->nomor_po }}</td>
                        <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $p->pembuat->name ?? '-' }}</td>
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
                        <td>{{ $p->penyetuju->name ?? '-' }}</td>
                        <td>
                            <a href="{{ route('permintaan.show', $p->id) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                            @if($p->status == 'disetujui')
                            <a href="{{ route('permintaan.cetak', $p->id) }}" class="btn btn-sm btn-danger" target="_blank">
                                <i class="fas fa-print"></i> Cetak PDF
                            </a>
                            @endif
                         </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#tabelPermintaan').DataTable();
    });
</script>
@endpush