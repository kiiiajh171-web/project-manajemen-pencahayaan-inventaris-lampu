@extends('layouts.admin')
@section('title', 'Penjualan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><div><h3 class="mb-0">Penjualan</h3><small class="text-secondary">Riwayat transaksi penjualan lampu</small></div><a href="{{ route('sales.create') }}" class="btn btn-primary">Transaksi Baru</a></div>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-hover mb-0"><thead class="table-light"><tr><th>Invoice</th><th>Tanggal</th><th>Pelanggan</th><th>Total</th><th>Status</th><th class="text-end">Aksi</th></tr></thead><tbody>
@forelse($sales as $sale)
<tr><td>{{ $sale->invoice_number }}</td><td>{{ $sale->sale_date->format('d/m/Y H:i') }}</td><td>{{ $sale->customer_name ?: 'Umum' }}</td><td>Rp {{ number_format($sale->total,0,',','.') }}</td><td><span class="badge {{ $sale->status === 'completed' ? 'text-bg-success' : 'text-bg-danger' }}">{{ ucfirst($sale->status) }}</span></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('sales.show',$sale) }}">Detail</a></td></tr>
@empty<tr><td colspan="6" class="text-center py-4 text-secondary">Belum ada penjualan.</td></tr>@endforelse
</tbody></table></div><div class="p-3">{{ $sales->links() }}</div></div>
@endsection
