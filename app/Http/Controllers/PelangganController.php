<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');
        $pelanggans = Pelanggan::with('user')
            ->when($q, fn ($query) => $query->where('nama', 'like', "%$q%")
                ->orWhere('no_telepon', 'like', "%$q%"))
            ->latest()->paginate(10)->withQueryString();

        return view('pelanggan.index', compact('pelanggans', 'q'));
    }

    public function create()
    {
        return view('pelanggan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'buat_akun' => ['nullable', 'boolean'],
            'email' => ['nullable', 'required_if:buat_akun,1', 'email', 'unique:users,email'],
            'password' => ['nullable', 'required_if:buat_akun,1', 'min:6'],
        ]);

        $userId = null;
        if ($request->boolean('buat_akun')) {
            $user = User::create([
                'name' => $data['nama'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'pelanggan',
            ]);
            $userId = $user->id;
        }

        Pelanggan::create([
            'user_id' => $userId,
            'nama' => $data['nama'],
            'no_telepon' => $data['no_telepon'] ?? null,
            'alamat' => $data['alamat'] ?? null,
        ]);

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function show(Pelanggan $pelanggan)
    {
        $pelanggan->load('kendaraans.servis', 'user');

        return view('pelanggan.show', compact('pelanggan'));
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
        ]);

        $pelanggan->update($data);

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil dihapus.');
    }
}
