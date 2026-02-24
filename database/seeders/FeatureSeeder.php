<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Feature; // <-- this line is critical

class FeatureSeeder extends Seeder
{
    public function run(): void
    {
        $features = [
            ['name' => 'Model', 'description' => 'Represents the data. It talks directly to the database to fetch, save, or update information.'],
            ['name' => 'View', 'description' => 'What the user actually sees. It takes data from the controller and displays it as a webpage.'],
            ['name' => 'Controller', 'description' => 'It is the brain. It takes the user\'s request, asks the Model for the necessary data, and passes that data to the View.'],
            ['name' => 'Routes', 'description' => 'The map of the website. It matches the URL the user visits (like /about) to the specific Controller that should handle it.'],
            ['name' => 'Middleware', 'description' => 'The security guard. It inspects requests before they enter the application (for example, checking if a user is logged in before letting them see a page).'],
            ['name' => 'Blade Templates', 'description' => 'Laravels special tool for building Views. It lets you easily mix dynamic data and simple logic (like loops) right into the HTML.'],
            ['name' => 'Migration', 'description' => 'Version control for the database. It lets you create and modify the database tables using code, rather than doing it manually.'],
            ['name' => 'Seeders', 'description' => 'Fills the database with starting or predefined test data so you don\'t have to type it all in by hand.'],
            ['name' => 'Database', 'description' => 'The actual storage system (like MySQL or PostgreSQL) where all the application\'s permanent information lives.'],
            ['name' => 'Eloquent ORM', 'description' => 'A tool that lets you interact with the database using simple, readable PHP code instead of writing complex SQL queries.'],
        ];

        foreach ($features as $feature) {
            Feature::create($feature);
        }
    }
}
