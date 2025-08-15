@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Mobil</h1>
    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <td>{{ $mobil->id }}</td>
        </tr>
        <tr>
            <th>Merek</th>
            <td>{{ $mobil->merk }}</td>
        </tr>
        <tr>
            <th>Tipe</th>
            <td>{{ $mobil->tipe }}</td>
        </tr>
        <tr>
            <th>Warna</th>
            <td>{{ $mobil->warna }}</td>
        </tr>
        <tr>
            <th>Jumlah Roda</th>
            <td>{{ $mobil->jumlah_roda }}</td>
        </tr>
        <tr>
            <th>Nomor Mesin</th>
            <td>{{ $mobil->nomor_mesin }}</td>
        </tr>
        <tr>
            <th>Gambar</th>
            <td>
                @if($mobil->gambar)
                    <img src="{{ asset('uploads/' . $mobil->gambar) }}" alt="{{ $mobil->merk }}" width="200">
                @else
                    Tidak ada gambar
                @endif
            </td>
        </tr>
    </table>
    <a href="{{ route('mobil.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection