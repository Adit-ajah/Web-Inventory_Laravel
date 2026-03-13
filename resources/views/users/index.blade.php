@extends('layouts.app')
@section('title', 'Kelola User')
@section('page-title', 'Kelola User')

@section('content')

<div class="d-flex align-items-center justify-content-between mb-4">
    <p class="text-muted mb-0" style="font-size:14px;">Manajemen akun pengguna sistem.</p>
    <a href="{{ route('users.create') }}" class="btn btn-primary" style="border-radius:10px;font-weight:600;">
        <i class="bi bi-person-plus me-1"></i> Tambah User
    </a>
</div>

<div class="table-wrapper">
    <div class="table-header">
        <div class="table-title"><i class="bi bi-people-fill me-2 text-primary"></i>Daftar User</div>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $i => $user)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ $user->avatar_url }}" style="width:32px;height:32px;border-radius:50%;object-fit:cover;" alt="">
                            <span style="font-weight:600;">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td style="font-size:13px;">{{ $user->email }}</td>
                    <td>
                        @if($user->role === 'admin')
                            <span class="badge badge-soft-primary">Administrator</span>
                        @else
                            <span class="badge badge-soft-info">Staff</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($user->is_active)
                            <span class="badge badge-soft-success">Aktif</span>
                        @else
                            <span class="badge badge-soft-danger">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-1">
                            <a href="{{ route('users.edit', $user->id) }}"
                               class="btn btn-sm btn-outline-secondary" style="border-radius:6px;">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('users.destroy', $user->id) }}" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger btn-delete" style="border-radius:6px;">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada user.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
