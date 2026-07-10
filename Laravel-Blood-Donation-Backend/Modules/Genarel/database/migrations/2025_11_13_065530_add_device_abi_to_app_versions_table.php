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
        Schema::table('app_versions', function (Blueprint $table) {
            $table->string('device_abi')->nullable()->after('supported_android_versions')
                ->comment('Device ABI: arm64-v8a, armeabi-v7a, x86, or null for global');
            $table->index('device_abi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('app_versions', function (Blueprint $table) {
            $table->dropIndex(['device_abi']);
            $table->dropColumn('device_abi');
        });
    }
};
