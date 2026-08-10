<?php

namespace App\Services;

use App\Exceptions\XenditRequestException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Speaks HTTP to Xendit. Knows the endpoints, the credentials, and how to read
 * a failure; knows nothing about sales orders or payment records.
 */
final class XenditClient
{
    /** A payment form waits on these calls, so a stalled request is reported rather than waited out. */
    private const TIMEOUT_SECONDS = 20;

    public function createInvoice(array $payload): array
    {
        return $this->send('POST', '/v2/invoices', $payload);
    }

    public function fetchInvoice(string $invoiceId): array
    {
        return $this->send('GET', "/v2/invoices/{$invoiceId}");
    }

    public function createVirtualAccount(array $payload): array
    {
        return $this->send('POST', '/callback_virtual_accounts', $payload);
    }

    public function fetchVirtualAccount(string $virtualAccountId): array
    {
        return $this->send('GET', "/callback_virtual_accounts/{$virtualAccountId}");
    }

    public function createEwalletCharge(array $payload): array
    {
        return $this->send('POST', '/ewallets/charges', $payload);
    }

    public function fetchEwalletCharge(string $chargeId): array
    {
        return $this->send('GET', "/ewallets/charges/{$chargeId}");
    }

    private function send(string $method, string $path, array $payload = []): array
    {
        $secretKey = (string) config('services.xendit.secret_key');

        if ($secretKey === '') {
            throw new XenditRequestException(
                'MISSING_API_KEY',
                500,
                'XENDIT_SECRET_KEY belum diisi pada berkas .env.'
            );
        }

        // Xendit authenticates with the secret key as the username and an empty password.
        $request = Http::withBasicAuth($secretKey, '')
            ->acceptJson()
            ->timeout(self::TIMEOUT_SECONDS)
            ->baseUrl((string) config('services.xendit.base_url'));

        try {
            $response = match ($method) {
                'GET' => $request->get($path),
                'POST' => $request->post($path, $payload),
            };
        } catch (ConnectionException $exception) {
            throw new XenditRequestException(
                'CONNECTION_FAILED',
                504,
                'Tidak dapat terhubung ke Xendit. Periksa koneksi internet lalu coba lagi.'
            );
        }

        if ($response->failed()) {
            throw $this->describeFailure($method, $path, $response);
        }

        return $response->json();
    }

    private function describeFailure(string $method, string $path, Response $response): XenditRequestException
    {
        $body = $response->json() ?? [];

        // A rejected payment leaves no record of its own, so the log is the only trace.
        Log::warning('Xendit menolak permintaan.', [
            'method' => $method,
            'path' => $path,
            'status' => $response->status(),
            'body' => $body,
        ]);

        return new XenditRequestException(
            $body['error_code'] ?? 'UNKNOWN_ERROR',
            $response->status(),
            $body['message'] ?? 'Xendit menolak permintaan tanpa keterangan.'
        );
    }
}
