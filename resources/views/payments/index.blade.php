@extends('layouts.admin')
@section('title', 'Riwayat Transaksi')

@section('content')
@php
    $badgeClass = fn (string $status) => match ($status) {
        'success' => 'text-bg-success',
        'failed' => 'text-bg-danger',
        'expired' => 'text-bg-secondary',
        default => 'text-bg-warning',
    };
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0">Riwayat Transaksi</h3>
        <small class="text-secondary">Seluruh pembayaran tersimpan di database dan diverifikasi dari server</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('payments.report') }}" class="btn btn-outline-primary">Laporan</a>
        <a href="{{ route('payments.checkout') }}" class="btn btn-primary">Checkout Baru</a>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-md-4 col-xl-2"><div class="card shadow-sm p-3"><small class="text-secondary">Semua</small><h4 class="mb-0">{{ $stats['all'] }}</h4></div></div>
    <div class="col-6 col-md-4 col-xl-2"><div class="card shadow-sm p-3"><small class="text-secondary">Menunggu</small><h4 class="mb-0 text-warning">{{ $stats['pending'] }}</h4></div></div>
    <div class="col-6 col-md-4 col-xl-2"><div class="card shadow-sm p-3"><small class="text-secondary">Berhasil</small><h4 class="mb-0 text-success">{{ $stats['success'] }}</h4></div></div>
    <div class="col-6 col-md-4 col-xl-2"><div class="card shadow-sm p-3"><small class="text-secondary">Gagal</small><h4 class="mb-0 text-danger">{{ $stats['failed'] }}</h4></div></div>
    <div class="col-6 col-md-4 col-xl-2"><div class="card shadow-sm p-3"><small class="text-secondary">Kedaluwarsa</small><h4 class="mb-0">{{ $stats['expired'] }}</h4></div></div>
    <div class="col-6 col-md-4 col-xl-2"><div class="card shadow-sm p-3"><small class="text-secondary">Total Diterima</small><h6 class="mb-0">Rp {{ number_format($stats['success_amount'], 0, ',', '.') }}</h6></div></div>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('payments.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label mb-1">Cari</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="ID pembayaran, invoice, pelanggan...">
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    @foreach(['pending' => 'Menunggu', 'success' => 'Berhasil', 'failed' => 'Gagal', 'expired' => 'Kedaluwarsa'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1">Metode</label>
                <select name="method" class="form-select">
                    <option value="">Semua</option>
                    @foreach($methods as $value => $method)
                        <option value="{{ $value }}" @selected(request('method') === $value)>{{ $method['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><label class="form-label mb-1">Dari</label><input type="date" name="from" class="form-control" value="{{ request('from') }}"></div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Cari</button></div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Tanggal</th><th>ID Transaksi</th><th>Pelanggan</th><th>Metode</th><th>Nominal</th><th>Status</th><th>Gateway</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                    <tr>
                        <td>{{ $payment->created_at->format('d/m/Y H:i') }}</td>
                        <td><strong>{{ $payment->payment_number }}</strong><br><small class="text-secondary">{{ $payment->sale->invoice_number ?? '-' }}</small></td>
                        <td>{{ $payment->sale->customer_name ?: 'Umum' }}</td>
                        <td>{{ $payment->methodLabel() }}@if($payment->provider) <br><small class="text-secondary">{{ strtoupper($payment->provider) }}</small>@endif</td>
                        <td>Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $badgeClass($payment->status) }}">{{ $payment->statusLabel() }}</span></td>
                        <td>{{ $payment->gatewayLabel() }}</td>
                        <td class="text-end"><a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-4 text-secondary">Belum ada transaksi pembayaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $payments->links() }}</div>
</div>
@endsection
