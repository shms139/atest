<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Course;
use App\Models\Course_Teacher;
use App\Models\Course_Teacher_Students;
use App\Models\User;

class StudentController extends Controller
{

    public function store(Request $request): jsonResponse
    {

        $request->validate([
            "student_name" => ["required", "unique:students,name"],
            "student_courses" => ['array', 'present'], //have title_course and name_teacher  . with array we cant write required but it became name present
            'student_courses.*.teacher' => ['required'], //* أي لكل واحدأستاذ وكورس
            "student_courses.*.course" => ['required']
        ]);

        $student =Student::query()->create([
            "name" => $request["student_name"],
        ]);
        $student_courses = [];
        foreach ($request["student_courses"] as $student_course) {
            $teacher_name = $student_course["teacher"];
            $course_title = $student_course["course"];
            // create teacher if not exist
            $teacher = Teacher::query()->where('name', "=", "teacher_name")->first();
            if (is_null($teacher)) { //if  $teacher == null
                Teacher::query()->create([
                    "name" => $teacher_name,
                ]);
            }
            // create course if course not exist
            $course = Course::query()->where("title", "=", $course_title)->first();
            if (is_null($course)) {
                Course::query()->create([
                    'title' => $course_title,
                ]);
            }

            // link course with teacher if not exist
            $course_teacher = Course_Teacher::query()->where("course_id", $course["id"])->where("teacher_id", $teacher["id"])->first();/*هي التيتشر انت سميتها بعد الفوريتش ثم منها أخذت الآيديتبعها وكذلك الكورس*/
            if (is_null($course_teacher)) {
                Course_Teacher::query()->create([
                    'course_id' => $course["id"],
                    "teacher_id" => $teacher["id"],
                ]);
            }
            // here link student to teaecher and course
            $student_courses[] = Course_Teacher_Students::query()->create([ // because there is more than one array of course_teacher with student and programmer in line 21 exist array
                "student_id" => $student["id"],
                "course_teacher_id" => $course_teacher["id"],// in line 41
            ]);
            return response()->json([
                "status" => "200",
                'data' => $student_courses,
                "message" => "student stored successfuly"
            ]);

        }


    }
}

