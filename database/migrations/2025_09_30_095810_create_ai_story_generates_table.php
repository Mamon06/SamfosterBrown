<?php

use App\Models\AiChat;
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
        Schema::create('ai_story_generates', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(AiChat::class)->constrained();
            $table->text('story')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_story_generates');
    }
};
