@extends('layouts.app')
@section('title', 'Data Pembayaran')

@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <form class="d-flex" method="GET">
            <input type="text" name="q" class="form-control form-control-sm me-2" placeholder="Cari nopol..." value="{{ $q }}">
            <button class="btn btn-sm btn-outline-secondary">Cari</button>
        </form>
        <a href="{{ route('pembayaran.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> Pembayaran Baru</a>
    </div>
    <div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light"><tr><th>#</th><th>Tanggal</th><th>Kendaraan</th><th>Pelanggan</th><th>Total</th><th>Kasir</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
            @forelse($pembayarans as $i => $p)
                <tr>
                    <td>{{ $pembayarans->firstItem() + $i }}</td>
                    <td>{{ $p->tanggal_bayar->format('d/m/Y H:i') }}</td>
                    <td>{{ $p->servis->kendaraan->nomor_polisi ?? '-' }}</td>
                    <td>{{ $p->servis->kendaraan->pelanggan->nama ?? '-' }}</td>
                    <td>Rp {{ number_format($p->total_bayar, 0, ',', '.') }}</td>
                    <td>{{ $p->kasir->name ?? '-' }}</td>
                    <td class="text-end">
                        <a href="{{ route('pembayaran.show', $p) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('pembayaran.nota', $p) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-printer"></i></a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted">Belum ada pembayaran.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
    {{ $pembayarans->links() }}
</div></div>
@endsection
