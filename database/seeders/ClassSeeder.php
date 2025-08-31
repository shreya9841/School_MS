<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classes = [];
        for ($i = 1; $i <= 10; $i++) {
            $classes[] = ['name' => 'Class ' . $i];
        }
        
        DB::table('class_models')->insert($classes);
    }
}
