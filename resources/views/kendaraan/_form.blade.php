<div class="mb-3">
    <label class="form-label">Pemilik (Pelanggan) <span class="text-danger">*</span></label>
    <select name="pelanggan_id" class="form-select" required>
        <option value="">-- Pilih Pelanggan --</option>
        @foreach($pelanggans as $p)
            <option value="{{ $p->id }}" {{ old('pelanggan_id', $kendaraan->pelanggan_id ?? '') == $p->id ? 'selected' : '' }}>
                {{ $p->nama }} ({{ $p->no_telepon }})
            </option>
        @endforeach
    </select>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">No. Polisi <span class="text-danger">*</span></label>
        <input type="text" name="nomor_polisi" class="form-control" value="{{ old('nomor_polisi', $kendaraan->nomor_polisi ?? '') }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Tahun</label>
        <input type="number" name="tahun" class="form-control" min="1950" max="{{ date('Y') + 1 }}" value="{{ old('tahun', $kendaraan->tahun ?? '') }}">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Merk <span class="text-danger">*</span></label>
        <input type="text" name="merk" class="form-control" value="{{ old('merk', $kendaraan->merk ?? '') }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Tipe</label>
        <input type="text" name="tipe" class="form-control" value="{{ old('tipe', $kendaraan->tipe ?? '') }}">
    </div>
</div>
