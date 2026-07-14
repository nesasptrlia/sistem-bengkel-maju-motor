@extends('layouts.app')
@section('title', 'Detail Pelanggan')

@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card"><div class="card-body">
            <h5>{{ $pelanggan->nama }}</h5>
            <p class="mb-1"><i class="bi bi-telephone"></i> {{ $pelanggan->no_telepon ?? '-' }}</p>
            <p class="mb-1"><i class="bi bi-geo-alt"></i> {{ $pelanggan->alamat ?? '-' }}</p>
            <p class="mb-0"><i class="bi bi-person"></i> Akun: {{ $pelanggan->user->email ?? 'Tidak ada' }}</p>
            <a href="{{ route('pelanggan.edit', $pelanggan) }}" class="btn btn-sm btn-primary mt-2"><i class="bi bi-pencil"></i> Edit</a>
        </div></div>
    </div>
    <div class="col-md-8">
        <div class="card"><div class="card-body">
            <h6>Kendaraan</h6>
            <table class="table table-sm">
                <thead><tr><th>No. Polisi</th><th>Merk / Tipe</th><th>Tahun</th><th>Jml Servis</th></tr></thead>
                <tbody>
                    @forelse($pelanggan->kendaraans as $k)
                        <tr>
                            <td>{{ $k->nomor_polisi }}</td>
                            <td>{{ $k->merk }} {{ $k->tipe }}</td>
                            <td>{{ $k->tahun ?? '-' }}</td>
                            <td>{{ $k->servis->count() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">Belum ada kendaraan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div></div>
    </div>
</div>
<a href="{{ route('pelanggan.index') }}" class="btn btn-secondary mt-3">Kembali</a>
@endsection
