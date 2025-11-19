<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
public function up()
{
Schema::create('grades', function (Blueprint $table) {
$table->id('grade_id');
$table->foreignId('enrollment_id')->constrained('enrollments','enrollment_id')->cascadeOnDelete();
$table->string('grade')->nullable();
$table->timestamps();
});
}


public function down()
{
Schema::dropIfExists('grades');
}
};