<?php

namespace App;

use App\Models\PaymentTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

interface PaymentGateway
{
    /**
     * Buat pembayaran ke gateway dan kembalikan instruksi untuk pengguna.
     *
     * @return array{reference: string, checkout_url: ?string, instructions: string, metadata: array<string, mixed>, expires_at: ?Carbon}
     */
    public function create(PaymentTransaction $payment): array;

    /**
     * Verifikasi webhook dengan tanda tangan/token resmi gateway.
     *
     * @return array{reference: string, status: string, payload: array<string, mixed>}|null
     */
    public function parseWebhook(Request $request): ?array;

    /**
     * Ambil status terbaru langsung dari API gateway (server-side).
     */
    public function fetchStatus(PaymentTransaction $payment): ?string;
}
