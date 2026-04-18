<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\GroupeController;
use App\Http\Controllers\FiliereController;
use App\Http\Controllers\FormateurController;
use App\Http\Controllers\SalleController;
use App\Http\Controllers\SeanceController;
use App\Http\Controllers\CalendrierController;

use App\Http\Middleware\AdminMiddleware;

Route::get('/', function () {
    return redirect()->route('login');
});

// No public routes here as per Thursday's state

// Accessible ONLY to Administrators
Route::middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::get('/calendrier', [CalendrierController::class, 'index'])->name('calendrier.index');
    Route::get('/calendrier/export', [CalendrierController::class, 'exportPDF'])->name('calendrier.export');
    Route::get('/historique', [App\Http\Controllers\HistoriqueController::class, 'index'])->name('historique.index');

    Route::resource('groupes', GroupeController::class);
    Route::resource('filieres', FiliereController::class);
    Route::resource('formateurs', FormateurController::class);
    Route::resource('salles', SalleController::class);
    Route::resource('seances', SeanceController::class);
    Route::post('/seances/{seance}/move', [SeanceController::class, 'ajaxMove'])->name('seances.move');
    Route::post('/calendrier/duplicate', [CalendrierController::class, 'duplicateWeek'])->name('calendrier.duplicate');
});

require __DIR__.'/auth.php';
