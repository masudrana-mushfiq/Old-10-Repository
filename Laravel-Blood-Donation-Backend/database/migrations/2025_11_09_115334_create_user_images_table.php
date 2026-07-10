<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('user_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('image_type')->default('profile'); // profile, donor_profile, admin_profile, etc.
            $table->string('image_path'); // Path to the image in storage
            $table->string('storage_disk')->default('public'); // Storage disk name
            $table->timestamps();

            // Indexes for better performance
            $table->index(['user_id', 'image_type']);
            $table->index('image_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('user_images');
    }
};
