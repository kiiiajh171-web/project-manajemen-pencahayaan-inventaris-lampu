<?php

namespace App;

use App\Models\PaymentTransaction;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class MidtransGateway implements PaymentGateway
{
    public function create(PaymentTransaction $payment): array
    {
        $expiryMinutes = (int) config('payments.expiry_minutes', 1440);

        try {
            $response = $this->request()->post($this->snapUrl(), [
                'transaction_details' => [
                    'order_id' => $payment->reference,
                    'gross_amount' => (int) round((float) $payment->amount),
                ],
                'customer_details' => [
                    'first_name' => $payment->sale->customer_name ?: 'Pelanggan Lumina',
                ],
                'callbacks' => [
                    'finish' => route('payments.show', $payment, true),
                ],
                'expiry' => [
                    'duration' => $expiryMinutes,
                    'unit' => 'minutes',
                ],
            ]);
        } catch (ConnectionException|RequestException $exception) {
            Log::warning('Midtrans create payment failed', ['message' => $exception->getMessage()]);

            throw new RuntimeException('Gagal menghubungi Midtrans. Silakan coba lagi.', previous: $exception);
        }

        if ($response->failed()) {
            Log::warning('Midtrans create payment rejected', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            throw new RuntimeException('Midtrans menolak permintaan pembayaran: '.$response->status());
        }

        $data = $response->json() ?? [];
        $snapToken = $data['token'] ?? null;
        $redirectUrl = $data['redirect_url'] ?? null;

        if ($snapToken === null && $redirectUrl === null) {
            throw new RuntimeException('Respons Midtrans tidak valid.');
        }

        return [
            'reference' => $payment->reference,
            'checkout_url' => $redirectUrl ?: 'https://app.midtrans.com/snap/v2/vtweb/'.$snapToken,
            'instructions' => "Klik tombol Bayar Sekarang untuk melanjutkan ke halaman pembayaran Midtrans.\nGunakan metode pembayaran yang Anda pilih. Status akan diverifikasi otomatis melalui webhook.",
            'metadata' => [
                'snap_token' => $snapToken,
                'gateway_response' => $data,
            ],
            'expires_at' => now()->addMinutes($expiryMinutes),
        ];
    }

    public function parseWebhook(Request $request): ?array
    {
        $payload = $request->json()->all();

        if (! isset($payload['order_id'], $payload['status_code'], $payload['gross_amount'], $payload['signature_key'])) {
            return null;
        }

        $expectedSignature = hash('sha512', sprintf(
            '%s%s%s%s',
            $payload['order_id'],
            $payload['status_code'],
            $payload['gross_amount'],
            (string) config('payments.midtrans.server_key')
        ));

        if (! hash_equals($expectedSignature, (string) $payload['signature_key'])) {
            throw new PaymentVerificationException('Tanda tangan webhook Midtrans tidak valid.');
        }

        try {
            $response = $this->request()->get($this->apiUrl().'/v2/'.$payload['order_id'].'/status');
        } catch (ConnectionException|RequestException $exception) {
            throw new RuntimeException('Gagal memverifikasi status ke Midtrans.', previous: $exception);
        }

        if ($response->failed()) {
            throw new RuntimeException('Midtrans tidak dapat mengonfirmasi status transaksi: '.$response->status());
        }

        $verified = $response->json() ?? [];

        return [
            'reference' => (string) ($verified['order_id'] ?? $payload['order_id']),
            'status' => $this->mapStatus((string) ($verified['transaction_status'] ?? ''), (string) ($verified['fraud_status'] ?? '')),
            'payload' => $verified,
        ];
    }

    public function fetchStatus(PaymentTransaction $payment): ?string
    {
        try {
            $response = $this->request()->get($this->apiUrl().'/v2/'.$payment->reference.'/status');
        } catch (ConnectionException|RequestException $exception) {
            Log::warning('Midtrans status check failed', ['message' => $exception->getMessage()]);

            return null;
        }

        if ($response->status() === 404) {
            return null;
        }

        if ($response->failed()) {
            return null;
        }

        $data = $response->json() ?? [];

        return $this->mapStatus((string) ($data['transaction_status'] ?? ''), (string) ($data['fraud_status'] ?? ''));
    }

    private function mapStatus(string $transactionStatus, string $fraudStatus): string
    {
        if ($fraudStatus === 'challenge') {
            return PaymentTransaction::STATUS_PENDING;
        }

        return match ($transactionStatus) {
            'settlement', 'capture', 'success' => PaymentTransaction::STATUS_SUCCESS,
            'pending' => PaymentTransaction::STATUS_PENDING,
            'expire' => PaymentTransaction::STATUS_EXPIRED,
            'cancel', 'deny', 'failure' => PaymentTransaction::STATUS_FAILED,
            default => PaymentTransaction::STATUS_PENDING,
        };
    }

    private function request()
    {
        return Http::withBasicAuth((string) config('payments.midtrans.server_key'), '')
            ->acceptJson()
            ->asJson()
            ->timeout(15);
    }

    private function snapUrl(): string
    {
        $configured = config('payments.midtrans.snap_url');

        if (filled($configured)) {
            return (string) $configured;
        }

        return config('payments.midtrans.is_production')
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    private function apiUrl(): string
    {
        $configured = config('payments.midtrans.api_url');

        if (filled($configured)) {
            return (string) $configured;
        }

        return config('payments.midtrans.is_production')
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';
    }
}
