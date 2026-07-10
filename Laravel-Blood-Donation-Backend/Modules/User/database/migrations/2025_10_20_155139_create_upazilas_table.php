<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void {
        Schema::create('upazilas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('zila_id')->constrained('zilas')->onDelete('cascade');
            $table->string('name');
            $table->string('bn_name')->nullable();

            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');

            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('upazilas');
    }
};
