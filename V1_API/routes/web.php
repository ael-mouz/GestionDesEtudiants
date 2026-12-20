<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/docs/api');

// Health check used by Render.
Route::get('/up', fn () => response('OK'));
