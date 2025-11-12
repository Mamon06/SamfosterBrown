<?php

namespace App\Http\Resources\Home\Journal;

use App\Helpers\Helper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // Get AI chat if exists
        $aiChat = $this->aiChat;

        // Get journey from AI chat, or fallback to resource itself
        $journey = $aiChat?->journey ?? $this;

        // Get journey thumbnail
        $thumbnail = optional($aiChat?->files->sortBy('created_at')->first())->file_path;

        // Map all stories
        $storyList = $journey->stories->map(function ($story) {
            $firstFile = optional($story->aiChat?->files->sortBy('created_at')->first())->file_path;

            return [
                'story_id' => $story->id,
                'ai_story' => $story->ai_story ?? '',
                'manual_story' => $story->manual_story ?? '',
                'ai_chat_id' => optional($story->aiChat)->id ?? '',
                'thumbnail_image' => $firstFile ? Helper::generateURL($firstFile) : '',
            ];
        });

        // Calculate date range safely
        $dateRange = null;
        if ($journey->pick_date && $journey->end_date) {
            $start = Carbon::parse($journey->pick_date);
            $end = Carbon::parse($journey->end_date);
            $days = $start->diffInDays($end) + 1;

            $dateRange = $start->format('F j').' - '.$end->format('j, Y')." ({$days} days)";
        }

        return [
            'journey_details' => [
                'id' => $journey->id,
                'name_of_trip' => $journey->name_of_trip ?? '',
                'country_name' => $journey->country_name ?? [],
                'city_name' => $journey->city_name ?? [],
                'date_range' => $dateRange,
                'thumbnail_image' => $thumbnail ? Helper::generateURL($thumbnail) : '',
                'story_count' => $storyList->count(),
            ],
            'journal_entries' => $storyList,
            'photos_gallery' => [
                'count' => $aiChat?->files->count(),
                'files' => $aiChat?->files->map(function ($file) {
                    return [
                        'id' => $file->id,
                        'file_name' => $file->file_name,
                        'file_path' => Helper::generateURL($file->file_path),
                    ];
                })->toArray(),
            ],
        ];
    }
}
