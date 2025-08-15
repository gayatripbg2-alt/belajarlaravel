@extends('layouts.app')

@section('content')
     <div class="container">
      <h3>Add New Category</h3>
 
    <div class="row">
        <div class="col-md-12">
            <div class="card card-body">
            <form action="{{ route('articles.store') }}" method="POST">
             @csrf

             <div class="fom-group mb-3">
                <label for="title" class="form-table">Title</label>
                <label for="text" name="title" id="title" class="form-control">Title</label>
                @error('title')
                 <span class="text-denger">{{  $message }}</span>
                @enderror

                             <div class="fom-group mb-3">
                <label for="slug" class="form-table">Slug</label>
                <label for="text" name="slug" id="slug" class="form-control">Title</label>
                @error('slug')
                 <span class="text-denger">{{  $message }}</span>
                @enderror

                 <div class="fom-group mb-3">
                <label for="content" class="form-table">Content</label>
                <label for="text" name="content" id="content" class="form-control">Title</label>
                @error('content')
                 <span class="text-denger">{{  $message }}</span>
                @enderror

                <div class="fom-group mb-3">
                <label for="author" class="form-table">Author</label>
                <label for="text" name="author" id="author" class="form-control">Title</label>
                @error('author')
                 <span class="text-denger">{{  $message }}</span>
                @enderror

                <div class="flex">
                    <
                </div>
             </div>
         </div>
    </div>
    </div>
     </div>
