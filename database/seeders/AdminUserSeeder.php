<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'dev@developer.com'],
            [
                'name' => 'Developer Medilab',
                'password' => Hash::make('developer'),
                'email_verified_at' => now(),
            ],
        );
    }
}
