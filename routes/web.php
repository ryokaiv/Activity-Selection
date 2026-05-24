<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityController;

// Menampilkan halaman web saat user membuka halaman utama
Route::get('/', [ActivityController::class, 'index']);

// Menangani pengiriman data dari JavaScript ke Controller
Route::post('/process', [ActivityController::class, 'process']);