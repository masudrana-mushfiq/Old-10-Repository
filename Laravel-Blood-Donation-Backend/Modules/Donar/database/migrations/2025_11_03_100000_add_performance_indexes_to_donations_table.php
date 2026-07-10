<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Add composite indexes for optimal performance with 1M+ users
     *
     * These composite indexes optimize common query patterns:
     * - Donor queries: filter by donar_id + status, order by created_at
     * - Admin queries: filter by status, order by created_at
     */
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            // Composite index for donor queries: (donar_id, status, created_at)
            // Optimizes: WHERE donar_id = X AND status = Y ORDER BY created_at DESC
            // This is the most common query pattern for donors
            $table->index(['donar_id', 'status', 'created_at'], 'donations_donar_status_date_idx');

            // Composite index for admin queries: (status, created_at)
            // Optimizes: WHERE status = X ORDER BY created_at DESC
            // This optimizes admin queries filtering by status
            $table->index(['status', 'created_at'], 'donations_status_date_idx');

            // Index on created_at for general ordering
            // Note: Foreign keys already create indexes on donar_id
            $table->index('created_at', 'donations_created_at_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropIndex('donations_donar_status_date_idx');
            $table->dropIndex('donations_status_date_idx');
            $table->dropIndex('donations_created_at_index');
        });
    }
};

