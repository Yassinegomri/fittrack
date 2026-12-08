<?php

namespace Database\Seeders;

use App\Models\Utilisateur;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Utilisateur::updateOrCreate(
            ['email' => 'admin@fittrack.test'],
            [
                'name' => 'Admin FitTrack',
                'password' => 'password',
                'role' => 'admin',
            ]
        );
    }
}
