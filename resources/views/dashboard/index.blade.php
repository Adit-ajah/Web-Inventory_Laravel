@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- STATISTIK CARDS --}}
<div class="row g-3 mb-4">
    {{-- Total Produk --}}
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#e0e7ff;">
                <i class="bi bi-box-seam-fill" style="color:#4f46e5;"></i>
            </div>
            <div class="stat-value">{{ number_format($stats['total_products']) }}</div>
            <div class="stat-label">Total Produk</div>
        </div>
    </div>

    {{-- Total Kategori --}}
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#cffafe;">
                <i class="bi bi-tag-fill" style="color:#0891b2;"></i>
            </div>
            <div class="stat-value">{{ number_format($stats['total_categories']) }}</div>
            <div class="stat-label">Total Kategori</div>
        </div>
    </div>

    {{-- Stok Menipis --}}
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef3c7;">
                <i class="bi bi-exclamation-triangle-fill" style="color:#d97706;"></i>
            </div>
            <div class="stat-value">{{ number_format($stats['low_stock_count']) }}</div>
            <div class="stat-label">Stok Menipis</div>
        </div>
    </div>

    {{-- Nilai Inventaris --}}
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#d1fae5;">
                <i class="bi bi-currency-dollar" style="color:#059669;"></i>
            </div>
            <div class="stat-value" style="font-size:20px;">
                Rp {{ number_format($totalValue, 0, ',', '.') }}
            </div>
            <div class="stat-label">Total Nilai Inventaris</div>
        </div>
    </div>
</div>

{{-- CHART + LOW STOCK --}}
<div class="row g-3 mb-4">
    {{-- Chart Pergerakan Stok --}}
    <div class="col-xl-8">
        <div class="table-wrapper h-100">
            <div class="table-header">
                <div class="table-title"><i class="bi bi-graph-up me-2 text-primary"></i>Pergerakan Stok (7 Hari)</div>
            </div>
            <div class="p-4">
                <canvas id="stockChart" height="100"></canvas>
            </div>
        </div>
    </div>

    {{-- Transaksi Bulan Ini --}}
    <div class="col-xl-4">
        <div class="table-wrapper h-100">
            <div class="table-header">
                <div class="table-title"><i class="bi bi-calendar-check me-2 text-success"></i>Bulan Ini</div>
            </div>
            <div class="p-4">
                {{-- Stok Masuk --}}
                <div class="d-flex align-items-center justify-content-between p-3 rounded-3 mb-3"
                     style="background:#d1fae5;">
                    <div>
                        <div style="font-size:12px;color:#065f46;font-weight:600;">STOK MASUK</div>
                        <div style="font-size:26px;font-weight:800;color:#059669;">
                            {{ number_format($stats['total_stock_in']) }}
                        </div>
                        <div style="font-size:12px;color:#065f46;">unit diterima</div>
                    </div>
                    <i class="bi bi-box-arrow-in-down-left" style="font-size:36px;color:#10b981;opacity:.5;"></i>
                </div>

                {{-- Stok Keluar --}}
                <div class="d-flex align-items-center justify-content-between p-3 rounded-3 mb-3"
                     style="background:#fee2e2;">
                    <div>
                        <div style="font-size:12px;color:#991b1b;font-weight:600;">STOK KELUAR</div>
                        <div style="font-size:26px;font-weight:800;color:#ef4444;">
                            {{ number_format($stats['total_stock_out']) }}
                        </div>
                        <div style="font-size:12px;color:#991b1b;">unit terpakai</div>
                    </div>
                    <i class="bi bi-box-arrow-up-right" style="font-size:36px;color:#ef4444;opacity:.5;"></i>
                </div>

                {{-- Stok Habis --}}
                <div class="d-flex align-items-center justify-content-between p-3 rounded-3"
                     style="background:#fef3c7;">
                    <div>
                        <div style="font-size:12px;color:#92400e;font-weight:600;">STOK HABIS</div>
                        <div style="font-size:26px;font-weight:800;color:#d97706;">
                            {{ number_format($stats['out_of_stock_count']) }}
                        </div>
                        <div style="font-size:12px;color:#92400e;">produk perlu restock</div>
                    </div>
                    <i class="bi bi-exclamation-circle-fill" style="font-size:36px;color:#f59e0b;opacity:.5;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- STOK RENDAH + TRANSAKSI TERBARU --}}
