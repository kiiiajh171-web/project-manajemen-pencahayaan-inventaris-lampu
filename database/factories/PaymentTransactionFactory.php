<?php

namespace Database\Factories;

use App\Models\PaymentTransaction;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PaymentTransaction>
 */
class PaymentTransactionFactory extends Factory
{
    protected $model = PaymentTransaction::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $user = User::factory()->create();

        $sale = Sale::create([
            'invoice_number' => 'INV-'.fake()->unique()->numerify('########'),
            'user_id' => $user->id,
            'sale_date' => now(),
            'customer_name' => fake()->name(),
            'subtotal' => 150000,
            'discount' => 0,
            'total' => 150000,
            'payment' => 150000,
            'change' => 0,
            'status' => 'pending',
        ]);

        return [
            'payment_number' => PaymentTransaction::generateNumber(),
            'sale_id' => $sale->id,
            'method' => PaymentTransaction::METHOD_QRIS,
            'provider' => null,
            'gateway' => 'manual',
            'reference' => 'REF-'.fake()->unique()->numerify('########'),
            'amount' => 150000,
            'status' => PaymentTransaction::STATUS_PENDING,
            'instructions' => 'Silakan lakukan pembayaran.',
            'expires_at' => now()->addDay(),
        ];
    }
}
