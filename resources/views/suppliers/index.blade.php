@extends('layouts.admin')
@section('title', 'Supplier')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h3 class="mb-0">Supplier</h3><small class="text-secondary">Kelola data pemasok lampu</small></div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#supplierModal">Tambah Supplier</button>
</div>
<form method="GET" action="{{ route('suppliers.index') }}" class="row g-2 mb-3">
    <div class="col-md-8"><input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Cari nama, perusahaan, telepon, atau email..."></div>
    <div class="col-md-4"><button class="btn btn-outline-primary w-100">Cari</button></div>
</form>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-hover mb-0">
<thead class="table-light"><tr><th>Nama</th><th>Perusahaan</th><th>Telepon</th><th>Email</th><th>Jumlah Produk</th><th class="text-end">Aksi</th></tr></thead>
<tbody>
@forelse($suppliers as $supplier)
<tr>
<td>{{ $supplier->name }}</td><td>{{ $supplier->company_name ?: '-' }}</td><td>{{ $supplier->phone ?: '-' }}</td><td>{{ $supplier->email ?: '-' }}</td><td>{{ $supplier->lamps_count }}</td>
<td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('suppliers.edit', $supplier) }}">Edit</a>
<form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus supplier ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td>
</tr>
@empty
<tr><td colspan="6" class="text-center py-4 text-secondary">Belum ada supplier.</td></tr>
@endforelse
</tbody></table></div><div class="p-3">{{ $suppliers->links() }}</div></div>

<div class="modal fade" id="supplierModal" tabindex="-1"><div class="modal-dialog"><form class="modal-content" method="POST" action="{{ route('suppliers.store') }}">@csrf
<div class="modal-header"><h5 class="modal-title">Tambah Supplier</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
<div class="modal-body">
<label class="form-label">Nama</label><input name="name" class="form-control mb-2" value="{{ old('name') }}" required>
<label class="form-label">Perusahaan</label><input name="company_name" class="form-control mb-2" value="{{ old('company_name') }}">
<label class="form-label">Telepon</label><input name="phone" class="form-control mb-2" value="{{ old('phone') }}">
<label class="form-label">Email</label><input type="email" name="email" class="form-control mb-2" value="{{ old('email') }}">
<label class="form-label">Alamat</label><textarea name="address" class="form-control mb-2">{{ old('address') }}</textarea>
<label class="form-label">Produk yang Disuplai</label><textarea name="supplied_products" class="form-control">{{ old('supplied_products') }}</textarea>
</div><div class="modal-footer"><button class="btn btn-primary">Simpan</button></div></form></div></div>
@endsection
