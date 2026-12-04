@extends('layouts.admin')
@section('title', 'Laporan Stok')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h3>Laporan Stok Lampu</h3><button class="btn btn-outline-secondary" onclick="window.print()">Cetak</button></div>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-hover mb-0"><thead class="table-light"><tr><th>SKU</th><th>Nama</th><th>Kategori</th><th>Stok</th><th>Minimum</th><th>Status</th></tr></thead><tbody>@forelse($lamps as $lamp)<tr><td>{{ $lamp->sku }}</td><td>{{ $lamp->name }}</td><td>{{ $lamp->category->name }}</td><td>{{ $lamp->stock }} {{ $lamp->unit }}</td><td>{{ $lamp->minimum_stock }}</td><td>@if($lamp->is_low_stock)<span class="badge text-bg-danger">Menipis</span>@else<span class="badge text-bg-success">Aman</span>@endif</td></tr>@empty<tr><td colspan="6" class="text-center py-4 text-secondary">Belum ada lampu.</td></tr>@endforelse</tbody></table></div></div>
@endsection
