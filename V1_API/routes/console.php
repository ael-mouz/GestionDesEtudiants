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

Artisan::command('app:passport-setup', function () {
    if (\Illuminate\Support\Facades\DB::table('oauth_personal_access_clients')->exists()) {
        $this->info('Passport personal access client already exists.');

        return;
    }

    $this->call('passport:client', ['--personal' => true, '--name' => 'Personal Access Client']);
})->purpose('Create the Passport personal access client if it is missing');

Artisan::command('app:sync-admin', function () {
    $email = config('app.admin.email');
    $password = config('app.admin.password');

    if (! $password) {
        $this->info('ADMIN_PASSWORD is not set, admin account left as it is.');

        return;
    }

    $admin = \App\Models\User::firstWhere('email', $email);
    $hash = \Illuminate\Support\Facades\Hash::make($password);

    if (! $admin) {
        \App\Models\User::create(['name' => 'Admin', 'email' => $email, 'password' => $hash]);
        $this->info("Admin account {$email} created.");
    } elseif (\Illuminate\Support\Facades\Hash::check('password', $admin->password)) {
        // Only the demo password is replaced, so a password changed from the profile page is kept.
        $admin->update(['password' => $hash]);
        $this->info("Admin account {$email}: demo password replaced.");
    }
})->purpose('Create the admin account from ADMIN_EMAIL and ADMIN_PASSWORD, or replace its demo password');
