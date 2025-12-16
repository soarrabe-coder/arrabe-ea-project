<?php

use App\Models\Student;

public function boot(): void
{
    parent::boot();

    Route::model('student', Student::class);
}
