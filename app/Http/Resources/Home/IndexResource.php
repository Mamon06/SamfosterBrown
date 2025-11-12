<?php

namespace App\Http\Resources\Home;

use App\Helpers\Helper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IndexResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $aiChat = $this->aiChat;

        $thumbnail = optional($aiChat?->files->sortBy('created_at')->first())->file_path;

        // Journey data
        $journey = $aiChat?->journey;

        $dateRange = ($journey && $journey->pick_date && $journey->end_date)
            ? Carbon::parse($journey->pick_date)->format('F j, Y').' - '.Carbon::parse($journey->end_date)->format('F j, Y')
            : null;

        // Stack calculation
        $totalDays = $journey?->getTotalDays() ?? 0;
        $stack = $totalDays > 0 ? "{$totalDays} days Stack" : 'No Stack';
        $stackPercent = $totalDays > 0 ? min(100, ($totalDays / 30) * 100) : 0;

        return [
            'your_journey' => [
                'journey_details' => [
                    'id' => $journey?->id,
                    'name_of_trip' => $journey?->name_of_trip,
                    'country_name' => $journey->country_name ?? [],
                    'city_name' => $journey->city_name ?? [],
                    'date_range' => $dateRange,
                    'thumbnail_image' => $thumbnail ? Helper::generateURL($thumbnail) : '',
                ],
                'stack' => [
                    'current_stack' => $stack,
                    'current_stack_percent' => round($stackPercent, 2),
                ],
            ],
            'your_achievements' => [],
        ];
    }
}
