@extends('layouts.admin')
@section('title', 'Edit Kategori Lampu')
@section('content')
<div class="mb-3">
    <h3 class="mb-0">Edit Kategori Lampu</h3>
    <small class="text-secondary">Perbarui nama dan deskripsi kategori</small>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('categories.update', $category) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control" rows="4">{{ old('description', $category->description) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
