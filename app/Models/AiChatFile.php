<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiChatFile extends Model
{
    protected $fillable = ['ai_chat_id', 'file_path', 'file_type', 'original_name'];

    public function chat()
    {
        return $this->belongsTo(AiChat::class);
    }
}
