<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EspacoController;
use App\Http\Controllers\PagamentoController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::resource('espacos', EspacoController::class)->except(['show']);
Route::resource('pagamentos', PagamentoController::class)->except(['show']);
