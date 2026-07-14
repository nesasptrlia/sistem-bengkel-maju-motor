@extends('layouts.app')
@section('title', 'Data Pelanggan')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <form class="d-flex" method="GET">
                <input type="text" name="q" class="form-control form-control-sm me-2" placeholder="Cari nama/telepon..." value="{{ $q }}">
                <button class="btn btn-sm btn-outline-secondary">Cari</button>
            </form>
            <a href="{{ route('pelanggan.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> Tambah</a>
        </div>
        <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr><th>#</th><th>Nama</th><th>Telepon</th><th>Alamat</th><th>Akun</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($pelanggans as $i => $p)
                    <tr>
                        <td>{{ $pelanggans->firstItem() + $i }}</td>
                        <td>{{ $p->nama }}</td>
                        <td>{{ $p->no_telepon ?? '-' }}</td>
                        <td>{{ Str::limit($p->alamat, 40) ?: '-' }}</td>
                        <td>@if($p->user)<span class="badge bg-success">Ada</span>@else<span class="badge bg-secondary">-</span>@endif</td>
                        <td class="text-end">
                            <a href="{{ route('pelanggan.show', $p) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('pelanggan.edit', $p) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('pelanggan.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pelanggan ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
        {{ $pelanggans->links() }}
    </div>
</div>
@endsection
