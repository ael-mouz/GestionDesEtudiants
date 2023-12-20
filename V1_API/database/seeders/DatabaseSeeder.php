<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => config('app.admin.email')],
            ['name' => 'Admin', 'password' => Hash::make(config('app.admin.password') ?: 'password')],
        );

        $this->call(DemoSeeder::class);
    }
}
