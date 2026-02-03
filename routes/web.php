<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\PenulisController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\PetugasController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\TesArray;

Route::get('/', function () {
    return view('welcome');
});

//siswa_awal
Route::get('/siswa', [SiswaController::class, 'siswatampil']);

Route::get('/siswa/tambah', [SiswaController::class, 'tambah']);
Route::post('/siswa/tambahaksi', [SiswaController::class, 'tambahaksi']);

Route::get('/siswa/{id_siswa}/edit', [SiswaController::class, 'edit'])
    ->name('siswa/siswaedit');

Route::get('/siswa/{id_siswa}/update', [SiswaController::class, 'update'])
    ->name('siswa.update.form');

Route::post('/siswa/{id_siswa}/update', [SiswaController::class, 'update'])
    ->name('siswa.update');

Route::delete('/siswa/{id_siswa}/hapus', [SiswaController::class, 'destroy'])
    ->name('siswa.destroy');

//penerbit_awal
Route::get('/penerbit', [App\Http\Controllers\PenerbitController::class, 'penerbittampil']);

Route::get('/penerbit/tambah', [PenerbitController::class, 'tambah']);
Route::post('/penerbit/tambahaksi', [PenerbitController::class, 'tambahaksi']);

Route::get('/penerbit/{id_penerbit}/edit', [PenerbitController::class, 'edit'])
    ->name('penerbit/edit');

Route::post('/penerbit/{id_penerbit}/update', [PenerbitController::class, 'update'])
->name('penerbit.update');

Route::delete('/penerbit/{nis}/hapus', [PenerbitController::class, 'destroy'])
    ->name('penerbit.destroy');

//penulis_awal
Route::get('/penulis', [App\Http\Controllers\PenulisController::class, 'penulistampil']);

Route::get('/penulis/tambah', [PenulisController::class, 'tambah']);
Route::post('/penulis/tambahaksi', [PenulisController::class, 'tambahaksi']);

Route::get('/penulis/{id_penulis}/edit', [PenulisController::class, 'edit'])
    ->name('penulis/edit');

Route::post('/penulis/{id_penulis}/update', [PenulisController::class, 'update'])
->name('penulis.update');

Route::delete('/penulis/{id_penulis}/hapus', [PenulisController::class, 'destroy'])
    ->name('penulis.destroy');

//petugas_awal
Route::get('/petugas', [App\Http\Controllers\PetugasController::class, 'petugastampil']);

Route::get('/petugas/tambah', [PetugasController::class, 'tambah']);
Route::post('/petugas/tambahaksi', [PetugasController::class, 'tambahaksi']);

Route::get('/petugas/{id_petugas}/edit', [PetugasController::class, 'edit'])
    ->name('petugas/edit');

Route::post('/petugas/{id_petugas}/update', [PetugasController::class, 'update'])
->name('petugas.update');  

Route::delete('/petugas/{id_petugas}/hapus', [PetugasController::class, 'destroy'])
    ->name('petugas.destroy');