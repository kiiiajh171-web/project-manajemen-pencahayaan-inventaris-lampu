@extends('layouts.admin')
@section('title', 'Detail Pembayaran')

@section('content')
@php
    $badgeClass = match ($payment->status) {
        'success' => 'text-bg-success',
        'failed' => 'text-bg-danger',
        'expired' => 'text-bg-secondary',
        default => 'text-bg-warning',
    };
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0">Pembayaran {{ $payment->payment_number }}</h3>
        <small class="text-secondary">Dibuat {{ $payment->created_at->format('d/m/Y H:i') }} · {{ $payment->gatewayLabel() }}</small>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button class="btn btn-outline-secondary" onclick="window.print()">Cetak</button>
        <a href="{{ route('payments.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>

<div class="alert {{ $payment->isSuccessful() ? 'alert-success' : ($payment->isPending() ? 'alert-warning' : 'alert-danger') }} d-flex justify-content-between align-items-center">
    <div>
        <strong>Status: {{ $payment->statusLabel() }}</strong>
        @if($payment->paid_at)
            <div><small>Dibayar pada {{ $payment->paid_at->format('d/m/Y H:i') }}</small></div>
        @endif
        @if($payment->isPending() && $payment->expires_at)
            <div><small>Berlaku sampai {{ $payment->expires_at->format('d/m/Y H:i') }}</small></div>
        @endif
    </div>
    <span class="badge {{ $badgeClass }} fs-6">{{ strtoupper($payment->status) }}</span>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h5 class="mb-3">Instruksi Pembayaran</h5>
                <div class="bg-light border rounded p-3" style="white-space: pre-line;">{{ $payment->instructions ?: 'Instruksi tidak tersedia.' }}</div>

                @if($payment->checkout_url)
                    <a href="{{ $payment->checkout_url }}" target="_blank" rel="noopener" class="btn btn-primary mt-3">Bayar Sekarang</a>
                @endif

                @if($payment->metadata)
                    @if(! empty($payment->metadata['va_number']))
                        <div class="mt-3"><strong>Nomor Virtual Account:</strong> {{ $payment->metadata['va_number'] }}</div>
                    @endif
                    @if(! empty($payment->metadata['qris_payload']))
                        <div class="mt-2"><strong>Kode QRIS:</strong> {{ $payment->metadata['qris_payload'] }}</div>
                    @endif
                    @if(! empty($payment->metadata['ewallet_number']))
                        <div class="mt-2"><strong>Nomor E-Wallet:</strong> {{ $payment->metadata['ewallet_number'] }}</div>
                    @endif
                @endif
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Rincian Pesanan</h5>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light"><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th class="text-end">Subtotal</th></tr></thead>
                        <tbody>
                            @forelse($payment->sale->details as $detail)
                                <tr>
                                    <td>{{ $detail->lamp->name ?? '-' }}</td>
                                    <td>Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                    <td>{{ $detail->quantity }}</td>
                                    <td class="text-end">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-secondary">Tidak ada detail.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <a href="{{ route('sales.show', $payment->sale) }}" class="btn btn-sm btn-outline-secondary mt-3">Lihat Invoice {{ $payment->sale->invoice_number }}</a>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h5 class="mb-3">Informasi Transaksi</h5>
                <table class="table table-borderless mb-0">
                    <tr><th>ID Pembayaran</th><td class="text-end">{{ $payment->payment_number }}</td></tr>
                    <tr><th>Referensi Gateway</th><td class="text-end">{{ $payment->reference }}</td></tr>
                    <tr><th>Invoice</th><td class="text-end">{{ $payment->sale->invoice_number }}</td></tr>
                    <tr><th>Pelanggan</th><td class="text-end">{{ $payment->sale->customer_name ?: 'Umum' }}</td></tr>
                    <tr><th>Metode</th><td class="text-end">{{ $payment->methodLabel() }}@if($payment->provider) ({{ strtoupper($payment->provider) }})@endif</td></tr>
                    <tr><th>Subtotal</th><td class="text-end">Rp {{ number_format($payment->sale->subtotal, 0, ',', '.') }}</td></tr>
                    <tr><th>Diskon</th><td class="text-end">Rp {{ number_format($payment->sale->discount, 0, ',', '.') }}</td></tr>
                    <tr><th>Total Dibayar</th><td class="text-end fw-bold text-primary">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td></tr>
                </table>
            </div>
        </div>

        @if($payment->isPending())
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="mb-3">Kelola Status</h5>
                    @if($payment->gateway !== 'manual')
                        <form method="POST" action="{{ route('payments.sync', $payment) }}" class="mb-2">
                            @csrf
                            <button class="btn btn-outline-primary w-100">Cek Status ke Gateway</button>
                        </form>
                    @endif

                    @if($isAdmin)
                        <form method="POST" action="{{ route('payments.confirm', $payment) }}" class="mb-2">
                            @csrf
                            <input type="text" name="verification_note" class="form-control form-control-sm mb-2" placeholder="Catatan verifikasi (opsional)">
                            <button class="btn btn-success w-100">Tandai Berhasil (Verifikasi Manual)</button>
                        </form>
                        <form method="POST" action="{{ route('payments.fail', $payment) }}">
                            @csrf
                            <input type="text" name="verification_note" class="form-control form-control-sm mb-2" placeholder="Alasan gagal (opsional)">
                            <button class="btn btn-outline-danger w-100" onclick="return confirm('Tandai pembayaran gagal dan kembalikan stok?')">Tandai Gagal</button>
                        </form>
                    @else
                        <small class="text-secondary">Hanya administrator yang dapat memverifikasi pembayaran manual.</small>
                    @endif
                </div>
            </div>
        @endif

        @if($payment->verified_at)
            <div class="card shadow-sm mt-3">
                <div class="card-body small">
                    <strong>Diverifikasi oleh:</strong> {{ $payment->verifiedBy->name ?? '-' }}<br>
                    <strong>Waktu:</strong> {{ $payment->verified_at->format('d/m/Y H:i') }}
                    @if($payment->verification_note)<br><strong>Catatan:</strong> {{ $payment->verification_note }}@endif
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    const statusUrl = @json(route('payments.status', $payment));
    let currentStatus = @json($payment->status);

    if (currentStatus === 'pending') {
        setInterval(async () => {
            try {
                const response = await fetch(statusUrl, { headers: { 'Accept': 'application/json' } });
                const data = await response.json();
                if (data.status !== currentStatus) {
                    window.location.reload();
                }
            } catch (error) {
                // Biarkan pengguna mencoba lagi secara manual.
            }
        }, 15000);
    }
</script>
@endpush
