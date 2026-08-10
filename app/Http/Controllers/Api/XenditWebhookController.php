<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Receives payment notifications from Xendit.
 *
 * A virtual account never reports settlement on its own record, so this is the
 * only way its payment can be marked as received.
 */
class XenditWebhookController extends Controller
{
    public function handle(Request $request): JsonResponse
    {
        $expectedToken = (string) config('services.xendit.callback_token');
        $sentToken = (string) $request->header('x-callback-token');

        if ($expectedToken === '' || ! hash_equals($expectedToken, $sentToken)) {
            return response()->json(['message' => 'Token callback tidak dikenali.'], 401);
        }

        $payload = $request->all();

        // Invoice and virtual account callbacks name it external_id; e-wallet
        // callbacks nest it as data.reference_id.
        $reference = $payload['external_id'] ?? data_get($payload, 'data.reference_id');
        $payment = Payment::where('external_id', $reference)->first();

        if (! $payment) {
            // 200 so Xendit stops retrying a callback this application can never match.
            return response()->json(['message' => 'Pembayaran tidak ditemukan.'], 200);
        }

        $payment->update([
            'payment_status' => $payload['status'] ?? data_get($payload, 'data.status', 'PAID'),
            'gateway_response' => $payload,
        ]);

        return response()->json(['message' => 'Status pembayaran diperbarui.']);
    }
}
