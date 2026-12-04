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

<nav class="navbar navbar-dark">
    <div class="container">
        <x-lumina-logo :href="url('/')" :light="true" size="sm" />

        <a href="{{ route('lamp.create') }}"
           class="btn btn-warning">
            + Tambah Produk
        </a>
    </div>
</nav>

<div class="container mt-4">

    <div class="hero mb-4">
        <h1>Lighting Management System</h1>

        <p>
            Temukan, cari, dan bandingkan berbagai
            spesifikasi produk lampu.
        </p>

        <h5>Sistem Manajemen Lampu Terintegrasi</h5>
    </div>

    <div class="row mb-4">

        <div class="col-md-4 mb-3">
            <div class="card p-4 shadow-sm">
                <h6>Total Produk</h6>
                <h2>{{ $totalLamp }}</h2>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card p-4 shadow-sm">
                <h6>Total Merek</h6>
                <h2>{{ $totalMerk }}</h2>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card p-4 shadow-sm">
                <h6>Total Kategori</h6>
                <h2>{{ $totalKategori }}</h2>
            </div>
        </div>

    </div>

    <div class="card shadow-sm p-4 mb-4">

        <h4 class="mb-3">Cari Produk Lampu</h4>

        <form action="{{ route('lamp.index') }}" method="GET">

            <div class="row g-3">

                <div class="col-md-4">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari nama atau merek..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-2">
                    <select name="tipe" class="form-select">
                        <option value="">Semua Tipe</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->tipe }}"
                                {{ request('tipe') == $kategori->tipe ? 'selected' : '' }}>
                                {{ $kategori->tipe }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <input type="number"
                           name="watt"
                           class="form-control"
                           placeholder="Maks. Watt"
                           value="{{ request('watt') }}">
                </div>

                <div class="col-md-2">
                    <select name="kelvin" class="form-select">
                        <option value="">Semua Kelvin</option>
                        <option value="3000">3000K</option>
                        <option value="4000">4000K</option>
                        <option value="6500">6500K</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="fitting" class="form-select">
                        <option value="">Fitting</option>
                        <option value="E27">E27</option>
                        <option value="GU10">GU10</option>
                        <option value="MR16">MR16</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <input type="number"
                           name="harga"
                           class="form-control"
                           placeholder="Harga maksimal (Rp)"
                           value="{{ request('harga') }}">
                </div>

                <div class="col-md-4">
                    <input type="text"
                           name="merk"
                           class="form-control"
                           placeholder="Merek lampu"
                           value="{{ request('merk') }}">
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

                    @if($lamp->foto)
                        <img src="{{ asset('storage/'.$lamp->foto) }}"
                             class="card-img-top product-img">
                    @else
                        <div class="product-img d-flex justify-content-center align-items-center">
                            <h1>💡</h1>
                        </div>
                    @endif

                    <div class="card-body">

                        <h5>{{ $lamp->nama }}</h5>

                        <p class="text-muted">
                            {{ $lamp->merk }} |
                            {{ $lamp->tipe }}
                        </p>

                        <p>
                            {{ $lamp->watt }} Watt |
                            {{ $lamp->lumen }} Lumen
                        </p>

                        <p>
                            {{ $lamp->kelvin }}K |
                            {{ $lamp->fitting }}
                        </p>

                        <h5 class="price">
                            Rp {{ number_format($lamp->harga, 0, ',', '.') }}
                        </h5>

                        <a href="{{ route('lamp.show', $lamp->id) }}"
                           class="btn btn-primary btn-sm">
                            Detail
                        </a>

                        <a href="{{ route('lamp.edit', $lamp->id) }}"
                           class="btn btn-secondary btn-sm">
                            Edit
                        </a>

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
    $lamp = lamp::paginate(10);

</body>
</html>