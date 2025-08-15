@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Articles</h3>

        <a href="{{ route('articles.create') }}"
         class="btn btn-primary my-3">
         Add New
       </a>

       <table class="table striped">
        <thead>
            <tr>
                <th>NO</th>
                <th>Title</th>
             <td colspan="4" class="text-center">
                Articles is Empty
             </td>
            </tr>

            @endif

            @foreach ($articles as $article)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $article->title }}</td>
                <td>{{ $article->category->name}}</td>
                <td>
                    <a href="{{route('articles.show', $articles->id) }}" class="btn btn-sm btn-secondary">Show</a>
                    <a href="{{route('articles.edit', $articles->id) }}" class="btn btn-sm btn-primary">Edit</a>
                    <a href="javascript:;"
                 onclick="handDelete('{{ $articles->id }}')"
                 class="btn btn -sm btn-primary">Hapus</a>
                </td>
            </tr>
                
            @endforeach     
         </tbody>
       </table>
    </div>