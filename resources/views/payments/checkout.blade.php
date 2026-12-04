@extends('layouts.admin')
@section('title', 'Checkout Pembayaran')

@section('content')
@php
    $bankList = collect($banks)->map(fn (array $bank): string => $bank['name'].' '.$bank['account'].' a.n. '.$bank['holder'])->implode(' • ');
    $instructionMap = [
        'transfer' => 'Transfer tepat sesuai total ke rekening: '.$bankList.'. Gunakan nomor pesanan pada keterangan transfer.',
        'ewallet' => 'Pilih penyedia e-wallet, lalu transfer ke nomor yang ditampilkan setelah checkout. Kode pesanan wajib dicantumkan.',
        'qris' => 'Tunjukkan kode pembayaran ke kasir untuk dipindai dengan aplikasi QRIS. Nominal harus sesuai total.',
        'va' => 'Bayar menggunakan Virtual Account yang akan ditampilkan setelah checkout. Jangan transfer ke rekening lain.',
        'other' => 'Hubungi administrator untuk instruksi metode pembayaran ini setelah checkout.',
    ];
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0">Checkout Pembayaran</h3>
        <small class="text-secondary">Pilih produk dan metode pembayaran · Gateway: {{ $gatewayLabel }}</small>
    </div>
    <a href="{{ route('sales.index') }}" class="btn btn-secondary">Kembali</a>
</div>

@if(! $gatewayConfigured)
    <div class="alert alert-warning">
        Kredensial gateway belum diisi. Pembayaran akan dibuat dalam <strong>mode manual</strong> dan diverifikasi oleh administrator.
    </div>
@endif

<form method="POST" action="{{ route('payments.store') }}" id="checkoutForm">
    @csrf
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <label class="form-label">Nama Pelanggan</label>
                    <input name="customer_name" class="form-control" value="{{ old('customer_name') }}" placeholder="Opsional">
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Produk Pesanan</h5>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="addItem">Tambah Produk</button>
                    </div>
                    <div id="items">
                        <div class="row g-2 mb-2 item-row">
                            <div class="col-md-7">
                                <select name="items[0][lamp_id]" class="form-select lamp-select" required>
                                    <option value="">Pilih Lampu</option>
                                    @foreach($lamps as $lamp)
                                        <option value="{{ $lamp->id }}" data-price="{{ $lamp->selling_price }}" data-stock="{{ $lamp->stock }}">
                                            {{ $lamp->name }} — Rp {{ number_format($lamp->selling_price, 0, ',', '.') }} (Stok {{ $lamp->stock }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3"><input type="number" name="items[0][quantity]" class="form-control quantity" min="1" value="1" required></div>
                            <div class="col-md-2"><button type="button" class="btn btn-outline-danger w-100 remove-item">Hapus</button></div>
                        </div>
                    </div>
                    <div class="form-text">Stok akan dikunci saat checkout dan dikembalikan otomatis jika pembayaran gagal atau kedaluwarsa.</div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <h5 class="mb-3">Rincian Pembayaran</h5>
                    <div class="d-flex justify-content-between mb-2"><span>Subtotal</span><strong id="subtotalText">Rp 0</strong></div>
                    <label class="form-label">Diskon</label>
                    <input type="number" min="0" name="discount" id="discount" class="form-control mb-3" value="{{ old('discount', 0) }}">
                    <div class="d-flex justify-content-between align-items-center border-top pt-3">
                        <strong>Total</strong><strong class="text-primary fs-4" id="totalText">Rp 0</strong>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="mb-3">Metode Pembayaran</h5>
                    @foreach($methods as $key => $method)
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="method" id="method-{{ $key }}" value="{{ $key }}" @checked(old('method', 'qris') === $key) required>
                            <label class="form-check-label" for="method-{{ $key }}">
                                <strong>{{ $method['label'] }}</strong><br>
                                <small class="text-secondary">{{ $method['description'] }}</small>
                            </label>
                        </div>
                    @endforeach

                    <div id="ewalletProvider" class="mt-3 d-none">
                        <label class="form-label">Penyedia E-Wallet</label>
                        <select name="provider" class="form-select">
                            <option value="">Pilih E-Wallet</option>
                            @foreach($ewallets as $key => $label)
                                <option value="{{ $key }}" @selected(old('provider') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="alert alert-light border mt-3 mb-0 small" id="instructionPreview">
                        @foreach($instructionMap as $key => $text)
                            <div class="instruction-text d-none" data-method="{{ $key }}">{{ $text }}</div>
                        @endforeach
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mt-3">Buat Pesanan & Lanjut Bayar</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    let itemIndex = 1;
    const formatRupiah = value => 'Rp ' + new Intl.NumberFormat('id-ID').format(value || 0);
    const instructionMap = {
        @foreach($instructionMap as $key => $text)
            '{{ $key }}': @json($text),
        @endforeach
    };

    function calculate() {
        let subtotal = 0;
        document.querySelectorAll('.item-row').forEach(row => {
            const select = row.querySelector('.lamp-select');
            const option = select.options[select.selectedIndex];
            const price = Number(option?.dataset.price || 0);
            const quantity = Number(row.querySelector('.quantity').value || 0);
            subtotal += price * quantity;
        });
        const discount = Number(document.getElementById('discount').value || 0);
        const total = Math.max(0, subtotal - discount);
        document.getElementById('subtotalText').textContent = formatRupiah(subtotal);
        document.getElementById('totalText').textContent = formatRupiah(total);
    }

    function updateMethod() {
        const selected = document.querySelector('input[name="method"]:checked')?.value;
        document.getElementById('ewalletProvider').classList.toggle('d-none', selected !== 'ewallet');
        const preview = document.getElementById('instructionPreview');
        preview.textContent = instructionMap[selected] || 'Pilih metode pembayaran.';
    }

    document.getElementById('addItem').addEventListener('click', () => {
        const row = document.querySelector('.item-row').cloneNode(true);
        row.querySelectorAll('select,input').forEach(el => {
            el.name = el.tagName === 'SELECT' ? `items[${itemIndex}][lamp_id]` : `items[${itemIndex}][quantity]`;
            el.value = el.tagName === 'SELECT' ? '' : 1;
        });
        document.getElementById('items').appendChild(row);
        itemIndex++;
        calculate();
    });

    document.addEventListener('change', event => {
        if (event.target.matches('.lamp-select,.quantity')) calculate();
        if (event.target.matches('input[name="method"]')) updateMethod();
    });
    document.addEventListener('input', event => {
        if (event.target.matches('.quantity,#discount')) calculate();
    });
    document.addEventListener('click', event => {
        if (event.target.matches('.remove-item') && document.querySelectorAll('.item-row').length > 1) {
            event.target.closest('.item-row').remove();
            calculate();
        }
    });

    calculate();
    updateMethod();
</script>
@endpush
