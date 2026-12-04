<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'LUMINA — Manajemen Pencahayaan')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/lumina.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    @yield('styles')
    @stack('styles')
</head>
<body>
<aside class="sidebar lumina-sidebar" id="sidebar">
    <div class="lumina-sidebar-brand">
        <x-lumina-logo size="sm" />
    </div>

    <nav class="lumina-nav-group">
        <a class="lumina-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
            <span class="lumina-nav-mark"></span>Dashboard
        </a>
    </nav>

    <nav class="lumina-nav-group">
        <a class="lumina-nav-link {{ request()->routeIs('lamps.*','lamp.*') ? 'active' : '' }}" href="{{ route('lamps.index') }}">
            <span class="lumina-nav-mark"></span>Master Data Lampu
        </a>
        <a class="lumina-nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
            <span class="lumina-nav-mark"></span>Kategori Lampu
        </a>
        <a class="lumina-nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}" href="{{ route('suppliers.index') }}">
            <span class="lumina-nav-mark"></span>Supplier
        </a>
    </nav>

    <nav class="lumina-nav-group">
        <a class="lumina-nav-link {{ request()->routeIs('stock.*') ? 'active' : '' }}" href="{{ route('stock.index') }}">
            <span class="lumina-nav-mark"></span>Stok Gudang
        </a>
        <a class="lumina-nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}" href="{{ route('sales.index') }}">
            <span class="lumina-nav-mark"></span>Penjualan
        </a>
        <a class="lumina-nav-link {{ request()->routeIs('payments.checkout','payments.store') ? 'active' : '' }}" href="{{ route('payments.checkout') }}">
            <span class="lumina-nav-mark"></span>Checkout Pembayaran
        </a>
        <a class="lumina-nav-link {{ request()->routeIs('payments.index','payments.show') ? 'active' : '' }}" href="{{ route('payments.index') }}">
            <span class="lumina-nav-mark"></span>Riwayat Pembayaran
        </a>
    </nav>

    <nav class="lumina-nav-group">
        <a class="lumina-nav-link {{ request()->routeIs('reports.index') ? 'active' : '' }}" href="{{ route('reports.index') }}">
            <span class="lumina-nav-mark"></span>Laporan Umum
        </a>
        <a class="lumina-nav-link {{ request()->routeIs('payments.report') ? 'active' : '' }}" href="{{ route('payments.report') }}">
            <span class="lumina-nav-mark"></span>Laporan Pembayaran
        </a>
        <a class="lumina-nav-link {{ request()->routeIs('reports.stock') ? 'active' : '' }}" href="{{ route('reports.stock') }}">
            <span class="lumina-nav-mark"></span>Laporan Stok
        </a>
    </nav>

    <nav class="lumina-nav-group">
        <a class="lumina-nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
            <span class="lumina-nav-mark"></span>Pengguna
        </a>
        <a class="lumina-nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.index') }}">
            <span class="lumina-nav-mark"></span>Pengaturan
        </a>
    </nav>
</aside>

<div class="main lumina-main">
    <header class="topbar lumina-topbar">
        <div class="lumina-topbar-left">
            <button class="lumina-toggle sidebar-toggle" type="button" id="sidebarToggle" aria-label="Buka atau tutup menu" aria-controls="sidebar" aria-expanded="true">☰</button>
            <x-lumina-logo :show-text="false" size="sm" />
            <span class="lumina-topbar-eyebrow d-none d-md-inline">Lighting &amp; Inventory</span>
        </div>

        @php
            $activeUserName = auth()->user()->name ?? 'Administrator';
            $notificationCount = $globalLowStockCount ?? 0;
        @endphp

        <div class="lumina-topbar-actions">
            <div class="dropdown">
                <button class="lumina-icon-button" type="button" id="notificationMenu" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Lihat notifikasi">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>
                    </svg>
                    @if($notificationCount > 0)
                        <span class="lumina-notification-badge">{{ $notificationCount }}</span>
                    @endif
                </button>
                <ul class="dropdown-menu dropdown-menu-end lumina-notification-menu" aria-labelledby="notificationMenu">
                    <li><h6 class="dropdown-header">Notifikasi</h6></li>
                    @if($notificationCount > 0)
                        <li>
                            <span class="dropdown-item-text small">
                                <strong>{{ $notificationCount }} produk</strong> berada di bawah batas stok minimum.
                            </span>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="{{ route('stock.index') }}">
                                Lihat Stok Gudang
                            </a>
                        </li>
                    @else
                        <li><span class="dropdown-item-text small text-secondary">Tidak ada notifikasi baru.</span></li>
                    @endif
                </ul>
            </div>

            <div class="dropdown">
                <button class="lumina-profile" type="button" id="profileMenu" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu profil">
                    <span class="lumina-avatar">{{ strtoupper(mb_substr($activeUserName, 0, 1)) }}</span>
                    <span class="lumina-profile-name">{{ $activeUserName }}</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <ul class="dropdown-menu dropdown-menu-end lumina-profile-menu" aria-labelledby="profileMenu">
                    <li><h6 class="dropdown-header">{{ $activeUserName }}</h6></li>
                    <li>
                        <a class="dropdown-item" href="{{ route('settings.index') }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                            Profil Saya
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item" type="submit">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3M15 3h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5"/></svg>
                                Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <main class="content lumina-content">
        <div class="lumina-alerts">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            @if(session('lowStockAlert'))
                <div class="alert alert-warning">
                    <strong>Perhatian!</strong> {{ session('lowStockAlert') }}
                </div>
            @endif

            @if(($globalLowStockCount ?? 0) > 0)
                <div class="alert alert-warning d-flex justify-content-between align-items-center gap-3 flex-wrap">
                    <div>
                        <strong>Notifikasi stok menipis:</strong>
                        {{ $globalLowStockCount }} produk di bawah batas minimum
                        @if(($globalLowStockLamps ?? collect())->isNotEmpty())
                            ({{ $globalLowStockLamps->pluck('name')->implode(', ') }}).
                        @endif
                    </div>
                    <a href="{{ route('stock.index') }}" class="btn btn-sm btn-outline-primary text-nowrap">Lihat Stok</a>
                </div>
            @endif
        </div>

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');

    const syncToggleState = () => {
        const isMobile = window.matchMedia('(max-width: 767px)').matches;
        const expanded = isMobile
            ? Boolean(sidebar?.classList.contains('open'))
            : ! document.body.classList.contains('sidebar-collapsed');

        sidebarToggle?.setAttribute('aria-expanded', String(expanded));
    };

    sidebarToggle?.addEventListener('click', () => {
        if (window.matchMedia('(max-width: 767px)').matches) {
            sidebar?.classList.toggle('open');
        } else {
            document.body.classList.toggle('sidebar-collapsed');
        }

        syncToggleState();
    });

    syncToggleState();
</script>
@yield('scripts')
@stack('scripts')
</body>
</html>
