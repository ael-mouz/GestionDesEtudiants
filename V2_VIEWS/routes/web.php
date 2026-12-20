<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EfmController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\FichierController;
use App\Http\Controllers\FiliereController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('/etudiants', EtudiantController::class);
    Route::resource('/filieres', FiliereController::class);
    Route::resource('/inscriptions', InscriptionController::class);
    Route::resource('/modules', ModuleController::class);
    Route::resource('/efms', EfmController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::resource('/users', UserController::class)->only(['index', 'create', 'store', 'destroy']);
});

// Health check used by Render.
Route::get('/up', fn () => response('OK'));
Route::get('/fichiers/{path}', [FichierController::class, 'show'])->where('path', '.*')->name('fichiers.show');
