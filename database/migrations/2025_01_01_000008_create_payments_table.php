<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
public function up()
{
Schema::create('payments', function (Blueprint $table) {
$table->id('payment_id');
$table->foreignId('student_id')->constrained('students','student_id')->cascadeOnDelete();
$table->decimal('amount', 10, 2);
$table->date('payment_date');
$table->string('payment_method')->nullable();
$table->string('reference_number')->nullable();
$table->timestamps();
});
}


public function down()
{
Schema::dropIfExists('payments');
}
};