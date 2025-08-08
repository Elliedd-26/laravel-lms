<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Professor;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // cerate a test user
        /*
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        */

        // create 10 professors
        Professor::factory()->count(10)->create();


        $this->call([
            StudentSeeder::class,
            CourseSeeder::class,
            ProfessorSeeder::class,
        ]);
    }
}
