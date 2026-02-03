<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SignalementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AgentController;

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Inscription
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/', [SignalementController::class, 'index'])->name('home');
Route::resource('signalements', SignalementController::class);

/*
|--------------------------------------------------------------------------
| Dashboard général (redirige selon rôle)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->get('/dashboard', 
    [DashboardController::class, 'index']
)->name('dashboard');

/*
|--------------------------------------------------------------------------
| ADMIN (inclut Super Admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth']) 
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', 
            [AdminController::class, 'dashboard']
        )->name('dashboard');

        // ============ GESTION DES AGENTS ============
        Route::get('/agents', 
            [AdminController::class, 'listeAgents']
        )->name('agents.index');

        Route::post('/agents/{id}/valider', 
            [AdminController::class, 'validerAgent']
        )->name('agents.valider');

        Route::post('/agents/{id}/refuser', 
            [AdminController::class, 'refuserAgent']
        )->name('agents.refuser');

        Route::post('/agents/{id}/desactiver', 
            [AdminController::class, 'desactiverAgent']
        )->name('agents.desactiver');

        // ============ GESTION DES SIGNALEMENTS ============
        Route::get('/signalements', 
            [AdminController::class, 'listeSignalements']
        )->name('signalements.index');

        // IMPORTANT: C'est cette route qui montre le signalement avec assignation
        Route::get('/signalements/{id}/super', 
            [AdminController::class, 'showSuper']
        )->name('signalements.show.super');

        // Route pour assigner un agent
        Route::post('/signalements/{id}/assign', 
            [AdminController::class, 'assign']
        )->name('signalements.assign');

        Route::patch('/signalements/{id}/statut', 
            [AdminController::class, 'updateStatut']
        )->name('signalements.update-statut');

        // ============ STATISTIQUES ============
        Route::get('/statistiques', 
            [AdminController::class, 'statistiques']
        )->name('statistiques');

        // ============ RAPPORTS ============
        Route::get('/rapports', 
            [AdminController::class, 'rapports']
        )->name('rapports');
});

/*
|--------------------------------------------------------------------------
| AGENT
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])
    ->prefix('agent')
    ->name('agent.')
    ->group(function () {

        Route::get('/dashboard', 
            [AgentController::class, 'dashboard']
        )->name('dashboard');

        Route::get('/signalements/{id}', 
            [AgentController::class, 'show']
        )->name('signalements.show');

        Route::patch('/signalements/{id}/statut', 
            [AgentController::class, 'updateStatut']
        )->name('signalements.update-statut');

        Route::patch(
    '/signalement/{id}/changer-statut',
    [AgentController::class, 'updateStatut']
)->name('signalements.changer-statut');


});