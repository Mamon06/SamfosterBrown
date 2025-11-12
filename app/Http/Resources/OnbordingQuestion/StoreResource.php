<?php

namespace App\Http\Resources\OnbordingQuestion;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StoreResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'user_id'           => $this->user_id,
            'type_of_memries'   => $this->type_of_memries,
            'planing_to_jurnal' => $this->planing_to_jurnal,
            'out_of_jurnung'    => $this->out_of_jurnung,

            'reminders' => $this->reminders->map(function ($reminder) {
                return [
                    'type'          => $reminder->type,
                    'reminder_time' => $reminder->reminder_time,
                    'is_enabled'    => (bool) $reminder->is_enabled,
                ];
            }),
        ];
    }
}
