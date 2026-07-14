@extends('layouts.app')
@section('title', 'Data Sparepart')

@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <form class="d-flex" method="GET">
            <input type="text" name="q" class="form-control form-control-sm me-2" placeholder="Cari sparepart..." value="{{ $q }}">
            <button class="btn btn-sm btn-outline-secondary">Cari</button>
        </form>
        <a href="{{ route('sparepart.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> Tambah</a>
    </div>
    <div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light"><tr><th>#</th><th>Nama Sparepart</th><th>Stok</th><th>Harga</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
            @forelse($spareparts as $i => $s)
                <tr>
                    <td>{{ $spareparts->firstItem() + $i }}</td>
                    <td>{{ $s->nama_sparepart }}</td>
                    <td>
                        <span class="badge bg-{{ $s->stok <= 5 ? 'danger' : 'success' }}">{{ $s->stok }}</span>
                    </td>
                    <td>Rp {{ number_format($s->harga, 0, ',', '.') }}</td>
                    <td class="text-end">
                        <a href="{{ route('sparepart.edit', $s) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('sparepart.destroy', $s) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus sparepart ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
    {{ $spareparts->links() }}
</div></div>
@endsection
