<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use OpenAI\Laravel\Facades\OpenAI;

class TitleService
{
    public function generate($journey)
    {
        $traceId = 'title_'.uniqid();
        $this->trace($traceId, $journey->name_of_trip, null);

        try {
            $countries = is_array($journey->country_name)
                ? $journey->country_name
                : (array) json_decode($journey->country_name, true);

            $prompt = "Generate 5 catchy travel titles for '{$journey->name_of_trip}' in ".
                      implode(', ', $countries ?? []).
                      '. Max 8 words each. One per line.';

            $response = OpenAI::chat()->create([
                'model' => env('TITLE_OPENAI_MODEL', 'gpt-4-turbo'),
                'messages' => [['role' => 'user', 'content' => $prompt]],
                'temperature' => 0.9,
                'max_tokens' => 100,
            ]);

            $content = $response->choices[0]->message->content ?? '';
            if (empty(trim($content))) {
                throw new \Exception('Empty response from AI');
            }

            $titles = array_filter(array_map('trim', explode("\n", $content)));
            $titles = array_slice($titles, 0, 5);

            $this->trace($traceId, $journey->name_of_trip, $titles);

            return $titles;
        } catch (\Exception $e) {
            Log::error('Title AI failed', ['error' => $e->getMessage()]);

            return $this->fallback($journey);
        }
    }

    private function fallback($journey)
    {
        return [
            "{$journey->name_of_trip} Awaits!",
            'Explore '.($journey->country_name[0] ?? 'The World'),
            'Your Dream Trip Begins',
        ];
    }

    private function trace($traceId, $input, $output)
    {
        try {
            app(\DIJ\Langfuse\PHP\Langfuse::class)->ingestion()->generation(
                input: $input,
                output: is_array($output) ? implode("\n", $output) : $output,
                traceId: $traceId,
                name: 'title-generation',
                model: env('TITLE_OPENAI_MODEL')
            );
        } catch (\Throwable $e) {
            Log::warning('Langfuse trace (title) failed', ['error' => $e->getMessage()]);
        }
    }
}
