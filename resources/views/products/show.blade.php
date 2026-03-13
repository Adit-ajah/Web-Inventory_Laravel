@extends('layouts.app')

@section('title', 'Detail Produk')
@section('page-title', 'Detail Produk')

@section('content')

<nav class="mb-4" style="font-size:13px;">
    <a href="{{ route('products.index') }}" class="text-muted text-decoration-none">
        <i class="bi bi-box-seam me-1"></i>Produk
    </a>
    <span class="text-muted mx-2">/</span>
    <span>{{ $product->name }}</span>
</nav>

<div class="row g-3">
    {{-- Info Produk --}}
    <div class="col-xl-4">
        <div class="table-wrapper p-4 text-center">
            <div style="width:80px;height:80px;border-radius:16px;background:var(--primary-light);
                        display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                <i class="bi bi-box-seam" style="font-size:36px;color:var(--primary);"></i>
            </div>

            <h5 style="font-weight:800;">{{ $product->name }}</h5>
            <code style="font-size:13px;background:#f1f5f9;padding:4px 10px;border-radius:6px;">
                {{ $product->sku }}
            </code>

            <div class="mt-3 mb-3">
                @if($product->stock <= 0)
                    <span class="badge badge-soft-danger fs-6 px-3 py-2">Stok Habis</span>
                @elseif($product->stock <= $product->min_stock)
                    <span class="badge badge-soft-warning fs-6 px-3 py-2">Stok Menipis</span>
                @else
                    <span class="badge badge-soft-success fs-6 px-3 py-2">Tersedia</span>
                @endif
            </div>

            <div style="font-size:32px;font-weight:800;color:var(--primary);">
                {{ $product->stock }}
                <span style="font-size:16px;font-weight:500;color:var(--text-muted);">{{ $product->unit }}</span>
            </div>
            <div style="font-size:12px;color:var(--text-muted);">Stok saat ini</div>

            @if(auth()->user()->isAdmin())
            <div class="d-flex gap-2 mt-4">
                <a href="{{ route('products.edit', $product->id) }}"
                   class="btn btn-warning flex-fill" style="border-radius:10px;">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>
            </div>
            @endif

            <div class="d-flex gap-2 mt-2">
                <a href="{{ route('transactions.stock-in') }}?product_id={{ $product->id }}"
                   class="btn btn-success flex-fill btn-sm" style="border-radius:8px;">
                    <i class="bi bi-arrow-down-left me-1"></i> Stok Masuk
                </a>
                <a href="{{ route('transactions.stock-out') }}?product_id={{ $product->id }}"
                   class="btn btn-danger flex-fill btn-sm" style="border-radius:8px;">
                    <i class="bi bi-arrow-up-right me-1"></i> Stok Keluar
                </a>
            </div>
        </div>
    </div>

    {{-- Detail & Riwayat --}}
    <div class="col-xl-8">
        <div class="table-wrapper mb-3">
            <div class="table-header">
                <div class="table-title"><i class="bi bi-info-circle me-2 text-primary"></i>Informasi Produk</div>
            </div>
            <div class="p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div style="font-size:12px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Kategori</div>
                        <div class="mt-1">
                            <span class="badge badge-soft-info">{{ $product->category->name ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:12px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Harga</div>
                        <div class="mt-1" style="font-size:18px;font-weight:700;color:var(--primary);">
                            {{ $product->formatted_price }}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:12px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Stok Minimum</div>
                        <div class="mt-1" style="font-weight:600;">{{ $product->min_stock }} {{ $product->unit }}</div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:12px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Nilai Inventaris</div>
                        <div class="mt-1" style="font-weight:700;color:var(--success);">
                            Rp {{ number_format($product->price * $product->stock, 0, ',', '.') }}
                        </div>
                    </div>
                    @if($product->description)
                    <div class="col-12">
                        <div style="font-size:12px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Deskripsi</div>
                        <div class="mt-1" style="font-size:14px;">{{ $product->description }}</div>
                    </div>
                    @endif
                    <div class="col-md-6">
                        <div style="font-size:12px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Dibuat</div>
                        <div class="mt-1" style="font-size:13px;">{{ $product->created_at->format('d M Y, H:i') }}</div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:12px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Diperbarui</div>
                        <div class="mt-1" style="font-size:13px;">{{ $product->updated_at->format('d M Y, H:i') }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Riwayat Transaksi --}}
        <div class="table-wrapper">
            <div class="table-header">
                <div class="table-title"><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Transaksi (10 Terakhir)</div>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>Referensi</th>
                        <th>Tipe</th>
                        <th class="text-center">Qty</th>
                        <th class="text-end">Total</th>
                        <th>User</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trx)
                    <tr>
                        <td><code style="font-size:11px;background:#f1f5f9;padding:2px 6px;border-radius:4px;">{{ $trx->reference_no }}</code></td>
                        <td>
                            @if($trx->type === 'in')
                                <span class="badge badge-soft-success">Masuk</span>
                            @else
                                <span class="badge badge-soft-danger">Keluar</span>
                            @endif
                        </td>
                        <td class="text-center fw-bold">{{ number_format($trx->quantity) }}</td>
                        <td class="text-end" style="font-size:13px;">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                        <td style="font-size:13px;">{{ $trx->user->name ?? '-' }}</td>
                        <td style="font-size:12px;color:var(--text-muted);">{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada transaksi</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
