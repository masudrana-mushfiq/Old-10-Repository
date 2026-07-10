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
        Schema::create('sent_reminders', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('message');
            $table->string('category_name')->nullable();
            $table->integer('total_sent')->default(0);
            $table->integer('target_user_count')->default(0);
            $table->json('filters_applied')->nullable(); // Store filter criteria used
            $table->string('send_type')->default('instant'); // instant or scheduled
            $table->unsignedBigInteger('scheduled_reminder_id')->nullable();
            $table->timestamps();
        });

        // Add foreign key constraint after scheduled_reminders table is created
        // We'll do this in a separate migration to avoid dependency issues
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sent_reminders');
    }
};

