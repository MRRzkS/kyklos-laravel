<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * The shape every payment takes in the JSON API. Keeping it here means the web
 * pages and the API cannot drift into describing the same record differently.
 */
class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id_payment,
            'sales_order' => $this->salesOrder?->so_no,
            'channel' => $this->payment_channel,
            'channel_code' => $this->channel_code,
            'reference_id' => $this->external_id,
            'xendit_id' => $this->xendit_reference,
            'amount' => (float) $this->amount,
            'status' => $this->payment_status,
            'checkout_url' => $this->checkout_url,
            'virtual_account_number' => $this->virtual_account_number,
            'expires_at' => $this->expires_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
