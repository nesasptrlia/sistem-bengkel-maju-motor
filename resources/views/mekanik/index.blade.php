@extends('layouts.app')
@section('title', 'Data Mekanik')

@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <form class="d-flex" method="GET">
            <input type="text" name="q" class="form-control form-control-sm me-2" placeholder="Cari nama..." value="{{ $q }}">
            <button class="btn btn-sm btn-outline-secondary">Cari</button>
        </form>
        <a href="{{ route('mekanik.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> Tambah</a>
    </div>
    <div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light"><tr><th>#</th><th>Nama</th><th>Telepon</th><th>Email</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
            @forelse($mekaniks as $i => $m)
                <tr>
                    <td>{{ $mekaniks->firstItem() + $i }}</td>
                    <td>{{ $m->nama }}</td>
                    <td>{{ $m->no_telepon ?? '-' }}</td>
                    <td>{{ $m->user->email ?? '-' }}</td>
                    <td class="text-end">
                        <a href="{{ route('mekanik.edit', $m) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('mekanik.destroy', $m) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus mekanik ini?')">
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
    {{ $mekaniks->links() }}
</div></div>
@endsection
