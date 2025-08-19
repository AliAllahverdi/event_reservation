<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
		Schema::create('seats', function (Blueprint $table) {
			$table->id();
			$table->string('seat_number');
			$table->string('section')->nullable();
			$table->timestamps();
			$table->softDeletes();

			$table->unique(['seat_number', 'section']);
		});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seats');
    }
};
