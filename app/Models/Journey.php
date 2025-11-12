<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Journey extends Model
{
    protected $fillable = [
        'user_id',
        'name_of_trip',
        'country_name',
        'city_name',
        'pick_date',
        'end_date',
        'who_coming_journey',
        'why_where',
        'trip_about',
        'where_most_excited',
        'ai_story',
        'description_manual',
    ];

    protected $casts = [
        'country_name' => 'array',
        'city_name' => 'array',
    ];

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function aiChats()
    {
        return $this->hasMany(AiChat::class);
    }

    // journey stack calculate
    public function getTotalDays(): int
    {
        $start = Carbon::parse($this->pick_date);
        $end = Carbon::parse($this->end_date);

        if ($end->lt($start)) {
            return 0;
        }

        return $start->diffInDays($end) + 1;
    }

    public function stories()
    {
        return $this->hasManyThrough(StoryGenerate::class, AiChat::class);
    }

    public function manualStories()
    {
        return $this->hasMany(StoryGenerate::class)->whereNotNull('manual_story');
    }

    public function getCountryNameAttribute($value)
    {
        return is_string($value) ? json_decode($value, true) : $value;
    }
}
