<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Course extends Model
{
 use HasFactory;
 protected $primaryKey = 'course_id';
 protected $fillable = ['code','course_name','units'];
 public function enrollments(){
 return $this->hasMany(Enrollment::class,'course_id','course_id');
 }
}