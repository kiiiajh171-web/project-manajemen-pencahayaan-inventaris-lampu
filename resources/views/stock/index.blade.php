@extends('layouts.admin')
@section('title', 'Stok Gudang')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0">Stok Gudang</h3>
        <small class="text-secondary">Kelola stok masuk, stok keluar, dan penyesuaian</small>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#stockModal">Tambah Transaksi</button>
</div>

<div class="row g-3">
    <div class="col-lg-5 d-flex">
        <div class="card shadow-sm w-100">
            <div class="card-body d-flex flex-column">
                <h5>Persediaan Produk</h5>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead><tr><th>Produk</th><th>Stok</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($lamps as $lamp)
                                <tr>
                                    <td>{{ $lamp->name }}</td>
                                    <td>{{ $lamp->stock }} {{ $lamp->unit }}</td>
                                    <td>
                                        @if($lamp->is_low_stock)
                                            <span class="badge text-bg-danger">Menipis</span>
                                        @else
                                            <span class="badge text-bg-success">Aman</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center">Belum ada lampu.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($lamps->hasPages())
                    <div class="mt-3">{{ $lamps->links() }}</div>
                @endif

                <div class="mt-auto pt-3 border-top small text-secondary d-flex justify-content-between gap-3">
                    <span>Total produk: {{ $allLamps->count() }}</span>
                    <span>Total stok: {{ number_format($allLamps->sum('stock'), 0, ',', '.') }} {{ $allLamps->first()->unit ?? 'pcs' }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Riwayat Stok</h5>
                    <span class="badge text-bg-secondary">{{ $lowStockLamps->count() }} produk menipis</span>
                </div>

                <form method="GET" action="{{ route('stock.index') }}" class="row g-2 mb-3">
                    <div class="col-md-4">
                        <select name="lamp_id" class="form-select form-select-sm">
                            <option value="">Semua Produk</option>
                            @foreach($allLamps as $lamp)
                                <option value="{{ $lamp->id }}" @selected(request('lamp_id') == $lamp->id)>{{ $lamp->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="type" class="form-select form-select-sm">
                            <option value="">Semua Jenis</option>
                            <option value="in" @selected(request('type') === 'in')>Masuk</option>
                            <option value="out" @selected(request('type') === 'out')>Keluar</option>
                            <option value="adjustment" @selected(request('type') === 'adjustment')>Penyesuaian</option>
                            <option value="sale" @selected(request('type') === 'sale')>Penjualan</option>
                        </select>
                    </div>
                    <div class="col-md-2"><input type="date" name="from" class="form-control form-control-sm" value="{{ request('from') }}"></div>
                    <div class="col-md-2"><input type="date" name="to" class="form-control form-control-sm" value="{{ request('to') }}"></div>
                    <div class="col-md-1"><button class="btn btn-sm btn-outline-primary w-100">Cari</button></div>
                </form>

                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead><tr><th>Tanggal</th><th>Produk</th><th>Jenis</th><th>Jumlah</th><th>Stok</th></tr></thead>
                        <tbody>
                            @forelse($transactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->transaction_date?->format('d/m/Y H:i') }}</td>
                                    <td>{{ $transaction->lamp->name ?? '-' }}</td>
                                    <td>{{ strtoupper($transaction->type) }}</td>
                                    <td>{{ $transaction->quantity }}</td>
                                    <td>{{ $transaction->stock_before }} → {{ $transaction->stock_after }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center py-4 text-secondary">Belum ada riwayat stok.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($transactions->hasPages())
                    <div class="mt-3">{{ $transactions->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="stockModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="{{ route('stock.store') }}">
            @csrf
            <div class="modal-header"><h5 class="modal-title">Transaksi Stok</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <label class="form-label">Lampu</label>
                <select name="lamp_id" class="form-select mb-2" required>
                    <option value="">Pilih Lampu</option>
                    @foreach($allLamps as $lamp)
                        <option value="{{ $lamp->id }}" @selected(old('lamp_id') == $lamp->id)>{{ $lamp->name }} (stok {{ $lamp->stock }})</option>
                    @endforeach
                </select>

                <label class="form-label">Jenis</label>
                <select name="type" id="stockType" class="form-select mb-2" required>
                    <option value="in" @selected(old('type') === 'in')>Stok Masuk</option>
                    <option value="out" @selected(old('type') === 'out')>Stok Keluar</option>
                    <option value="adjustment" @selected(old('type') === 'adjustment')>Penyesuaian (set stok akhir)</option>
                </select>

                <div id="quantityGroup">
                    <label class="form-label">Jumlah</label>
                    <input type="number" min="1" name="quantity" class="form-control mb-2" value="{{ old('quantity', 1) }}" required>
                </div>
                <div id="newStockGroup" class="d-none">
                    <label class="form-label">Stok Akhir</label>
                    <input type="number" min="0" name="new_stock" class="form-control mb-2" value="{{ old('new_stock', 0) }}">
                </div>

                <label class="form-label">Tanggal</label>
                <input type="datetime-local" name="transaction_date" class="form-control mb-2" value="{{ old('transaction_date', now()->format('Y-m-d\TH:i')) }}" required>
                <label class="form-label">Keterangan</label>
                <textarea name="description" class="form-control">{{ old('description') }}</textarea>
            </div>
            <div class="modal-footer"><button class="btn btn-primary">Simpan</button></div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        const stockType = document.getElementById('stockType');
        const quantityGroup = document.getElementById('quantityGroup');
        const newStockGroup = document.getElementById('newStockGroup');

        function toggleStockFields() {
            const isAdjustment = stockType.value === 'adjustment';
            quantityGroup.classList.toggle('d-none', isAdjustment);
            newStockGroup.classList.toggle('d-none', ! isAdjustment);
            quantityGroup.querySelector('input').required = ! isAdjustment;
            newStockGroup.querySelector('input').required = isAdjustment;
        }

        stockType.addEventListener('change', toggleStockFields);
        toggleStockFields();
    </script>
@endpush
