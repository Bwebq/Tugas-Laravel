<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\GuruController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\TesArray;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tes1', function () {
    return view('tes1');
});

Route::get('/tes2', function () {
    return view('tes2');
});

Route::get('/tes3', function () {
    return view('tes3');
});

Route::get('/tes4', function () {
    return view('tes4');
});

Route::get('/tes5', function () {
    return view('tes5');
});

//yg ori
Route::get('/siswa', [SiswaController::class, 'siswatampil']);

Route::get('/siswa/tambah', [SiswaController::class, 'tambah']);
Route::post('/siswa/tambahaksi', [SiswaController::class, 'tambahaksi']);

Route::get('/siswa/{nis}/edit', [SiswaController::class, 'edit'])
    ->name('siswa.edit');

Route::get('/siswa/{nis}/update', [SiswaController::class, 'update'])
    ->name('siswa.update.form');

Route::post('/siswa/{nis}/update', [SiswaController::class, 'update'])
    ->name('siswa.update');

Route::delete('/siswa/{nis}/hapus', [SiswaController::class, 'destroy'])
    ->name('siswa.destroy');
