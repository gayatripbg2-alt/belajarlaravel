@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Data Mobil</h3>


    <div class="">
    <div class="mb-6">
        
    </div>
</div>
@endif

<form action="{{ route('mobil.update', $mobil->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Id</label>
        <input type="text" name="id" value="{{ $mobil->id }}" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Merek</label>
        <input type="text" name="merek" value="{{ $mobil->merek }}" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Tipe</label>
        <input type="text" name="tipe" value="{{ $mobil->tipe }}" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Warna</label>
        <input type="text" name="warna" value="{{ $mobil->warna }}" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Jumlah Roda</label>
        <input type="number" name="jumlah_roda" value="{{ $mobil->jumlah_roda }}" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Nomor Mesin</label>
        <input type="text" name="nomor_mesin" value="{{ $mobil->nomor_mesin }}" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Gambar</label>
        <input type="text" name="gambar" value="{{ $mobil->gambar }}" class="form-control">
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('mobil.index') }}" class="btn btn-secondary">Kembali</a>
</form>
</div>
@endsection