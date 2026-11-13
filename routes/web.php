<?php

use App\Http\Controllers\EspacoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PagamentoController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::resource('espacos', EspacoController::class)->except(['show']);
Route::resource('pagamentos', PagamentoController::class)->except(['show']);

/*
Route::get('/usuario', [UsuarioController::class, 'index']);
Route::get('/usuario/create', [UsuarioController::class, 'create']);
Route::post(
    '/usuario/store',
    [UsuarioController::class, 'store']
)->name('usuario.store');

Route::get('/usuario/edit/{id}',
    [UsuarioController::class, 'edit']
)->name('usuario.edit');
Route::put(
    '/usuario/update/{id}',
    [UsuarioController::class, 'update']
)->name('usuario.update');

Route::delete(
    '/usuario/{id}',
    [UsuarioController::class, 'destroy']
)->name('usuario.destroy');
*/

Route::resource('usuario', UsuarioController::class);

Route::post(
    '/usuario/search',
    [UsuarioController::class, 'search']
)->name('usuario.search');
