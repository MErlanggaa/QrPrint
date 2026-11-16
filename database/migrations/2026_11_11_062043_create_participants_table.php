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
        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->string('ticket_code')->unique();
            $table->string('barcode_number')->index();
            $table->string('name');
            $table->json('custom_data')->nullable(); // holds dynamic form field values
            $table->string('status_venue')->default('unattended'); // unattended, checked_in
            $table->dateTime('venue_checked_in_at')->nullable();
            $table->string('status_attendance')->default('absent'); // absent, present
            $table->dateTime('attended_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};
