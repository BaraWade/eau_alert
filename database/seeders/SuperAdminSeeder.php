<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;              // <<<<< IMPORTANT : importer le modèle User
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@seneau.sn'],
            [
                'name' => 'Super Admin Sen’Eau',
                'password' => Hash::make('password123'),
                'role' => 'super_admin',
                'status' => 'actif'
            ]
        );
    }
}
