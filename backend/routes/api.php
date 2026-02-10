<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\TypeInterventionController;
use App\Http\Controllers\FirestoreSyncController;
use App\Http\Controllers\VehiculeController;
use App\Http\Controllers\ClientController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->get(
    '/stats/interventions',
    [StatsController::class, 'interventions']
);

Route::middleware('auth:sanctum')->get(
    '/stats/clients',
    [StatsController::class, 'clients']
);

Route::middleware('auth:sanctum')->get(
    '/type-interventions',
    [TypeInterventionController::class, 'index']
);


Route::post('/firestore-sync', [FirestoreSyncController::class, 'sync']);


Route::middleware('auth:sanctum')->get(
    '/interventions-tarifs',
    [StatsController::class, 'interventionsTarifs']
);

Route::middleware('auth:sanctum')->get(
    '/tarifs',
    [StatsController::class, 'tarifs']
);


Route::get('/type-vehicules', [StatsController::class, 'getTypeVehicules']);
Route::get('/tarifs', [StatsController::class, 'tarifs']);


Route::middleware('auth:sanctum')->get('/type-vehicules', [VehiculeController::class, 'index']);

Route::post('/tarif-intervention', [TarifInterventionController::class, 'store']);
Route::put('/tarif-intervention/{id}', [TarifInterventionController::class, 'update']);

Route::middleware('auth:sanctum')->get('/clients-reparations', [ClientController::class, 'index']);

Route::middleware('auth:sanctum')->get(
    '/clients/{clientId}/reparations', 
    [ClientController::class, 'historique']
);

Route::get('/clients-reparations', [ClientController::class, 'index']);

Route::get(
    '/public/clients/{clientId}/reparations',
    [ClientController::class, 'historiquePublic']
);