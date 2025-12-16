<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transcript extends Model
{
    protected $primaryKey = 'transcript_id';

    protected $fillable = [
        'student_id',
        'generated_date',
        'cumulative_gpa',
        'status'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}
