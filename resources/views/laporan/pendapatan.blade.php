@extends('layouts.app')
@section('title', 'Laporan Pendapatan')

@section('content')
<div class="card mb-3 no-print"><div class="card-body">
    <form class="row g-2 align-items-end" method="GET">
        <div class="col-md-4">
            <label class="form-label">Dari Tanggal</label>
            <input type="date" name="dari" class="form-control" value="{{ $dari }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Sampai Tanggal</label>
            <input type="date" name="sampai" class="form-control" value="{{ $sampai }}">
        </div>
        <div class="col-md-4">
            <button class="btn btn-primary"><i class="bi bi-funnel"></i> Filter</button>
            <button type="button" onclick="window.print()" class="btn btn-outline-secondary"><i class="bi bi-printer"></i> Cetak</button>
        </div>
    </form>
</div></div>

<div class="card"><div class="card-body">
    <div class="text-center mb-3">
        <h5 class="mb-0">Laporan Pendapatan Harian</h5>
        <small class="text-muted">Periode {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}</small>
    </div>
    <div class="row g-3 mb-3">
        <div class="col-6"><div class="alert alert-info mb-0">Total Transaksi: <strong>{{ $totalTransaksi }}</strong></div></div>
        <div class="col-6"><div class="alert alert-success mb-0">Total Pendapatan: <strong>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong></div></div>
    </div>
    <div class="table-responsive">
    <table class="table table-sm table-bordered align-middle">
        <thead class="table-light"><tr><th>#</th><th>Tanggal</th><th class="text-center">Jumlah Transaksi</th><th class="text-end">Pendapatan</th></tr></thead>
        <tbody>
            @forelse($rows as $i => $row)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
                    <td class="text-center">{{ $row->jumlah }}</td>
                    <td class="text-end">Rp {{ number_format($row->total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
        <tfoot><tr class="table-light"><th colspan="2" class="text-end">Total</th><th class="text-center">{{ $totalTransaksi }}</th><th class="text-end">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</th></tr></tfoot>
    </table>
    </div>
</div></div>
@endsection
