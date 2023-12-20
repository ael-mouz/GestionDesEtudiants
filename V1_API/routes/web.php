<?php

use App\Http\Controllers\FichierController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/docs/api');

// Health check used by Render.
Route::get('/up', fn () => response('OK'));
Route::get('/fichiers/{path}', [FichierController::class, 'show'])->where('path', '.*')->name('fichiers.show');
