<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();

            // Foreign key to Donar (the person who donated)
            $table->foreignId('donar_id')
                ->constrained('donars')
                ->onDelete('cascade');

            // Optional link to blood request
            $table->foreignId('blood_request_id')
                ->nullable()
                ->constrained('blood_requests')
                ->onDelete('set null');

            // Donation details
            $table->date('donation_date');
            $table->string('location')->nullable();
            $table->string('hospital_name')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            // Indexes for performance
            $table->index('donation_date');
            $table->index('blood_request_id');
        });
    }

    public function down(): void {
        Schema::dropIfExists('donations');
    }
};
