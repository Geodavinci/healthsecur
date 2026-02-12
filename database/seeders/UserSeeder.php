<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin HealthSecure',
            'email' => 'admin@healthsecure.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Patient
        User::create([
            'name' => 'Patient Test',
            'email' => 'patient@healthsecure.com',
            'password' => Hash::make('password'),
            'role' => 'patient',
        ]);

        // Médecin
        User::create([
            'name' => 'Docteur Test',
            'email' => 'doctor@healthsecure.com',
            'password' => Hash::make('password'),
            'role' => 'doctor',
        ]);
    }
}
