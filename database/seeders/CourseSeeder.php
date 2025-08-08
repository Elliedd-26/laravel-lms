<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            Course::create([
                'name' => 'Course ' . $i,
                'description' => 'This is the description for Course ' . $i,
            ]);
        }
    }
}
