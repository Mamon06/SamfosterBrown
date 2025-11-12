<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BadgeCategory extends Model
{
    protected $fillable = [
        'name', 'icon', 'status', 'reward_points', 'unlock_toast', 'unlock_criteria', 'threshold', 'badge_code',
    ];

    public function badgeCompletes()
    {
        return $this->hasMany(BadgeComplete::class, 'category_id');
    }
}
