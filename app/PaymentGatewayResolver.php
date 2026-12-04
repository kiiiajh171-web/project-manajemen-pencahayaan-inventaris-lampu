<?php

namespace App;

use InvalidArgumentException;

class PaymentGatewayResolver
{
    public function __construct(
        private readonly ManualGateway $manual,
        private readonly MidtransGateway $midtrans,
        private readonly XenditGateway $xendit,
    ) {}

    public function default(): PaymentGateway
    {
        return $this->for((string) config('payments.driver', 'manual'));
    }

    public function for(string $driver): PaymentGateway
    {
        return match ($driver) {
            'manual' => $this->manual,
            'midtrans' => $this->midtrans,
            'xendit' => $this->xendit,
            default => throw new InvalidArgumentException("Gateway pembayaran [{$driver}] tidak dikenal."),
        };
    }

    /**
     * @return array<string, string>
     */
    public function drivers(): array
    {
        return [
            'manual' => 'Verifikasi Manual',
            'midtrans' => 'Midtrans',
            'xendit' => 'Xendit',
        ];
    }

    public function isConfigured(string $driver): bool
    {
        return match ($driver) {
            'manual' => true,
            'midtrans' => filled(config('payments.midtrans.server_key')),
            'xendit' => filled(config('payments.xendit.secret_key')) && filled(config('payments.xendit.callback_token')),
            default => false,
        };
    }
}
