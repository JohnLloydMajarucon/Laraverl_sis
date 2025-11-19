<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
public function up()
{
Schema::create('courses', function (Blueprint $table) {
$table->id('course_id');
$table->string('code')->unique();
$table->string('course_name');
$table->integer('units')->unsigned()->default(3);
$table->timestamps();
});
}


public function down()
{
Schema::dropIfExists('courses');
}
};