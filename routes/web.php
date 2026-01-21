<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PosteBudgetaireController;
use App\Http\Controllers\BilanMensuelController;
use App\Http\Controllers\GestionTrimestrielleDepenseController;
use App\Http\Controllers\GestionTrimestrielleRecetteController;
use App\Http\Controllers\SyntheseAnnuelleController;
use App\Http\Controllers\GestionTravauxController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    
});
// CRUD Postes budgétaires (protégé par auth)
    Route::resource('postes', PosteBudgetaireController::class);
    Route::resource('bilans', BilanMensuelController::class);
    Route::prefix('trimestres/depenses')->name('trimestres.depenses.')->group(function() {
    Route::get('/', [GestionTrimestrielleDepenseController::class, 'index'])->name('index');
    Route::get('/create', [GestionTrimestrielleDepenseController::class, 'create'])->name('create');
    Route::post('/', [GestionTrimestrielleDepenseController::class, 'store'])->name('store');
    Route::get('/{trimestre}/{annee}/edit', [GestionTrimestrielleDepenseController::class, 'edit'])->name('edit');
    Route::put('/{trimestre}/{annee}', [GestionTrimestrielleDepenseController::class, 'update'])->name('update');
    Route::get('/{trimestre}/{annee}', [GestionTrimestrielleDepenseController::class, 'show'])->name('show');
});

// Routes pour les recettes trimestrielles
Route::prefix('trimestres/recettes')->name('trimestres.recettes.')->group(function() {
    Route::get('/', [GestionTrimestrielleRecetteController::class, 'index'])->name('index');
    Route::get('/create', [GestionTrimestrielleRecetteController::class, 'create'])->name('create');
    Route::post('/', [GestionTrimestrielleRecetteController::class, 'store'])->name('store');
    Route::get('/{trimestre}/{annee}/edit', [GestionTrimestrielleRecetteController::class, 'edit'])->name('edit');
    Route::put('/{trimestre}/{annee}', [GestionTrimestrielleRecetteController::class, 'update'])->name('update');
    Route::get('/{trimestre}/{annee}', [GestionTrimestrielleRecetteController::class, 'show'])->name('show');
});
Route::prefix('synthese')->name('synthese.')->group(function() {
    Route::get('/', [SyntheseAnnuelleController::class, 'index'])->name('index');
    Route::get('/{annee}', [SyntheseAnnuelleController::class, 'show'])->name('show');
});
Route::resource('travaux', GestionTravauxController::class);


require __DIR__.'/auth.php';
