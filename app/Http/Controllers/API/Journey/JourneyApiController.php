<?php

namespace App\Http\Controllers\API\Journey;

use App\Http\Controllers\Controller;
use App\Http\Resources\ViewStory\IndexResource;
use App\Models\Journey;
use App\Models\StoryGenerate;
use App\Services\JourneyAIChatService;
use App\Services\JourneyStoryService;
use App\Services\ManualStoryService;
use App\Services\TitleService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class JourneyApiController extends Controller
{
    use ApiResponse;

    /**
     * Store a new journey and generate AI-based title suggestions.
     */
    public function store(Request $request, TitleService $titleService)
    {
        $user = auth()->user();

        //  Validate input
        $validated = $request->validate([
            'name_of_trip' => 'required|string|max:255',
            'country_name' => 'required|array',
            'pick_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:pick_date',
        ]);

        //  Ensure country_name is stored properly (e.g. as JSON)
        $validated['country_name'] = json_encode($validated['country_name']);

        //  Attach user_id to the journey (so you know who created it)
        $validated['user_id'] = $user->id;

        //  Create Journey record
        $journey = Journey::create($validated);

        //  Generate suggested titles via service
        $titles = $titleService->generate($journey);

        //  Return standard JSON response
        return $this->sendResponse([
            'journey' => $journey,
            'suggested_titles' => $titles,
        ], 'Journey created successfully.');
    }

    /**
     * Respond to user input in a journey chat.
     */
    public function respondToUser(Request $request, JourneyAIChatService $chatService)
    {
        $request->validate([
            'journey_id' => 'required|integer|exists:journeys,id',
            'rinput' => 'required|string|max:1000',
        ]);

        $journey = Journey::findOrFail($request->journey_id);
        $answer = $chatService->respond($journey, $request->rinput);

        return $this->sendResponse(['ai_answer' => $answer], 'AI responded successfully');
    }

    /**
     * Generate AI-based story for a journey.
     */
    public function storyGenerateWithAI($journeyId, Request $request, JourneyStoryService $storyService)
    {
        $journey = Journey::findOrFail($journeyId);
        $style = $request->input('style', 'friendly');

        $story = $storyService->generate($journey, $style);

        return $this->sendResponse(['ai_story' => $story], 'AI story generated successfully');
    }

    /**
     * Create a manual story under a journey.
     */
    public function storyGenerateWithManual(Journey $journey, Request $request, ManualStoryService $manualService)
    {
        $request->validate([
            'manual_story' => 'required|string',
        ]);

        $manualStory = $request->manual_story;
        $manualTitle = $manualService->generateTitleFromStory($manualStory);

        $storyRecord = $journey->manualStories()->create([
            'journey_id' => $journey->id,
            'manual_story' => $manualStory,
            'manual_title' => $manualTitle,
            'ai_story' => null,
            'ai_title' => null,
            'ai_chat_id' => null,
        ]);

        return $this->sendResponse([
            'id' => $storyRecord->id,
            'manual_title' => $storyRecord->manual_title,
            'manual_story' => $storyRecord->manual_story,
            'journey_id' => $storyRecord->journey_id,
        ], 'Manual story created successfully');
    }

    /**
     * View story by AI chat ID.
     */
    public function viewStory($ai_chat_id)
    {
        $story = StoryGenerate::with(['aiChat.files', 'aiChat.journey'])
            ->where('ai_chat_id', $ai_chat_id)
            ->first();

        if (! $story) {
            return $this->sendError('Story not found');
        }

        return $this->sendResponse(
            new IndexResource($story),
            'Story view successful'
        );
    }
}
