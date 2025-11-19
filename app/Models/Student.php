<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Student extends Model
{
 use HasFactory;
 protected $primaryKey = 'student_id';
 protected $fillable = 
['first_name','last_name','date_of_birth','program_id','gender','email','contact_number','address'];
 public function program(){
 return $this->belongsTo(Program::class,'program_id','program_id');
 }
 public function enrollments(){
 return $this->hasMany(Enrollment::class,'student_id','student_id');
 }
 public function payments(){
 return $this->hasMany(Payment::class,'student_id','student_id');
 }
}