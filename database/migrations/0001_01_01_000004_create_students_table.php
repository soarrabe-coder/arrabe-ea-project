<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
    $table->id('student_id');
    $table->string('first_name');
    $table->string('last_name');
    $table->date('date_of_birth');
    $table->string('gender');
    $table->foreignId('program_id')->constrained('programs', 'program_id');
    $table->date('date_enrolled');
    $table->string('status');
    $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};