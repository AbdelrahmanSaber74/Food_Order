<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FoodController;
use App\Http\Controllers\Api\StripeWebhookController;

Route::middleware('auth:sanctum')->get('/user', fn(Request $request) => $request->user());

// Public Food API — throttled
Route::middleware('throttle:api')->prefix('v1')->group(function () {
    Route::get('/foods', [FoodController::class, 'index']);
    Route::get('/foods/{id}', [FoodController::class, 'show']);
    Route::get('/categories', [FoodController::class, 'categories']);
});

// Stripe Webhook — separate throttle
Route::post('/webhooks/stripe', [StripeWebhookController::class, 'handle'])
    ->middleware('throttle:webhook');
