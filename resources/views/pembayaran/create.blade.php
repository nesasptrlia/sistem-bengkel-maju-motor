@extends('layouts.app')
@section('title', 'Proses Pembayaran')

@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format($n ?? 0, 0, ',', '.'); @endphp
<div class="row g-3">
    <div class="col-md-5">
        <div class="card"><div class="card-body">
            <h6>Pilih Servis</h6>
            <form method="GET" action="{{ route('pembayaran.create') }}">
                <select name="servis_id" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Pilih Servis (selesai) --</option>
                    @foreach($servisSiap as $s)
                        <option value="{{ $s->id }}" {{ ($servis && $servis->id == $s->id) ? 'selected' : '' }}>
                            #{{ $s->id }} - {{ $s->kendaraan->nomor_polisi ?? '-' }} - {{ $s->kendaraan->pelanggan->nama ?? '-' }} ({{ $rp($s->total_biaya) }})
                        </option>
                    @endforeach
                </select>
            </form>
            @if($servisSiap->isEmpty())
                <p class="text-muted mt-2 mb-0">Tidak ada servis yang siap dibayar.</p>
            @endif
        </div></div>
    </div>

    <div class="col-md-7">
        @if($servis)
            @php $total = $servis->hitungTotal(); @endphp
            <div class="card"><div class="card-body">
                <h6>Rincian Tagihan — Servis #{{ $servis->id }}</h6>
                <p class="mb-1"><strong>{{ $servis->kendaraan->nomor_polisi ?? '-' }}</strong> — {{ $servis->kendaraan->pelanggan->nama ?? '-' }}</p>
                <table class="table table-sm">
                    <tr><th colspan="2" class="table-light">Jasa</th></tr>
                    @foreach($servis->detailServis as $d)
                        <tr><td>{{ $d->pekerjaan }}</td><td class="text-end">{{ $rp($d->biaya_jasa) }}</td></tr>
                    @endforeach
                    <tr><th colspan="2" class="table-light">Sparepart</th></tr>
                    @foreach($servis->detailSpareparts as $d)
                        <tr><td>{{ $d->sparepart->nama_sparepart ?? '-' }} x{{ $d->jumlah }}</td><td class="text-end">{{ $rp($d->subtotal) }}</td></tr>
                    @endforeach
                    <tr class="table-success"><th>TOTAL</th><th class="text-end">{{ $rp($total) }}</th></tr>
                </table>

                <form action="{{ route('pembayaran.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="servis_id" value="{{ $servis->id }}">
                    <div class="mb-3">
                        <label class="form-label">Uang Bayar <span class="text-danger">*</span></label>
                        <input type="number" name="uang_bayar" id="uang_bayar" class="form-control" min="{{ $total }}" step="0.01" value="{{ old('uang_bayar', $total) }}" required oninput="hitungKembali({{ $total }})">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kembalian</label>
                        <input type="text" id="kembalian" class="form-control" value="Rp 0" readonly>
                    </div>
                    <button class="btn btn-success"><i class="bi bi-check-lg"></i> Simpan &amp; Cetak Nota</button>
                </form>
            </div></div>
        @else
            <div class="card"><div class="card-body text-center text-muted py-5">
                <i class="bi bi-cash-coin fs-1"></i>
                <p class="mt-2">Pilih servis untuk memproses pembayaran.</p>
            </div></div>
        @endif
    </div>
</div>

@push('scripts')
<script>
function hitungKembali(total) {
    const bayar = parseFloat(document.getElementById('uang_bayar').value) || 0;
    const kembali = bayar - total;
    document.getElementById('kembalian').value = 'Rp ' + (kembali < 0 ? 0 : kembali).toLocaleString('id-ID');
}
@if($servis) hitungKembali({{ $servis->hitungTotal() }}); @endif
</script>
@endpush
@endsection
