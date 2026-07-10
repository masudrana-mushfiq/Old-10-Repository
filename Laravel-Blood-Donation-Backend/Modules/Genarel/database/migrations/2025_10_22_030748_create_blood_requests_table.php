<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('blood_requests', function (Blueprint $table) {
            $table->id();
            // Relations
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('zila_id')->nullable()->constrained('zilas')->onDelete('set null');
            $table->foreignId('upazila_id')->nullable()->constrained('upazilas')->onDelete('set null');

            // Patient & request details
            $table->string('patient_name');
            $table->string('blood_group_needed');
            $table->integer('units_needed');
            $table->string('urgency');

            // Hospital & contact details
            $table->string('hospital_name')->nullable();
            $table->string('hospital_address')->nullable();
            $table->string('contact_name');
            $table->string('contact_phone');
            $table->string('contact_email')->nullable();

            //forward_to
            $table->json('forward_to')->nullable();

            // Reason & timing
            $table->text('medical_reason')->nullable();
            $table->date('required_by');

            // Status tracking
            $table->enum('status', ['pending', 'approved', 'rejected', 'in_progress', 'fulfilled'])->default('pending');

            // Optional admin note / remarks
            $table->text('admin_note')->nullable();

            $table->timestamps();

            // Indexes
            $table->index('status');
            $table->index('zila_id');
            $table->index('upazila_id');
            $table->index('user_id');
            $table->index('blood_group_needed');

        });
    }

    public function down(): void {
        Schema::dropIfExists('blood_requests');
    }
};
