@extends('layouts.admin')
@section('title', 'Laporan Transaksi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0">Laporan Transaksi</h3>
        <small class="text-secondary">Rekap pembayaran berdasarkan status dan metode</small>
    </div>
    <a href="{{ route('payments.index') }}" class="btn btn-secondary">Riwayat Transaksi</a>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('payments.report') }}" class="row g-2 align-items-end">
            <div class="col-md-3"><label class="form-label mb-1">Dari Tanggal</label><input type="date" name="start_date" class="form-control" value="{{ $start }}"></div>
            <div class="col-md-3"><label class="form-label mb-1">Sampai Tanggal</label><input type="date" name="end_date" class="form-control" value="{{ $end }}"></div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Tampilkan</button></div>
        </form>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="card shadow-sm p-3"><small class="text-secondary">Jumlah Transaksi</small><h3 class="mb-0">{{ $transactionCount }}</h3></div></div>
    <div class="col-md-4"><div class="card shadow-sm p-3"><small class="text-secondary">Pembayaran Berhasil</small><h3 class="mb-0 text-success">Rp {{ number_format($successAmount, 0, ',', '.') }}</h3></div></div>
    <div class="col-md-4"><div class="card shadow-sm p-3"><small class="text-secondary">Periode</small><h6 class="mb-0">{{ $start }} s/d {{ $end }}</h6></div></div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="mb-3">Ringkasan per Status</h5>
                <table class="table mb-0">
                    <thead class="table-light"><tr><th>Status</th><th class="text-end">Jumlah</th></tr></thead>
                    <tbody>
                        @foreach(['pending' => 'Menunggu', 'success' => 'Berhasil', 'failed' => 'Gagal', 'expired' => 'Kedaluwarsa'] as $key => $label)
                            <tr><td>{{ $label }}</td><td class="text-end">{{ $byStatus->get($key, 0) }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="mb-3">Ringkasan per Metode</h5>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="table-light"><tr><th>Metode</th><th class="text-end">Transaksi</th><th class="text-end">Berhasil</th></tr></thead>
                        <tbody>
                            @foreach($methods as $key => $method)
                                @php $summary = $byMethod->get($key, ['count' => 0, 'success_amount' => 0]); @endphp
                                <tr>
                                    <td>{{ $method['label'] }}</td>
                                    <td class="text-end">{{ $summary['count'] }}</td>
                                    <td class="text-end">Rp {{ number_format($summary['success_amount'], 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <h5 class="mb-3">Transaksi pada Periode Ini</h5>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead class="table-light"><tr><th>Tanggal</th><th>ID</th><th>Invoice</th><th>Metode</th><th>Nominal</th><th>Status</th><th class="text-end">Detail</th></tr></thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td>{{ $payment->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $payment->payment_number }}</td>
                            <td>{{ $payment->sale->invoice_number ?? '-' }}</td>
                            <td>{{ $payment->methodLabel() }}</td>
                            <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td>{{ $payment->statusLabel() }}</td>
                            <td class="text-end"><a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-outline-primary">Lihat</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-secondary py-4">Tidak ada transaksi pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
