<?php

namespace Tests\Feature;

use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardStatisticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_menampilkan_statistik_pending_saat_penjualan_belum_selesai(): void
    {
        $this->travelTo('2026-11-27 10:00:00');

        $user = User::factory()->create([
            'name' => 'Admin',
            'username' => 'admin',
            'role' => 'admin',
        ]);

        Sale::create([
            'invoice_number' => 'INV-STAT-PENDING',
            'user_id' => $user->id,
            'sale_date' => now(),
            'customer_name' => 'Pelanggan Uji',
            'subtotal' => 75000,
            'discount' => 0,
            'total' => 75000,
            'payment' => 0,
            'change' => 0,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('1 menunggu verifikasi')
            ->assertSee('Rp 75.000 menunggu verifikasi')
            ->assertSee('Belum ada penjualan selesai', false)
            ->assertSee('salesChartFallback', false)
            ->assertViewHas('todaySales', 0)
            ->assertViewHas('todayRevenue', 0.0)
            ->assertViewHas('todayPendingCount', 1)
            ->assertViewHas('todayPendingAmount', 75000.0)
            ->assertViewHas('pendingSalesCount', 1)
            ->assertViewHas('pendingSalesAmount', 75000.0)
            ->assertViewHas('completedSalesThisYear', 0.0)
            ->assertViewHas('pendingMonthlySales', fn ($monthly) => $monthly->get(11) === 75000.0);
    }

    public function test_dashboard_memisahkan_penjualan_selesai_dan_yang_menunggu_pembayaran(): void
    {
        $this->travelTo('2026-11-27 10:00:00');

        $user = User::factory()->create([
            'name' => 'Admin',
            'username' => 'admin',
            'role' => 'admin',
        ]);

        Sale::create([
            'invoice_number' => 'INV-STAT-SELESAI',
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
            'invoice_number' => 'INV-STAT-PENDING-2',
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

        $response = $this->actingAs($user)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertDontSee('Belum ada penjualan selesai', false)
            ->assertViewHas('todaySales', 1)
            ->assertViewHas('todayRevenue', 150000.0)
            ->assertViewHas('todayPendingCount', 1)
            ->assertViewHas('todayPendingAmount', 75000.0)
            ->assertViewHas('completedSalesThisYear', 150000.0)
            ->assertViewHas('monthlySales', fn ($monthly) => $monthly->get(11) === 150000.0)
            ->assertViewHas('pendingMonthlySales', fn ($monthly) => $monthly->get(11) === 75000.0);
    }
}
