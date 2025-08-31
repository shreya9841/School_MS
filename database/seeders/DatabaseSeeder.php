<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
// public function run(): void
//     {
//         $class_models = [];
//         for ($i = 1; $i <= 10; $i++) {
//             $class_models[] = ['name' => 'Class ' . $i];
//         }
        
//         DB::table('class_models')->insert($class_models);
//     }