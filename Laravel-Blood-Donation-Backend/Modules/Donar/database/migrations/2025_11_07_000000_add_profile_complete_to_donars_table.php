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
        Schema::table('donars', function (Blueprint $table) {
            $table->string('profile_complete', 3)->default('no')->after('is_temporary_donor');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donars', function (Blueprint $table) {
            $table->dropColumn('profile_complete');
        });
    }
};

