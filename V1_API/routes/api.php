<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashbordController;
use App\Http\Controllers\EfmController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\FiliereController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\ModuleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('throttle:10,1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth:api')->group(function () {
    Route::get('/profile', [AuthController::class, 'getUser']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('/etudiant', EtudiantController::class);
    Route::apiResource('/filiere', FiliereController::class);
    Route::apiResource('/inscription', InscriptionController::class);
    Route::apiResource('/module', ModuleController::class);
    Route::apiResource('/efm', EfmController::class);

    Route::get('/releve/{etudiant}', [EtudiantController::class, 'releve']);
    Route::get('/pv/{filiere}', [DashbordController::class, 'PV']);
    Route::get('/mg', [DashbordController::class, 'moyenneGenerale']);
    Route::get('/dashboard', [DashbordController::class, 'dashboard']);
});
