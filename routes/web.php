<?php

use App\Http\Controllers\Api\PayPalController;
use Illuminate\Support\Facades\Route;

// Routes for deep linking
Route::get('/paypal/success', [PayPalController::class, 'handleSuccess']);
Route::get('/paypal/cancel', [PayPalController::class, 'handleCancel']);

Route::get('/', function () {
    return ['Laravel' => app()->version()];
});

require __DIR__.'/auth.php';
