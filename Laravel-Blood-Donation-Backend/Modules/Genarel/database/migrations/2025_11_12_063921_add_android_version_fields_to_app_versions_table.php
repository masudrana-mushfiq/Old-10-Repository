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
            $table->integer('min_android_version')->nullable()->after('upazila_id')
                ->comment('Minimum Android OS version (e.g., 8 for Android 8.0)');
            $table->integer('max_android_version')->nullable()->after('min_android_version')
                ->comment('Maximum Android OS version (e.g., 11 for Android 11)');
            $table->json('supported_android_versions')->nullable()->after('max_android_version')
                ->comment('Specific Android versions supported (e.g., [8, 9, 10, 11])');

            // Index for Android version filtering
            $table->index('min_android_version');
            $table->index('max_android_version');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::table('app_versions', function (Blueprint $table) {
            $table->dropColumn(['min_android_version', 'max_android_version', 'supported_android_versions']);
        });
    }
};
