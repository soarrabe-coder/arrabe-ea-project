<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $primaryKey = 'student_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'first_name',
        'last_name',
        'date_of_birth',
        'gender',
        'program_id',
        'date_enrolled',
        'status'
    ];

    public function program()
    {
        return $this->belongsTo(Program::class, 'program_id');
    }

    public function contact()
    {
        return $this->hasOne(Contact::class, 'student_id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'student_id');
    }
}
