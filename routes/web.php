<?php

use App\Http\Controllers\Admin\AbonnementController as AdminAbonnementController;
use App\Http\Controllers\Admin\TableauDeBordController as AdminTableauDeBordController;
use App\Http\Controllers\Admin\UtilisateurController as AdminUtilisateurController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Client\InscriptionController as ClientInscriptionController;
use App\Http\Controllers\Client\MesureController as ClientMesureController;
use App\Http\Controllers\Client\ProgrammeController as ClientProgrammeController;
use App\Http\Controllers\Client\SeanceController as ClientSeanceController;
use App\Http\Controllers\Client\TableauDeBordController as ClientTableauDeBordController;
use App\Http\Controllers\Coach\ProgrammeController as CoachProgrammeController;
use App\Http\Controllers\Coach\SeanceController as CoachSeanceController;
use App\Http\Controllers\Coach\TableauDeBordController as CoachTableauDeBordController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'accueil'])->name('accueil');
Route::get('/coachs', [PageController::class, 'coachs'])->name('coachs');
Route::get('/a-propos', [PageController::class, 'aPropos'])->name('a-propos');

Route::get('/programmes', [ClientProgrammeController::class, 'index'])->name('programmes.index');
Route::get('/programmes/{programme}', [ClientProgrammeController::class, 'show'])->name('programmes.show');

Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthController::class, 'create'])->name('connexion');
    Route::post('/connexion', [AuthController::class, 'store'])->name('connexion.store');
    Route::get('/inscription', [AuthController::class, 'createInscription'])->name('inscription');
    Route::post('/inscription', [AuthController::class, 'storeInscription'])->name('inscription.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/deconnexion', [AuthController::class, 'destroy'])->name('deconnexion');

    Route::get('/tableau-de-bord', function () {
        return redirect()->route(auth()->user()->routeTableauDeBord());
    })->name('tableau-de-bord');

    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

    Route::middleware('role:client')->prefix('client')->name('client.')->group(function () {
        Route::get('/tableau-de-bord', [ClientTableauDeBordController::class, 'show'])->name('tableau-de-bord');
        Route::get('/programme', [ClientProgrammeController::class, 'monProgramme'])->name('programme');
        Route::get('/seances', [ClientSeanceController::class, 'index'])->name('seances.index');
        Route::post('/mesures', [ClientMesureController::class, 'store'])->name('mesures.store');
        Route::post('/programmes/{programme}/inscription', [ClientInscriptionController::class, 'store'])->name('inscriptions.store');
        Route::delete('/inscriptions/{inscription}', [ClientInscriptionController::class, 'destroy'])->name('inscriptions.destroy');
    });

    Route::middleware('role:coach')->prefix('coach')->name('coach.')->group(function () {
        Route::get('/tableau-de-bord', [CoachTableauDeBordController::class, 'show'])->name('tableau-de-bord');

        Route::resource('programmes', CoachProgrammeController::class)
            ->except(['show'])
            ->parameters(['programmes' => 'programme']);

        Route::get('/seances', [CoachSeanceController::class, 'index'])->name('seances.index');
        Route::get('/seances/planifier', [CoachSeanceController::class, 'create'])->name('seances.create');
        Route::post('/seances', [CoachSeanceController::class, 'store'])->name('seances.store');
        Route::patch('/seances/{seance}/terminer', [CoachSeanceController::class, 'terminer'])->name('seances.terminer');
        Route::delete('/seances/{seance}', [CoachSeanceController::class, 'destroy'])->name('seances.destroy');
    });

    Route::middleware('can:administrer')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/tableau-de-bord', [AdminTableauDeBordController::class, 'show'])->name('tableau-de-bord');
        Route::get('/utilisateurs', [AdminUtilisateurController::class, 'index'])->name('utilisateurs.index');
        Route::post('/utilisateurs', [AdminUtilisateurController::class, 'store'])->name('utilisateurs.store');
        Route::get('/abonnements', [AdminAbonnementController::class, 'index'])->name('abonnements.index');
    });
});
