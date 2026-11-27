<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('specialization');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('bio')->nullable();
            $table->string('image')->nullable();

            // Schedules / Visiting Details
            $table->string('available_days')->nullable(); // e.g., "Saturday - Thursday" ba "Mon, Wed, Fri"
            $table->string('visiting_hours')->nullable(); // e.g., "10:00 AM - 04:00 PM"
            $table->decimal('consultation_fee', 8, 2)->default(0.00); // e.g., 500.00

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};