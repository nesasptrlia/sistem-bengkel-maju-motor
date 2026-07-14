<?php

namespace App\Http\Controllers;

use App\Models\DetailServis;
use App\Models\DetailSparepart;
use App\Models\Kendaraan;
use App\Models\Mekanik;
use App\Models\Servis;
use App\Models\Sparepart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServisController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $status = $request->get('status');

        $query = Servis::with(['kendaraan.pelanggan', 'mekanik', 'pembayaran'])
            ->when($status, fn ($q) => $q->where('status', $status));

        if ($user->role === 'mekanik' && $user->mekanik) {
            $query->where('mekanik_id', $user->mekanik->id);
        } elseif ($user->role === 'pelanggan' && $user->pelanggan) {
            $kendaraanIds = $user->pelanggan->kendaraans()->pluck('id');
            $query->whereIn('kendaraan_id', $kendaraanIds);
        }

        $servis = $query->latest()->paginate(10)->withQueryString();

        return view('servis.index', compact('servis', 'status'));
    }

    public function create()
    {
        $kendaraans = Kendaraan::with('pelanggan')->orderBy('nomor_polisi')->get();
        $mekaniks = Mekanik::orderBy('nama')->get();

        return view('servis.create', compact('kendaraans', 'mekaniks'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kendaraan_id' => ['required', 'exists:kendaraans,id'],
            'mekanik_id' => ['nullable', 'exists:mekaniks,id'],
            'tanggal_servis' => ['required', 'date'],
            'keluhan' => ['required', 'string'],
        ]);

        $servis = Servis::create([
            'kendaraan_id' => $data['kendaraan_id'],
            'mekanik_id' => $data['mekanik_id'] ?? null,
            'tanggal_servis' => $data['tanggal_servis'],
            'keluhan' => $data['keluhan'],
            'status' => 'menunggu',
            'total_biaya' => 0,
        ]);

        return redirect()->route('servis.show', $servis)->with('success', 'Servis berhasil didaftarkan.');
    }

    public function show(Servis $servis)
    {
        $servis = $servis->load(['kendaraan.pelanggan', 'mekanik', 'detailServis', 'detailSpareparts.sparepart', 'pembayaran']);
        $mekaniks = Mekanik::orderBy('nama')->get();
        $spareparts = Sparepart::where('stok', '>', 0)->orderBy('nama_sparepart')->get();

        return view('servis.show', compact('servis', 'mekaniks', 'spareparts'));
    }

    public function edit(Servis $servis)
    {
        $servis = $servis;
        $kendaraans = Kendaraan::with('pelanggan')->orderBy('nomor_polisi')->get();
        $mekaniks = Mekanik::orderBy('nama')->get();

        return view('servis.edit', compact('servis', 'kendaraans', 'mekaniks'));
    }

    public function update(Request $request, Servis $servis)
    {
        $data = $request->validate([
            'kendaraan_id' => ['required', 'exists:kendaraans,id'],
            'mekanik_id' => ['nullable', 'exists:mekaniks,id'],
            'tanggal_servis' => ['required', 'date'],
            'keluhan' => ['required', 'string'],
        ]);

        $servis->update($data);

        return redirect()->route('servis.show', $servis)->with('success', 'Data servis berhasil diperbarui.');
    }

    public function destroy(Servis $servis)
    {
        $servis->delete();

        return redirect()->route('servis.index')->with('success', 'Servis berhasil dihapus.');
    }

    // Mekanik: isi hasil pemeriksaan, kerusakan, status, mekanik
    public function pemeriksaan(Request $request, Servis $servis)
    {
        $data = $request->validate([
            'kerusakan' => ['nullable', 'string'],
            'status' => ['required', 'in:menunggu,dikerjakan,selesai,diambil'],
            'mekanik_id' => ['nullable', 'exists:mekaniks,id'],
        ]);

        $servis->update($data);

        return back()->with('success', 'Hasil pemeriksaan diperbarui.');
    }

    // Tambah pekerjaan / jasa
    public function tambahPekerjaan(Request $request, Servis $servis)
    {
        $data = $request->validate([
            'pekerjaan' => ['required', 'string', 'max:150'],
            'biaya_jasa' => ['required', 'numeric', 'min:0'],
        ]);

        $servis->detailServis()->create($data);
        $this->recalcTotal($servis);

        return back()->with('success', 'Pekerjaan ditambahkan.');
    }

    public function hapusPekerjaan(Servis $servis, DetailServis $detail)
    {
        $detail->delete();
        $this->recalcTotal($servis);

        return back()->with('success', 'Pekerjaan dihapus.');
    }

    // Tambah sparepart (kurangi stok)
    public function tambahSparepart(Request $request, Servis $servis)
    {
        $data = $request->validate([
            'sparepart_id' => ['required', 'exists:spareparts,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        return DB::transaction(function () use ($data, $servis) {
            $sparepart = Sparepart::lockForUpdate()->find($data['sparepart_id']);

            if ($sparepart->stok < $data['jumlah']) {
                return back()->with('error', "Stok {$sparepart->nama_sparepart} tidak mencukupi (sisa {$sparepart->stok}).");
            }

            $subtotal = $sparepart->harga * $data['jumlah'];

            $servis->detailSpareparts()->create([
                'sparepart_id' => $sparepart->id,
                'jumlah' => $data['jumlah'],
                'subtotal' => $subtotal,
            ]);

            $sparepart->decrement('stok', $data['jumlah']);

            $this->recalcTotal($servis);

            return back()->with('success', 'Sparepart ditambahkan.');
        });
    }

    public function hapusSparepart(Servis $servis, DetailSparepart $detail)
    {
        return DB::transaction(function () use ($servis, $detail) {
            // kembalikan stok
            if ($detail->sparepart) {
                $detail->sparepart->increment('stok', $detail->jumlah);
            }
            $detail->delete();
            $this->recalcTotal($servis);

            return back()->with('success', 'Sparepart dihapus dan stok dikembalikan.');
        });
    }

    private function recalcTotal(Servis $servis): void
    {
        $servis->load(['detailServis', 'detailSpareparts']);
        $total = $servis->detailServis->sum('biaya_jasa') + $servis->detailSpareparts->sum('subtotal');
        $servis->update(['total_biaya' => $total]);
    }
}

