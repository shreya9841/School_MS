<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'], // Admin email
            [
                'name' => 'Admin', // Admin name
                'password' => Hash::make('Admin@123'), // Admin password
                'role' => 'admin'
            ]
        );
    }
    
}

