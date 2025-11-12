<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoryGenerate extends Model
{
    protected $fillable = [
        'journey_id',
        'ai_chat_id',
        'ai_title',
        'manual_title',
        'ai_story',
        'manual_story',
    ];

    /**
     * Relationship: StoryGenerate belongs to AiChat
     */
    public function aiChat()
    {
        return $this->belongsTo(AiChat::class, 'ai_chat_id');
    }
}
