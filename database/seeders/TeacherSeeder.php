<?php

namespace Database\Seeders;

use App\Models\teacher;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
//        teacher::query()->create([
//            'name'=>'Ahmad'
//        ]);
//        teacher::query()->create([
//            'name'=>'mohammad'
//        ]);
//        teacher::query()->create([
//            'name'=>'saeed'
//        ]);
//        teacher::query()->create([
//            'name'=>'abo ayman'
//        ]);
        $teacher_names = ['ahmad','mohammad','saeed','abo ayman'];
        for ($i=0;$i<4;$i++)
            teacher::query()->create([
                'name'=>$teacher_names[$i]//,
            ]);
    }
}
