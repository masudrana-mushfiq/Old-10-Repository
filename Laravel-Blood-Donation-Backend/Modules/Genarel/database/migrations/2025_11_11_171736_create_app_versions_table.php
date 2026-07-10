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
        Schema::create('app_versions', function (Blueprint $table) {
            $table->id();
            $table->string('version')->comment('Version name like 1.0.0, 1.1.0');
            $table->integer('version_code')->comment('Numeric version code for comparison (1, 2, 3...)');
            $table->enum('platform', ['android', 'ios'])->default('android');
            $table->string('download_url')->comment('Full URL to APK/IPA file');
            $table->enum('update_type', ['force', 'optional'])->default('optional')->comment('Force update or optional');
            $table->text('changelog')->nullable()->comment('What\'s new in this version');
            $table->boolean('is_active')->default(true)->comment('Whether this version is currently available');
            $table->integer('min_version_code')->nullable()->comment('Minimum version code that can update to this version');
            $table->bigInteger('file_size')->nullable()->comment('File size in bytes');
            $table->text('release_notes')->nullable()->comment('Detailed release notes');
            $table->timestamps();

            // Indexes
            $table->index('platform');
            $table->index('version_code');
            $table->index('is_active');
            $table->unique(['platform', 'version_code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_versions');
    }
};
