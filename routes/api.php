<?php

use App\Http\Controllers\Api\PayPalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/paypal/create-subscription',[PayPalController::class, 'createSubscription']);

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();

});
