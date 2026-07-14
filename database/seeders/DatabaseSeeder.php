<?php

namespace Database\Seeders;

use App\Models\Kendaraan;
use App\Models\Mekanik;
use App\Models\Pelanggan;
use App\Models\Sparepart;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@bengkel.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Kasir
        User::create([
            'name' => 'Kasir Satu',
            'email' => 'kasir@bengkel.test',
            'password' => Hash::make('password'),
            'role' => 'kasir',
        ]);

        // Mekanik
        $mekanikUser = User::create([
            'name' => 'Budi Mekanik',
            'email' => 'mekanik@bengkel.test',
            'password' => Hash::make('password'),
            'role' => 'mekanik',
        ]);
        Mekanik::create([
            'user_id' => $mekanikUser->id,
            'nama' => 'Budi Mekanik',
            'no_telepon' => '081234567890',
        ]);

        $mekanik2 = User::create([
            'name' => 'Andi Mekanik',
            'email' => 'andi@bengkel.test',
            'password' => Hash::make('password'),
            'role' => 'mekanik',
        ]);
        Mekanik::create([
            'user_id' => $mekanik2->id,
            'nama' => 'Andi Mekanik',
            'no_telepon' => '081234567891',
        ]);

        // Pelanggan + akun
        $pelangganUser = User::create([
            'name' => 'Siti Pelanggan',
            'email' => 'pelanggan@bengkel.test',
            'password' => Hash::make('password'),
            'role' => 'pelanggan',
        ]);
        $pelanggan = Pelanggan::create([
            'user_id' => $pelangganUser->id,
            'nama' => 'Siti Pelanggan',
            'no_telepon' => '085611112222',
            'alamat' => 'Jl. Merdeka No. 10, Jakarta',
        ]);

        $pelanggan2 = Pelanggan::create([
            'nama' => 'Joko Susanto',
            'no_telepon' => '085633334444',
            'alamat' => 'Jl. Sudirman No. 5, Bandung',
        ]);

        // Kendaraan
        Kendaraan::create([
            'pelanggan_id' => $pelanggan->id,
            'nomor_polisi' => 'B 1234 XYZ',
            'merk' => 'Honda',
            'tipe' => 'Beat',
            'tahun' => 2020,
        ]);
        Kendaraan::create([
            'pelanggan_id' => $pelanggan2->id,
            'nomor_polisi' => 'D 5678 ABC',
            'merk' => 'Yamaha',
            'tipe' => 'NMAX',
            'tahun' => 2021,
        ]);

        // Sparepart
        $spareparts = [
            ['nama_sparepart' => 'Oli Mesin 1L', 'stok' => 50, 'harga' => 55000],
            ['nama_sparepart' => 'Kampas Rem Depan', 'stok' => 30, 'harga' => 45000],
            ['nama_sparepart' => 'Busi', 'stok' => 40, 'harga' => 25000],
            ['nama_sparepart' => 'Filter Udara', 'stok' => 20, 'harga' => 60000],
            ['nama_sparepart' => 'Ban Dalam', 'stok' => 15, 'harga' => 35000],
            ['nama_sparepart' => 'Aki Kering', 'stok' => 4, 'harga' => 250000],
        ];
        foreach ($spareparts as $sp) {
            Sparepart::create($sp);
        }
    }
}
