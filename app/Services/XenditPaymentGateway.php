<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\SalesOrder;
use App\Support\PaymentChannel;

/**
 * Turns a sales order into a Xendit charge and keeps the stored payment in step
 * with what Xendit reports. Every channel-specific payload lives here, so the
 * controllers only choose a channel and hand over the validated input.
 */
final class XenditPaymentGateway
{
    public function __construct(private readonly XenditClient $client)
    {
    }

    public function charge(SalesOrder $salesOrder, array $input): Payment
    {
        $channel = $input['payment_channel'];
        $externalId = $this->buildExternalId($salesOrder);

        // Rupiah has no sub-unit in practice and Xendit rejects fractional amounts.
        $amount = (int) round((float) $salesOrder->grand_total);

        $response = match ($channel) {
            PaymentChannel::INVOICE => $this->client->createInvoice(
                $this->invoicePayload($salesOrder, $externalId, $amount, $input)
            ),
            PaymentChannel::VIRTUAL_ACCOUNT => $this->client->createVirtualAccount(
                $this->virtualAccountPayload($salesOrder, $externalId, $amount, $input)
            ),
            PaymentChannel::EWALLET => $this->client->createEwalletCharge(
                $this->ewalletPayload($externalId, $amount, $input)
            ),
        };

        return Payment::create(array_merge(
            [
                'id_sales_order' => $salesOrder->id_sales_order,
                'payment_channel' => $channel,
                'channel_code' => $input['channel_code'] ?? null,
                'external_id' => $externalId,
                'amount' => $amount,
                'description' => $input['description'] ?? null,
                'gateway_response' => $response,
            ],
            $this->readResponse($channel, $response)
        ));
    }

    public function refresh(Payment $payment): Payment
    {
        $response = match ($payment->payment_channel) {
            PaymentChannel::INVOICE => $this->client->fetchInvoice($payment->xendit_reference),
            PaymentChannel::VIRTUAL_ACCOUNT => $this->client->fetchVirtualAccount($payment->xendit_reference),
            PaymentChannel::EWALLET => $this->client->fetchEwalletCharge($payment->xendit_reference),
        };

        $payment->update(array_merge(
            $this->readResponse($payment->payment_channel, $response),
            ['gateway_response' => $response]
        ));

        return $payment;
    }

    /** Xendit keys each charge by this reference, so a retried payment needs a fresh one. */
    private function buildExternalId(SalesOrder $salesOrder): string
    {
        return $salesOrder->so_no.'-'.now()->format('YmdHis');
    }

    private function invoicePayload(SalesOrder $salesOrder, string $externalId, int $amount, array $input): array
    {
        return [
            'external_id' => $externalId,
            'amount' => $amount,
            'currency' => 'IDR',
            'description' => 'Pembayaran sales order '.$salesOrder->so_no,
            'payer_email' => $input['payer_email'],
            'success_redirect_url' => config('services.xendit.redirect_url'),
        ];
    }

    private function virtualAccountPayload(SalesOrder $salesOrder, string $externalId, int $amount, array $input): array
    {
        return [
            'external_id' => $externalId,
            'bank_code' => $input['channel_code'],
            'name' => $salesOrder->customer->customer_name,
            'expected_amount' => $amount,
            // One order, one transfer: the account accepts the exact amount once.
            'is_closed' => true,
            'is_single_use' => true,
        ];
    }

    private function ewalletPayload(string $externalId, int $amount, array $input): array
    {
        return [
            'reference_id' => $externalId,
            'currency' => 'IDR',
            'amount' => $amount,
            'checkout_method' => 'ONE_TIME_PAYMENT',
            'channel_code' => $input['channel_code'],
            'channel_properties' => $this->ewalletChannelProperties($input),
        ];
    }

    private function ewalletChannelProperties(array $input): array
    {
        return match ($input['channel_code']) {
            PaymentChannel::OVO => ['mobile_number' => $input['mobile_number']],
            PaymentChannel::JENIUSPAY => ['cashtag' => $input['cashtag']],
            // The remaining wallets take the payer to their own page and send them back here.
            default => ['success_redirect_url' => config('services.xendit.redirect_url')],
        };
    }

    /** @return array<string, mixed> the columns a response of this channel fills */
    private function readResponse(string $channel, array $response): array
    {
        return match ($channel) {
            PaymentChannel::INVOICE => [
                'xendit_reference' => $response['id'],
                'payment_status' => $response['status'],
                'checkout_url' => $response['invoice_url'] ?? null,
                'expires_at' => $response['expiry_date'] ?? null,
            ],
            PaymentChannel::VIRTUAL_ACCOUNT => [
                'xendit_reference' => $response['id'],
                'payment_status' => $response['status'],
                'virtual_account_number' => $response['account_number'] ?? null,
                'expires_at' => $response['expiration_date'] ?? null,
            ],
            PaymentChannel::EWALLET => [
                'xendit_reference' => $response['id'],
                'payment_status' => $response['status'],
                'checkout_url' => $response['actions']['desktop_web_checkout_url']
                    ?? $response['actions']['mobile_web_checkout_url']
                    ?? null,
            ],
        };
    }
}
