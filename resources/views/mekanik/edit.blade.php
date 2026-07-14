@extends('layouts.app')
@section('title', 'Edit Mekanik')

@section('content')
<div class="card"><div class="card-body">
    <form action="{{ route('mekanik.update', $mekanik) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nama <span class="text-danger">*</span></label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $mekanik->nama) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">No. Telepon</label>
            <input type="text" name="no_telepon" class="form-control" value="{{ old('no_telepon', $mekanik->no_telepon) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Email (login) <span class="text-danger">*</span></label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $mekanik->user->email ?? '') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password <small class="text-muted">(kosongkan jika tidak diubah)</small></label>
            <input type="password" name="password" class="form-control">
        </div>
        <button class="btn btn-primary"><i class="bi bi-save"></i> Perbarui</button>
        <a href="{{ route('mekanik.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection
