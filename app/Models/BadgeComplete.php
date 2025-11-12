<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BadgeComplete extends Model
{
    protected $fillable = ['category_id', 'user_id', 'progress', 'is_complete'];

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(BadgeCategory::class);
    }

    public function completions()
    {
        return $this->hasMany(BadgeComplete::class);
    }
}
