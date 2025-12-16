<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $course_names = ["Arabic","english","communication skills","ICDL"];
        for ($i=0;$i<4;$i++)
        Course::query()->create([
            "title" => $course_names[$i]
        ]);
    }
}
