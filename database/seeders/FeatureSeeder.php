<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FeatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('features')->insert([
            ['name' => 'Model', 'Description' => 'Handles Data Logic'],
            ['name' => 'View', 'Description' => 'UI that the user sees'],
            ['name' => 'Controller', 'Description' => 'Handles Request logic between Model and View'],
            ['name' => 'Routes', 'Description' => 'Maps URLs to controllers'],
            ['name' => 'Middleware', 'Description' => 'Authenticates HTTP Requests before going to Controller'],
            ['name' => 'Blade Templates', 'Description' => 'Laravels templates for dynamic HTML'],
            ['name' => 'Migrations', 'Description' => 'Manages database logical changes'],
            ['name' => 'Seeders', 'Description' => 'Inserts sample data into database'],
            ['name' => 'Database', 'Description' => 'Stores application data'],
            ['name' => 'Eloquent ORM', 'Description' => 'Bridge between PHP and database'],
        ]);
    }
}
