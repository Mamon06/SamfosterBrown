<?php

namespace App\Http\Controllers\API\OnbordingQuestion;

use App\Http\Controllers\Controller;
use App\Http\Requests\OnbordingQuestion\StoreRequest;
use App\Http\Resources\OnbordingQuestion\StoreResource;
use App\Models\OnboardingQuestion;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OnbordingQuestionApiController extends Controller
{
    use ApiResponse;

    /**
     * Create or Update onboarding question with reminders
     */
    public function storeOrUpdate(StoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $userId = auth()->id(); // logged-in user ID

            // Ensure type_of_memries is always an array
            $typeOfMemries = $request->input('type_of_memries', []);
            if (! is_array($typeOfMemries)) {
                $typeOfMemries = [$typeOfMemries];
            }

            // Create or update onboarding question
            $question = OnboardingQuestion::updateOrCreate(
                ['user_id' => $userId],
                [
                    'type_of_memries' => $typeOfMemries,
                    'planing_to_jurnal' => $request->planing_to_jurnal,
                    'out_of_jurnung' => $request->out_of_jurnung,
                ]
            );

            // Handle reminders
            if ($request->has('reminders')) {
                // delete old reminders
                $question->reminders()->delete();

                // recreate reminders
                foreach ($request->reminders as $reminder) {
                    $question->reminders()->create(array_merge($reminder, [
                        'user_id' => $userId, // always auth user
                    ]));
                }
            }

            DB::commit();

            return $this->sendResponse(
                new StoreResource($question->load('reminders')),
                __('Onboarding Question saved successfully')
            );
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());

            return $this->sendError('Onboarding Question save failed: '.$e->getMessage());
        }
    }
}
