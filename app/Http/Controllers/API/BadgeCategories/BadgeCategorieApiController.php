<?php

namespace App\Http\Controllers\API\BadgeCategories;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Resources\BadgeCategories\IndexResources;
use App\Models\BadgeCategory;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Log;

class BadgeCategorieApiController extends Controller
{
    use ApiResponse;

    public function index()
    {
        try {
            $badgesCAtegories = BadgeCategory::all();

            if ($badgesCAtegories->isEmpty()) {
                return $this->sendError('No Badge Categories found');
            }

            return $this->sendResponse(
                IndexResources::collection($badgesCAtegories),
                __('All Badge Categories found')
            );
        } catch (\Exception $e) {
            Log::error($e->getMessage());

            return $this->sendError(__('Something went wrong while fetching Badge Categories'));
        }

    }

    // own bages complete
    public function ownBadges()
    {
        $user = auth()->user();

        $latestBadgeComplete = $user->badgeCompletes()
            ->with('category')
            ->latest()
            ->first();

        if (! $latestBadgeComplete) {
            // Return all categories with completed = false
            $allCategories = BadgeCategory::all()->map(fn ($category) => [
                'id' => $category->id,
                'name' => $category->name,
                'icon' => $category->icon ? Helper::generateURL($category->icon) : '',
                'completed' => false,
            ])->take(3);

            return $this->sendResponse([
                'latest_badge_completion' => [],
                'badge_categories' => $allCategories,
                'next_win' => [],
            ], __('User badges fetched successfully'));
        }

        return $this->sendResponse(
            new \App\Http\Resources\BadgeComplete\IndexResources($latestBadgeComplete),
            __('User badges fetched successfully')
        );
    }
}
