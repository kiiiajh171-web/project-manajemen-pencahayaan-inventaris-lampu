<?php

namespace App;

use App\Models\PaymentTransaction;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class XenditGateway implements PaymentGateway
{
    public function create(PaymentTransaction $payment): array
    {
        $expiryMinutes = (int) config('payments.expiry_minutes', 1440);

        try {
            $response = $this->request()->post($this->apiUrl().'/v2/invoices', [
                'external_id' => $payment->reference,
                'amount' => (int) round((float) $payment->amount),
                'description' => 'Pembayaran '.$payment->payment_number,
                'invoice_duration' => $expiryMinutes * 60,
                'callback_url' => route('payments.webhook', ['gateway' => 'xendit'], true),
                'success_redirect_url' => route('payments.show', $payment, true),
                'failure_redirect_url' => route('payments.show', $payment, true),
                'payment_methods' => [
                    'BCA_VA', 'MANDIRI_VA', 'BNI_VA', 'BRI_VA',
                    'DANA', 'OVO', 'GOPAY', 'SHOPEEPAY', 'QRIS',
                ],
            ]);
        } catch (ConnectionException|RequestException $exception) {
            Log::warning('Xendit create invoice failed', ['message' => $exception->getMessage()]);

            throw new RuntimeException('Gagal menghubungi Xendit. Silakan coba lagi.', previous: $exception);
        }

        if ($response->failed()) {
            Log::warning('Xendit create invoice rejected', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            throw new RuntimeException('Xendit menolak permintaan pembayaran: '.$response->status());
        }

        $data = $response->json() ?? [];
        $invoiceUrl = $data['invoice_url'] ?? null;

        if ($invoiceUrl === null) {
            throw new RuntimeException('Respons Xendit tidak valid.');
        }

        return [
            'reference' => (string) ($data['external_id'] ?? $payment->reference),
            'checkout_url' => (string) $invoiceUrl,
            'instructions' => "Klik tombol Bayar Sekarang untuk melanjutkan ke halaman pembayaran Xendit.\nPilih metode pembayaran yang tersedia. Status akan diverifikasi otomatis melalui webhook.",
            'metadata' => [
                'invoice_id' => $data['id'] ?? null,
                'gateway_response' => $data,
            ],
            'expires_at' => isset($data['expiry_date'])
                ? now()->parse($data['expiry_date'])
                : now()->addMinutes($expiryMinutes),
        ];
    }

    public function parseWebhook(Request $request): ?array
    {
        $callbackToken = $request->header('x-callback-token');
        $expectedToken = (string) config('payments.xendit.callback_token');

        if ($callbackToken === null || $expectedToken === '') {
            return null;
        }

        if (! hash_equals($expectedToken, (string) $callbackToken)) {
            throw new PaymentVerificationException('Token webhook Xendit tidak valid.');
        }

        $payload = $request->json()->all();

        if (! isset($payload['external_id'], $payload['status'])) {
            return null;
        }

        return [
            'reference' => (string) $payload['external_id'],
            'status' => $this->mapStatus((string) $payload['status']),
            'payload' => $payload,
        ];
    }

    public function fetchStatus(PaymentTransaction $payment): ?string
    {
        try {
            $response = $this->request()->get($this->apiUrl().'/v2/invoices/'.$payment->reference);
        } catch (ConnectionException|RequestException $exception) {
            Log::warning('Xendit status check failed', ['message' => $exception->getMessage()]);

            return null;
        }

        if ($response->status() === 404) {
            return null;
        }

        if ($response->failed()) {
            return null;
        }

        $data = $response->json() ?? [];

        return $this->mapStatus((string) ($data['status'] ?? ''));
    }

    private function mapStatus(string $gatewayStatus): string
    {
        return match (strtoupper($gatewayStatus)) {
            'PAID', 'COMPLETED', 'SETTLED' => PaymentTransaction::STATUS_SUCCESS,
            'EXPIRED' => PaymentTransaction::STATUS_EXPIRED,
            'FAILED', 'CANCELED', 'CANCELLED' => PaymentTransaction::STATUS_FAILED,
            default => PaymentTransaction::STATUS_PENDING,
        };
    }

    private function request()
    {
        return Http::withBasicAuth((string) config('payments.xendit.secret_key'), '')
            ->acceptJson()
            ->asJson()
            ->timeout(15);
    }

    private function apiUrl(): string
    {
        return rtrim((string) config('payments.xendit.api_url', 'https://api.xendit.co'), '/');
    }
}
