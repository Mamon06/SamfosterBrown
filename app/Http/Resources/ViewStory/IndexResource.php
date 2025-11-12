<?php

namespace App\Http\Resources\ViewStory;

use App\Helpers\Helper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IndexResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $aiChat = $this->aiChat;
        $journey = $aiChat->journey ?? null;

        return [
            'id' => $this->id,
            'name_of_trip' => $journey->name_of_trip ?? null,
            'country_name' => is_string($journey->country_name)
            ? json_decode($journey->country_name)
            : ($journey->country_name ?? []),

            'city_name' => is_string($journey->city_name)
                ? json_decode($journey->city_name)
                : ($journey->city_name ?? []),
            'date_range' => date('F j', strtotime($journey->pick_date ?? ''))
                .'-'
                .date('j, Y', strtotime($journey->end_date ?? '')),

            'story' => $this->manual_story ?? $this->ai_story ?? 'No story yet',
            'files' => $aiChat && $aiChat->files
                ? $aiChat->files->map(function ($file) {
                    return [
                        'file_path' => Helper::generateURL($file->file_path) ?? '',
                        'file_type' => $file->file_type,
                        'original_name' => $file->original_name,
                    ];
                })
                : [],
            'photos_count' => $aiChat && $aiChat->files ? $aiChat->files->count() : 0,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
