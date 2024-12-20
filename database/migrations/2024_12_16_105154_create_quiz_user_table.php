<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	/**
	 * Run the migrations.
	 */
	public function up(): void
	{
		Schema::create('quiz_user', function (Blueprint $table) {
			$table->foreignId('quiz_id');
			$table->foreignId('user_id');
			$table->dateTime('completion_date')->default(now());
			$table->integer('points')->default(0);
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('quiz_user');
	}
};
