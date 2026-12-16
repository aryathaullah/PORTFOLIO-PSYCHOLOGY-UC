<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GaleriController;

// halaman publik
Route::get('/', [GaleriController::class, 'index'])->name('galeri');
