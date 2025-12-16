<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model {
    protected $primaryKey = 'contact_id';
    protected $fillable = ['student_id','email','phone_number','address'];
    public function student() { return $this->belongsTo(Student::class,'student_id'); }
}
