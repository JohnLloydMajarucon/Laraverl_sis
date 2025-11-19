<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
public function up()
{
Schema::create('students', function (Blueprint $table) {
$table->id('student_id');
$table->string('first_name');
$table->string('last_name');
$table->date('date_of_birth')->nullable();
$table->foreignId('program_id')->nullable()->constrained('programs','program_id')->nullOnDelete();
$table->enum('gender',['male','female','other'])->nullable();
$table->string('email')->unique();
$table->string('contact_number')->nullable();
$table->text('address')->nullable();
$table->timestamps();
});
}


public function down()
{
Schema::dropIfExists('students');
}
};