<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
public function up()
{
Schema::create('enrollments', function (Blueprint $table) {
$table->id('enrollment_id');
$table->foreignId('student_id')->constrained('students','student_id')->cascadeOnDelete();
$table->foreignId('course_id')->constrained('courses','course_id')->cascadeOnDelete();
$table->foreignId('sem_id')->constrained('semesters','sem_id')->cascadeOnDelete();
$table->date('enrollment_date')->nullable();
$table->timestamps();
$table->unique(['student_id','course_id','sem_id']);
});
}


public function down()
{
Schema::dropIfExists('enrollments');
}
};