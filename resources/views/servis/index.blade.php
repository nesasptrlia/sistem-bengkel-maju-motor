@extends('layouts.app')
@section('title', 'Data Servis')

@section('content')
@php $role = auth()->user()->role; @endphp
<div class="card"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <form class="d-flex gap-2" method="GET">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                @foreach(['menunggu','dikerjakan','selesai','diambil'] as $st)
                    <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
        </form>
        @if(in_array($role, ['admin','kasir']))
            <a href="{{ route('servis.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> Daftar Servis Baru</a>
        @endif
    </div>
    <div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr><th>#</th><th>Tanggal</th><th>Kendaraan</th><th>Pelanggan</th><th>Mekanik</th><th>Status</th><th>Total</th><th class="text-end">Aksi</th></tr>
        </thead>
        <tbody>
            @forelse($servis as $i => $s)
                <tr>
                    <td>{{ $servis->firstItem() + $i }}</td>
                    <td>{{ $s->tanggal_servis->format('d/m/Y') }}</td>
                    <td><strong>{{ $s->kendaraan->nomor_polisi ?? '-' }}</strong><br><small class="text-muted">{{ $s->kendaraan->merk ?? '' }} {{ $s->kendaraan->tipe ?? '' }}</small></td>
                    <td>{{ $s->kendaraan->pelanggan->nama ?? '-' }}</td>
                    <td>{{ $s->mekanik->nama ?? '-' }}</td>
                    <td><span class="badge bg-{{ $s->statusBadge() }} text-capitalize">{{ $s->status }}</span></td>
                    <td>Rp {{ number_format($s->total_biaya, 0, ',', '.') }}</td>
                    <td class="text-end">
                        <a href="{{ route('servis.show', $s) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                        @if(in_array($role, ['admin','kasir']))
                            @if(!$s->pembayaran && in_array($s->status, ['selesai','diambil']))
                                <a href="{{ route('pembayaran.create', ['servis_id' => $s->id]) }}" class="btn btn-sm btn-success"><i class="bi bi-cash"></i> Bayar</a>
                            @endif
                            <a href="{{ route('servis.edit', $s) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('servis.destroy', $s) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus servis ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted">Belum ada data servis.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
    {{ $servis->links() }}
</div></div>
@endsection
