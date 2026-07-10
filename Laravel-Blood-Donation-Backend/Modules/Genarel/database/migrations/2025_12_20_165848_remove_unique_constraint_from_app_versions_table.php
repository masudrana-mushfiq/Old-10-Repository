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
            // Drop the unique constraint on platform and version_code
            $table->dropUnique(['platform', 'version_code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::table('app_versions', function (Blueprint $table) {
            // Re-add the unique constraint if migration is rolled back
            $table->unique(['platform', 'version_code']);
        });
    }
};
