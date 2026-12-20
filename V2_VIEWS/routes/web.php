<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EfmController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\FiliereController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\ModuleController;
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

    // Switch between the modern (sidebar) and the classic (top navbar) interface.
    Route::get('/ui/{ui}', function (string $ui) {
        session(['ui' => $ui]);

        return back();
    })->whereIn('ui', ['modern', 'classic'])->name('ui');
    Route::resource('/etudiants', EtudiantController::class);
    Route::resource('/filieres', FiliereController::class);
    Route::resource('/inscriptions', InscriptionController::class);
    Route::resource('/modules', ModuleController::class);
    Route::resource('/efms', EfmController::class);
});

// Health check used by Render.
Route::get('/up', fn () => response('OK'));
