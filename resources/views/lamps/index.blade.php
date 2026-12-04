@extends('layouts.admin')
@section('title', 'Master Data Lampu - LUMINA')
@section('content')
<div class="lumina-page-header">
    <div>
        <span class="lumina-eyebrow">Master Data</span>
        <h3 class="lumina-page-title">Master Data Lampu</h3>
        <p class="lumina-page-subtitle">
            {{ $totalLamp }} produk · {{ $totalKategori }} kategori · {{ $totalMerk }} merk
            @if($lowStockCount > 0) · <span class="text-danger">{{ $lowStockCount }} stok menipis</span>@endif
        </p>
    </div>
    <div class="lumina-actions">
        <a href="{{ route('lamp.create') }}" class="btn btn-primary">Tambah Lampu</a>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('lamps.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label mb-1">Cari</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="SKU, nama, merk, warna...">
            </div>
            <div class="col-md-3">
                <label class="form-label mb-1">Kategori</label>
                <select name="category_id" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label mb-1">Supplier</label>
                <select name="supplier_id" class="form-select">
                    <option value="">Semua Supplier</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" @selected(request('supplier_id') == $supplier->id)>{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="low_stock" value="1" id="lowStockFilter" @checked(request('low_stock'))>
                    <label class="form-check-label" for="lowStockFilter">Stok menipis</label>
                </div>
                <button class="btn btn-primary w-100" type="submit">Cari</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Nama</th>
                    <th>Merk</th>
                    <th>Kategori</th>
                    <th>Spesifikasi</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lamps as $lamp)
                    <tr>
                        <td><span class="fw-semibold">{{ $lamp->sku }}</span></td>
                        <td>{{ $lamp->name }}</td>
                        <td>{{ $lamp->brand }}</td>
                        <td>{{ $lamp->category->name ?? '-' }}</td>
                        <td>
                            <div class="lumina-specs">
                                @if($lamp->watt)
                                    <span class="lumina-spec">{{ $lamp->watt }} W</span>
                                @endif
                                @if($lamp->kelvin)
                                    <span class="lumina-spec">{{ number_format($lamp->kelvin, 0, ',', '.') }} K</span>
                                @endif
                                @if(! $lamp->watt && ! $lamp->kelvin)
                                    <span class="text-secondary">{{ $lamp->light_specification ?: '-' }}</span>
                                @endif
                            </div>
                            @if($lamp->light_color)
                                <div class="small text-secondary mt-1">{{ $lamp->light_color }}</div>
                            @endif
                        </td>
                        <td>Rp {{ number_format($lamp->selling_price, 0, ',', '.') }}</td>
                        <td>{{ $lamp->stock }} {{ $lamp->unit }}</td>
                        <td>
                            <span class="lumina-stock {{ $lamp->is_low_stock ? 'is-low' : 'is-safe' }}">
                                <span class="lumina-stock-dot"></span>
                                {{ $lamp->is_low_stock ? 'Stok Menipis' : 'Aman' }}
                            </span>
                        </td>
                        <td>
                            <div class="lumina-actions-cell">
                                <a href="{{ route('lamp.show', $lamp) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                <a href="{{ route('lamp.edit', $lamp) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('lamp.destroy', $lamp) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus lampu ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center py-4 text-secondary">Belum ada data lampu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $lamps->links() }}</div>
</div>
@endsection
