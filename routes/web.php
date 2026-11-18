<?php

use App\Http\Controllers\EspacoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PagamentoController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortariaController;
use App\Http\Controllers\LoginController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentication routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::resource('espacos', EspacoController::class)->except(['show']);
    Route::resource('pagamentos', PagamentoController::class)->except(['show']);
    Route::resource('usuario', UsuarioController::class);
    Route::get('/portarias', [PortariaController::class, 'index'])->name('portaria.index');
    Route::get('/portarias/novo', [PortariaController::class, 'create'])->name('portaria.create');
    Route::post('/portarias', [PortariaController::class, 'store'])->name('portaria.store');
    Route::post('/portarias/pesquisar', [PortariaController::class, 'search'])->name('portaria.search');
    Route::get('/portarias/{id}/editar', [PortariaController::class, 'edit'])->name('portaria.edit');
    Route::put('/portarias/{id}', [PortariaController::class, 'update'])->name('portaria.update');
    Route::delete('/portarias/{id}', [PortariaController::class, 'destroy'])->name('portaria.destroy');
});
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


Route::get('/portarias', [PortariaController::class, 'index'])->name('portaria.index'); // ou use o nome da rota que preferir
Route::get('/portarias/novo', [PortariaController::class, 'create'])->name('portaria.create');
Route::post('/portarias', [PortariaController::class, 'store'])->name('portaria.store');
Route::post('/portarias/pesquisar', [PortariaController::class, 'search'])->name('portaria.search');
Route::get('/portarias/{id}/editar', [PortariaController::class, 'edit'])->name('portaria.edit');
Route::put('/portarias/{id}', [PortariaController::class, 'update'])->name('portaria.update');
Route::delete('/portarias/{id}', [PortariaController::class, 'destroy'])->name('portaria.destroy');