<?php

namespace App;

use App\Models\PaymentTransaction;
use Illuminate\Http\Request;

class ManualGateway implements PaymentGateway
{
    public function create(PaymentTransaction $payment): array
    {
        $expiresAt = now()->addMinutes((int) config('payments.expiry_minutes', 1440));
        $metadata = [];

        $instructions = match ($payment->method) {
            PaymentTransaction::METHOD_TRANSFER => $this->transferInstructions($payment, $metadata),
            PaymentTransaction::METHOD_EWALLET => $this->ewalletInstructions($payment, $metadata),
            PaymentTransaction::METHOD_QRIS => $this->qrisInstructions($payment, $metadata),
            PaymentTransaction::METHOD_VA => $this->virtualAccountInstructions($payment, $metadata),
            default => $this->genericInstructions($payment, $metadata),
        };

        return [
            'reference' => $payment->reference,
            'checkout_url' => null,
            'instructions' => $instructions,
            'metadata' => $metadata,
            'expires_at' => $expiresAt,
        ];
    }

    public function parseWebhook(Request $request): ?array
    {
        return null;
    }

    public function fetchStatus(PaymentTransaction $payment): ?string
    {
        return null;
    }

    /**
     * @param  array<string, mixed>  $metadata
     */
    private function transferInstructions(PaymentTransaction $payment, array &$metadata): string
    {
        $amount = number_format((float) $payment->amount, 0, ',', '.');
        $lines = ["Silakan transfer tepat sebesar Rp {$amount} ke salah satu rekening berikut:"];

        foreach (config('payments.banks', []) as $bank) {
            $lines[] = sprintf('%s • %s • a.n. %s', $bank['name'], $bank['account'], $bank['holder']);
        }

        $lines[] = 'Gunakan kode pembayaran '.$payment->payment_number.' pada keterangan transfer.';
        $lines[] = 'Setelah transfer, hubungi administrator untuk verifikasi.';

        $metadata['banks'] = config('payments.banks', []);

        return implode("\n", $lines);
    }

    /**
     * @param  array<string, mixed>  $metadata
     */
    private function ewalletInstructions(PaymentTransaction $payment, array &$metadata): string
    {
        $provider = (string) ($payment->provider ?? 'dana');
        $label = config('payments.ewallets.'.$provider, strtoupper($provider));
        $digits = preg_replace('/\D/', '', $payment->payment_number.$payment->reference) ?? '';
        $phone = '0812-'.substr($digits, -4).'-'.substr($digits, -8, 4);
        $amount = number_format((float) $payment->amount, 0, ',', '.');
        $metadata['ewallet'] = $label;
        $metadata['ewallet_number'] = $phone;

        return implode("\n", [
            "Buka aplikasi {$label}, lalu pilih menu Kirim / Bayar.",
            "Nomor tujuan: {$phone}",
            "Nominal: Rp {$amount}",
            'Keterangan: '.$payment->payment_number,
            'Konfirmasi pembayaran dicek oleh administrator.',
        ]);
    }

    /**
     * @param  array<string, mixed>  $metadata
     */
    private function qrisInstructions(PaymentTransaction $payment, array &$metadata): string
    {
        $payload = 'LUMINA|'.$payment->payment_number.'|'.(int) $payment->amount;
        $amount = number_format((float) $payment->amount, 0, ',', '.');
        $metadata['qris_payload'] = $payload;

        return implode("\n", [
            'Tunjukkan kode pembayaran berikut ke kasir untuk dipindai dengan aplikasi QRIS:',
            $payment->payment_number,
            "Nominal: Rp {$amount}",
            'Status pembayaran akan diperbarui setelah kasir memverifikasi pembayaran.',
        ]);
    }

    /**
     * @param  array<string, mixed>  $metadata
     */
    private function virtualAccountInstructions(PaymentTransaction $payment, array &$metadata): string
    {
        $vaNumber = '8808'.str_pad((string) random_int(1, 999999999), 9, '0', STR_PAD_LEFT);
        $amount = number_format((float) $payment->amount, 0, ',', '.');
        $metadata['va_number'] = $vaNumber;
        $metadata['va_bank'] = 'BCA';

        return implode("\n", [
            'Bayar melalui Virtual Account BCA dengan nomor:',
            $vaNumber,
            "Nominal: Rp {$amount}",
            'Jangan transfer ke nomor rekening lain. Pembayaran diverifikasi oleh administrator.',
        ]);
    }

    /**
     * @param  array<string, mixed>  $metadata
     */
    private function genericInstructions(PaymentTransaction $payment, array &$metadata): string
    {
        $amount = number_format((float) $payment->amount, 0, ',', '.');
        $metadata['payment_number'] = $payment->payment_number;

        return implode("\n", [
            'Hubungi administrator untuk mendapatkan instruksi metode pembayaran ini.',
            'Kode pembayaran: '.$payment->payment_number,
            "Nominal: Rp {$amount}",
        ]);
    }
}
