@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-danger text-white">
        <h5><i class="fas fa-file-alt"></i> Cetak Laporan Stok</h5>
    </div>
    <div class="card-body">
        <form action="{{ url('/laporan/cetak') }}" method="GET" target="_blank">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>Bulan</label>
                    <select name="bulan" class="form-control" required>
                        @for($i=1; $i<=12; $i++)
                        <option value="{{ $i }}" {{ $i == date('m') ? 'selected' : '' }}>
                            {{ date('F', mktime(0,0,0,$i,1)) }}
                        </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Tahun</label>
                    <select name="tahun" class="form-control" required>
                        @for($i=2023; $i<=date('Y'); $i++)
                        <option value="{{ $i }}" {{ $i == date('Y') ? 'selected' : '' }}>{{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="fas fa-print"></i> Cetak Laporan PDF
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection