@extends('layouts.app')
@section('title', 'Detail Pembayaran')

@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format($n ?? 0, 0, ',', '.'); @endphp
<div class="card"><div class="card-body">
    <div class="d-flex justify-content-between">
        <h6>Pembayaran #{{ $pembayaran->id }}</h6>
        <a href="{{ route('pembayaran.nota', $pembayaran) }}" class="btn btn-sm btn-primary"><i class="bi bi-printer"></i> Cetak Nota</a>
    </div>
    <table class="table table-sm">
        <tr><th width="30%">Tanggal Bayar</th><td>{{ $pembayaran->tanggal_bayar->format('d/m/Y H:i') }}</td></tr>
        <tr><th>Kendaraan</th><td>{{ $pembayaran->servis->kendaraan->nomor_polisi ?? '-' }}</td></tr>
        <tr><th>Pelanggan</th><td>{{ $pembayaran->servis->kendaraan->pelanggan->nama ?? '-' }}</td></tr>
        <tr><th>Total Tagihan</th><td>{{ $rp($pembayaran->total_bayar) }}</td></tr>
        <tr><th>Uang Bayar</th><td>{{ $rp($pembayaran->uang_bayar) }}</td></tr>
        <tr><th>Kembalian</th><td>{{ $rp($pembayaran->kembalian) }}</td></tr>
        <tr><th>Kasir</th><td>{{ $pembayaran->kasir->name ?? '-' }}</td></tr>
    </table>
    <a href="{{ route('pembayaran.index') }}" class="btn btn-secondary">Kembali</a>
</div></div>
@endsection
