<?php

namespace App\Http\Controllers\API\Home;

use App\Http\Controllers\Controller;
use App\Http\Resources\Home\IndexResource;
use App\Http\Resources\Home\Journal\DetailsResource;
use App\Models\Journey;
use App\Models\StoryGenerate;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Auth;

class IndexController extends Controller
{
    use ApiResponse;

    public function home()
    {
        $stories = StoryGenerate::whereHas('aiChat.journey', function ($q) {
            $q->where('user_id', Auth::id());
        })
            ->with(['aiChat.journey', 'aiChat.files'])
            ->latest()
            ->get();

        // Group by journey_id and get unique journeys
        $uniqueStories = $stories->unique('aiChat.journey_id');

        return $this->sendResponse(
            IndexResource::collection($uniqueStories),
            'Journeys fetched successfully'
        );
    }

    public function show($journeyId)
    {
        $userId = Auth::id();
        // Fetch the Journey for the authenticated user
        $journey = Journey::where('id', $journeyId)
            ->where('user_id', $userId)
            ->with(['aiChats.files', 'stories.aiChat.files'])
            ->firstOrFail();

        // Return with Resource
        return $this->sendResponse(
            new DetailsResource($journey),
            'Journey fetched successfully'
        );
    }
}
