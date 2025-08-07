<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@admin.com'], // On vérifie s'il existe déjà avec cet email
            [
                'name' => 'Admin',
                'password' => Hash::make('password123'), // Mot de passe = password
                'role' => 'admin', // Rôle admin
            ]
        );
    }
}
