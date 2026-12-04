<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Lamp;
use App\Models\PaymentTransaction;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class PaymentFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('payments.driver', 'manual');
    }

    public function test_payment_pages_and_branded_login_render(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $lamp = $this->createLamp(10);

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('lumina-mark.svg');

        $payment = $this->checkout($admin, $lamp, 1);

        $this->actingAs($admin);

        $this->get(route('payments.checkout'))
            ->assertOk()
            ->assertSee('Checkout Pembayaran');

        $this->get(route('payments.index'))
            ->assertOk()
            ->assertSee($payment->payment_number);

        $this->get(route('payments.show', $payment))
            ->assertOk()
            ->assertSee('Instruksi Pembayaran');

        $this->get(route('payments.report'))
            ->assertOk()
            ->assertSee('Laporan Transaksi');
    }

    public function test_checkout_creates_pending_payment_and_reserves_stock(): void
    {
        $user = User::factory()->create();
        $lamp = $this->createLamp(10);

        $this->actingAs($user)
            ->post(route('payments.store'), [
                'customer_name' => 'Pelanggan Uji',
                'discount' => 0,
                'items' => [['lamp_id' => $lamp->id, 'quantity' => 2]],
                'method' => PaymentTransaction::METHOD_QRIS,
            ])
            ->assertSessionHas('success');

        $payment = PaymentTransaction::firstOrFail();

        $this->assertDatabaseHas('payment_transactions', [
            'id' => $payment->id,
            'status' => PaymentTransaction::STATUS_PENDING,
            'method' => PaymentTransaction::METHOD_QRIS,
            'amount' => 170000,
        ]);
        $this->assertDatabaseHas('sales', ['id' => $payment->sale_id, 'status' => 'pending']);
        $this->assertDatabaseHas('lamps', ['id' => $lamp->id, 'stock' => 8]);
        $this->assertStringContainsString($payment->payment_number, (string) $payment->instructions);
    }

    public function test_checkout_validates_payment_method_and_ewallet_provider(): void
    {
        $user = User::factory()->create();
        $lamp = $this->createLamp(10);

        $this->actingAs($user)
            ->post(route('payments.store'), [
                'items' => [['lamp_id' => $lamp->id, 'quantity' => 1]],
                'method' => 'bitcoin',
            ])
            ->assertSessionHasErrors('method');

        $this->actingAs($user)
            ->post(route('payments.store'), [
                'items' => [['lamp_id' => $lamp->id, 'quantity' => 1]],
                'method' => PaymentTransaction::METHOD_EWALLET,
                'provider' => null,
            ])
            ->assertSessionHasErrors('provider');
    }

    public function test_admin_can_confirm_manual_payment_without_changing_reserved_stock(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $lamp = $this->createLamp(10);
        $payment = $this->checkout($admin, $lamp, 2);

        $this->actingAs($admin)
            ->post(route('payments.confirm', $payment), ['verification_note' => 'Transfer diterima'])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('payment_transactions', [
            'id' => $payment->id,
            'status' => PaymentTransaction::STATUS_SUCCESS,
            'verified_by' => $admin->id,
        ]);
        $this->assertDatabaseHas('sales', ['id' => $payment->sale_id, 'status' => 'completed']);
        $this->assertDatabaseHas('lamps', ['id' => $lamp->id, 'stock' => 8]);
    }

    public function test_cashier_cannot_verify_payment(): void
    {
        $cashier = User::factory()->create(['role' => 'cashier']);
        $lamp = $this->createLamp(10);
        $payment = $this->checkout($cashier, $lamp, 1);

        $this->actingAs($cashier)
            ->post(route('payments.confirm', $payment))
            ->assertStatus(403);
    }

    public function test_failed_payment_releases_stock_exactly_once(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $lamp = $this->createLamp(10);
        $payment = $this->checkout($admin, $lamp, 3);
        $stockTransactionsBefore = StockTransaction::count();

        $this->actingAs($admin)
            ->post(route('payments.fail', $payment))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('payment_transactions', [
            'id' => $payment->id,
            'status' => PaymentTransaction::STATUS_FAILED,
        ]);
        $this->assertDatabaseHas('sales', ['id' => $payment->sale_id, 'status' => 'cancelled']);
        $this->assertDatabaseHas('lamps', ['id' => $lamp->id, 'stock' => 10]);
        $this->assertSame($stockTransactionsBefore + 1, StockTransaction::count());

        $this->actingAs($admin)
            ->post(route('payments.fail', $payment));

        $this->assertSame($stockTransactionsBefore + 1, StockTransaction::count());
    }

    public function test_xendit_webhook_signature_is_verified_and_updates_status(): void
    {
        config()->set('payments.xendit.callback_token', 'rahasia-webhook');
        config()->set('payments.xendit.secret_key', 'dummy-secret');

        $payment = PaymentTransaction::factory()->create([
            'gateway' => 'xendit',
            'reference' => 'XENDIT-TEST-0001',
            'status' => PaymentTransaction::STATUS_PENDING,
        ]);

        $this->postJson(route('payments.webhook', ['gateway' => 'xendit']), [
            'external_id' => $payment->reference,
            'status' => 'PAID',
        ], ['x-callback-token' => 'salah'])
            ->assertStatus(401);

        $this->postJson(route('payments.webhook', ['gateway' => 'xendit']), [
            'external_id' => $payment->reference,
            'status' => 'PAID',
            'id' => 'inv-test-0001',
        ], ['x-callback-token' => 'rahasia-webhook'])
            ->assertOk();

        $this->assertDatabaseHas('payment_transactions', [
            'id' => $payment->id,
            'status' => PaymentTransaction::STATUS_SUCCESS,
        ]);
        $this->assertDatabaseHas('sales', ['id' => $payment->sale_id, 'status' => 'completed']);
    }

    public function test_expired_webhook_releases_stock_once(): void
    {
        config()->set('payments.xendit.callback_token', 'rahasia-webhook');
        config()->set('payments.xendit.secret_key', 'dummy-secret');

        $admin = User::factory()->create();
        $lamp = $this->createLamp(10);
        $payment = $this->checkout($admin, $lamp, 4);
        $payment->update(['gateway' => 'xendit', 'reference' => 'XENDIT-EXPIRED-0001']);
        $stockTransactionsBefore = StockTransaction::count();

        foreach (range(1, 2) as $attempt) {
            $this->postJson(route('payments.webhook', ['gateway' => 'xendit']), [
                'external_id' => $payment->reference,
                'status' => 'EXPIRED',
                'id' => 'inv-expired-0001',
            ], ['x-callback-token' => 'rahasia-webhook'])
                ->assertOk();
        }

        $this->assertDatabaseHas('payment_transactions', [
            'id' => $payment->id,
            'status' => PaymentTransaction::STATUS_EXPIRED,
        ]);
        $this->assertDatabaseHas('lamps', ['id' => $lamp->id, 'stock' => 10]);
        $this->assertSame($stockTransactionsBefore + 1, StockTransaction::count());
    }

    public function test_scheduler_marks_overdue_payments_as_expired(): void
    {
        $payment = PaymentTransaction::factory()->create([
            'expires_at' => now()->subMinute(),
            'status' => PaymentTransaction::STATUS_PENDING,
        ]);

        Artisan::call('payments:expire');

        $this->assertDatabaseHas('payment_transactions', [
            'id' => $payment->id,
            'status' => PaymentTransaction::STATUS_EXPIRED,
        ]);
    }

    private function createLamp(int $stock): Lamp
    {
        $category = Category::create(['name' => 'LED Bulb']);

        return Lamp::create([
            'sku' => 'TEST-'.str()->random(6),
            'name' => 'Lampu Uji Pembayaran',
            'brand' => 'Lumina',
            'category_id' => $category->id,
            'watt' => 20,
            'kelvin' => 6500,
            'light_color' => 'Putih',
            'purchase_price' => 65000,
            'selling_price' => 85000,
            'stock' => $stock,
            'minimum_stock' => 5,
            'unit' => 'pcs',
        ]);
    }

    private function checkout(User $user, Lamp $lamp, int $quantity): PaymentTransaction
    {
        $this->actingAs($user)
            ->post(route('payments.store'), [
                'customer_name' => 'Pelanggan Uji',
                'discount' => 0,
                'items' => [['lamp_id' => $lamp->id, 'quantity' => $quantity]],
                'method' => PaymentTransaction::METHOD_QRIS,
            ])
            ->assertSessionHas('success');

        return PaymentTransaction::firstOrFail();
    }
}
