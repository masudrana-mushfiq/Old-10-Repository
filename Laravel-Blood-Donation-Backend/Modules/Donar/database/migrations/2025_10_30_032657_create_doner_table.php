<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('donars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('blood_group', 5);
            $table->boolean('available')->default(true);
            $table->date('last_donation_date')->nullable();
            $table->unsignedInteger('total_donations')->default(0);
            // Status tracking
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();

            $table->index(['blood_group', 'available']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('donars');
    }
};
