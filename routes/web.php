<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Models\Anggota;
use app\Http\Controllers\AnggotaController;
Route::get('/dashboard', [DashboardController::class, 'index']);

Route::get('/', function () {
    return "helo koperasi";
});

Route::get('/test-anggota', function () {
    Anggota::create([
        'nama' => 'Budi',
        'alamat' => 'Pontianak',
        'no_hp' => '08123456789'
    ]);

    return "Data berhasil ditambahkan";
});

Route::get('/dashboard', [DashboardController::class, 'index']);
