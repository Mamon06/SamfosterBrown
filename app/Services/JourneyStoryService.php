<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use OpenAI\Laravel\Facades\OpenAI;

class JourneyStoryService
{
    public function generate($journey, $style = 'friendly')
    {
        $traceId = 'story_'.uniqid();
        $this->trace($traceId, $journey->name_of_trip, null);

        try {
            $countries = is_array($journey->country_name)
                ? $journey->country_name
                : (array) json_decode($journey->country_name, true);

            $tone = $this->getTone($style);
            $prompt = "Write a 2-3 paragraph first-person travel story about '{$journey->name_of_trip}' in ".
                      implode(', ', $countries ?? []).
                      ". Tone: $tone. From {$journey->pick_date} to {$journey->end_date}.";

            $response = $this->callAI($prompt);

            if (empty($response)) {
                throw new \Exception('Empty AI response');
            }

            $this->trace($traceId, $journey->name_of_trip, $response);

            return $response;
        } catch (\Exception $e) {
            Log::error('Story AI failed', ['error' => $e->getMessage()]);

            return "I had an unforgettable journey to {$journey->name_of_trip}...";
        }
    }

    private function callAI($prompt)
    {
        $provider = env('STORY_AI_PROVIDER', 'claude');

        return $provider === 'claude'
            ? $this->callClaude($prompt)
            : $this->callOpenAI($prompt);
    }

    private function callOpenAI($prompt)
    {
        $res = OpenAI::chat()->create([
            'model' => env('STORY_CLAUDE_MODEL', 'gpt-4-turbo'),
            'messages' => [['role' => 'user', 'content' => $prompt]],
            'temperature' => 0.85,
            'max_tokens' => 600,
        ]);

        return trim($res->choices[0]->message->content ?? '');
    }

    private function callClaude($prompt)
    {
        $res = Http::withHeaders([
            'x-api-key' => env('STORY_CLAUDE_API_KEY'),
            'anthropic-version' => '2023-06-01',
            'content-type' => 'application/json',
        ])->post('https://api.anthropic.com/v1/messages', [
            'model' => env('STORY_CLAUDE_MODEL', 'claude-3-opus'),
            'messages' => [
                [
                    'role' => 'user',
                    'content' => [['type' => 'text', 'text' => $prompt]],
                ],
            ],
            'max_tokens' => 600,
            'temperature' => 0.85,
        ]);

        if (! $res->successful()) {
            throw new \Exception('Claude API failed: '.$res->body());
        }

        return trim($res->json('content.0.text', ''));
    }

    private function getTone($style)
    {
        return match ($style) {
            'adventurous' => 'exciting and bold',
            'romantic' => 'romantic and heartfelt',
            'funny' => 'funny and playful',
            default => 'friendly and inspiring',
        };
    }

    private function trace($traceId, $input, $output)
    {
        try {
            app(\DIJ\Langfuse\PHP\Langfuse::class)->ingestion()->generation(
                input: $input,
                output: $output,
                traceId: $traceId,
                name: 'story-generation',
                model: env('STORY_AI_PROVIDER') === 'claude'
                    ? env('STORY_CLAUDE_MODEL')
                    : env('TITLE_OPENAI_MODEL'),
            );
        } catch (\Throwable $e) {
            Log::warning('Langfuse trace (story) failed', ['error' => $e->getMessage()]);
        }
    }
}
