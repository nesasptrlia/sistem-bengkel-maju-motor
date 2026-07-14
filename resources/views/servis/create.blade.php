@extends('layouts.app')
@section('title', 'Daftar Servis Baru')

@section('content')
<div class="card"><div class="card-body">
    <form action="{{ route('servis.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Kendaraan <span class="text-danger">*</span></label>
            <select name="kendaraan_id" class="form-select" required>
                <option value="">-- Pilih Kendaraan --</option>
                @foreach($kendaraans as $k)
                    <option value="{{ $k->id }}" {{ old('kendaraan_id') == $k->id ? 'selected' : '' }}>
                        {{ $k->nomor_polisi }} - {{ $k->merk }} {{ $k->tipe }} ({{ $k->pelanggan->nama ?? '-' }})
                    </option>
                @endforeach
            </select>
            <small class="text-muted">Belum ada kendaraan? <a href="{{ route('kendaraan.create') }}">Tambah kendaraan</a></small>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Servis <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_servis" class="form-control" value="{{ old('tanggal_servis', date('Y-m-d')) }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Mekanik</label>
                <select name="mekanik_id" class="form-select">
                    <option value="">-- Belum ditentukan --</option>
                    @foreach($mekaniks as $m)
                        <option value="{{ $m->id }}" {{ old('mekanik_id') == $m->id ? 'selected' : '' }}>{{ $m->nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Keluhan <span class="text-danger">*</span></label>
            <textarea name="keluhan" class="form-control" rows="3" required>{{ old('keluhan') }}</textarea>
        </div>
        <button class="btn btn-primary"><i class="bi bi-save"></i> Daftarkan Servis</button>
        <a href="{{ route('servis.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection
