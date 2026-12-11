<?php

use App\Http\Controllers\EspacoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IngressoReservaController;
use App\Http\Controllers\PagamentoController;
use App\Http\Controllers\ShowController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortariaController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PlanoController;
use App\Http\Controllers\ApresentacaoController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ComentariosController;
use App\Http\Controllers\ProdutoController;

Route::get('/comentarios/search', [ComentariosController::class, 'search'])->name('comentarios.search');
Route::get('/comentarios/relatorio', [ComentariosController::class, 'relatorio'])->name('comentarios.relatorio');
Route::resource('comentarios', ComentariosController::class)->except(['show']);

Route::get('/', [HomeController::class, 'index'])->middleware('auth')->name('home');
Route::put('/meu-plano', [HomeController::class, 'atualizarPlano'])->middleware('auth')->name('meu-plano.update');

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
    Route::get('/ingressos/chart', [IngressoReservaController::class, 'chart'])->name('ingressos.chart');
    Route::resource('shows', ShowController::class)->only(['index']);
    Route::resource('ingressos', IngressoReservaController::class)->only(['index']);

    Route::middleware(['perfil:ADMIN,FUNCIONARIO'])->group(function () {
        Route::get('/espacos/chart', [EspacoController::class, 'chart'])->name('espacos.chart');
        Route::get('/pagamentos/chart', [PagamentoController::class, 'chart'])->name('pagamentos.chart');
        Route::resource('espacos', EspacoController::class)->only(['index']);
        Route::resource('pagamentos', PagamentoController::class)->only(['index']);
        Route::get('/portarias', [PortariaController::class, 'index'])->name('portaria.index');
        Route::post('/portarias/pesquisar', [PortariaController::class, 'search'])->name('portaria.search');
    });

    Route::middleware(['perfil:ADMIN'])->group(function () {
        Route::resource('shows', ShowController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
        Route::resource('ingressos', IngressoReservaController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
        Route::resource('espacos', EspacoController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
        Route::resource('pagamentos', PagamentoController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
        Route::get('/portarias/novo', [PortariaController::class, 'create'])->name('portaria.create');
        Route::post('/portarias', [PortariaController::class, 'store'])->name('portaria.store');
        Route::get('/portarias/{id}/editar', [PortariaController::class, 'edit'])->name('portaria.edit');
        Route::put('/portarias/{id}', [PortariaController::class, 'update'])->name('portaria.update');
        Route::delete('/portarias/{id}', [PortariaController::class, 'destroy'])->name('portaria.destroy');
        Route::resource('usuario', UsuarioController::class);
        Route::post('/usuario/search', [UsuarioController::class, 'search'])->name('usuario.search');
    });
});

// ===================== PLANOS VIP E APRESENTAÇÕES =====================
// Só acessa quem está logado (middleware auth)
Route::middleware(['auth'])->group(function () {

    // CRUD de Planos (apenas ADMIN)
    Route::middleware(['perfil:ADMIN'])->group(function () {
        Route::get('/planos', [PlanoController::class, 'index'])->name('planos.index');
        Route::get('/planos/novo', [PlanoController::class, 'create'])->name('planos.create');
        Route::post('/planos', [PlanoController::class, 'store'])->name('planos.store');
        Route::post('/planos/pesquisar', [PlanoController::class, 'search'])->name('planos.search');
        Route::get('/planos/{id}/editar', [PlanoController::class, 'edit'])->name('planos.edit');
        Route::put('/planos/{id}', [PlanoController::class, 'update'])->name('planos.update');
        Route::delete('/planos/{id}', [PlanoController::class, 'destroy'])->name('planos.destroy');
    });

    // CRUD de Apresentações (ADMIN, FUNCIONARIO, COMEDIANTE para listar/pesquisar; apenas ADMIN cria/edita/exclui)
    Route::middleware(['perfil:ADMIN,FUNCIONARIO,COMEDIANTE'])->group(function () {
        Route::get('/apresentacoes', [ApresentacaoController::class, 'index'])->name('apresentacoes.index');
        Route::post('/apresentacoes/pesquisar', [ApresentacaoController::class, 'search'])->name('apresentacoes.search');
    });

    Route::middleware(['perfil:ADMIN'])->group(function () {
        Route::get('/apresentacoes/nova', [ApresentacaoController::class, 'create'])->name('apresentacoes.create');
        Route::post('/apresentacoes', [ApresentacaoController::class, 'store'])->name('apresentacoes.store');
        Route::get('/apresentacoes/{id}/editar', [ApresentacaoController::class, 'edit'])->name('apresentacoes.edit');
        Route::put('/apresentacoes/{id}', [ApresentacaoController::class, 'update'])->name('apresentacoes.update');
        Route::delete('/apresentacoes/{id}', [ApresentacaoController::class, 'destroy'])->name('apresentacoes.destroy');
    });
});

// ===================== CARDÁPIO DO BAR (PRODUTOS) =====================
// Só acessa quem está logado; apenas ADMIN cadastra, edita e exclui
Route::middleware(['auth'])->group(function () {
    Route::get('/produtos', [ProdutoController::class, 'index'])->name('produtos.index');
    Route::get('/produtos/pesquisar', [ProdutoController::class, 'search'])->name('produtos.search');

    Route::middleware(['perfil:ADMIN'])->group(function () {
        Route::get('/produtos/novo', [ProdutoController::class, 'create'])->name('produtos.create');
        Route::post('/produtos', [ProdutoController::class, 'store'])->name('produtos.store');
        Route::get('/produtos/{id}/editar', [ProdutoController::class, 'edit'])->name('produtos.edit');
        Route::put('/produtos/{id}', [ProdutoController::class, 'update'])->name('produtos.update');
        Route::delete('/produtos/{id}', [ProdutoController::class, 'destroy'])->name('produtos.destroy');
    });
});
