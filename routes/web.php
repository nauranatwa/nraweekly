<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return view('home', [
        "title" => "Home",
    ]);
});

Route::get('/profile', function () {
    return view('profile', [
        "title" => "Profile",
        "name" => "Naura Natwa",
        "nim" => "13242520052",
        "prodi" => "Teknologi Informasi",
        "gambar" => "nats.png",
    ]);
});

Route::get('/berita', [BeritaController::class, 'tampilBerita']);

Route::get('/berita/{slug}', [BeritaController::class, 'getBerita']);

Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa');

Route::get('/tambahmahasiswa', [MahasiswaController::class, 'tambahmahasiswa'])->name('tambahmahasiswa');

Route::post('/mahasiswa', [MahasiswaController::class, 'insertmahasiswa']);

Route::get('/tampildata/{id}', [MahasiswaController::class, 'getMahasiswa'])->name('tampildata');

Route::delete('/mahasiswa/{id}', [MahasiswaController::class, 'hapusmahasiswa'])->name('hapusmahasiswa');

Route::put('/mahasiswa/{id}', [MahasiswaController::class, 'updateMahasiswa'])->name('updatemahasiswa');

Route::get('/contact', function () {

    return view('contact', [
        "title" => "Contact"
    ]);
});
