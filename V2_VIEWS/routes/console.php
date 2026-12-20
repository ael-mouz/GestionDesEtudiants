<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('app:seed-if-empty', function () {
    if (\App\Models\User::query()->exists()) {
        $this->info('Database already has data, skipping the demo seed.');

        return;
    }

    $this->call('db:seed', ['--force' => true]);
})->purpose('Seed the admin account and demo data on the first deploy only');