<div class="row g-3">
    {{-- Produk Stok Rendah --}}
    <div class="col-xl-5">
        <div class="table-wrapper">
            <div class="table-header">
                <div class="table-title">
                    <i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>Produk Stok Rendah
                </div>
                <a href="{{ route('products.index') }}?filter=low" class="btn btn-sm btn-outline-secondary" style="border-radius:8px;">
                    Lihat Semua
                </a>
            </div>
            @if($lowStockProducts->isEmpty())
                <div class="p-4 text-center text-muted">
                    <i class="bi bi-check-circle-fill text-success" style="font-size:32px;"></i>
                    <p class="mt-2 mb-0 fs-6">Semua stok dalam kondisi baik!</p>
                </div>
            @else
                <table class="table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Min</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Loop foreach untuk render produk (poin d) --}}
                        @foreach($lowStockProducts as $product)
                        <tr>
                            <td>
                                <div style="font-size:14px;font-weight:600;">{{ $product->name }}</div>
                                <div style="font-size:12px;color:var(--text-muted);">{{ $product->sku }}</div>
                            </td>
                            <td class="text-center">
                                {{-- If-else untuk warna stok (poin d) --}}
                                @if($product->stock <= 0)
                                    <span class="stock-out">{{ $product->stock }}</span>
                                @else
                                    <span class="stock-low">{{ $product->stock }}</span>
                                @endif
                            </td>
                            <td class="text-center text-muted">{{ $product->min_stock }}</td>
                            <td>
                                @if($product->stock <= 0)
                                    <span class="badge badge-soft-danger">Habis</span>
                                @else
                                    <span class="badge badge-soft-warning">Menipis</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    {{-- Transaksi Terbaru --}}
    <div class="col-xl-7">
        <div class="table-wrapper">
            <div class="table-header">
                <div class="table-title">
                    <i class="bi bi-clock-history text-primary me-2"></i>Transaksi Terbaru
                </div>
                <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-outline-secondary" style="border-radius:8px;">
                    Lihat Semua
                </a>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>Referensi</th>
                        <th>Produk</th>
                        <th>Tipe</th>
                        <th class="text-end">Qty</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentTransactions as $trx)
                    <tr>
                        <td>
                            <code style="font-size:12px;background:#f1f5f9;padding:2px 6px;border-radius:4px;">
                                {{ $trx->reference_no }}
                            </code>
                        </td>
                        <td style="max-width:140px;">
                            <div class="text-truncate" style="font-size:13px;font-weight:500;">
                                {{ $trx->product->name ?? '-' }}
                            </div>
                        </td>
                        <td>
                            @if($trx->type === 'in')
                                <span class="badge badge-soft-success">Masuk</span>
                            @else
                                <span class="badge badge-soft-danger">Keluar</span>
                            @endif
                        </td>
                        <td class="text-end fw-600">{{ number_format($trx->quantity) }}</td>
                        <td style="font-size:12px;color:var(--text-muted);">
                            {{ $trx->created_at->diffForHumans() }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada transaksi</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Chart.js - Grafik pergerakan stok (External Library - poin j)
const ctx = document.getElementById('stockChart').getContext('2d');

// Data dari controller (array - poin f)
const chartLabels = @json($chartData['labels']);
const dataIn      = @json($chartData['data_in']);
const dataOut     = @json($chartData['data_out']);

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: chartLabels,
        datasets: [
            {
                label: 'Stok Masuk',
                data: dataIn,
                backgroundColor: 'rgba(16, 185, 129, 0.8)',
                borderRadius: 6,
                borderSkipped: false,
            },
            {
                label: 'Stok Keluar',
                data: dataOut,
                backgroundColor: 'rgba(239, 68, 68, 0.8)',
                borderRadius: 6,
                borderSkipped: false,
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'top',
                labels: { font: { family: 'Plus Jakarta Sans', size: 12 } }
            }
        },
        scales: {
            x: { grid: { display: false } },
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1 }
            }
        }
    }
});
</script>
@endpush
