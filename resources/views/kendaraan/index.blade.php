@extends('layouts.app')
@section('title', 'Data Kendaraan')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <form class="d-flex" method="GET">
                <input type="text" name="q" class="form-control form-control-sm me-2" placeholder="Cari nopol/merk..." value="{{ $q }}">
                <button class="btn btn-sm btn-outline-secondary">Cari</button>
            </form>
            <a href="{{ route('kendaraan.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> Tambah</a>
        </div>
        <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr><th>#</th><th>No. Polisi</th><th>Merk</th><th>Tipe</th><th>Tahun</th><th>Pemilik</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($kendaraans as $i => $k)
                    <tr>
                        <td>{{ $kendaraans->firstItem() + $i }}</td>
                        <td><strong>{{ $k->nomor_polisi }}</strong></td>
                        <td>{{ $k->merk }}</td>
                        <td>{{ $k->tipe ?? '-' }}</td>
                        <td>{{ $k->tahun ?? '-' }}</td>
                        <td>{{ $k->pelanggan->nama ?? '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('kendaraan.edit', $k) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('kendaraan.destroy', $k) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kendaraan ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
        {{ $kendaraans->links() }}
    </div>
</div>
@endsection
