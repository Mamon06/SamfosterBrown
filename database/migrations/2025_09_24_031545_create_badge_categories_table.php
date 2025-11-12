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
        Schema::create('badge_categories', function (Blueprint $table) {
            $table->id();
            $table->string('badge_code');
            $table->string('name');
            $table->string('icon')->nullable();
            $table->string('threshold')->nullable();
            $table->string('unlock_criteria')->nullable();
            $table->string('unlock_toast');
            $table->bigInteger('reward_points')->default(0)->comment('Reward (XP)');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('badge_categories');
    }
};
