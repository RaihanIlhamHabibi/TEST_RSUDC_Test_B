<?php

use App\Http\Controllers\Api\PegawaiController;
use App\Http\Controllers\Api\TimController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes (backend terpisah dari front-end)
|--------------------------------------------------------------------------
| Semua endpoint mengembalikan JSON dan dikonsumsi oleh front-end
| melalui jQuery AJAX. Grup middleware "api" sudah stateless (tanpa CSRF).
*/

// Nama route API diberi awalan "api." agar tidak bertabrakan dengan nama
// route halaman web (mis. tim.index milik halaman /tim).
Route::apiResource('pegawai', PegawaiController::class)
    ->only(['index', 'show'])
    ->names('api.pegawai');

Route::apiResource('tim', TimController::class)->names('api.tim');
