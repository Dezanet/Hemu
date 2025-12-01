<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChamadoController;
use App\Http\Controllers\ColetorHomeController;
use App\Http\Controllers\GerenteHomeController;
use App\Http\Controllers\RelatorioChamadosController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\EnsureRole;

// ----------------- Auth -----------------
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Raiz -> login
Route::get('/', fn () => redirect()->route('login'))->name('home');

// -------------- Protegidas --------------
Route::middleware('auth')->group(function () {

    // Dashboards
    Route::get('/gerente', [GerenteHomeController::class, 'index'])
        ->middleware(EnsureRole::class . ':GERENTE')
        ->name('gerente.home');

    Route::get('/coletor', ColetorHomeController::class)
        ->middleware(EnsureRole::class . ':COLETOR')
        ->name('coletor.home');

    // ENFERMEIRO usa o mesmo dashboard do coletor
    Route::get('/enfermeiro', ColetorHomeController::class)
        ->middleware(EnsureRole::class . ':ENFERMEIRO')
        ->name('enfermeiro.home');

    // ----------------- Usuários (apenas GERENTE) -----------------
    Route::middleware(EnsureRole::class . ':GERENTE')->group(function () {
        Route::get('/usuarios/novo', [UserController::class, 'create'])->name('users.create');
        Route::post('/usuarios',      [UserController::class, 'store'])->name('users.store');

        // Relatórios
        Route::get('relatorios/chamados', [RelatorioChamadosController::class, 'index'])
            ->name('relatorios.chamados.index');
        Route::get('relatorios/chamados/export/csv', [RelatorioChamadosController::class, 'exportCsv'])
            ->name('relatorios.chamados.export.csv');
        Route::get('relatorios/chamados/export/pdf', [RelatorioChamadosController::class, 'exportPdf'])
            ->name('relatorios.chamados.export.pdf');

        // Alias extra do dashboard do gerente (opcional)
        Route::get('/gerente/dashboard', [GerenteHomeController::class, 'index'])
            ->name('gerente.dashboard');
    }); // <— FECHA o group do GERENTE

    // ----------------- Chamados (todos os papéis) -----------------
    Route::middleware(EnsureRole::class . ':GERENTE,ENFERMEIRO,COLETOR')->group(function () {
        Route::get('/chamados',       [ChamadoController::class, 'index'])->name('chamados.index');
        Route::get('/chamados/novo',  [ChamadoController::class, 'create'])->name('chamados.create');
        Route::post('/chamados',      [ChamadoController::class, 'store'])->name('chamados.store');
    });

    // Atualizar status (coletor e gerente)
    Route::patch('/chamados/{chamado}/status', [ChamadoController::class, 'updateStatus'])
        ->middleware(EnsureRole::class . ':COLETOR,GERENTE')
        ->name('chamados.status');

}); // <— FECHA o group('auth')
