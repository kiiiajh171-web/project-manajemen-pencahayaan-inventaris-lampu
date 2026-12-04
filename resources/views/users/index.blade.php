@extends('layouts.admin')
@section('title', 'Pengguna')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h3 class="mb-0">Pengguna</h3><small class="text-secondary">Kelola akun admin dan kasir</small></div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#userModal">Tambah Pengguna</button>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>Nama</th><th>Username</th><th>Email</th><th>Role</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->email }}</td>
                    <td><span class="badge text-bg-secondary">{{ ucfirst($user->role) }}</span></td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editUser{{ $user->id }}">Edit</button>
                        @if($user->id !== auth()->id())
                            <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pengguna ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center py-4 text-secondary">Belum ada pengguna.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $users->links() }}</div>
</div>

@foreach($users as $user)
    <div class="modal fade" id="editUser{{ $user->id }}" tabindex="-1">
        <div class="modal-dialog"><form class="modal-content" method="POST" action="{{ route('users.update', $user) }}">
            @csrf @method('PUT')
            <div class="modal-header"><h5 class="modal-title">Edit Pengguna</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <label class="form-label">Nama</label><input name="name" class="form-control mb-2" value="{{ old('name', $user->name) }}" required>
                <label class="form-label">Username</label><input name="username" class="form-control mb-2" value="{{ old('username', $user->username) }}" required>
                <label class="form-label">Email</label><input type="email" name="email" class="form-control mb-2" value="{{ old('email', $user->email) }}" required>
                <label class="form-label">Role</label>
                <select name="role" class="form-select mb-2">
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                    <option value="cashier" @selected(old('role', $user->role) === 'cashier')>Kasir</option>
                </select>
                <label class="form-label">Password Baru</label><input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
            </div>
            <div class="modal-footer"><button class="btn btn-primary">Simpan Perubahan</button></div>
        </form></div>
    </div>
@endforeach

<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog"><form class="modal-content" method="POST" action="{{ route('users.store') }}">
        @csrf
        <div class="modal-header"><h5 class="modal-title">Tambah Pengguna</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <label class="form-label">Nama</label><input name="name" class="form-control mb-2" value="{{ old('name') }}" required>
            <label class="form-label">Username</label><input name="username" class="form-control mb-2" value="{{ old('username') }}" required>
            <label class="form-label">Email</label><input type="email" name="email" class="form-control mb-2" value="{{ old('email') }}" required>
            <label class="form-label">Role</label>
            <select name="role" class="form-select mb-2">
                <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                <option value="cashier" @selected(old('role', 'cashier') === 'cashier')>Kasir</option>
            </select>
            <label class="form-label">Password</label><input type="password" name="password" class="form-control" required>
        </div>
        <div class="modal-footer"><button class="btn btn-primary">Simpan</button></div>
    </form></div>
</div>
@endsection
