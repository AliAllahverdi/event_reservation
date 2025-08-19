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
		Schema::create('events', function (Blueprint $table) {
			$table->id();
			$table->string('name');
			$table->text('description')->nullable();
			$table->string('type')->nullable();
			$table->unsignedInteger('max_capacity');
			$table->unsignedInteger('available_seats');
			$table->timestamp('event_date');
			$table->string('venue')->nullable();
			$table->decimal('price', 10, 2)->nullable();
			$table->string('status')->default('active');
			$table->timestamps();
			
			$table->softDeletes();
		});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
