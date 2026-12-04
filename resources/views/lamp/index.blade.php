<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Lighting Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f6fb;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #102b50;
        }

        .catalog-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 248px;
            background: #102f55;
            padding: 24px 16px;
            z-index: 1000;
        }

        .catalog-sidebar .brand {
            display: block;
            color: white;
            text-decoration: none;
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 28px;
        }

        .catalog-sidebar .brand span {
            color: #ffc83d;
        }

        .catalog-sidebar .sidebar-link {
            display: block;
            color: #dbe7f3;
            text-decoration: none;
            padding: 11px 12px;
            border-radius: 8px;
            margin-bottom: 6px;
        }

        .catalog-sidebar .sidebar-link:hover,
        .catalog-sidebar .sidebar-link.active {
            background: #1a456f;
            color: white;
        }

        .catalog-main {
            margin-left: 248px;
        }

        @media (max-width: 767px) {
            .catalog-sidebar {
                position: static;
                width: 100%;
            }

            .catalog-sidebar .brand {
                margin-bottom: 16px;
            }

            .catalog-sidebar nav {
                display: flex;
                flex-wrap: wrap;
                gap: 4px;
            }

            .catalog-sidebar .sidebar-link {
                width: auto;
                margin: 0;
            }

            .catalog-main {
                margin-left: 0;
            }
        }

        .hero {
            background: linear-gradient(120deg, #12345c, #2876b9);
            color: white;
            padding: 45px;
            border-radius: 15px;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        .product-img {
            height: 180px;
            object-fit: contain;
            padding: 15px;
            background: #f8f9fa;
        }

        .btn-primary {
            background: #1769aa;
        }

        .price {
            color: #e6a700;
            font-weight: bold;
        }
    </style>
</head>

<body>

@auth
    <aside class="catalog-sidebar">
        <a class="brand" href="{{ route('admin.dashboard') }}">LUMINA<span>.</span></a>
        <nav>
            <a class="sidebar-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a class="sidebar-link active" href="{{ route('lamps.index') }}">Data Lampu</a>
            <a class="sidebar-link" href="{{ route('lamp.create') }}">Tambah Lampu</a>
            <a class="sidebar-link" href="{{ route('lamp.compare') }}">Perbandingan</a>
        </nav>
    </aside>
@endauth

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('lamps.index') }}">
            💡 LIGHTING MANAGEMENT SYSTEM
        </a>

        @guest
            <a href="{{ route('admin.login') }}" class="btn btn-outline-light">Login Admin</a>
        @endguest
    </div>
</nav>

<div class="catalog-main">
<div class="container mt-4">

    <div class="hero mb-4">
        <h1>Lighting Management System</h1>

        <p>
            Temukan, cari, dan bandingkan berbagai
            spesifikasi produk lampu.
        </p>

        <h5>Sistem Manajemen Lampu Terintegrasi</h5>
    </div>


    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card p-4 shadow-sm h-100">
                <h5>Total Lampu</h5>
                <h2>{{ $totalLamp ?? 0 }}</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4 shadow-sm h-100">
                <h5>Total Merek</h5>
                <h2>{{ $totalMerk }}</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4 shadow-sm h-100">
                <h5>Total Kategori</h5>
                <h2>{{ $totalKategori }}</h2>
            </div>
        </div>
    </div>

    <div class="card shadow-sm p-4 mb-4">

        <h4 class="mb-3">Cari Produk Lampu</h4>

        <form action="{{ route('lamps.index') }}" method="GET">

            <div class="row g-3">

                <div class="col-md-4">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari nama atau merek..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-2">
                    <select name="category_id" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <input type="number" name="watt" class="form-control" placeholder="Maks. Watt" value="{{ request('watt') }}">
                </div>

                <div class="col-md-4">
                    <button class="btn btn-primary w-100">
                        Cari Produk
                    </button>
                </div>

            </div>

        </form>

    </div>

    <div class="d-flex justify-content-between mb-3">
        <h4>Katalog Produk Lampu</h4>
    </div>

    <form action="{{ route('lamp.compare') }}" method="GET">

        <div class="row">

            @forelse($lamp as $lamp)

            <div class="col-md-4 mb-4">

                <div class="card shadow-sm h-100">

                    @if($lamp->photo)
                        <img src="{{ asset('storage/'.$lamp->photo) }}"
                             class="card-img-top product-img" alt="{{ $lamp->name }}">
                    @else
                        <div class="product-img d-flex justify-content-center align-items-center">
                            <h1>💡</h1>
                        </div>
                    @endif

                    <div class="card-body">

                        <h5>{{ $lamp->name }}</h5>

                        <p class="text-muted">
                            {{ $lamp->brand }} | {{ $lamp->category->name ?? '-' }}
                        </p>

                        <p>
                            {{ $lamp->watt }} Watt | {{ $lamp->light_color ?: '-' }}
                        </p>

                        <p>
                            Stok: {{ $lamp->stock }} {{ $lamp->unit }}
                        </p>

                        <h5 class="price">
                            Rp {{ number_format($lamp->selling_price, 0, ',', '.') }}
                        </h5>

                        <a href="{{ route('lamp.show', $lamp->id) }}"
                           class="btn btn-primary btn-sm">
                            Detail
                        </a>

                        @auth
                            <a href="{{ route('lamp.edit', $lamp->id) }}"
                               class="btn btn-secondary btn-sm">
                                Edit
                            </a>
                        @endauth

                        <label class="mt-3">
                            <input type="checkbox"
                                   name="ids[]"
                                   value="{{ $lamp->id }}">
                            Bandingkan
                        </label>

                    </div>

                </div>

            </div>

            @empty

                <div class="col-12">
                    <div class="alert alert-warning">
                        Produk lampu belum tersedia.
                    </div>
                </div>

            @endforelse

        </div>

        <button class="btn btn-warning mb-4">
            Bandingkan Produk
        </button>

    </form>

</div>
</div>

</body>
</html>