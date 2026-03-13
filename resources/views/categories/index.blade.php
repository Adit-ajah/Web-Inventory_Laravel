@extends('layouts.app')

@section('title', 'Kategori')
@section('page-title', 'Manajemen Kategori')

@section('content')

<div class="d-flex align-items-center justify-content-between mb-4">
    <p class="text-muted mb-0" style="font-size:14px;">Kelola kategori produk inventaris.</p>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('categories.create') }}" class="btn btn-primary" style="border-radius:10px;font-weight:600;">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
    </a>
    @endif
</div>

<div class="table-wrapper">
    <div class="table-header">
        <div class="table-title">
            <i class="bi bi-tag-fill me-2 text-primary"></i>
            Daftar Kategori
            <span class="badge badge-soft-primary ms-2">{{ $categories->total() }}</span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Kategori</th>
                    <th>Kode</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Jumlah Produk</th>
                    <th class="text-center">Status</th>
                    @if(auth()->user()->isAdmin())
                    <th class="text-center">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $index => $category)
                <tr>
                    <td class="text-muted" style="font-size:13px;">
                        {{ ($categories->currentPage() - 1) * $categories->perPage() + $index + 1 }}
                    </td>
                    <td>
                        <div style="font-weight:600;font-size:14px;">{{ $category->name }}</div>
                    </td>
                    <td>
                        <code style="font-size:12px;background:#f1f5f9;padding:2px 8px;border-radius:4px;">
                            {{ $category->code }}
                        </code>
                    </td>
                    <td style="font-size:13px;color:var(--text-muted);max-width:200px;">
                        {{ $category->description ?? '-' }}
                    </td>
                    <td class="text-center">
                        <span class="badge badge-soft-info">{{ $category->products_count }} produk</span>
                    </td>
                    <td class="text-center">
                        @if($category->is_active)
                            <span class="badge badge-soft-success">Aktif</span>
                        @else
                            <span class="badge badge-soft-danger">Nonaktif</span>
                        @endif
                    </td>
                    @if(auth()->user()->isAdmin())
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-1">
                            <a href="{{ route('categories.edit', $category->id) }}"
                               class="btn btn-sm btn-outline-secondary" style="border-radius:6px;" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('categories.destroy', $category->id) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger btn-delete"
                                        style="border-radius:6px;" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <i class="bi bi-tag text-muted" style="font-size:40px;opacity:.4;display:block;margin-bottom:8px;"></i>
                        <p class="text-muted mb-0">Belum ada kategori.</p>
                        @if(auth()->user()->isAdmin())
                        <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm mt-2">
                            Tambah Kategori Pertama
                        </a>
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($categories->hasPages())
    <div class="p-3 border-top d-flex justify-content-between align-items-center">
        <div class="text-muted" style="font-size:13px;">
            Menampilkan {{ $categories->firstItem() }}–{{ $categories->lastItem() }} dari {{ $categories->total() }} kategori
        </div>
        {{ $categories->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

@endsection
