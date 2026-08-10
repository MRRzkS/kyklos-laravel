<?php

use App\Http\Controllers\Api\AuthenticationController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\XenditWebhookController;
use Illuminate\Support\Facades\Route;

/*
 | JSON endpoints for the payment gateway, all under the /api prefix.
 |
 | Web pages authenticate with a session; these authenticate with a bearer
 | token. The permissions are the same ones the web routes use, so a role can
 | never reach through the API what it cannot reach through the interface.
 */

Route::post('login', [AuthenticationController::class, 'login']);

// Xendit calls this one, so it carries a shared callback token instead of a user token.
Route::post('webhooks/xendit', [XenditWebhookController::class, 'handle']);

Route::middleware('auth:sanctum')->group(function (): void {
    Route::post('logout', [AuthenticationController::class, 'logout']);

    Route::get('payments', [PaymentController::class, 'index'])->middleware('can:payment.view');
    Route::get('payments/{payment}', [PaymentController::class, 'show'])->middleware('can:payment.view');
    Route::post('payments', [PaymentController::class, 'store'])->middleware('can:payment.manage');
    Route::post('payments/{payment}/refresh', [PaymentController::class, 'refresh'])->middleware('can:payment.manage');
});
