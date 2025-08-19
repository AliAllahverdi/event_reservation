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
		Schema::create('reservations', function (Blueprint $table) {
			$table->id();
			$table->foreignId('event_id')->constrained()->onDelete('cascade');
			$table->foreignId('seat_id')->constrained()->onDelete('cascade');
			$table->string('first_name');
			$table->string('last_name');
			$table->string('phone');
			$table->string('id_number');
			$table->string('status')->default('active');
			$table->timestamp('reserved_at');
			$table->timestamps();
		
			$table->unique(['id_number', 'event_id', 'seat_id']);
			$table->index(['phone', 'id_number']);
		});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
