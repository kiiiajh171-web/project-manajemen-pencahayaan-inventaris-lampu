<?php

namespace Database\Seeders;

use App\Models\Lamp;
use App\Models\PaymentTransaction;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $cashier = User::where('username', 'kasir')->first() ?? User::first();

        if ($cashier === null) {
            return;
        }

        $methods = [
            PaymentTransaction::METHOD_QRIS,
            PaymentTransaction::METHOD_VA,
            PaymentTransaction::METHOD_EWALLET,
            PaymentTransaction::METHOD_TRANSFER,
        ];

        Sale::query()
            ->where('status', 'completed')
            ->doesntHave('payment')
            ->get()
            ->each(function (Sale $sale, int $index) use ($cashier, $methods): void {
                $method = $methods[$index % count($methods)];
                $suffix = str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT);

                PaymentTransaction::create([
                    'payment_number' => 'PAY-DEMO-'.$suffix,
                    'sale_id' => $sale->id,
                    'method' => $method,
                    'provider' => $method === PaymentTransaction::METHOD_EWALLET ? 'dana' : null,
                    'gateway' => 'manual',
                    'reference' => 'DEMO-GW-'.$suffix,
                    'amount' => $sale->total,
                    'status' => PaymentTransaction::STATUS_SUCCESS,
                    'instructions' => 'Pembayaran demo telah diverifikasi oleh administrator.',
                    'metadata' => ['source' => 'seeder'],
                    'paid_at' => $sale->sale_date,
                    'verified_by' => $cashier->id,
                    'verified_at' => $sale->sale_date,
                    'verification_note' => 'Data demo untuk simulasi laporan pembayaran.',
                ]);
            });

        $this->seedPendingDemo($cashier);
        $this->seedNonSuccessDemo($cashier, 'INV-DEMO-GAGAL', PaymentTransaction::STATUS_FAILED, 'Pembayaran demo gagal.');
        $this->seedNonSuccessDemo($cashier, 'INV-DEMO-EXPIRED', PaymentTransaction::STATUS_EXPIRED, 'Pembayaran demo kedaluwarsa.');
    }

    private function seedPendingDemo(User $cashier): void
    {
        if (Sale::where('invoice_number', 'INV-DEMO-PENDING')->exists()) {
            return;
        }

        $lamp = Lamp::where('sku', 'LED-001')->first();

        if ($lamp === null) {
            return;
        }

        DB::transaction(function () use ($cashier, $lamp): void {
            $sale = Sale::create([
                'invoice_number' => 'INV-DEMO-PENDING',
                'user_id' => $cashier->id,
                'sale_date' => now(),
                'customer_name' => 'Pelanggan Demo',
                'subtotal' => $lamp->selling_price * 2,
                'discount' => 0,
                'total' => $lamp->selling_price * 2,
                'payment' => 0,
                'change' => 0,
                'status' => 'pending',
            ]);

            SaleDetail::create([
                'sale_id' => $sale->id,
                'lamp_id' => $lamp->id,
                'quantity' => 2,
                'price' => $lamp->selling_price,
                'subtotal' => $lamp->selling_price * 2,
            ]);

            $stockBefore = $lamp->stock;
            $stockAfter = max(0, $stockBefore - 2);
            $lamp->update(['stock' => $stockAfter]);

            StockTransaction::create([
                'lamp_id' => $lamp->id,
                'user_id' => $cashier->id,
                'type' => 'sale',
                'quantity' => 2,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'description' => 'Reservasi checkout INV-DEMO-PENDING',
                'transaction_date' => now(),
            ]);

            PaymentTransaction::create([
                'payment_number' => 'PAY-DEMO-PENDING',
                'sale_id' => $sale->id,
                'method' => PaymentTransaction::METHOD_VA,
                'provider' => null,
                'gateway' => 'manual',
                'reference' => 'DEMO-GW-PENDING',
                'amount' => $sale->total,
                'status' => PaymentTransaction::STATUS_PENDING,
                'instructions' => "Bayar melalui Virtual Account BCA dengan nomor:\n8808123456789\nGunakan kode PAY-DEMO-PENDING pada keterangan.",
                'metadata' => ['va_number' => '8808123456789', 'va_bank' => 'BCA', 'source' => 'seeder'],
                'expires_at' => now()->addDay(),
            ]);
        });
    }

    private function seedNonSuccessDemo(
        User $cashier,
        string $invoiceNumber,
        string $status,
        string $note,
    ): void {
        if (Sale::where('invoice_number', $invoiceNumber)->exists()) {
            return;
        }

        $sale = Sale::create([
            'invoice_number' => $invoiceNumber,
            'user_id' => $cashier->id,
            'sale_date' => now()->subDays(2),
            'customer_name' => 'Pelanggan Demo',
            'subtotal' => 85000,
            'discount' => 0,
            'total' => 85000,
            'payment' => 0,
            'change' => 0,
            'status' => 'cancelled',
        ]);

        PaymentTransaction::create([
            'payment_number' => 'PAY-'.strtoupper(str_replace('-', '', $invoiceNumber)),
            'sale_id' => $sale->id,
            'method' => PaymentTransaction::METHOD_EWALLET,
            'provider' => 'gopay',
            'gateway' => 'manual',
            'reference' => 'DEMO-GW-'.strtoupper($status),
            'amount' => 85000,
            'status' => $status,
            'instructions' => $note,
            'metadata' => ['source' => 'seeder'],
            'verified_by' => $cashier->id,
            'verified_at' => now()->subDays(2),
            'verification_note' => $note,
        ]);
    }
}
