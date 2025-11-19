<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Enrollment extends Model
{
 use HasFactory;
 protected $primaryKey = 'enrollment_id';
 protected $fillable = ['student_id','course_id','sem_id','enrollment_date'];
 public function student(){
 return $this->belongsTo(Student::class,'student_id','student_id');
 }
 public function course(){
 return $this->belongsTo(Course::class,'course_id','course_id');
 }
 public function semester(){
 return $this->belongsTo(Semester::class,'sem_id','sem_id');
 }
 public function grade(){
 return $this->hasOne(Grade::class,'enrollment_id','enrollment_id');
 }
}