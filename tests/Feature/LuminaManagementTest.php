<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Lamp;
use App\Models\Sale;
use App\Models\StockTransaction;
use App\Models\Supplier;
use App\Models\User;
use Database\Seeders\LampSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LuminaManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_lamp_can_be_created_and_duplicate_sku_is_rejected(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'LED Bulb']);
        $supplier = Supplier::create(['name' => 'PT Sumber Cahaya']);

        $this->actingAs($user)
            ->post(route('lamp.store'), $this->lampData($category, $supplier, ['sku' => 'led-100']))
            ->assertRedirect(route('lamps.index'));

        $this->assertDatabaseHas('lamps', [
            'sku' => 'LED-100',
            'kelvin' => 6500,
            'stock' => 20,
        ]);

        $this->actingAs($user)
            ->post(route('lamp.store'), $this->lampData($category, $supplier, ['sku' => 'LED-100']))
            ->assertSessionHasErrors('sku');
    }

    public function test_dashboard_shows_dynamic_statistics_and_low_stock_notification(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Downlight']);
        Lamp::create($this->lampData($category, null, [
            'sku' => 'DL-900',
            'name' => 'Downlight Uji',
            'stock' => 2,
            'minimum_stock' => 5,
        ]));

        Sale::create([
            'invoice_number' => 'INV-TEST-0001',
            'user_id' => $user->id,
            'sale_date' => now(),
            'customer_name' => 'Pelanggan Uji',
            'subtotal' => 150000,
            'discount' => 0,
            'total' => 150000,
            'payment' => 150000,
            'change' => 0,
            'status' => 'completed',
        ]);

        $response = $this->actingAs($user)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('id="sidebarToggle"', false)
            ->assertSee('☰')
            ->assertSee('Downlight Uji')
            ->assertSee('Notifikasi stok menipis')
            ->assertViewHas('totalLamp', 1)
            ->assertViewHas('totalKategori', 1)
            ->assertViewHas('todaySales', 1)
            ->assertViewHas('todayRevenue', 150000.0)
            ->assertViewHas('lowStockCount', 1)
            ->assertViewHas('monthlySales');
    }

    public function test_stock_out_below_minimum_flashes_alert_and_persists_transaction(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'LED Bulb']);
        $lamp = Lamp::create($this->lampData($category, null, [
            'sku' => 'LED-901',
            'stock' => 10,
            'minimum_stock' => 5,
        ]));

        $this->actingAs($user)->post(route('stock.store'), [
            'lamp_id' => $lamp->id,
            'type' => 'out',
            'quantity' => 8,
            'transaction_date' => now()->format('Y-m-d\TH:i'),
            'description' => 'Pengeluaran uji',
        ])->assertSessionHas('lowStockAlert');

        $this->assertDatabaseHas('lamps', ['id' => $lamp->id, 'stock' => 2]);
        $this->assertDatabaseHas('stock_transactions', [
            'lamp_id' => $lamp->id,
            'type' => 'out',
            'quantity' => 8,
            'stock_before' => 10,
            'stock_after' => 2,
        ]);
    }

    public function test_lamp_seeder_expands_catalog_and_records_stock_increase(): void
    {
        User::factory()->create(['username' => 'admin']);

        $this->seed(LampSeeder::class);

        $this->assertGreaterThanOrEqual(20, Lamp::count());
        // 120 dikurangi 3 unit dari invoice demo INV-DEMO-0001.
        $this->assertDatabaseHas('lamps', ['sku' => 'LED-001', 'stock' => 117]);
        $this->assertDatabaseHas('lamps', ['sku' => 'IL-701', 'stock' => 18]);
        $this->assertDatabaseHas('lamps', ['sku' => 'LED-003', 'stock' => 60]);
        $this->assertDatabaseHas('lamps', ['sku' => 'DL-102', 'stock' => 50]);
        $this->assertDatabaseHas('lamps', ['sku' => 'DC-601', 'stock' => 40]);
        $this->assertSame(0, Lamp::lowStock()->count());

        $lamp = Lamp::where('sku', 'LED-001')->firstOrFail();
        $lamp->update(['stock' => 100]);

        $this->seed(LampSeeder::class);

        $this->assertDatabaseHas('lamps', ['sku' => 'LED-001', 'stock' => 120]);
        $this->assertDatabaseHas('stock_transactions', [
            'lamp_id' => $lamp->id,
            'type' => 'in',
            'quantity' => 20,
            'stock_before' => 100,
            'stock_after' => 120,
            'description' => 'Penambahan stok seeder',
        ]);
        $this->assertGreaterThanOrEqual(1, StockTransaction::where('description', 'Penambahan stok seeder')->count());
    }

    public function test_stock_page_renders_without_empty_pagination_placeholder(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'LED Bulb']);
        Lamp::create($this->lampData($category, null, ['sku' => 'STK-100']));

        $this->actingAs($user)
            ->get(route('stock.index'))
            ->assertOk()
            ->assertSee('Stok Gudang')
            ->assertSee('Persediaan Produk')
            ->assertSee('Total produk')
            ->assertSee('Total stok');
    }

    public function test_category_in_use_cannot_be_deleted(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Panel Light']);
        Lamp::create($this->lampData($category, null, ['sku' => 'PL-902']));

        $this->actingAs($user)
            ->delete(route('categories.destroy', $category))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_sale_reduces_stock_and_creates_transaction(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Floodlight']);
        $lamp = Lamp::create($this->lampData($category, null, [
            'sku' => 'FL-903',
            'stock' => 5,
            'selling_price' => 10000,
            'purchase_price' => 7000,
            'minimum_stock' => 5,
        ]));

        $this->actingAs($user)->post(route('sales.store'), [
            'customer_name' => 'Toko Uji',
            'discount' => 0,
            'payment' => 20000,
            'items' => [
                ['lamp_id' => $lamp->id, 'quantity' => 2],
            ],
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('lamps', ['id' => $lamp->id, 'stock' => 3]);
        $this->assertDatabaseHas('sale_details', ['lamp_id' => $lamp->id, 'quantity' => 2]);
        $this->assertDatabaseHas('stock_transactions', [
            'lamp_id' => $lamp->id,
            'type' => 'sale',
            'stock_after' => 3,
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function lampData(Category $category, ?Supplier $supplier = null, array $overrides = []): array
    {
        return array_merge([
            'sku' => 'LED-100',
            'name' => 'Lampu Uji',
            'brand' => 'Lumina',
            'category_id' => $category->id,
            'supplier_id' => $supplier?->id,
            'lamp_type' => 'Bulb',
            'watt' => 20,
            'kelvin' => 6500,
            'light_color' => 'Putih',
            'purchase_price' => 7000,
            'selling_price' => 10000,
            'stock' => 20,
            'minimum_stock' => 5,
            'unit' => 'pcs',
            'description' => 'Lampu untuk pengujian.',
        ], $overrides);
    }
}
