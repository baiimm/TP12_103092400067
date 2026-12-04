
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PegawaiController;

Route::get('/', [PegawaiController::class, 'index'])
    ->name('pegawai.home');

Route::get('/tambah-pegawai', [PegawaiController::class, 'createView'])
    ->name('pegawai.tambah');

Route::post('/simpan-pegawai', [PegawaiController::class, 'create'])
    ->name('pegawai.simpan');
