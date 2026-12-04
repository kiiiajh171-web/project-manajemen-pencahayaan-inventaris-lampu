@extends('layouts.admin')
@section('title', 'Dashboard - LUMINA')

@section('content')
    <div class="lumina-page-header">
        <div>
            <span class="lumina-eyebrow">Ruang Kerja</span>
            <h2 class="lumina-page-title">Dashboard</h2>
            <p class="lumina-page-subtitle">Ringkasan katalog, stok, penjualan, dan pembayaran Lumina secara real-time.</p>
        </div>
        <div class="lumina-actions">
            <a href="{{ route('payments.checkout') }}" class="btn btn-outline-primary">Checkout</a>
            <a href="{{ route('lamp.create') }}" class="btn btn-primary">Tambah Lampu</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card p-3 h-100">
                <div class="lumina-metric">
                    <div>
                        <div class="lumina-metric-label">Jenis Lampu</div>
                        <div class="lumina-metric-value">{{ $totalKategori }}</div>
                    </div>
                    <span class="lumina-metric-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h6v6H4zM14 6h6v6h-6zM4 15h6v4H4zM14 15h6v4h-6z"/></svg>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card p-3 h-100">
                <div class="lumina-metric">
                    <div>
                        <div class="lumina-metric-label">Produk Lampu</div>
                        <div class="lumina-metric-value">{{ $totalLamp }}</div>
                    </div>
                    <span class="lumina-metric-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6M10 22h4M12 2a7 7 0 0 0-4 12.7V17h8v-2.3A7 7 0 0 0 12 2Z"/></svg>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card p-3 h-100">
                <div class="lumina-metric">
                    <div>
                        <div class="lumina-metric-label">Total Stok</div>
                        <div class="lumina-metric-value">{{ number_format($totalStock, 0, ',', '.') }}</div>
                    </div>
                    <span class="lumina-metric-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7h18v13H3zM3 7l2-4h14l2 4M9 11h6"/></svg>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card p-3 h-100">
                <div class="lumina-metric">
                    <div>
                        <div class="lumina-metric-label">Penjualan Hari Ini</div>
                        <div class="lumina-metric-value">{{ $todaySales }}</div>
                        @if($todayPendingCount > 0)
                            <div class="small text-warning mt-1">{{ $todayPendingCount }} menunggu verifikasi</div>
                        @endif
                    </div>
                    <span class="lumina-metric-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18v15H3zM3 10h18M8 3v4M16 3v4"/></svg>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card p-3 h-100">
                <div class="lumina-metric">
                    <div>
                        <div class="lumina-metric-label">Pendapatan Hari Ini</div>
                        <div class="lumina-metric-value" style="font-size: 21px;">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
                        @if($todayPendingAmount > 0)
                            <div class="small text-warning mt-1">Rp {{ number_format($todayPendingAmount, 0, ',', '.') }} menunggu verifikasi</div>
                        @endif
                    </div>
                    <span class="lumina-metric-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 6H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card p-3 h-100">
                <div class="lumina-metric">
                    <div>
                        <div class="lumina-metric-label">Supplier</div>
                        <div class="lumina-metric-value">{{ $totalSupplier }}</div>
                    </div>
                    <span class="lumina-metric-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9h18l-1.5-5h-15L3 9ZM5 9v11h14V9M9 13h6"/></svg>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card p-3 h-100">
                <div class="lumina-metric">
                    <div>
                        <div class="lumina-metric-label">Pembayaran Pending</div>
                        <div class="lumina-metric-value text-warning">{{ $pendingPayments }}</div>
                        @if($pendingSalesCount > 0)
                            <div class="small text-secondary mt-1">{{ $pendingSalesCount }} invoice · Rp {{ number_format($pendingSalesAmount, 0, ',', '.') }}</div>
                        @endif
                    </div>
                    <span class="lumina-metric-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card p-3 h-100">
                <div class="lumina-metric">
                    <div>
                        <div class="lumina-metric-label">Diterima Hari Ini</div>
                        <div class="lumina-metric-value" style="font-size: 21px;">Rp {{ number_format($paidTodayAmount, 0, ',', '.') }}</div>
                    </div>
                    <span class="lumina-metric-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"/></svg>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card p-3 h-100">
                <h5 class="mb-1">Penjualan Bulanan <small class="text-secondary">({{ now()->year }})</small></h5>
                @if($completedSalesThisYear === 0.0 && $pendingSalesAmount > 0)
                    <p class="small text-secondary mb-2">
                        Belum ada penjualan selesai tahun ini. Garis putus-putus menampilkan transaksi yang menunggu pembayaran.
                    </p>
                @endif
                <canvas id="salesChart" height="130"></canvas>
                <div id="salesChartFallback" class="d-none mt-3">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Bulan</th>
                                    <th class="text-end">Selesai</th>
                                    <th class="text-end">Menunggu Pembayaran</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($monthlyLabels as $month => $label)
                                    <tr>
                                        <td>{{ $label }}</td>
                                        <td class="text-end">Rp {{ number_format($monthlySales->get($month, 0), 0, ',', '.') }}</td>
                                        <td class="text-end">Rp {{ number_format($pendingMonthlySales->get($month, 0), 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Stok Menipis</h5>
                    <span class="badge text-bg-warning">{{ $lowStockCount }} produk</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <tbody>
                            @forelse($lowStock as $lamp)
                                <tr>
                                    <td>{{ $lamp->name }}</td>
                                    <td class="text-end"><span class="badge text-bg-warning">{{ $lamp->stock }} {{ $lamp->unit }}</span></td>
                                </tr>
                            @empty
                                <tr><td class="text-secondary">Tidak ada stok menipis.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <a href="{{ route('stock.index') }}" class="btn btn-sm btn-outline-primary mt-3">Kelola Stok Gudang</a>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h5>Produk Terbaru</h5>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead><tr><th>Nama</th><th>Kategori</th><th>Stok</th><th>Harga</th></tr></thead>
                            <tbody>
                                @forelse($lampTerbaru as $lamp)
                                    <tr>
                                        <td>{{ $lamp->name }}</td>
                                        <td>{{ $lamp->category->name ?? '-' }}</td>
                                        <td>{{ $lamp->stock }} {{ $lamp->unit }}</td>
                                        <td>Rp {{ number_format($lamp->selling_price, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-secondary">Belum ada produk.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h5>Penjualan Terbaru</h5>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead><tr><th>Invoice</th><th>Pelanggan</th><th>Total</th></tr></thead>
                            <tbody>
                                @forelse($salesTerbaru as $sale)
                                    <tr>
                                        <td>{{ $sale->invoice_number }}</td>
                                        <td>{{ $sale->customer_name ?: 'Umum' }}</td>
                                        <td>Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-secondary">Belum ada penjualan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Pembayaran Terbaru</h5>
                        <a href="{{ route('payments.index') }}" class="small">Lihat semua</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead><tr><th>ID</th><th>Metode</th><th>Nominal</th><th>Status</th></tr></thead>
                            <tbody>
                                @forelse($paymentTerbaru as $payment)
                                    <tr>
                                        <td><a href="{{ route('payments.show', $payment) }}">{{ $payment->payment_number }}</a></td>
                                        <td>{{ $payment->methodLabel() }}</td>
                                        <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                        <td><span class="badge {{ $payment->isSuccessful() ? 'text-bg-success' : ($payment->isPending() ? 'text-bg-warning' : 'text-bg-danger') }}">{{ $payment->statusLabel() }}</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-secondary">Belum ada pembayaran.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const salesCanvas = document.getElementById('salesChart');
        const salesFallback = document.getElementById('salesChartFallback');

        if (salesCanvas && typeof Chart !== 'undefined') {
            new Chart(salesCanvas, {
                type: 'line',
                data: {
                    labels: @json($monthlyLabels->values()),
                    datasets: [
                        {
                            label: 'Pendapatan selesai',
                            data: @json($monthlySales->values()),
                            borderColor: '#D97706',
                            backgroundColor: 'rgba(217,119,6,.10)',
                            fill: true,
                            tension: 0.35
                        },
                        {
                            label: 'Menunggu pembayaran',
                            data: @json($pendingMonthlySales->values()),
                            borderColor: '#9CA3AF',
                            borderDash: [6, 4],
                            backgroundColor: 'transparent',
                            fill: false,
                            tension: 0.35
                        }
                    ]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: { beginAtZero: true, ticks: { callback: value => 'Rp ' + new Intl.NumberFormat('id-ID').format(value) } }
                    },
                    plugins: { legend: { display: true } }
                }
            });
        } else if (salesFallback) {
            salesFallback.classList.remove('d-none');
        }
    </script>
@endpush
