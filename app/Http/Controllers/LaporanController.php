<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Servis;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LaporanController extends Controller
{
    private function range(Request $request): array
    {
        $dari = $request->get('dari', Carbon::now()->startOfMonth()->toDateString());
        $sampai = $request->get('sampai', Carbon::now()->endOfMonth()->toDateString());

        return [$dari, $sampai];
    }

    public function servis(Request $request)
    {
        [$dari, $sampai] = $this->range($request);

        $servis = Servis::with(['kendaraan.pelanggan', 'mekanik'])
            ->whereBetween('tanggal_servis', [$dari, $sampai])
            ->orderBy('tanggal_servis')->get();

        $totalServis = $servis->count();
        $totalSelesai = $servis->whereIn('status', ['selesai', 'diambil'])->count();

        return view('laporan.servis', compact('servis', 'dari', 'sampai', 'totalServis', 'totalSelesai'));
    }

    public function transaksi(Request $request)
    {
        [$dari, $sampai] = $this->range($request);

        $pembayarans = Pembayaran::with(['servis.kendaraan.pelanggan', 'kasir'])
            ->whereBetween('tanggal_bayar', [$dari . ' 00:00:00', $sampai . ' 23:59:59'])
            ->orderBy('tanggal_bayar')->get();

        $totalTransaksi = $pembayarans->count();
        $totalPendapatan = $pembayarans->sum('total_bayar');

        return view('laporan.transaksi', compact('pembayarans', 'dari', 'sampai', 'totalTransaksi', 'totalPendapatan'));
    }

    public function pendapatan(Request $request)
    {
        [$dari, $sampai] = $this->range($request);

        $rows = Pembayaran::selectRaw('DATE(tanggal_bayar) as tanggal, COUNT(*) as jumlah, SUM(total_bayar) as total')
            ->whereBetween('tanggal_bayar', [$dari . ' 00:00:00', $sampai . ' 23:59:59'])
            ->groupByRaw('DATE(tanggal_bayar)')
            ->orderByRaw('DATE(tanggal_bayar)')
            ->get();

        $totalPendapatan = $rows->sum('total');
        $totalTransaksi = $rows->sum('jumlah');

        return view('laporan.pendapatan', compact('rows', 'dari', 'sampai', 'totalPendapatan', 'totalTransaksi'));
    }
}
