<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
    $table->id('enrollment_id');
    $table->foreignId('student_id')->constrained('students', 'student_id');
    $table->foreignId('course_id')->constrained('courses', 'course_id');
    $table->string('semester');
    $table->string('academic_year');
    $table->date('date_enrolled');
    $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};