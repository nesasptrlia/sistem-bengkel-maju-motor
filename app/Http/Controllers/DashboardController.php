<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Mekanik;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Servis;
use App\Models\Sparepart;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $data = ['role' => $user->role];

        if (in_array($user->role, ['admin', 'kasir'])) {
            $data['jumlahPelanggan'] = Pelanggan::count();
            $data['jumlahKendaraan'] = Kendaraan::count();
            $data['servisMenunggu'] = Servis::where('status', 'menunggu')->count();
            $data['servisDikerjakan'] = Servis::where('status', 'dikerjakan')->count();
            $data['servisSelesai'] = Servis::where('status', 'selesai')->count();
            $data['pendapatanHariIni'] = Pembayaran::whereDate('tanggal_bayar', Carbon::today())->sum('total_bayar');
            $data['pendapatanBulanIni'] = Pembayaran::whereMonth('tanggal_bayar', Carbon::now()->month)
                ->whereYear('tanggal_bayar', Carbon::now()->year)
                ->sum('total_bayar');
        }

        if ($user->role === 'admin') {
            $data['jumlahMekanik'] = Mekanik::count();
            $data['jumlahSparepart'] = Sparepart::count();
            $data['sparepartMenipis'] = Sparepart::where('stok', '<=', 5)->get();
        }

        if ($user->role === 'mekanik') {
            $mekanik = $user->mekanik;
            $query = Servis::with('kendaraan.pelanggan');
            if ($mekanik) {
                $query->where('mekanik_id', $mekanik->id);
            }
            $data['servisSaya'] = (clone $query)->whereIn('status', ['menunggu', 'dikerjakan'])->latest()->take(10)->get();
            $data['jumlahMenunggu'] = (clone $query)->where('status', 'menunggu')->count();
            $data['jumlahDikerjakan'] = (clone $query)->where('status', 'dikerjakan')->count();
            $data['jumlahSelesai'] = (clone $query)->where('status', 'selesai')->count();
        }

        if ($user->role === 'pelanggan') {
            $pelanggan = $user->pelanggan;
            $kendaraanIds = $pelanggan ? $pelanggan->kendaraans()->pluck('id') : collect();
            $data['jumlahKendaraan'] = $kendaraanIds->count();
            $data['servisAktif'] = Servis::with('kendaraan')
                ->whereIn('kendaraan_id', $kendaraanIds)
                ->whereIn('status', ['menunggu', 'dikerjakan', 'selesai'])
                ->latest()->get();
            $data['riwayat'] = Servis::with('kendaraan')
                ->whereIn('kendaraan_id', $kendaraanIds)
                ->where('status', 'diambil')
                ->latest()->take(5)->get();
        }

        return view('dashboard', $data);
    }
}
