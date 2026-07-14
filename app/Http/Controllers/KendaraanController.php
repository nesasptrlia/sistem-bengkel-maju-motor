<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class KendaraanController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');
        $kendaraans = Kendaraan::with('pelanggan')
            ->when($q, fn ($query) => $query->where('nomor_polisi', 'like', "%$q%")
                ->orWhere('merk', 'like', "%$q%")
                ->orWhere('tipe', 'like', "%$q%"))
            ->latest()->paginate(10)->withQueryString();

        return view('kendaraan.index', compact('kendaraans', 'q'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::orderBy('nama')->get();

        return view('kendaraan.create', compact('pelanggans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pelanggan_id' => ['required', 'exists:pelanggans,id'],
            'nomor_polisi' => ['required', 'string', 'max:15'],
            'merk' => ['required', 'string', 'max:50'],
            'tipe' => ['nullable', 'string', 'max:50'],
            'tahun' => ['nullable', 'digits:4', 'integer', 'min:1950', 'max:' . (date('Y') + 1)],
        ]);

        Kendaraan::create($data);

        return redirect()->route('kendaraan.index')->with('success', 'Kendaraan berhasil ditambahkan.');
    }

    public function edit(Kendaraan $kendaraan)
    {
        $pelanggans = Pelanggan::orderBy('nama')->get();

        return view('kendaraan.edit', compact('kendaraan', 'pelanggans'));
    }

    public function update(Request $request, Kendaraan $kendaraan)
    {
        $data = $request->validate([
            'pelanggan_id' => ['required', 'exists:pelanggans,id'],
            'nomor_polisi' => ['required', 'string', 'max:15'],
            'merk' => ['required', 'string', 'max:50'],
            'tipe' => ['nullable', 'string', 'max:50'],
            'tahun' => ['nullable', 'digits:4', 'integer', 'min:1950', 'max:' . (date('Y') + 1)],
        ]);

        $kendaraan->update($data);

        return redirect()->route('kendaraan.index')->with('success', 'Kendaraan berhasil diperbarui.');
    }

    public function destroy(Kendaraan $kendaraan)
    {
        $kendaraan->delete();

        return redirect()->route('kendaraan.index')->with('success', 'Kendaraan berhasil dihapus.');
    }
}
