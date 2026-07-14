<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Servis;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');
        $pembayarans = Pembayaran::with(['servis.kendaraan.pelanggan', 'kasir'])
            ->when($q, fn ($query) => $query->whereHas('servis.kendaraan', fn ($k) => $k->where('nomor_polisi', 'like', "%$q%")))
            ->latest()->paginate(10)->withQueryString();

        return view('pembayaran.index', compact('pembayarans', 'q'));
    }

    // Daftar servis yang siap dibayar (selesai & belum ada pembayaran)
    public function create(Request $request)
    {
        $servisId = $request->get('servis_id');
        $servisSiap = Servis::with('kendaraan.pelanggan')
            ->whereIn('status', ['selesai', 'diambil'])
            ->whereDoesntHave('pembayaran')
            ->latest()->get();

        $servis = $servisId ? Servis::with(['kendaraan.pelanggan', 'detailServis', 'detailSpareparts.sparepart'])->find($servisId) : null;

        return view('pembayaran.create', compact('servisSiap', 'servis'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'servis_id' => ['required', 'exists:servis,id'],
            'uang_bayar' => ['required', 'numeric', 'min:0'],
        ]);

        $servis = Servis::with(['detailServis', 'detailSpareparts'])->findOrFail($data['servis_id']);

        if ($servis->pembayaran) {
            return back()->with('error', 'Servis ini sudah dibayar.');
        }

        $total = $servis->hitungTotal();

        if ($data['uang_bayar'] < $total) {
            return back()->with('error', 'Uang bayar kurang dari total tagihan.')->withInput();
        }

        $pembayaran = Pembayaran::create([
            'servis_id' => $servis->id,
            'user_id' => auth()->id(),
            'tanggal_bayar' => Carbon::now(),
            'total_bayar' => $total,
            'uang_bayar' => $data['uang_bayar'],
            'kembalian' => $data['uang_bayar'] - $total,
        ]);

        // tandai kendaraan sudah diambil
        $servis->update(['status' => 'diambil', 'total_biaya' => $total]);

        return redirect()->route('pembayaran.nota', $pembayaran)->with('success', 'Pembayaran berhasil disimpan.');
    }

    public function show(Pembayaran $pembayaran)
    {
        $pembayaran->load(['servis.kendaraan.pelanggan', 'servis.detailServis', 'servis.detailSpareparts.sparepart', 'servis.mekanik', 'kasir']);

        return view('pembayaran.show', compact('pembayaran'));
    }

    public function nota(Pembayaran $pembayaran)
    {
        $pembayaran->load(['servis.kendaraan.pelanggan', 'servis.detailServis', 'servis.detailSpareparts.sparepart', 'servis.mekanik', 'kasir']);

        return view('pembayaran.nota', compact('pembayaran'));
    }
}
