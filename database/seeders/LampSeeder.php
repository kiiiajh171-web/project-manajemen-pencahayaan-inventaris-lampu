<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Lamp;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\StockTransaction;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LampSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect([
            'LED Bulb', 'Downlight', 'Panel Light', 'Strip LED',
            'Floodlight', 'Street Light', 'Industrial Light', 'Decorative Light',
        ])->mapWithKeys(fn (string $name) => [
            $name => Category::firstOrCreate(['name' => $name])->id,
        ]);

        $suppliers = collect([
            'PT Cahaya Nusantara' => 'PT Cahaya Nusantara',
            'CV Sinar Abadi' => 'CV Sinar Abadi',
            'Lumina Trading' => 'Lumina Trading',
        ])->mapWithKeys(function (string $company, string $name): array {
            $supplier = Supplier::firstOrCreate(
                ['name' => $name],
                [
                    'company_name' => $company,
                    'phone' => '021-555-'.random_int(1000, 9999),
                    'email' => strtolower(str_replace([' ', '.'], '', $name)).'@lumina.com',
                    'address' => 'Jakarta, Indonesia',
                    'supplied_products' => 'Produk pencahayaan LED',
                ]
            );

            return [$name => $supplier->id];
        });

        $lamps = [
            ['sku' => 'LED-001', 'name' => 'LED Bulb Lumina 20W', 'brand' => 'Lumina', 'category' => 'LED Bulb', 'supplier' => 'PT Cahaya Nusantara', 'type' => 'Bulb', 'watt' => 20, 'kelvin' => 6500, 'color' => 'Putih Terang', 'buy' => 65000, 'sell' => 85000, 'stock' => 120, 'min' => 10],
            ['sku' => 'LED-002', 'name' => 'LED Bulb Lumina 12W', 'brand' => 'Lumina', 'category' => 'LED Bulb', 'supplier' => 'PT Cahaya Nusantara', 'type' => 'Bulb', 'watt' => 12, 'kelvin' => 3000, 'color' => 'Kuning Hangat', 'buy' => 42000, 'sell' => 58000, 'stock' => 180, 'min' => 15],
            ['sku' => 'LED-003', 'name' => 'LED Bulb Philips 9W', 'brand' => 'Philips', 'category' => 'LED Bulb', 'supplier' => 'Lumina Trading', 'type' => 'Bulb', 'watt' => 9, 'kelvin' => 4000, 'color' => 'Netral', 'buy' => 38000, 'sell' => 52000, 'stock' => 60, 'min' => 10],
            ['sku' => 'LED-004', 'name' => 'LED Bulb Lumina 15W', 'brand' => 'Lumina', 'category' => 'LED Bulb', 'supplier' => 'CV Sinar Abadi', 'type' => 'Bulb', 'watt' => 15, 'kelvin' => 4000, 'color' => 'Putih Netral', 'buy' => 50000, 'sell' => 68000, 'stock' => 150, 'min' => 12],
            ['sku' => 'LED-005', 'name' => 'LED Bulb Philips 14W', 'brand' => 'Philips', 'category' => 'LED Bulb', 'supplier' => 'Lumina Trading', 'type' => 'Bulb', 'watt' => 14, 'kelvin' => 6500, 'color' => 'Putih Terang', 'buy' => 55000, 'sell' => 75000, 'stock' => 90, 'min' => 10],
            ['sku' => 'DL-101', 'name' => 'Downlight LED 7W', 'brand' => 'Lumina', 'category' => 'Downlight', 'supplier' => 'CV Sinar Abadi', 'type' => 'Downlight', 'watt' => 7, 'kelvin' => 6500, 'color' => 'Putih', 'buy' => 55000, 'sell' => 75000, 'stock' => 95, 'min' => 12],
            ['sku' => 'DL-102', 'name' => 'Downlight LED 15W', 'brand' => 'Panasonic', 'category' => 'Downlight', 'supplier' => 'CV Sinar Abadi', 'type' => 'Downlight', 'watt' => 15, 'kelvin' => 3000, 'color' => 'Kuning', 'buy' => 92000, 'sell' => 120000, 'stock' => 50, 'min' => 8],
            ['sku' => 'DL-103', 'name' => 'Downlight Lumina 18W', 'brand' => 'Lumina', 'category' => 'Downlight', 'supplier' => 'PT Cahaya Nusantara', 'type' => 'Downlight', 'watt' => 18, 'kelvin' => 4000, 'color' => 'Putih Netral', 'buy' => 110000, 'sell' => 145000, 'stock' => 70, 'min' => 10],
            ['sku' => 'DL-104', 'name' => 'Downlight Lumina 24W', 'brand' => 'Lumina', 'category' => 'Downlight', 'supplier' => 'CV Sinar Abadi', 'type' => 'Downlight', 'watt' => 24, 'kelvin' => 6500, 'color' => 'Putih', 'buy' => 135000, 'sell' => 175000, 'stock' => 55, 'min' => 8],
            ['sku' => 'PL-201', 'name' => 'Panel LED 36W 60x60', 'brand' => 'Lumina', 'category' => 'Panel Light', 'supplier' => 'PT Cahaya Nusantara', 'type' => 'Panel', 'watt' => 36, 'kelvin' => 5000, 'color' => 'Putih Netral', 'buy' => 185000, 'sell' => 245000, 'stock' => 60, 'min' => 8],
            ['sku' => 'PL-202', 'name' => 'Panel LED 48W 120x30', 'brand' => 'Lumina', 'category' => 'Panel Light', 'supplier' => 'Lumina Trading', 'type' => 'Panel', 'watt' => 48, 'kelvin' => 6500, 'color' => 'Putih Terang', 'buy' => 240000, 'sell' => 310000, 'stock' => 40, 'min' => 6],
            ['sku' => 'PL-203', 'name' => 'Panel LED 18W 30x30', 'brand' => 'Panasonic', 'category' => 'Panel Light', 'supplier' => 'PT Cahaya Nusantara', 'type' => 'Panel', 'watt' => 18, 'kelvin' => 3000, 'color' => 'Kuning Hangat', 'buy' => 95000, 'sell' => 125000, 'stock' => 85, 'min' => 10],
            ['sku' => 'ST-301', 'name' => 'Strip LED 5050 5M', 'brand' => 'Lumina', 'category' => 'Strip LED', 'supplier' => 'Lumina Trading', 'type' => 'Strip', 'watt' => 25, 'kelvin' => 8000, 'color' => 'Cool White', 'buy' => 78000, 'sell' => 105000, 'stock' => 140, 'min' => 15],
            ['sku' => 'ST-302', 'name' => 'Strip LED 2835 5M', 'brand' => 'Lumina', 'category' => 'Strip LED', 'supplier' => 'CV Sinar Abadi', 'type' => 'Strip', 'watt' => 18, 'kelvin' => 4000, 'color' => 'Putih Netral', 'buy' => 55000, 'sell' => 75000, 'stock' => 200, 'min' => 20],
            ['sku' => 'FL-401', 'name' => 'Floodlight LED 100W', 'brand' => 'Osram', 'category' => 'Floodlight', 'supplier' => 'CV Sinar Abadi', 'type' => 'Floodlight', 'watt' => 100, 'kelvin' => 6500, 'color' => 'Putih', 'buy' => 320000, 'sell' => 410000, 'stock' => 35, 'min' => 6],
            ['sku' => 'FL-402', 'name' => 'Floodlight LED 200W', 'brand' => 'Lumina', 'category' => 'Floodlight', 'supplier' => 'PT Cahaya Nusantara', 'type' => 'Floodlight', 'watt' => 200, 'kelvin' => 6500, 'color' => 'Putih Terang', 'buy' => 520000, 'sell' => 670000, 'stock' => 28, 'min' => 5],
            ['sku' => 'SL-501', 'name' => 'Street Light LED 150W', 'brand' => 'Lumina', 'category' => 'Street Light', 'supplier' => 'PT Cahaya Nusantara', 'type' => 'Street Light', 'watt' => 150, 'kelvin' => 4000, 'color' => 'Netral', 'buy' => 540000, 'sell' => 690000, 'stock' => 24, 'min' => 4],
            ['sku' => 'SL-502', 'name' => 'Street Light LED 100W', 'brand' => 'Osram', 'category' => 'Street Light', 'supplier' => 'Lumina Trading', 'type' => 'Street Light', 'watt' => 100, 'kelvin' => 5000, 'color' => 'Putih Netral', 'buy' => 380000, 'sell' => 490000, 'stock' => 32, 'min' => 5],
            ['sku' => 'IL-701', 'name' => 'Industrial Highbay LED 150W', 'brand' => 'Osram', 'category' => 'Industrial Light', 'supplier' => 'PT Cahaya Nusantara', 'type' => 'Industrial', 'watt' => 150, 'kelvin' => 5000, 'color' => 'Putih Netral', 'buy' => 680000, 'sell' => 850000, 'stock' => 18, 'min' => 4],
            ['sku' => 'DC-601', 'name' => 'Lampu Hias LED Decor 6W', 'brand' => 'Lumina', 'category' => 'Decorative Light', 'supplier' => 'Lumina Trading', 'type' => 'Decorative', 'watt' => 6, 'kelvin' => 2700, 'color' => 'Warm White', 'buy' => 45000, 'sell' => 65000, 'stock' => 40, 'min' => 6],
            ['sku' => 'DC-602', 'name' => 'Lampu Hias LED Decor 12W', 'brand' => 'Lumina', 'category' => 'Decorative Light', 'supplier' => 'CV Sinar Abadi', 'type' => 'Decorative', 'watt' => 12, 'kelvin' => 2700, 'color' => 'Warm White', 'buy' => 68000, 'sell' => 92000, 'stock' => 65, 'min' => 8],
        ];

        foreach ($lamps as $item) {
            $existingLamp = Lamp::where('sku', $item['sku'])->first();
            $previousStock = (int) ($existingLamp->stock ?? 0);

            $lamp = Lamp::updateOrCreate(
                ['sku' => $item['sku']],
                [
                    'name' => $item['name'],
                    'brand' => $item['brand'],
                    'category_id' => $categories[$item['category']],
                    'supplier_id' => $suppliers[$item['supplier']],
                    'lamp_type' => $item['type'],
                    'watt' => $item['watt'],
                    'light_color' => $item['color'],
                    'kelvin' => $item['kelvin'],
                    'purchase_price' => $item['buy'],
                    'selling_price' => $item['sell'],
                    'stock' => $item['stock'],
                    'minimum_stock' => $item['min'],
                    'unit' => 'pcs',
                    'description' => $item['name'].' - produk pencahayaan hemat energi Lumina.',
                ]
            );

            $adminId = User::where('username', 'admin')->value('id');

            if ($existingLamp === null) {
                if (! $lamp->stockTransactions()->exists()) {
                    StockTransaction::create([
                        'lamp_id' => $lamp->id,
                        'user_id' => $adminId,
                        'type' => 'in',
                        'quantity' => (int) $lamp->stock,
                        'stock_before' => 0,
                        'stock_after' => (int) $lamp->stock,
                        'description' => 'Stok awal seeder',
                        'transaction_date' => now()->subDays(7),
                    ]);
                }

                continue;
            }

            $newStock = (int) $lamp->stock;

            if ($newStock > $previousStock) {
                StockTransaction::create([
                    'lamp_id' => $lamp->id,
                    'user_id' => $adminId,
                    'type' => 'in',
                    'quantity' => $newStock - $previousStock,
                    'stock_before' => $previousStock,
                    'stock_after' => $newStock,
                    'description' => 'Penambahan stok seeder',
                    'transaction_date' => now(),
                ]);
            }
        }

        $this->seedDemoSales();
    }

    private function seedDemoSales(): void
    {
        $cashier = User::where('username', 'kasir')->first() ?? User::first();
        if (! $cashier) {
            return;
        }

        $demos = [
            ['invoice' => 'INV-DEMO-0001', 'days_ago' => 1, 'customer' => 'Toko Bangunan A', 'items' => [['LED-001', 3], ['DL-101', 2]]],
            ['invoice' => 'INV-DEMO-0002', 'days_ago' => 3, 'customer' => 'PT Maju Jaya', 'items' => [['PL-201', 2], ['ST-301', 1]]],
            ['invoice' => 'INV-DEMO-0003', 'days_ago' => 6, 'customer' => null, 'items' => [['LED-002', 5], ['FL-401', 1]]],
        ];

        foreach ($demos as $demo) {
            if (Sale::where('invoice_number', $demo['invoice'])->exists()) {
                continue;
            }

            DB::transaction(function () use ($demo, $cashier) {
                $subtotal = 0;
                $lines = [];

                foreach ($demo['items'] as [$sku, $quantity]) {
                    $lamp = Lamp::where('sku', $sku)->firstOrFail();
                    $lineSubtotal = $lamp->selling_price * $quantity;
                    $subtotal += $lineSubtotal;
                    $lines[] = ['lamp' => $lamp, 'quantity' => $quantity, 'subtotal' => $lineSubtotal];
                }

                $saleDate = now()->subDays($demo['days_ago']);
                $sale = Sale::create([
                    'invoice_number' => $demo['invoice'],
                    'user_id' => $cashier->id,
                    'sale_date' => $saleDate,
                    'customer_name' => $demo['customer'],
                    'subtotal' => $subtotal,
                    'discount' => 0,
                    'total' => $subtotal,
                    'payment' => $subtotal,
                    'change' => 0,
                    'status' => 'completed',
                ]);

                foreach ($lines as $line) {
                    SaleDetail::create([
                        'sale_id' => $sale->id,
                        'lamp_id' => $line['lamp']->id,
                        'quantity' => $line['quantity'],
                        'price' => $line['lamp']->selling_price,
                        'subtotal' => $line['subtotal'],
                    ]);

                    $before = $line['lamp']->stock;
                    $after = max(0, $before - $line['quantity']);
                    $line['lamp']->update(['stock' => $after]);

                    StockTransaction::create([
                        'lamp_id' => $line['lamp']->id,
                        'user_id' => $cashier->id,
                        'type' => 'sale',
                        'quantity' => $line['quantity'],
                        'stock_before' => $before,
                        'stock_after' => $after,
                        'description' => 'Penjualan '.$sale->invoice_number,
                        'transaction_date' => $saleDate,
                    ]);
                }
            });
        }
    }
}
