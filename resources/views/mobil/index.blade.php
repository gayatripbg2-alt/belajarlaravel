@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Mobil</h3>
            <a href="{{ route('mobil.create') }}" class="btn btn-primary my-3">
                Tambah Mobil
            </a>
            <table class="table table-stripad">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Merek</th>
                        <th>Tipe</th>
                        <th>Warna</th>
                        <th>Jumlah Roda</th>
                        <th>Nomor Mesin</th>
                        <th>Gambar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($mobil as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->merek }}</td>
                    <td>{{ $item->tipe }}</td>
                    <td>{{ $item->warna }}</td>
                    <td>{{ $item->jumlah_roda }}</td> 
                    <td>{{ $item->nomor_mesin }}</td>
                    <td>{{ $item->gambar }}</td>
                    <td>
                        <a href="{{ route('mobil.show', $item->id) }}">Detail</a>
                        <a href="{{ route('mobil.edit', $item->id) }}">Edit</a>
                        <a>Hapus</a>
                    </td>
                </tr>
                @endforeach
             </tbody>
         </table>
    </div>
@endsection