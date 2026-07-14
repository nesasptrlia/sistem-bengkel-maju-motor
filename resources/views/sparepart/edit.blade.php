@extends('layouts.app')
@section('title', 'Edit Sparepart')

@section('content')
<div class="card"><div class="card-body">
    <form action="{{ route('sparepart.update', $sparepart) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nama Sparepart <span class="text-danger">*</span></label>
            <input type="text" name="nama_sparepart" class="form-control" value="{{ old('nama_sparepart', $sparepart->nama_sparepart) }}" required>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Stok <span class="text-danger">*</span></label>
                <input type="number" name="stok" class="form-control" min="0" value="{{ old('stok', $sparepart->stok) }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Harga <span class="text-danger">*</span></label>
                <input type="number" name="harga" class="form-control" min="0" step="0.01" value="{{ old('harga', $sparepart->harga) }}" required>
            </div>
        </div>
        <button class="btn btn-primary"><i class="bi bi-save"></i> Perbarui</button>
        <a href="{{ route('sparepart.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection
