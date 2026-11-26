<?php

use App\Http\Controllers\ApresentacaoController;
use App\Http\Controllers\EspacoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IngressoReservaController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PagamentoController;
use App\Http\Controllers\PlanoController;
use App\Http\Controllers\PortariaController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\IngressoReservaController;
use App\Http\Controllers\ShowController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentication routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Cadastro público (somente para visitantes; usuário logado não precisa se cadastrar)
Route::middleware('guest')->group(function () {
    Route::get('/cadastro', [RegisterController::class, 'create'])->name('register');
    Route::post('/cadastro', [RegisterController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('register.store');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('espacos', EspacoController::class)->except(['show']);
    Route::resource('shows', ShowController::class);
    Route::patch('/shows/{show}/comediante-data', [ShowController::class, 'editarComedianteEData'])
        ->name('shows.editarComedianteData');
    Route::get('/ingressos/relatorios', [IngressoReservaController::class, 'relatorios'])
        ->name('ingressos.relatorios');
    Route::post('/ingressos/emitir-vip', [IngressoReservaController::class, 'emitirVip'])
        ->name('ingressos.emitirVip');
    Route::patch('/ingressos/{ingresso}/reservar-mesa', [IngressoReservaController::class, 'reservarMesa'])
        ->name('ingressos.reservarMesa');
    Route::patch('/ingressos/{ingresso}/cancelar-trocar', [IngressoReservaController::class, 'cancelarTrocar'])
        ->name('ingressos.cancelarTrocar');
    Route::post('/ingressos/{ingresso}/gerar-qr', [IngressoReservaController::class, 'gerarQr'])
        ->name('ingressos.gerarQr');
    Route::resource('ingressos', IngressoReservaController::class)->parameters(['ingressos' => 'ingresso']);
    Route::get('/pagamentos/relatorio', [PagamentoController::class, 'gerarRelatorioVendas'])
        ->name('pagamentos.relatorio');
    Route::post('/pagamentos/{pagamento}/reembolso', [PagamentoController::class, 'processarReembolso'])
        ->name('pagamentos.reembolso');
    Route::resource('pagamentos', PagamentoController::class);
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

// ===================== PLANOS VIP E APRESENTAÇÕES =====================
// Só acessa quem está logado (middleware auth)
Route::middleware(['auth'])->group(function () {

    // CRUD de Planos
    Route::get('/planos', [PlanoController::class, 'index'])->name('planos.index');
    Route::get('/planos/novo', [PlanoController::class, 'create'])->name('planos.create');
    Route::post('/planos', [PlanoController::class, 'store'])->name('planos.store');
    Route::post('/planos/pesquisar', [PlanoController::class, 'search'])->name('planos.search');
    Route::get('/planos/{id}/editar', [PlanoController::class, 'edit'])->name('planos.edit');
    Route::put('/planos/{id}', [PlanoController::class, 'update'])->name('planos.update');
    Route::delete('/planos/{id}', [PlanoController::class, 'destroy'])->name('planos.destroy');

    // CRUD de Apresentações
    Route::get('/apresentacoes', [ApresentacaoController::class, 'index'])->name('apresentacoes.index');
    Route::get('/apresentacoes/nova', [ApresentacaoController::class, 'create'])->name('apresentacoes.create');
    Route::post('/apresentacoes', [ApresentacaoController::class, 'store'])->name('apresentacoes.store');
    Route::post('/apresentacoes/pesquisar', [ApresentacaoController::class, 'search'])->name('apresentacoes.search');
    Route::get('/apresentacoes/{id}/editar', [ApresentacaoController::class, 'edit'])->name('apresentacoes.edit');
    Route::put('/apresentacoes/{id}', [ApresentacaoController::class, 'update'])->name('apresentacoes.update');
    Route::delete('/apresentacoes/{id}', [ApresentacaoController::class, 'destroy'])->name('apresentacoes.destroy');
});
