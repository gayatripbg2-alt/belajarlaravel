<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\SuppliersController;
use App\Http\Controllers\ProductsController;





Route::get('/', [App\Http\Controllers\HomeControlers::class,'home']);
Route::get('/', [App\Http\Controllers\HomeController::class, 'about']);
Route::get('/artikel/berita', [App\Http\Controllers\ArticleController::class, 'artikel_berita']);
Route::get('/user', [App\Http\Controllers\HomeController::class, 'user']);

Route::get('/artikel/berita', function() {
    return "Halaman berita";
});

Route::get('/user', function () {
    return "Halaman User | GET";
});

Route::post('/user', function () {
    return "Halaman User | POST";
});

Route::get('/products/{id}', function ($id) {
    return "Halaman Products : " . $id;
});

Route::get('/products/{id}/item/{item}', function ($id, $item) {
    return "Halaman Products : " . $id . "Item : " . $item;
});






Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/siswa', [App\Http\Controllers\SiswaController::class, 'index'])->name('siswa.index');
Route::get('/siswa/create',[App\Http\Controllers\SiswaController::class, 'create'])->name('siswa.create');
Route::post('/siswa',[App\Http\Controllers\SiswaController::class, 'store'])->name('siswa.store');
Route::get('/siswa/{id}', [App\Http\Controllers\SiswaController::class, 'show'])->name('siswa.show');
Route::get('/siswa/{id}/edit', [App\Http\Controllers\SiswaController::class, 'edit'])->name('siswa.edit');
Route::put('/siswa/{id}', [App\Http\Controllers\SiswaController::class, 'update'])->name('siswa.update');
Route::delete('/siswa/{id}', [App\Http\Controllers\SiswaController::class, 'destroy'])->name('siswa.destroy');

Route::resource('/category', \App\Http\Controllers\CategoryController::class);
Route::resource('/articles', \App\Http\Controllers\ArticlesController::class);
Route::resource('/mobil', \App\Http\Controllers\MobilController::class);

Route::resource('/suppliers', \App\Http\Controllers\SuppliersController::class);
Route::resource('/products', \App\Http\Controllers\ProductsController::class);
 