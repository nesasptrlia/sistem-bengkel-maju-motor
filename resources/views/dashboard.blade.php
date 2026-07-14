@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format($n ?? 0, 0, ',', '.');
@endphp

<h4 class="mb-3">Selamat datang, {{ auth()->user()->name }}!</h4>

@if(in_array($role, ['admin','kasir']))
    <div class="row g-3 mb-3">
        <div class="col-md-3 col-6">
            <div class="card text-white bg-primary"><div class="card-body">
                <div class="d-flex justify-content-between"><div><div class="fs-3 fw-bold">{{ $jumlahPelanggan }}</div><div>Pelanggan</div></div><i class="bi bi-people fs-1 opacity-50"></i></div>
            </div></div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card text-white bg-info"><div class="card-body">
                <div class="d-flex justify-content-between"><div><div class="fs-3 fw-bold">{{ $jumlahKendaraan }}</div><div>Kendaraan</div></div><i class="bi bi-truck fs-1 opacity-50"></i></div>
            </div></div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card text-white bg-warning"><div class="card-body">
                <div class="d-flex justify-content-between"><div><div class="fs-3 fw-bold">{{ $servisDikerjakan }}</div><div>Servis Dikerjakan</div></div><i class="bi bi-tools fs-1 opacity-50"></i></div>
            </div></div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card text-white bg-success"><div class="card-body">
                <div class="d-flex justify-content-between"><div><div class="fs-3 fw-bold">{{ $servisSelesai }}</div><div>Servis Selesai</div></div><i class="bi bi-check2-circle fs-1 opacity-50"></i></div>
            </div></div>
        </div>
    </div>
    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <div class="card"><div class="card-body">
                <div class="text-muted">Pendapatan Hari Ini</div>
                <div class="fs-3 fw-bold text-success">{{ $rp($pendapatanHariIni) }}</div>
            </div></div>
        </div>
        <div class="col-md-6">
            <div class="card"><div class="card-body">
                <div class="text-muted">Pendapatan Bulan Ini</div>
                <div class="fs-3 fw-bold text-success">{{ $rp($pendapatanBulanIni) }}</div>
            </div></div>
        </div>
    </div>
@endif

@if($role === 'admin')
    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <div class="card"><div class="card-body d-flex justify-content-between align-items-center">
                <div><div class="fs-4 fw-bold">{{ $jumlahMekanik }}</div><div class="text-muted">Mekanik</div></div>
                <i class="bi bi-person-gear fs-1 text-secondary"></i>
            </div></div>
        </div>
        <div class="col-md-6">
            <div class="card"><div class="card-body d-flex justify-content-between align-items-center">
                <div><div class="fs-4 fw-bold">{{ $jumlahSparepart }}</div><div class="text-muted">Jenis Sparepart</div></div>
                <i class="bi bi-box-seam fs-1 text-secondary"></i>
            </div></div>
        </div>
    </div>
    @if($sparepartMenipis->count())
        <div class="card mb-3"><div class="card-body">
            <h6 class="text-danger"><i class="bi bi-exclamation-triangle"></i> Sparepart Stok Menipis (&le; 5)</h6>
            <ul class="mb-0">
                @foreach($sparepartMenipis as $sp)
                    <li>{{ $sp->nama_sparepart }} — sisa <strong>{{ $sp->stok }}</strong></li>
                @endforeach
            </ul>
        </div></div>
    @endif
@endif

@if($role === 'mekanik')
    <div class="row g-3 mb-3">
        <div class="col-md-4 col-6"><div class="card text-white bg-secondary"><div class="card-body"><div class="fs-3 fw-bold">{{ $jumlahMenunggu }}</div>Menunggu</div></div></div>
        <div class="col-md-4 col-6"><div class="card text-white bg-warning"><div class="card-body"><div class="fs-3 fw-bold">{{ $jumlahDikerjakan }}</div>Dikerjakan</div></div></div>
        <div class="col-md-4 col-6"><div class="card text-white bg-success"><div class="card-body"><div class="fs-3 fw-bold">{{ $jumlahSelesai }}</div>Selesai</div></div></div>
    </div>
    <div class="card"><div class="card-body">
        <h6>Servis yang Perlu Dikerjakan</h6>
        <div class="table-responsive">
        <table class="table table-sm align-middle">
            <thead><tr><th>Tanggal</th><th>Kendaraan</th><th>Pelanggan</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse($servisSaya as $s)
                    <tr>
                        <td>{{ $s->tanggal_servis->format('d/m/Y') }}</td>
                        <td>{{ $s->kendaraan->nomor_polisi ?? '-' }}</td>
                        <td>{{ $s->kendaraan->pelanggan->nama ?? '-' }}</td>
                        <td><span class="badge bg-{{ $s->statusBadge() }} text-capitalize">{{ $s->status }}</span></td>
                        <td><a href="{{ route('servis.show', $s) }}" class="btn btn-sm btn-primary">Kerjakan</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">Tidak ada servis.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div></div>
@endif

@if($role === 'pelanggan')
    <div class="row g-3 mb-3">
        <div class="col-md-4"><div class="card text-white bg-info"><div class="card-body"><div class="fs-3 fw-bold">{{ $jumlahKendaraan }}</div>Kendaraan Saya</div></div></div>
    </div>
    <div class="card mb-3"><div class="card-body">
        <h6>Servis Aktif</h6>
        <div class="table-responsive">
        <table class="table table-sm align-middle">
            <thead><tr><th>Tanggal</th><th>Kendaraan</th><th>Keluhan</th><th>Status</th><th>Total</th><th></th></tr></thead>
            <tbody>
                @forelse($servisAktif as $s)
                    <tr>
                        <td>{{ $s->tanggal_servis->format('d/m/Y') }}</td>
                        <td>{{ $s->kendaraan->nomor_polisi ?? '-' }}</td>
                        <td>{{ Str::limit($s->keluhan, 40) }}</td>
                        <td><span class="badge bg-{{ $s->statusBadge() }} text-capitalize">{{ $s->status }}</span></td>
                        <td>{{ $rp($s->total_biaya) }}</td>
                        <td><a href="{{ route('servis.show', $s) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Tidak ada servis aktif.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div></div>
    <div class="card"><div class="card-body">
        <h6>Riwayat Servis Terakhir</h6>
        <ul class="mb-0">
            @forelse($riwayat as $s)
                <li>{{ $s->tanggal_servis->format('d/m/Y') }} - {{ $s->kendaraan->nomor_polisi ?? '-' }} ({{ $rp($s->total_biaya) }})</li>
            @empty
                <li class="text-muted">Belum ada riwayat.</li>
            @endforelse
        </ul>
    </div></div>
@endif
@endsection
