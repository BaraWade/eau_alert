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

    Route::get(
    '/signalements/{id}/download-image',
    [AgentController::class, 'downloadImage']
)->name('signalements.download-image');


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
// routes/web.php (ajoutez temporairement)
Route::get('/test-rapport', function() {
    $signalement = \App\Models\Signalement::first();
    
    if (!$signalement) {
        return "Créons d'abord un signalement de test...";
    }
    
    // Tester l'ajout d'un rapport
    $signalement->update([
        'temps_passe' => 2.5,
        'rapport_observations' => 'Ceci est un test de rapport. L\'intervention a été réalisée avec succès.',
        'date_resolution' => now(),
        'rapport_visible_admin' => true,
        'statut' => 'resolu'
    ]);
    
    return "Signalement #{$signalement->id} mis à jour avec rapport:<br>" .
           "Temps passé: {$signalement->temps_passe}h<br>" .
           "Rapport: " . substr($signalement->rapport_observations, 0, 50) . "...<br>" .
           "Visible admin: " . ($signalement->rapport_visible_admin ? 'Oui' : 'Non');
});

});