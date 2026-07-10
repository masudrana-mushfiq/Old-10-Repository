<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('emergencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('upazila_id')->constrained('upazilas')->onDelete('cascade');
            $table->string('fire_service_number')->nullable();
            $table->string('police_number')->nullable();
            $table->string('hospital_number')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('upazila_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('emergencies');
    }
};
