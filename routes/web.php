<?php

use App\Http\Controllers\ComisionController;
use Illuminate\Support\Facades\Route;

Route::get('/', ComisionController::class)->name('inicio');
Route::get('/comisiones', ComisionController::class)->name('comisiones');
