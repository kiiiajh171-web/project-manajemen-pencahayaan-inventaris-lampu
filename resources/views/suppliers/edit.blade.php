@extends('layouts.admin')
@section('title', 'Edit Supplier')
@section('content')
<div class="mb-3">
    <h3 class="mb-0">Edit Supplier</h3>
    <small class="text-secondary">Perbarui data pemasok lampu</small>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('suppliers.update', $supplier) }}">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Supplier</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $supplier->name) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Perusahaan</label>
                    <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $supplier->company_name) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $supplier->phone) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $supplier->email) }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="address" class="form-control" rows="3">{{ old('address', $supplier->address) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Produk yang Disuplai</label>
                    <textarea name="supplied_products" class="form-control" rows="3">{{ old('supplied_products', $supplier->supplied_products) }}</textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Simpan Perubahan</button>
            <a href="{{ route('suppliers.index') }}" class="btn btn-secondary mt-3">Kembali</a>
        </form>
    </div>
</div>
@endsection
