@extends('layouts.app')

@section('title', 'Produk')
@section('page-title', 'Manajemen Produk')

@section('content')

{{-- HEADER ACTIONS --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <p class="text-muted mb-0" style="font-size:14px;">
            Kelola semua produk dan stok inventaris Anda.
        </p>
    </div>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('products.create') }}" class="btn btn-primary" style="border-radius:10px;font-weight:600;">
        <i class="bi bi-plus-lg me-1"></i> Tambah Produk
    </a>
    @endif
</div>

{{-- FILTER & SEARCH --}}
<div class="table-wrapper mb-4">
    <div class="p-3">
        <form method="GET" action="{{ route('products.index') }}">
            <div class="row g-2">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text" style="background:#f8fafc;border-color:var(--border);">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control"
                               placeholder="Cari nama produk atau SKU..."
                               value="{{ $keyword }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- TABEL PRODUK --}}
<div class="table-wrapper">
    <div class="table-header">
        <div class="table-title">
            <i class="bi bi-box-seam me-2 text-primary"></i>
            Daftar Produk
            <span class="badge badge-soft-primary ms-2">{{ $products->total() }}</span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>SKU</th>
                    <th class="text-end">Harga</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- Loop foreach (poin d - pengulangan) --}}
                @forelse($products as $index => $product)
                <tr>
                    <td class="text-muted" style="font-size:13px;">
                        {{ ($products->currentPage() - 1) * $products->perPage() + $index + 1 }}
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:38px;height:38px;border-radius:8px;background:var(--primary-light);
                                        display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="bi bi-box-seam" style="color:var(--primary);"></i>
                            </div>
                            <div>
                                <div style="font-weight:600;font-size:14px;">{{ $product->name }}</div>
                                <div style="font-size:12px;color:var(--text-muted);">{{ $product->unit }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge badge-soft-info">
                            {{ $product->category->name ?? '-' }}
                        </span>
                    </td>
                    <td>
                        <code style="font-size:12px;background:#f1f5f9;padding:2px 8px;border-radius:4px;">
                            {{ $product->sku }}
                        </code>
                    </td>
                    <td class="text-end fw-600">{{ $product->formatted_price }}</td>
                    <td class="text-center">
                        {{-- If-else untuk warna stok (poin d - percabangan) --}}
                        @if($product->stock <= 0)
                            <span class="stock-out fw-bold">{{ $product->stock }}</span>
                        @elseif($product->stock <= $product->min_stock)
                            <span class="stock-low fw-bold">{{ $product->stock }}</span>
                        @else
                            <span class="stock-normal fw-bold">{{ $product->stock }}</span>
                        @endif
                        <span style="font-size:11px;color:var(--text-muted);"> / min {{ $product->min_stock }}</span>
                    </td>
                    <td class="text-center">
                        @if(!$product->is_active)
                            <span class="badge badge-soft-danger">Nonaktif</span>
                        @elseif($product->stock <= 0)
                            <span class="badge badge-soft-danger">Habis</span>
                        @elseif($product->stock <= $product->min_stock)
                            <span class="badge badge-soft-warning">Menipis</span>
                        @else
                            <span class="badge badge-soft-success">Tersedia</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-1">
                            <a href="{{ route('products.show', $product->id) }}"
                               class="btn btn-sm btn-outline-primary" style="border-radius:6px;" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if(auth()->user()->isAdmin())
                            <a href="{{ route('products.edit', $product->id) }}"
                               class="btn btn-sm btn-outline-secondary" style="border-radius:6px;" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('products.destroy', $product->id) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger btn-delete"
                                        style="border-radius:6px;" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5">
                        <i class="bi bi-inbox text-muted" style="font-size:40px;opacity:.4;"></i>
                        <p class="text-muted mt-2 mb-0">Tidak ada produk ditemukan.</p>
                        @if(auth()->user()->isAdmin())
                        <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm mt-2">
                            Tambah Produk Pertama
                        </a>
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    @if($products->hasPages())
    <div class="p-3 border-top d-flex justify-content-between align-items-center">
        <div class="text-muted" style="font-size:13px;">
            Menampilkan {{ $products->firstItem() }}–{{ $products->lastItem() }}
            dari {{ $products->total() }} produk
        </div>
        {{ $products->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

@endsection
