<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use OpenAI\Laravel\Facades\OpenAI;

class JourneyAIChatService
{
    public function respond($journey, $input)
    {
        $traceId = 'chat_'.uniqid();
        $this->trace($traceId, $input, null);

        try {
            $countries = is_array($journey->country_name)
                ? $journey->country_name
                : (array) json_decode($journey->country_name, true);

            $prompt = "You are a travel assistant. User asks: '$input'. ".
                      "Trip: {$journey->name_of_trip} in ".implode(', ', $countries ?? []).
                      '. Answer in 1-2 sentences.';

            $res = OpenAI::chat()->create([
                'model' => env('CHAT_OPENAI_MODEL', 'gpt-4'),
                'messages' => [['role' => 'user', 'content' => $prompt]],
                'temperature' => 0.7,
                'max_tokens' => 150,
            ]);

            $answer = trim($res->choices[0]->message->content ?? '');
            if (empty($answer)) {
                throw new \Exception('Empty response from AI');
            }

            $this->trace($traceId, $input, $answer);

            return strlen($answer) > 200 ? substr($answer, 0, 197).'...' : $answer;
        } catch (\Exception $e) {
            Log::error('Chat AI failed', ['error' => $e->getMessage()]);

            return "I'm here to help! Ask me anything about your trip.";
        }
    }

    private function trace($traceId, $input, $output)
    {
        try {
            app(\DIJ\Langfuse\PHP\Langfuse::class)->ingestion()->generation(
                input: $input,
                output: $output,
                traceId: $traceId,
                name: 'chat-response',
                model: env('CHAT_OPENAI_MODEL'),
            );
        } catch (\Throwable $e) {
            Log::warning('Langfuse trace (chat) failed', ['error' => $e->getMessage()]);
        }
    }
}
