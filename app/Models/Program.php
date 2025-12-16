<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model {
    protected $primaryKey = 'program_id';
    protected $fillable = ['program_name','department','program_description'];

    public function students() { return $this->hasMany(Student::class,'program_id'); }
    public function courses() { return $this->hasMany(Course::class,'program_id'); }
}
