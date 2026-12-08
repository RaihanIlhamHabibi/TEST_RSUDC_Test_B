<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes (hanya mengembalikan halaman Blade)
|--------------------------------------------------------------------------
| Halaman tidak mengambil data dari database secara langsung. Seluruh
| data diambil oleh front-end melalui REST API memakai jQuery AJAX.
*/

Route::view('/', 'beranda')->name('beranda');
Route::view('/tim', 'tim')->name('tim.index');
Route::view('/pegawai', 'pegawai')->name('pegawai.index');
