<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Course_Teacher;
use App\Models\Course_Teacher_Students;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseTeacherSeeder extends Seeder
{

    public function run(): void
    {
        Course_Teacher::query()->create([
            //'course_id'=>Course::query()->where("title","=","Arabic")->first()["id"],
            //where("title","english")->first()["id"],   or
            'course_id' => 1,

            'teacher_id'=> 1
        ]);


        Course_Teacher::query()->create([
            'course_id'=>1 ,
            'teacher_id'=> 2
        ]);


        Course_Teacher::query()->create([
            'course_id'=>2 ,
            'teacher_id'=> 3
        ]);


        Course_Teacher::query()->create([
            'course_id'=>2 ,
            'teacher_id'=> 4
        ]);


        Course_Teacher::query()->create([
            'course_id'=>3 ,
            'teacher_id'=> 2
        ]);


        Course_Teacher::query()->create([
            'course_id'=>4 ,
            'teacher_id'=> 3
        ]);
    }
}
