<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Course_Teacher;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('course_teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId("teacher_id")
                   ->constrained("teachers")// relationshipe with any thing
                   ->cascadeOnDelete()//if teacher delete this course will delete
                   ->cascadeOnUpdate();//if teacher_id update this course will update

            $table->foreignId("course_id")
                ->constrained("courses")
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_teachers');
    }
};
