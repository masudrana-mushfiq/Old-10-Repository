<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('reminder_category_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('reminder_category_id')->constrained('reminder_categories')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'reminder_category_id']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('reminder_category_user');
    }
};
