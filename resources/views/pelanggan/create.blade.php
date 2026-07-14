@extends('layouts.app')
@section('title', 'Tambah Pelanggan')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('pelanggan.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">No. Telepon</label>
                <input type="text" name="no_telepon" class="form-control" value="{{ old('no_telepon') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3">{{ old('alamat') }}</textarea>
            </div>
            <hr>
            <div class="form-check mb-3">
                <input type="checkbox" name="buat_akun" value="1" class="form-check-input" id="buat_akun" {{ old('buat_akun') ? 'checked' : '' }} onchange="document.getElementById('akun').style.display=this.checked?'block':'none'">
                <label class="form-check-label" for="buat_akun">Buatkan akun login untuk pelanggan</label>
            </div>
            <div id="akun" style="display: {{ old('buat_akun') ? 'block' : 'none' }}">
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control">
                </div>
            </div>
            <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
            <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
