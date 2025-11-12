<?php

use App\Http\Controllers\API\Auth\AuthApiController;
use App\Http\Controllers\API\BadgeCategories\BadgeCategorieApiController;
use App\Http\Controllers\API\Home\IndexController;
use App\Http\Controllers\API\Journey\JourneyApiController;
use App\Http\Controllers\API\OnbordingQuestion\OnbordingQuestionApiController;
use Illuminate\Support\Facades\Route;

// Public authentication routes
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthApiController::class, 'loginApi']); // User login
    Route::post('register', [AuthApiController::class, 'registerApi']); // User registration
    Route::post('verify-email', [AuthApiController::class, 'verifyEmailApi']); // Verify email
    Route::post('forgot-password', [AuthApiController::class, 'forgotPasswordApi']); // Forgot password
    Route::post('reset-password', [AuthApiController::class, 'resetPasswordApi']); // Reset password
    Route::post('resend-otp', [AuthApiController::class, 'resendOtpApi']); // Resend OTP
    Route::post('verify-otp', [AuthApiController::class, 'verifyOtpApi']); // Verify OTP
});
Route::middleware('auth:sanctum')->group(function () {
    Route::post('auth/logout', [AuthApiController::class, 'logoutApi']);

    Route::post('onboarding-questions', [OnbordingQuestionApiController::class, 'storeOrUpdate']);

    // create a Journy with AI
    Route::post('journeys', [JourneyApiController::class, 'store'])->middleware('stack.record');
    Route::post('journeys/respond', [JourneyApiController::class, 'respondToUser'])->middleware('stack.record');
    Route::post('journeys/{journey}/story-generate', [JourneyApiController::class, 'storyGenerateWithAI'])->middleware('stack.record');
    Route::post('journeys/{journey}/story-generate-manual', [JourneyApiController::class, 'storyGenerateWithManual'])->middleware('stack.record');
    Route::get('ai-chat/story/{ai_chat_id}', [JourneyApiController::class, 'viewStory'])->middleware('stack.record');

    // Budges
    Route::get('badges-categories', [BadgeCategorieApiController::class, 'index']);
    Route::get('own-badges', [BadgeCategorieApiController::class, 'ownBadges']);

    // home page
    Route::get('home', [IndexController::class, 'home']);
    Route::get('journey/{id}', [IndexController::class, 'show']);

});
