@extends('layouts.app')
@section('title', 'Edit Kendaraan')

@section('content')
<div class="card"><div class="card-body">
    <form action="{{ route('kendaraan.update', $kendaraan) }}" method="POST">
        @csrf @method('PUT')
        @include('kendaraan._form', ['kendaraan' => $kendaraan])
        <button class="btn btn-primary"><i class="bi bi-save"></i> Perbarui</button>
        <a href="{{ route('kendaraan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection
