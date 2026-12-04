@extends('layouts.admin')
@section('title', 'Detail Penjualan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><div><h3 class="mb-0">Invoice {{ $sale->invoice_number }}</h3><small class="text-secondary">{{ $sale->sale_date->format('d/m/Y H:i') }}</small></div><div><button class="btn btn-outline-secondary" onclick="window.print()">Cetak</button><a href="{{ route('sales.index') }}" class="btn btn-secondary">Kembali</a></div></div>
<div class="card shadow-sm"><div class="card-body"><div class="row mb-4"><div class="col-md-6"><strong>Pelanggan</strong><div>{{ $sale->customer_name ?: 'Umum' }}</div></div><div class="col-md-6 text-md-end"><strong>Kasir</strong><div>{{ $sale->user->name ?? '-' }}</div></div></div>
<div class="table-responsive"><table class="table"><thead class="table-light"><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th class="text-end">Subtotal</th></tr></thead><tbody>
@foreach($sale->details as $detail)<tr><td>{{ $detail->lamp->name }}</td><td>Rp {{ number_format($detail->price,0,',','.') }}</td><td>{{ $detail->quantity }}</td><td class="text-end">Rp {{ number_format($detail->subtotal,0,',','.') }}</td></tr>@endforeach
</tbody></table></div>
<div class="row justify-content-end"><div class="col-md-5"><table class="table table-borderless"><tr><th>Subtotal</th><td class="text-end">Rp {{ number_format($sale->subtotal,0,',','.') }}</td></tr><tr><th>Diskon</th><td class="text-end">Rp {{ number_format($sale->discount,0,',','.') }}</td></tr><tr><th>Total</th><td class="text-end fw-bold">Rp {{ number_format($sale->total,0,',','.') }}</td></tr><tr><th>Bayar</th><td class="text-end">Rp {{ number_format($sale->payment,0,',','.') }}</td></tr><tr><th>Kembalian</th><td class="text-end">Rp {{ number_format($sale->change,0,',','.') }}</td></tr></table></div></div>
</div></div>
@endsection
