<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) {
    $table->id('contact_id');
    $table->foreignId('student_id')->constrained('students','student_id');
    $table->string('email')->unique();
    $table->string('phone_number');
    $table->text('address')->nullable();
    $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};