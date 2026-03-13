@extends('layouts.app')
@section('title', 'Laporan Transaksi')
@section('page-title', 'Laporan Transaksi')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary btn-sm" style="border-radius:8px;">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

{{-- Filter tanggal --}}
<div class="table-wrapper mb-4">
    <div class="p-3">
        <form method="GET" action="{{ route('reports.transactions') }}">
            <div class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label mb-1" style="font-size:12px;font-weight:600;">Dari Tanggal</label>
                    <input type="date" name="date_from" class="form-control form-control-sm" value="{{ $dateFrom }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label mb-1" style="font-size:12px;font-weight:600;">Sampai Tanggal</label>
                    <input type="date" name="date_to" class="form-control form-control-sm" value="{{ $dateTo }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        <i class="bi bi-funnel me-1"></i> Tampilkan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Summary --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div class="stat-value text-success">{{ $summary['total_in'] }}</div>
            <div class="stat-label">Transaksi Masuk</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div class="stat-value text-danger">{{ $summary['total_out'] }}</div>
            <div class="stat-label">Transaksi Keluar</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div class="stat-value text-success" style="font-size:18px;">Rp {{ number_format($summary['value_in'], 0, ',', '.') }}</div>
            <div class="stat-label">Nilai Masuk</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div class="stat-value text-danger" style="font-size:18px;">Rp {{ number_format($summary['value_out'], 0, ',', '.') }}</div>
            <div class="stat-label">Nilai Keluar</div>
        </div>
    </div>
</div>

<div class="table-wrapper">
    <div class="table-header">
        <div class="table-title">
            <i class="bi bi-arrow-left-right me-2 text-primary"></i>
            Riwayat Transaksi
            <span class="badge badge-soft-primary ms-2">{{ $transactions->count() }}</span>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Referensi</th>
                    <th>Produk</th>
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
                    <td style="font-size:13px;font-weight:600;">{{ $trx->product->name ?? '-' }}</td>
                    <td>
                        @if($trx->type === 'in')
                            <span class="badge badge-soft-success">Masuk</span>
                        @else
                            <span class="badge badge-soft-danger">Keluar</span>
                        @endif
                    </td>
                    <td class="text-center fw-bold">{{ number_format($trx->quantity) }}</td>
                    <td class="text-end">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                    <td style="font-size:13px;">{{ $trx->user->name ?? '-' }}</td>
                    <td style="font-size:12px;color:var(--text-muted);">{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">Tidak ada transaksi pada periode ini</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
