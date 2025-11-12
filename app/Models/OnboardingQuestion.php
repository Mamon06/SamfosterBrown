<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnboardingQuestion extends Model
{
    protected $fillable = [
        'user_id', 'type_of_memries', 'planing_to_jurnal', 'out_of_jurnung', 'set_reminder',
        'id',
    ];

    protected $casts = [
        'type_of_memries' => 'array',
    ];

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reminders()
    {
        return $this->hasMany(Reminder::class);
    }
}
