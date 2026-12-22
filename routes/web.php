<?php

use App\Http\Controllers\AdherentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmpruntController;
use App\Http\Controllers\LivreController;
use App\Http\Controllers\RetourController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Connexion (accessible sans être connecté)
Route::post('/api/connexion', [AuthController::class, 'login']);
Route::get('/api/utilisateur', [AuthController::class, 'utilisateur']);

// Routes protégées : il faut être connecté
Route::middleware('auth')->group(function () {
    Route::post('/api/deconnexion', [AuthController::class, 'logout']);

    Route::get('/api/livres', [LivreController::class, 'index']);
    Route::post('/api/livres', [LivreController::class, 'store']);
    Route::put('/api/livres/{livre}', [LivreController::class, 'update']);
    Route::delete('/api/livres/{livre}', [LivreController::class, 'destroy']);

    Route::get('/api/adherents', [AdherentController::class, 'index']);
    Route::post('/api/adherents', [AdherentController::class, 'store']);
    Route::put('/api/adherents/{adherent}', [AdherentController::class, 'update']);
    Route::delete('/api/adherents/{adherent}', [AdherentController::class, 'destroy']);

    Route::get('/api/emprunts', [EmpruntController::class, 'index']);
    Route::post('/api/emprunts', [EmpruntController::class, 'store']);

    Route::post('/api/retours', [RetourController::class, 'store']);
});