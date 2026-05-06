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
            ['email' => 'admin@visamaster.local'],
            [
                'name'     => 'Super Admin',
                'email'    => 'admin@visamaster.local',
                'password' => Hash::make('password'),
            ]
        );
    }
}

