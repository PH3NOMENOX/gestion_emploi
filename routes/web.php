<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\GroupeController;
use App\Http\Controllers\FiliereController;
use App\Http\Controllers\FormateurController;
use App\Http\Controllers\FormateurPortalController;
use App\Http\Controllers\SalleController;
use App\Http\Controllers\SeanceController;
use App\Http\Controllers\CalendrierController;
use App\Http\Controllers\PublicEmploiController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\DashboardController;

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\FormateurMiddleware;

Route::get('/', [WelcomeController::class, 'index'])->name('home');

Route::get('/emploi-du-temps', [PublicEmploiController::class, 'index'])->name('public.emploi');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', FormateurMiddleware::class])
    ->prefix('portail-formateur')
    ->name('portail.')
    ->group(function () {
        Route::get('/', [FormateurPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/calendrier', [FormateurPortalController::class, 'calendrier'])->name('calendrier');
        Route::get('/calendrier/export', [CalendrierController::class, 'exportPDF'])->name('calendrier.export');
        Route::get('/seances', [FormateurPortalController::class, 'seances'])->name('seances');
    });

// Accessible ONLY to Administrators
Route::middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/calendrier', [CalendrierController::class, 'index'])->name('calendrier.index');
    Route::get('/calendrier/export', [CalendrierController::class, 'exportPDF'])->name('calendrier.export');
    Route::post('/calendrier/export-multiple', [CalendrierController::class, 'exportPDFMultiple'])->name('calendrier.export-multiple');
    Route::get('/historique', [App\Http\Controllers\HistoriqueController::class, 'index'])->name('historique.index');

    Route::resource('groupes', GroupeController::class);
    Route::resource('filieres', FiliereController::class);
    Route::resource('formateurs', FormateurController::class);
    Route::resource('salles', SalleController::class);
    Route::get('/seances/check-salle', [SeanceController::class, 'checkSalleOccupation'])->name('seances.check-salle');
    Route::resource('seances', SeanceController::class);
    Route::post('/seances/{seance}/move', [SeanceController::class, 'ajaxMove'])->name('seances.move');
    Route::post('/calendrier/duplicate', [CalendrierController::class, 'duplicateWeek'])->name('calendrier.duplicate');
});

require __DIR__.'/auth.php';
