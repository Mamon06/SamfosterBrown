<?php

namespace App\Http\Resources\BadgeCategories;

use App\Helpers\Helper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IndexResources extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'badge_code' => $this->badge_code,
            'name' => $this->name,
            'icon' => $this->icon ? Helper::generateURL($this->icon) : null,
            'threshold' => $this->threshold,
            'unlock_criteria' => $this->unlock_criteria,
            'unlock_toast' => $this->unlock_toast,
            'reward_points' => $this->reward_points,
            'status' => $this->status,
        ];

    }
}
