<?php

use App\Models\AiChat;
use App\Models\Journey;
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
        Schema::create('story_generates', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Journey::class)->constrained()->nullable()->cascadeOnDelete();
            $table->foreignIdFor(AiChat::class)
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->string('ai_title')->nullable();        // New AI-generated title
            $table->string('manual_title')->nullable();    // New manual title
            $table->text('ai_story')->nullable();
            $table->text('manual_story')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('story_generates');
    }
};
