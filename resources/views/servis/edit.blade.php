@extends('layouts.app')
@section('title', 'Edit Servis')

@section('content')
<div class="card"><div class="card-body">
    <form action="{{ route('servis.update', $servis) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Kendaraan <span class="text-danger">*</span></label>
            <select name="kendaraan_id" class="form-select" required>
                @foreach($kendaraans as $k)
                    <option value="{{ $k->id }}" {{ old('kendaraan_id', $servis->kendaraan_id) == $k->id ? 'selected' : '' }}>
                        {{ $k->nomor_polisi }} - {{ $k->merk }} {{ $k->tipe }} ({{ $k->pelanggan->nama ?? '-' }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Servis <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_servis" class="form-control" value="{{ old('tanggal_servis', $servis->tanggal_servis->format('Y-m-d')) }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Mekanik</label>
                <select name="mekanik_id" class="form-select">
                    <option value="">-- Belum ditentukan --</option>
                    @foreach($mekaniks as $m)
                        <option value="{{ $m->id }}" {{ old('mekanik_id', $servis->mekanik_id) == $m->id ? 'selected' : '' }}>{{ $m->nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Keluhan <span class="text-danger">*</span></label>
            <textarea name="keluhan" class="form-control" rows="3" required>{{ old('keluhan', $servis->keluhan) }}</textarea>
        </div>
        <button class="btn btn-primary"><i class="bi bi-save"></i> Perbarui</button>
        <a href="{{ route('servis.show', $servis) }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection
