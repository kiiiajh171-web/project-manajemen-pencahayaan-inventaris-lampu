@extends('layouts.admin')
@section('title', 'Edit Lampu')
@section('content')
<div class="mb-3">
    <h3 class="mb-0">Edit Lampu</h3>
    <small class="text-secondary">Perbarui data lampu pada tabel lamps</small>
</div>

<div class="card shadow-sm"><div class="card-body">
    <form action="{{ route('lamp.update', $lamp) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('lamp.form')
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('lamps.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div></div>
@endsection