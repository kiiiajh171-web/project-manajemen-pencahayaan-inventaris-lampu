@extends('layouts.admin')
@section('title', 'Kategori Lampu')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h3 class="mb-0">Kategori Lampu</h3><small class="text-secondary">Kelola jenis kategori lampu</small></div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryModal">Tambah Kategori</button>
</div>

<form method="GET" action="{{ route('categories.index') }}" class="row g-2 mb-3">
    <div class="col-md-8"><input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Cari nama atau deskripsi kategori..."></div>
    <div class="col-md-4"><button class="btn btn-outline-primary w-100">Cari</button></div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>Nama Kategori</th><th>Deskripsi</th><th>Jumlah Lampu</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td><td>{{ $category->description ?: '-' }}</td><td>{{ $category->lamps_count }}</td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('categories.edit', $category) }}">Edit</a>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center py-4 text-secondary">Belum ada kategori.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $categories->links() }}</div>
</div>

<div class="modal fade" id="categoryModal" tabindex="-1">
    <div class="modal-dialog"><form class="modal-content" method="POST" action="{{ route('categories.store') }}">
        @csrf
        <div class="modal-header"><h5 class="modal-title">Tambah Kategori</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <label class="form-label">Nama</label><input name="name" class="form-control mb-3" value="{{ old('name') }}" required>
            <label class="form-label">Deskripsi</label><textarea name="description" class="form-control">{{ old('description') }}</textarea>
        </div>
        <div class="modal-footer"><button class="btn btn-primary">Simpan</button></div>
    </form></div>
</div>
@endsection
