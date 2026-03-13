@extends('layouts.app')
@section('title', 'Laporan Stok')
@section('page-title', 'Laporan Stok Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary btn-sm" style="border-radius:8px;">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    <a href="{{ route('reports.export.pdf') }}" class="btn btn-danger btn-sm" style="border-radius:8px;" target="_blank">
        <i class="bi bi-file-pdf me-1"></i> Export PDF
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="stat-value">{{ $products->count() }}</div>
            <div class="stat-label">Total Produk</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="stat-value text-warning">{{ $lowStock }}</div>
            <div class="stat-label">Stok Rendah</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="stat-value text-success" style="font-size:18px;">Rp {{ number_format($totalValue, 0, ',', '.') }}</div>
            <div class="stat-label">Total Nilai</div>
        </div>
    </div>
</div>

<div class="table-wrapper">
    <div class="table-header">
        <div class="table-title"><i class="bi bi-boxes me-2 text-primary"></i>Kondisi Stok Semua Produk</div>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Produk</th>
                    <th>SKU</th>
                    <th>Kategori</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center">Min</th>
                    <th class="text-end">Harga</th>
                    <th class="text-end">Nilai</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $i => $product)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td style="font-weight:600;font-size:14px;">{{ $product->name }}</td>
                    <td><code style="font-size:11px;background:#f1f5f9;padding:2px 6px;border-radius:4px;">{{ $product->sku }}</code></td>
                    <td><span class="badge badge-soft-info">{{ $product->category->name ?? '-' }}</span></td>
                    <td class="text-center fw-bold">
                        @if($product->stock <= 0)
                            <span class="text-danger">{{ $product->stock }}</span>
                        @elseif($product->stock <= $product->min_stock)
                            <span class="text-warning">{{ $product->stock }}</span>
                        @else
                            <span class="text-success">{{ $product->stock }}</span>
                        @endif
                    </td>
                    <td class="text-center text-muted">{{ $product->min_stock }}</td>
                    <td class="text-end">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="text-end fw-bold">Rp {{ number_format($product->price * $product->stock, 0, ',', '.') }}</td>
                    <td>
                        @if($product->stock <= 0)
                            <span class="badge badge-soft-danger">Habis</span>
                        @elseif($product->stock <= $product->min_stock)
                            <span class="badge badge-soft-warning">Menipis</span>
                        @else
                            <span class="badge badge-soft-success">Aman</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
