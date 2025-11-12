<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class AIModelConfig extends Model
{
    protected $fillable = ['model', 'api_key', 'is_active'];

    // Hash the API key when setting
    public function setApiKeyAttribute($value)
    {
        $this->attributes['api_key'] = $value ? Hash::make($value) : null;
    }
}
