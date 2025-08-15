@extends('layouts.app')

@section('content')
  <div class="container">
     <h3>Tambah Data Mobil</h3>
       <a href="{{ route('mobil.index') }}">Kembali</a>

  <div class="row">
    <div class="col-md-6">
        <div class="card card-body">
            <form action="{{ route('mobil.store') }}" method="POST">
            @csrf    
        <div class="form group mb-3">
             <label class="merek">Merek</label>
             <input type="text" name="merek" id="merek" class="form-control">
        </div>
        <div class="form group mb-3">
              <label class="tipe">Tipe</label>
              <input type="text" name="tipe" id="tipe"  class="form-control">
        </div>
        <div class=" form group mb-3">
             <label class="warna">Warna</label>
             <input type="text" name="warna" id="warna" class="form-control">
        </div>
        <div class="form group mb-3">
             <label class="jumlah_roda">Jumlah Roda</label>
             <input type="number" name="jumlah_roda" id="jumlah_roda" class="form-control">
        </div>
        <div class="form group mb-3">
             <label class="nomor_mesin">Nomor Mesin</label>
             <input type="text" name="nomor_mesin" id="nomor_mesin" class="form-control">
        </div>
        <div class="form group mb-3">
             <label class="gambar">Gambar</label>
             <input type="text" name="gambar" id="gambar" class="form-control">
       </div>

             <button type="submit" class="btn btn-success">Simpan</button>
             <a href="{{ route('mobil.index') }}" class="btn btn-secondary">Kembali</a>

             </form>
        </div>
    </div>
</div>
@endsection