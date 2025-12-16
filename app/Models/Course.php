<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model {
    protected $primaryKey = 'course_id';
    protected $fillable = ['course_code','course_name','units','program_id'];
    public function program() { return $this->belongsTo(Program::class,'program_id'); }
}
