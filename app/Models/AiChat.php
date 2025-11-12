<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiChat extends Model
{
    protected $fillable = [
        'input_request',
        'output_response',
        'file',
        'file_type',
        'journey_id',
    ];

    public function journey()
    {
        return $this->belongsTo(Journey::class);
    }

    public function files()
    {
        return $this->hasMany(AiChatFile::class, 'ai_chat_id');
    }

    public function storyGenerate()
    {
        return $this->hasOne(StoryGenerate::class);
    }

    public function stories()
    {
        return $this->hasMany(StoryGenerate::class);
    }
}
