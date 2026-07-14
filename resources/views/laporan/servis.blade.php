@extends('layouts.app')
@section('title', 'Laporan Servis')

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
        <h5 class="mb-0">Laporan Servis</h5>
        <small class="text-muted">Periode {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}</small>
    </div>
    <div class="row g-3 mb-3">
        <div class="col-6"><div class="alert alert-info mb-0">Total Servis: <strong>{{ $totalServis }}</strong></div></div>
        <div class="col-6"><div class="alert alert-success mb-0">Selesai/Diambil: <strong>{{ $totalSelesai }}</strong></div></div>
    </div>
    <div class="table-responsive">
    <table class="table table-sm table-bordered align-middle">
        <thead class="table-light"><tr><th>#</th><th>Tanggal</th><th>Kendaraan</th><th>Pelanggan</th><th>Mekanik</th><th>Status</th><th class="text-end">Total</th></tr></thead>
        <tbody>
            @forelse($servis as $i => $s)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $s->tanggal_servis->format('d/m/Y') }}</td>
                    <td>{{ $s->kendaraan->nomor_polisi ?? '-' }}</td>
                    <td>{{ $s->kendaraan->pelanggan->nama ?? '-' }}</td>
                    <td>{{ $s->mekanik->nama ?? '-' }}</td>
                    <td class="text-capitalize">{{ $s->status }}</td>
                    <td class="text-end">Rp {{ number_format($s->total_biaya, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
        <tfoot><tr class="table-light"><th colspan="6" class="text-end">Total Biaya</th><th class="text-end">Rp {{ number_format($servis->sum('total_biaya'), 0, ',', '.') }}</th></tr></tfoot>
    </table>
    </div>
</div></div>
@endsection
