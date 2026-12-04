<?php

namespace Tests\Feature;

use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportStatisticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_laporan_menampilkan_invoice_pending_saat_belum_ada_transaksi_selesai(): void
    {
        $this->travelTo('2026-11-27 10:00:00');

        $user = User::factory()->create([
            'name' => 'Admin',
            'username' => 'admin',
            'role' => 'admin',
        ]);

        Sale::create([
            'invoice_number' => 'INV-LAP-PENDING',
            'user_id' => $user->id,
            'sale_date' => now(),
            'customer_name' => 'Pelanggan Pending',
            'subtotal' => 75000,
            'discount' => 0,
            'total' => 75000,
            'payment' => 0,
            'change' => 0,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->get(route('reports.index'));

        $response->assertOk()
            ->assertSee('INV-LAP-PENDING')
            ->assertSee('Belum ada transaksi selesai pada periode ini', false)
            ->assertSee('Transaksi Menunggu Pembayaran')
            ->assertSee('Laporan Stok')
            ->assertViewHas('sales', fn ($sales) => $sales->isEmpty())
            ->assertViewHas('pendingSales', fn ($pendingSales) => $pendingSales->count() === 1)
            ->assertViewHas('completedCount', 0)
            ->assertViewHas('completedRevenue', 0.0)
            ->assertViewHas('pendingCount', 1)
            ->assertViewHas('pendingAmount', 75000.0);
    }

    public function test_laporan_memisahkan_transaksi_selesai_dan_pending(): void
    {
        $this->travelTo('2026-11-27 10:00:00');

        $user = User::factory()->create([
            'name' => 'Admin',
            'username' => 'admin',
            'role' => 'admin',
        ]);

        Sale::create([
            'invoice_number' => 'INV-LAP-SELESAI',
            'user_id' => $user->id,
            'sale_date' => now(),
            'customer_name' => 'Pelanggan Selesai',
            'subtotal' => 150000,
            'discount' => 0,
            'total' => 150000,
            'payment' => 150000,
            'change' => 0,
            'status' => 'completed',
        ]);

        Sale::create([
            'invoice_number' => 'INV-LAP-PENDING-2',
            'user_id' => $user->id,
            'sale_date' => now(),
            'customer_name' => 'Pelanggan Pending',
            'subtotal' => 75000,
            'discount' => 0,
            'total' => 75000,
            'payment' => 0,
            'change' => 0,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->get(route('reports.index'));

        $response->assertOk()
            ->assertSee('INV-LAP-SELESAI')
            ->assertSee('INV-LAP-PENDING-2')
            ->assertDontSee('Belum ada transaksi selesai pada periode ini', false)
            ->assertViewHas('completedCount', 1)
            ->assertViewHas('completedRevenue', 150000.0)
            ->assertViewHas('pendingCount', 1)
            ->assertViewHas('pendingAmount', 75000.0)
            ->assertViewHas('sales', fn ($sales) => $sales->count() === 1)
            ->assertViewHas('pendingSales', fn ($pendingSales) => $pendingSales->count() === 1);
    }
}
