<?php

namespace App\Http\Controllers;

use App\Models\Mekanik;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MekanikController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');
        $mekaniks = Mekanik::with('user')
            ->when($q, fn ($query) => $query->where('nama', 'like', "%$q%"))
            ->latest()->paginate(10)->withQueryString();

        return view('mekanik.index', compact('mekaniks', 'q'));
    }

    public function create()
    {
        return view('mekanik.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6'],
        ]);

        $user = User::create([
            'name' => $data['nama'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'mekanik',
        ]);

        Mekanik::create([
            'user_id' => $user->id,
            'nama' => $data['nama'],
            'no_telepon' => $data['no_telepon'] ?? null,
        ]);

        return redirect()->route('mekanik.index')->with('success', 'Mekanik berhasil ditambahkan.');
    }

    public function edit(Mekanik $mekanik)
    {
        return view('mekanik.edit', compact('mekanik'));
    }

    public function update(Request $request, Mekanik $mekanik)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'email', 'unique:users,email,' . $mekanik->user_id],
            'password' => ['nullable', 'min:6'],
        ]);

        $mekanik->update([
            'nama' => $data['nama'],
            'no_telepon' => $data['no_telepon'] ?? null,
        ]);

        if ($mekanik->user) {
            $mekanik->user->update([
                'name' => $data['nama'],
                'email' => $data['email'],
                'password' => $data['password'] ? Hash::make($data['password']) : $mekanik->user->password,
            ]);
        }

        return redirect()->route('mekanik.index')->with('success', 'Mekanik berhasil diperbarui.');
    }

    public function destroy(Mekanik $mekanik)
    {
        $user = $mekanik->user;
        $mekanik->delete();
        $user?->delete();

        return redirect()->route('mekanik.index')->with('success', 'Mekanik berhasil dihapus.');
    }
}
