@extends('layouts.admin')
@section('title', 'Pengaturan')
@section('content')
<div class="mb-3"><h3 class="mb-0">Pengaturan Akun</h3><small class="text-secondary">Perbarui profil dan password login</small></div>
<div class="card shadow-sm"><div class="card-body"><form method="POST" action="{{ route('settings.update') }}">@csrf @method('PUT')
<div class="row g-3"><div class="col-md-6"><label class="form-label">Nama</label><input name="name" class="form-control" value="{{ old('name',auth()->user()->name) }}" required></div><div class="col-md-6"><label class="form-label">Username</label><input name="username" class="form-control" value="{{ old('username',auth()->user()->username) }}" required></div><div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email',auth()->user()->email) }}" required></div><div class="col-md-6"><label class="form-label">Password Baru</label><input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah"></div><div class="col-md-6"><label class="form-label">Konfirmasi Password</label><input type="password" name="password_confirmation" class="form-control"></div></div><button class="btn btn-primary mt-3">Simpan Pengaturan</button></form></div></div>
@endsection
