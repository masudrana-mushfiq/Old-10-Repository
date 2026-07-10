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
        Schema::create('scheduled_reminders', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('message');
            $table->string('frequency')->default('once'); // once, daily, weekly, monthly
            $table->dateTime('scheduled_at');
            $table->dateTime('last_sent_at')->nullable();
            $table->dateTime('next_send_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('total_sent_count')->default(0);

            // Filters
            $table->foreignId('reminder_category_id')->nullable()->constrained('reminder_categories')->nullOnDelete();
            $table->string('gender')->nullable();
            $table->integer('min_age')->nullable();
            $table->integer('max_age')->nullable();
            $table->foreignId('zila_id')->nullable()->constrained('zilas')->nullOnDelete();
            $table->foreignId('upazila_id')->nullable()->constrained('upazilas')->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scheduled_reminders');
    }
};

