<?php

use App\Models\BadgeCategory;
use App\Models\User;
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
        Schema::create('badge_completes', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(BadgeCategory::class)->constrained();
            $table->foreignIdFor(User::class)->constrained();
            $table->bigInteger('progress');
            $table->boolean('is_complete')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('badge_completes');
    }
};
