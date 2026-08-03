<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CaisseController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ExportController;
use App\Http\Controllers\Api\KartController;
use App\Http\Controllers\Api\MaintenanceController;
use App\Http\Controllers\Api\PersonnelController;
use App\Http\Controllers\Api\ReservationGroupeController;
use App\Http\Controllers\Api\SessionController;
use App\Http\Controllers\Api\StockPieceController;
use App\Http\Controllers\Api\TicketController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes API - Karting Tipazia Parc
|--------------------------------------------------------------------------
| Toutes les routes sont préfixées par /api (voir bootstrap/app.php ou
| RouteServiceProvider selon la version de Laravel utilisée).
*/

// ---- Authentification (publique) ----
Route::post('/login', [AuthController::class, 'login']);

// ---- Routes protégées par JWT ----
Route::middleware('auth:api')->group(function () {

    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);

    // ---- Module Karts (lecture : tous les rôles / écriture : superviseur + mécanicien) ----
    Route::get('/karts/alertes-revision', [KartController::class, 'alertesRevision']);
    Route::get('/karts/attribution-auto', [KartController::class, 'attribuerKartDisponible']);
    Route::apiResource('karts', KartController::class);

    Route::middleware('role:superviseur,mecanicien')->group(function () {
        Route::apiResource('karts', KartController::class)->except(['index', 'show']);
    });

    // ---- Module Clients (accueil, superviseur) ----
    Route::get('/clients/recherche-telephone', [ClientController::class, 'rechercheParTelephone']);
    Route::apiResource('clients', ClientController::class);

    // ---- Module Réservations / Sessions ----
    Route::post('/sessions/{session}/demarrer', [SessionController::class, 'demarrer']);
    Route::post('/sessions/{session}/arreter', [SessionController::class, 'arreter']);
    Route::apiResource('sessions', SessionController::class);
    Route::get('/sessions/{session}/ticket', [TicketController::class, 'ticketSession']);

    // ---- Module Réservations de groupe ----
    Route::apiResource('reservations-groupe', ReservationGroupeController::class);

    // ---- Module Personnel (superviseur uniquement pour écriture) ----
    Route::get('/personnel/pistards-disponibles', [PersonnelController::class, 'pistardsDisponibles']);
    Route::middleware('role:superviseur')->group(function () {
        Route::apiResource('personnel', PersonnelController::class)->except(['index', 'show']);
    });
    Route::apiResource('personnel', PersonnelController::class)->only(['index', 'show']);

    // ---- Module Maintenance (mécanicien, superviseur) ----
    Route::middleware('role:superviseur,mecanicien')->group(function () {
        Route::post('/maintenance/{maintenance}/cloturer', [MaintenanceController::class, 'cloturer']);
        Route::apiResource('maintenance', MaintenanceController::class);
    });

    // ---- Module Stocks (mécanicien, superviseur) ----
    Route::middleware('role:superviseur,mecanicien')->group(function () {
        Route::post('/stocks/{stocksPiece}/ajuster', [StockPieceController::class, 'ajusterQuantite']);
        Route::apiResource('stocks', StockPieceController::class);
    });

    // ---- Module Caisse (accueil, superviseur) ----
    Route::middleware('role:superviseur,accueil')->group(function () {
        Route::get('/caisse/recapitulatif-jour', [CaisseController::class, 'recapitulatifJour']);
        Route::apiResource('caisse', CaisseController::class);
    });

    // ---- Module Statistiques / Dashboard (superviseur, accueil) ----
    Route::middleware('role:superviseur,accueil')->group(function () {
        Route::get('/dashboard/kpis-jour', [DashboardController::class, 'kpisJour']);
        Route::get('/dashboard/evolution-ca', [DashboardController::class, 'evolutionChiffreAffaires']);
        Route::get('/dashboard/repartition-type', [DashboardController::class, 'repartitionParType']);
        Route::get('/dashboard/classement-karts', [DashboardController::class, 'classementKarts']);
    });

    // ---- Export Excel (superviseur uniquement) ----
    Route::middleware('role:superviseur')->group(function () {
        Route::get('/export/sessions', [ExportController::class, 'exportSessions']);
    });
});
