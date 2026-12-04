<?php

namespace App;

use App\Models\Lamp;
use App\Models\PaymentTransaction;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PaymentProcessor
{
    /**
     * Terapkan status pembayaran secara idempoten dan aman dari race condition.
     *
     * @param  array<string, mixed>  $payload
     */
    public function applyStatus(
        PaymentTransaction $payment,
        string $status,
        array $payload = [],
        ?User $verifiedBy = null,
        ?string $note = null,
    ): PaymentTransaction {
        return DB::transaction(function () use ($payment, $status, $payload, $verifiedBy, $note): PaymentTransaction {
            $payment = PaymentTransaction::query()
                ->whereKey($payment->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if (! $payment->isPending() || $payment->status === $status) {
                return $payment;
            }

            if (! in_array($status, [
                PaymentTransaction::STATUS_SUCCESS,
                PaymentTransaction::STATUS_FAILED,
                PaymentTransaction::STATUS_EXPIRED,
            ], true)) {
                return $payment;
            }

            $payment->status = $status;

            if ($status === PaymentTransaction::STATUS_SUCCESS) {
                $payment->paid_at = now();
                $payment->sale()->update([
                    'status' => 'completed',
                    'payment' => $payment->amount,
                    'change' => 0,
                ]);
            } else {
                $payment->sale()->update(['status' => 'cancelled']);
                $this->releaseStock($payment);
            }

            if ($verifiedBy !== null) {
                $payment->verified_by = $verifiedBy->id;
                $payment->verified_at = now();
            }

            if ($note !== null && $note !== '') {
                $payment->verification_note = $note;
            }

            if ($payload !== []) {
                $payment->gateway_payload = $payload;
            }

            $payment->save();

            return $payment->refresh();
        });
    }

    /**
     * Tandai pembayaran pending yang sudah lewat waktu kedaluwarsa.
     */
    public function expireOverdue(): int
    {
        $overduePayments = PaymentTransaction::query()
            ->status(PaymentTransaction::STATUS_PENDING)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->get();

        foreach ($overduePayments as $payment) {
            $this->applyStatus($payment, PaymentTransaction::STATUS_EXPIRED, [
                'reason' => 'Kedaluwarsa otomatis oleh sistem',
            ]);
        }

        return $overduePayments->count();
    }

    private function releaseStock(PaymentTransaction $payment): void
    {
        if ($payment->stock_released_at !== null) {
            return;
        }

        $details = $payment->sale->details()->with('lamp')->get();

        foreach ($details as $detail) {
            $lamp = Lamp::query()->whereKey($detail->lamp_id)->lockForUpdate()->first();

            if ($lamp === null) {
                continue;
            }

            $stockBefore = $lamp->stock;
            $stockAfter = $stockBefore + $detail->quantity;
            $lamp->update(['stock' => $stockAfter]);

            StockTransaction::create([
                'lamp_id' => $lamp->id,
                'user_id' => $payment->verified_by,
                'type' => 'in',
                'quantity' => $detail->quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'description' => 'Pembatalan pembayaran '.$payment->payment_number,
                'transaction_date' => now(),
            ]);
        }

        $payment->stock_released_at = now();
    }
}
