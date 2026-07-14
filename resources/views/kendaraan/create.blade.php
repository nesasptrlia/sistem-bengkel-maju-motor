@extends('layouts.app')
@section('title', 'Tambah Kendaraan')

@section('content')
<div class="card"><div class="card-body">
    <form action="{{ route('kendaraan.store') }}" method="POST">
        @csrf
        @include('kendaraan._form', ['kendaraan' => null])
        <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
        <a href="{{ route('kendaraan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection
