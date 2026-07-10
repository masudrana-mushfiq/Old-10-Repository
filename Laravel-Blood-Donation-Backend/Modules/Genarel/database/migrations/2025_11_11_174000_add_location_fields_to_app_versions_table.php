<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::table('app_versions', function (Blueprint $table) {
            $table->unsignedBigInteger('zila_id')->nullable()->after('release_notes');
            $table->unsignedBigInteger('upazila_id')->nullable()->after('zila_id');

            $table->foreign('zila_id')->references('id')->on('zilas')->onDelete('set null');
            $table->foreign('upazila_id')->references('id')->on('upazilas')->onDelete('set null');

            // Indexes for location filtering
            $table->index('zila_id');
            $table->index('upazila_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::table('app_versions', function (Blueprint $table) {
            $table->dropForeign(['zila_id']);
            $table->dropForeign(['upazila_id']);
            $table->dropColumn(['zila_id', 'upazila_id']);
        });
    }
};
