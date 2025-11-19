<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
public function up()
{
Schema::create('programs', function (Blueprint $table) {
$table->id('program_id');
$table->string('program_name');
$table->string('degree_type');
$table->integer('duration_years')->unsigned();
$table->foreignId('department_id')->constrained('departments','department_id')->cascadeOnDelete();
$table->timestamps();
});
}


public function down()
{
Schema::dropIfExists('programs');
}
};