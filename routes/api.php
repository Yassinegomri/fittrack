<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MesureController;
use App\Http\Controllers\Api\ProgrammeController;
use App\Http\Controllers\Api\SeanceController;
use Illuminate\Support\Facades\Route;

Route::post('/connexion', [AuthController::class, 'connecter'])->name('api.connexion');

Route::get('/programmes', [ProgrammeController::class, 'index'])->name('api.programmes.index');
Route::get('/programmes/{programme}', [ProgrammeController::class, 'show'])->name('api.programmes.show');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profil', [AuthController::class, 'profil'])->name('api.profil');
    Route::post('/deconnexion', [AuthController::class, 'deconnecter'])->name('api.deconnexion');

    Route::get('/seances', [SeanceController::class, 'index'])->name('api.seances.index');

    Route::middleware('role:coach')->group(function () {
        Route::post('/programmes', [ProgrammeController::class, 'store'])->name('api.programmes.store');
        Route::put('/programmes/{programme}', [ProgrammeController::class, 'update'])->name('api.programmes.update');
        Route::delete('/programmes/{programme}', [ProgrammeController::class, 'destroy'])->name('api.programmes.destroy');

        Route::post('/seances', [SeanceController::class, 'store'])->name('api.seances.store');
        Route::patch('/seances/{seance}/terminer', [SeanceController::class, 'terminer'])->name('api.seances.terminer');
        Route::delete('/seances/{seance}', [SeanceController::class, 'destroy'])->name('api.seances.destroy');
    });

    Route::middleware('role:client')->group(function () {
        Route::get('/mesures', [MesureController::class, 'index'])->name('api.mesures.index');
        Route::post('/mesures', [MesureController::class, 'store'])->name('api.mesures.store');
    });
});
