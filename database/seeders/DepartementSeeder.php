<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a default department for users who don't need a specific department
        DB::table('departements')->insert([
            'name' => 'dep_def',
            'description' => 'Département par défaut pour les utilisateurs qui n\'ont pas besoin de spécifier un département',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}