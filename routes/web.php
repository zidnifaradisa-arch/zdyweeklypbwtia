<?php

use App\Http\Controllers\BeritaController;
use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;
use App\Models\Berita;


Route::get('/', function () {
    return view('home', [
        "title" => "Home"
    ]);
});

Route::get('/profile', function () {
    return view('profile', [
        "title" => "Home",
        "name" => "Zidni Faradisa",
        "nim" => "13242520009",
        "prodi" => "S1 Teknologi Informasi",
        "gambar" => "zyd.jpg"
    ]);
});


Route::get('/berita',[BeritaController::class, 'tampilberita']);
Route::get('berita/{slug}', [Beritacontroller::class, 'tampilberitatunggal']);

Route::get('/contact', function () {
    return view('contact', [
        "title" => "contact"
    ]);
});

Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');

Route::get('/tambahmahasiswa', [MahasiswaController::class, 'tambahmahasiswa'])->name('mahasiswa.create');
Route::post('/insertmahasiswa', [MahasiswaController::class, 'insertmahasiswa'])->name('mahasiswa.insert');
Route::get('/datamahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');