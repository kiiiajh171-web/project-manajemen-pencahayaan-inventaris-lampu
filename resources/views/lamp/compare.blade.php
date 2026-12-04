<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perbandingan Lampu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7fb; }
        .sidebar { position: fixed; inset: 0 auto 0 0; width: 248px; background: #102f55; color: white; padding: 24px 16px; }
        .brand { color: white; text-decoration: none; font-size: 22px; font-weight: 800; }
        .brand span { color: #ffc83d; }
        .sidebar-nav { margin-top: 32px; }
        .sidebar-link { display: block; color: #dbe7f3; text-decoration: none; padding: 11px 12px; border-radius: 8px; margin-bottom: 6px; }
        .sidebar-link:hover, .sidebar-link.active { background: #1a456f; color: white; }
        .main-content { margin-left: 248px; }
        .compare-card { border: 0; border-radius: 12px; }
        @media (max-width: 767px) {
            .sidebar { position: static; width: 100%; }
            .sidebar-nav { display: flex; flex-wrap: wrap; gap: 4px; margin-top: 16px; }
            .sidebar-link { width: auto; margin: 0; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>
@auth
<aside class="sidebar">
    <a class="brand" href="{{ route('admin.dashboard') }}">LUMINA<span>.</span></a>
    <nav class="sidebar-nav">
        <a class="sidebar-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a class="sidebar-link" href="{{ route('lamps.index') }}">Data Lampu</a>
        <a class="sidebar-link" href="{{ route('lamp.create') }}">Tambah Lampu</a>
        <a class="sidebar-link active" href="{{ route('lamp.compare') }}">Perbandingan</a>
    </nav>
</aside>
@endauth

<main class="{{ auth()->check() ? 'main-content' : '' }}">
<div class="container-fluid px-4 py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="mb-1">Perbandingan Lampu</h2>
            <p class="text-secondary mb-0">Bandingkan spesifikasi produk lampu</p>
        </div>
        <a href="{{ route('lamps.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    @if($lamp->count() < 2)
        <div class="card compare-card shadow-sm p-4">
            <div class="alert alert-warning mb-0">
                Pilih minimal 2 produk lampu untuk dibandingkan.
            </div>
        </div>
    @elseif($lamp->count() > 3)
        <div class="card compare-card shadow-sm p-4">
            <div class="alert alert-warning mb-0">
                Maksimal 3 produk lampu dapat dibandingkan.
            </div>
        </div>
    @else
        <div class="card compare-card shadow-sm">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0 bg-white">
                    <thead class="table-dark">
                        <tr>
                            <th>Spesifikasi</th>
                            @foreach($lamp as $item)
                                <th>{{ $item->name }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach([
                            'brand' => 'Merek',
                            'lamp_type' => 'Jenis Lampu',
                            'watt' => 'Watt',
                            'light_color' => 'Warna Cahaya',
                            'purchase_price' => 'Harga Beli',
                            'selling_price' => 'Harga Jual',
                            'stock' => 'Stok',
                            'minimum_stock' => 'Stok Minimum',
                            'unit' => 'Satuan',
                            'description' => 'Deskripsi'
                        ] as $field => $label)
                            <tr>
                                <th>{{ $label }}</th>
                                @foreach($lamp as $item)
                                    <td>
                                        @if(in_array($field, ['purchase_price', 'selling_price']))
                                            Rp {{ number_format((float) ($item->$field ?? 0), 0, ',', '.') }}
                                        @elseif($field === 'stock')
                                            {{ $item->$field }} {{ $item->unit }}
                                        @else
                                            {{ $item->$field ?? '-' }}
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
</main>
</body>
</html>
