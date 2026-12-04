@extends('layouts.admin')
@section('title', 'Tambah Lampu')
@section('content')
<div class="mb-3">
    <h3 class="mb-0">Tambah Lampu</h3>
    <small class="text-secondary">Tambahkan produk baru ke tabel lamps</small>
</div>

<div class="card shadow-sm"><div class="card-body">
    <form action="{{ route('lamp.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('lamp.form')
        <button type="submit" class="btn btn-primary">Simpan Produk</button>
        <a href="{{ route('lamps.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div></div>
@endsection