<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota #{{ $pembayaran->id }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .nota { max-width: 480px; margin: 24px auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,.1); }
        .nota h4 { margin-bottom: 0; }
        table td, table th { padding: .25rem .4rem; font-size: .9rem; }
        .border-dashed { border-top: 1px dashed #999; margin: .6rem 0; }
        @media print {
            body { background: #fff; }
            .no-print { display: none !important; }
            .nota { box-shadow: none; margin: 0; max-width: 100%; }
        }
    </style>
</head>
<body>
@php $rp = fn ($n) => 'Rp ' . number_format($n ?? 0, 0, ',', '.'); $s = $pembayaran->servis; @endphp
<div class="nota">
    <div class="text-center">
        <h4>{{ config('app.name') }}</h4>
        <div class="small text-muted">Nota Servis Kendaraan</div>
    </div>
    <div class="border-dashed"></div>
    <table class="w-100">
        <tr><td>No. Nota</td><td class="text-end">#{{ str_pad($pembayaran->id, 5, '0', STR_PAD_LEFT) }}</td></tr>
        <tr><td>Tanggal</td><td class="text-end">{{ $pembayaran->tanggal_bayar->format('d/m/Y H:i') }}</td></tr>
        <tr><td>Kasir</td><td class="text-end">{{ $pembayaran->kasir->name ?? '-' }}</td></tr>
        <tr><td>Pelanggan</td><td class="text-end">{{ $s->kendaraan->pelanggan->nama ?? '-' }}</td></tr>
        <tr><td>Kendaraan</td><td class="text-end">{{ $s->kendaraan->nomor_polisi ?? '-' }} ({{ $s->kendaraan->merk ?? '' }})</td></tr>
        <tr><td>Mekanik</td><td class="text-end">{{ $s->mekanik->nama ?? '-' }}</td></tr>
    </table>
    <div class="border-dashed"></div>
    <table class="w-100">
        <tr><th colspan="2">Jasa Servis</th></tr>
        @forelse($s->detailServis as $d)
            <tr><td>{{ $d->pekerjaan }}</td><td class="text-end">{{ $rp($d->biaya_jasa) }}</td></tr>
        @empty
            <tr><td colspan="2" class="text-muted">-</td></tr>
        @endforelse
        <tr><th colspan="2" class="pt-2">Sparepart</th></tr>
        @forelse($s->detailSpareparts as $d)
            <tr><td>{{ $d->sparepart->nama_sparepart ?? '-' }} x{{ $d->jumlah }}</td><td class="text-end">{{ $rp($d->subtotal) }}</td></tr>
        @empty
            <tr><td colspan="2" class="text-muted">-</td></tr>
        @endforelse
    </table>
    <div class="border-dashed"></div>
    <table class="w-100">
        <tr><th>TOTAL</th><th class="text-end">{{ $rp($pembayaran->total_bayar) }}</th></tr>
        <tr><td>Bayar</td><td class="text-end">{{ $rp($pembayaran->uang_bayar) }}</td></tr>
        <tr><td>Kembali</td><td class="text-end">{{ $rp($pembayaran->kembalian) }}</td></tr>
    </table>
    <div class="border-dashed"></div>
    <div class="text-center small text-muted mt-2">Terima kasih atas kunjungan Anda</div>

    <div class="text-center mt-3 no-print">
        <button onclick="window.print()" class="btn btn-primary btn-sm">Cetak</button>
        <a href="{{ route('pembayaran.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
</div>
</body>
</html>
