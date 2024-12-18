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
		Schema::table('difficulties', function (Blueprint $table) {
			$table->string('bg_color')->nullable();
			$table->string('text_color')->nullable();
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::table('difficulties', function (Blueprint $table) {
			$table->removeColumn('bg_color');
			$table->removeColumn('text_color');
		});
	}
};
