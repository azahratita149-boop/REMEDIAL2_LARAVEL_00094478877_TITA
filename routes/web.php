<?php

use App\Http\Controllers\paketcontroller;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

route::get('/paket',[paketcontroller::class,'index']);
route::get('/paket/tambah',[paketcontroller::class, 'tambah']);
Route::post('/paket/simpan',[paketcontroller::class, 'simpan']);
route::delete('/paket/delete{id}',[paketcontroller::class, 'hapus']);

