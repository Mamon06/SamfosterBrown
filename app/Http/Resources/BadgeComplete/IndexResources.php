<?php

namespace App\Http\Resources\BadgeComplete;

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
        $user = $this->user;

        // Latest badge completion
        $latestBadge = [
            'id' => $this->id,
            'name' => $this->category->name ?? null,
            'percentage' => $this->progress,
        ];

        // All badge categories with completion status
        $allCategories = BadgeCategory::all()->map(fn ($category) => [
            'id' => $category->id,
            'name' => $category->name,
            'title' => $category->title,
            'point_xp' => $category->point_xp,
            'max_limit' => $category->max_limit,
            'completed' => $user->badgeCompletes
                ->where('category_id', $category->id)
                ->first()?->progress >= 100 ? true : false,
        ]);

        // Next badge to win
        $nextWin = $user->badgeCompletes
            ->where('progress', '<', 100)
            ->sortByDesc('progress')
            ->first()
            ?->category
            ?->only(['id', 'name', 'title', 'point_xp', 'max_limit']);

        return [
            'latest_badge_completion' => $latestBadge,
            'badge_categories' => $allCategories,
            'next_win' => $nextWin,
        ];
    }
}
