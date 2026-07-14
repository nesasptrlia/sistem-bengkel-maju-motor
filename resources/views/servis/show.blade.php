@extends('layouts.app')
@section('title', 'Detail Servis #' . $servis->id)

@section('content')
@php
    $role = auth()->user()->role;
    $bisaKerjakan = in_array($role, ['admin','mekanik']);
    $rp = fn ($n) => 'Rp ' . number_format($n ?? 0, 0, ',', '.');
@endphp

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card mb-3"><div class="card-body">
            <div class="d-flex justify-content-between">
                <h6 class="mb-3">Informasi Servis</h6>
                <span class="badge bg-{{ $servis->statusBadge() }} text-capitalize">{{ $servis->status }}</span>
            </div>
            <table class="table table-sm mb-0">
                <tr><th width="40%">Tanggal</th><td>{{ $servis->tanggal_servis->format('d F Y') }}</td></tr>
                <tr><th>No. Polisi</th><td>{{ $servis->kendaraan->nomor_polisi ?? '-' }}</td></tr>
                <tr><th>Kendaraan</th><td>{{ $servis->kendaraan->merk ?? '' }} {{ $servis->kendaraan->tipe ?? '' }} {{ $servis->kendaraan->tahun ?? '' }}</td></tr>
                <tr><th>Pelanggan</th><td>{{ $servis->kendaraan->pelanggan->nama ?? '-' }}</td></tr>
                <tr><th>Telepon</th><td>{{ $servis->kendaraan->pelanggan->no_telepon ?? '-' }}</td></tr>
                <tr><th>Mekanik</th><td>{{ $servis->mekanik->nama ?? 'Belum ditentukan' }}</td></tr>
                <tr><th>Keluhan</th><td>{{ $servis->keluhan }}</td></tr>
                <tr><th>Kerusakan</th><td>{{ $servis->kerusakan ?? '-' }}</td></tr>
            </table>
        </div></div>

        @if($bisaKerjakan)
        <div class="card mb-3"><div class="card-body">
            <h6 class="mb-3">Pemeriksaan &amp; Status</h6>
            <form action="{{ route('servis.pemeriksaan', $servis) }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-2">
                    <label class="form-label">Hasil Pemeriksaan / Kerusakan</label>
                    <textarea name="kerusakan" class="form-control" rows="3">{{ $servis->kerusakan }}</textarea>
                </div>
                <div class="mb-2">
                    <label class="form-label">Mekanik Penanggung Jawab</label>
                    <select name="mekanik_id" class="form-select">
                        <option value="">-- Pilih --</option>
                        @foreach($mekaniks as $m)
                            <option value="{{ $m->id }}" {{ $servis->mekanik_id == $m->id ? 'selected' : '' }}>{{ $m->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        @foreach(['menunggu','dikerjakan','selesai','diambil'] as $st)
                            <option value="{{ $st }}" {{ $servis->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn-primary btn-sm w-100"><i class="bi bi-save"></i> Simpan Pemeriksaan</button>
            </form>
        </div></div>
        @endif
    </div>

    <div class="col-lg-7">
        <!-- Pekerjaan / Jasa -->
        <div class="card mb-3"><div class="card-body">
            <h6>Pekerjaan / Jasa Servis</h6>
            <table class="table table-sm align-middle">
                <thead><tr><th>Pekerjaan</th><th class="text-end">Biaya Jasa</th>@if($bisaKerjakan)<th></th>@endif</tr></thead>
                <tbody>
                    @forelse($servis->detailServis as $d)
                        <tr>
                            <td>{{ $d->pekerjaan }}</td>
                            <td class="text-end">{{ $rp($d->biaya_jasa) }}</td>
                            @if($bisaKerjakan)
                            <td class="text-end">
                                <form action="{{ route('servis.pekerjaan.delete', [$servis, $d]) }}" method="POST" onsubmit="return confirm('Hapus pekerjaan?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-x"></i></button>
                                </form>
                            </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted">Belum ada pekerjaan.</td></tr>
                    @endforelse
                </tbody>
                <tfoot><tr class="table-light"><th>Subtotal Jasa</th><th class="text-end" colspan="{{ $bisaKerjakan ? 2 : 1 }}">{{ $rp($servis->totalJasa()) }}</th></tr></tfoot>
            </table>
            @if($bisaKerjakan)
            <form action="{{ route('servis.pekerjaan.add', $servis) }}" method="POST" class="row g-2">
                @csrf
                <div class="col-6"><input type="text" name="pekerjaan" class="form-control form-control-sm" placeholder="Nama pekerjaan" required></div>
                <div class="col-4"><input type="number" name="biaya_jasa" class="form-control form-control-sm" placeholder="Biaya" min="0" step="0.01" required></div>
                <div class="col-2"><button class="btn btn-sm btn-success w-100"><i class="bi bi-plus"></i></button></div>
            </form>
            @endif
        </div></div>

        <!-- Sparepart -->
        <div class="card mb-3"><div class="card-body">
            <h6>Sparepart Digunakan</h6>
            <table class="table table-sm align-middle">
                <thead><tr><th>Sparepart</th><th>Jml</th><th class="text-end">Subtotal</th>@if($bisaKerjakan)<th></th>@endif</tr></thead>
                <tbody>
                    @forelse($servis->detailSpareparts as $d)
                        <tr>
                            <td>{{ $d->sparepart->nama_sparepart ?? '-' }}</td>
                            <td>{{ $d->jumlah }}</td>
                            <td class="text-end">{{ $rp($d->subtotal) }}</td>
                            @if($bisaKerjakan)
                            <td class="text-end">
                                <form action="{{ route('servis.sparepart.delete', [$servis, $d]) }}" method="POST" onsubmit="return confirm('Hapus sparepart? Stok dikembalikan.')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-x"></i></button>
                                </form>
                            </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">Belum ada sparepart.</td></tr>
                    @endforelse
                </tbody>
                <tfoot><tr class="table-light"><th colspan="2">Subtotal Sparepart</th><th class="text-end" colspan="{{ $bisaKerjakan ? 2 : 1 }}">{{ $rp($servis->totalSparepart()) }}</th></tr></tfoot>
            </table>
            @if($bisaKerjakan)
            <form action="{{ route('servis.sparepart.add', $servis) }}" method="POST" class="row g-2">
                @csrf
                <div class="col-7">
                    <select name="sparepart_id" class="form-select form-select-sm" required>
                        <option value="">-- Pilih Sparepart --</option>
                        @foreach($spareparts as $sp)
                            <option value="{{ $sp->id }}">{{ $sp->nama_sparepart }} ({{ $rp($sp->harga) }}, stok {{ $sp->stok }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-3"><input type="number" name="jumlah" class="form-control form-control-sm" placeholder="Jml" min="1" value="1" required></div>
                <div class="col-2"><button class="btn btn-sm btn-success w-100"><i class="bi bi-plus"></i></button></div>
            </form>
            @endif
        </div></div>

        <!-- Total -->
        <div class="card mb-3"><div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Total Biaya</h5>
                <h4 class="mb-0 text-success">{{ $rp($servis->hitungTotal()) }}</h4>
            </div>
            @if(in_array($role, ['admin','kasir']))
                <div class="mt-3">
                    @if($servis->pembayaran)
                        <span class="badge bg-success">Sudah Dibayar</span>
                        <a href="{{ route('pembayaran.nota', $servis->pembayaran) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-printer"></i> Lihat Nota</a>
                    @elseif(in_array($servis->status, ['selesai','diambil']))
                        <a href="{{ route('pembayaran.create', ['servis_id' => $servis->id]) }}" class="btn btn-success"><i class="bi bi-cash-coin"></i> Proses Pembayaran</a>
                    @else
                        <small class="text-muted">Pembayaran tersedia setelah servis berstatus "selesai".</small>
                    @endif
                </div>
            @endif
        </div></div>
    </div>
</div>
<a href="{{ route('servis.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
@endsection
