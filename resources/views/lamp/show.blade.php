@extends('layouts.admin')
@section('title', 'Detail Lampu')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0">Detail Lampu</h3>
        <small class="text-secondary">{{ $lamp->sku }}</small>
    </div>
    <div>
        <a href="{{ route('lamps.index') }}" class="btn btn-secondary">Kembali</a>
        <a href="{{ route('lamp.edit', $lamp) }}" class="btn btn-primary">Edit Produk</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card shadow-sm p-3">
            @if($lamp->photo)
                <img src="{{ asset('storage/'.$lamp->photo) }}" alt="{{ $lamp->name }}" class="img-fluid rounded">
            @else
                <div class="bg-light rounded d-grid place-items-center" style="min-height:220px;">Foto tidak tersedia</div>
            @endif
        </div>
    </div>
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="mb-1">{{ $lamp->name }}</h4>
                <p class="text-secondary mb-3">{{ $lamp->description ?: 'Tidak ada deskripsi.' }}</p>
                <div class="row">
                    <div class="col-md-6"><strong>SKU:</strong> {{ $lamp->sku }}</div>
                    <div class="col-md-6"><strong>Merk:</strong> {{ $lamp->brand }}</div>
                    <div class="col-md-6"><strong>Kategori:</strong> {{ $lamp->category->name ?? '-' }}</div>
                    <div class="col-md-6"><strong>Supplier:</strong> {{ $lamp->supplier->name ?? '-' }}</div>
                    <div class="col-md-6"><strong>Jenis:</strong> {{ $lamp->lamp_type ?: '-' }}</div>
                    <div class="col-md-6"><strong>Daya:</strong> {{ $lamp->watt }} Watt</div>
                    <div class="col-md-6"><strong>Warna Cahaya:</strong> {{ $lamp->light_color ?: '-' }}</div>
                    <div class="col-md-6"><strong>Suhu Warna:</strong> {{ $lamp->kelvin ? $lamp->kelvin.' K' : '-' }}</div>
                    <div class="col-md-6"><strong>Harga Beli:</strong> Rp {{ number_format($lamp->purchase_price, 0, ',', '.') }}</div>
                    <div class="col-md-6"><strong>Harga Jual:</strong> Rp {{ number_format($lamp->selling_price, 0, ',', '.') }}</div>
                    <div class="col-md-6"><strong>Stok:</strong> {{ $lamp->stock }} {{ $lamp->unit }}</div>
                    <div class="col-md-6"><strong>Stok Minimum:</strong> {{ $lamp->minimum_stock }} {{ $lamp->unit }}</div>
                </div>
                <div class="mt-3">
                    @if($lamp->is_low_stock)
                        <span class="badge text-bg-danger">Stok Menipis</span>
                    @else
                        <span class="badge text-bg-success">Stok Aman</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm mt-3">
    <div class="card-body">
        <h5 class="mb-3">Riwayat Stok Terbaru</h5>
        <div class="table-responsive">
            <table class="table table-sm mb-0">
                <thead><tr><th>Tanggal</th><th>Jenis</th><th>Jumlah</th><th>Stok Sebelum</th><th>Stok Sesudah</th><th>Keterangan</th></tr></thead>
                <tbody>
                    @forelse($recentTransactions as $transaction)
                        <tr>
                            <td>{{ $transaction->transaction_date?->format('d/m/Y H:i') }}</td>
                            <td>{{ strtoupper($transaction->type) }}</td>
                            <td>{{ $transaction->quantity }}</td>
                            <td>{{ $transaction->stock_before }}</td>
                            <td>{{ $transaction->stock_after }}</td>
                            <td>{{ $transaction->description ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary">Belum ada riwayat stok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
