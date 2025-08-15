@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Detail Suppliers</h3>

    <table class="table table-striped">
        <tbody>
        <tr>
            <th width='25%'>Name</th>
            <th width='10px'>:</th>
            <td>{{ $suppliers->name }}</td>
        </tr>
        <tr>
            <th width='25%'>Addres</th>
            <th width='10px'>:</th>
            <td>{{ $suppliers->addres}}</td>
        </tr>
        <tr>
            <th width='25%'>Province</th>
            <th width='10px'>:</th>
            <td>{{ $suppliers->province }}</td>
        </tr>
        <tr>
            <th width='25%'>City</th>
            <th width='10px'>:</th>
            <td>{{ $suppliers->city}}</td>
        </tr>
        <tr>
            <th width='25%'>Postcode</th>
            <th width='10px'>:</th>
            <td>{{ $suppliers->postcode}}</td>
        </tr>
        <tr>
            <th width='25%'>Phone</th>
            <th width='10px'>:</th>
            <td>{{ $suppliers->phone}}</td>
        </tr>
        <tr>
            <th width='25%'>Fax</th>
            <th width='10px'>:</th>
            <td>{{ $suppliers->fax}}</td>
        </tr>
        <tr>
            <th width='25%'>Dibuat pada</th>
            <th width='10px'>:</th>
            <td>{{ Carbon\Carbon::parse($suppliers->created_at)->isoFormat('DD/MM/Y HH:mm') }}</td>
        </tr>
        <tr>
            <th width='25%'>Diperbarui pada</th>
            <th width='10px'>:</th>
            <td>{{ Carbon\Carbon::parse($suppliers->updated_at)->isoFormat('DD/MM/Y HH:mm') }}</td>
        </tr>
    </table>
    <div class="mt-3">
        <a href="{{ route('suppliers.index') }}">Kembali</a>
        <a href="{{ route('suppliers.index') }}">Edit</a>   
    </div>
</div>
@endsection