<?php

use Illuminate\Support\Facades\Route;

// Halaman utama (Login palsu / langsung redirect ke Dashboard)
Route::get('/', function () {
    return view('welcome'); // Akan kita ubah isinya
});
