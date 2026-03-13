@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('page-title', 'Riwayat Transaksi')

@section('content')

{{-- QUICK ACTION BUTTONS --}}
<div class="d-flex gap-2 mb-4">
    <a href="{{ route('transactions.stock-in') }}" class="btn btn-success" style="border-radius:10px;font-weight:600;">
        <i class="bi bi-box-arrow-in-down-left me-2"></i>Stok Masuk
    </a>
    <a href="{{ route('transactions.stock-out') }}" class="btn btn-danger" style="border-radius:10px;font-weight:600;">
        <i class="bi bi-box-arrow-up-right me-2"></i>Stok Keluar
    </a>
</div>

{{-- FILTER --}}
<div class="table-wrapper mb-4">
    <div class="p-3">
        <form method="GET" action="{{ route('transactions.index') }}">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label mb-1" style="font-size:12px;font-weight:600;">Tipe Transaksi</label>
                    <select name="type" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        <option value="in"  {{ request('type') == 'in'  ? 'selected' : '' }}>Stok Masuk</option>
                        <option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>Stok Keluar</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label mb-1" style="font-size:12px;font-weight:600;">Dari Tanggal</label>
                    <input type="date" name="date_from" class="form-control form-control-sm"
                           value="{{ request('date_from') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label mb-1" style="font-size:12px;font-weight:600;">Sampai Tanggal</label>
                    <input type="date" name="date_to" class="form-control form-control-sm"
                           value="{{ request('date_to') }}">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        <i class="bi bi-funnel me-1"></i>Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- TABEL TRANSAKSI --}}
<div class="table-wrapper">
    <div class="table-header">
        <div class="table-title">
            <i class="bi bi-clock-history me-2 text-primary"></i>
            Daftar Transaksi
            <span class="badge badge-soft-primary ms-2">{{ $transactions->total() }}</span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>No. Referensi</th>
                    <th>Produk</th>
                    <th>Tipe</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Harga/Unit</th>
                    <th class="text-end">Total</th>
                    <th>User</th>
                    <th>Waktu</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                {{-- Loop foreach (poin d - pengulangan) --}}
                @forelse($transactions as $trx)
                <tr>
                    <td>
                        <code style="font-size:11px;background:#f1f5f9;padding:2px 6px;border-radius:4px;">
                            {{ $trx->reference_no }}
                        </code>
                    </td>
                    <td>
                        <div style="font-size:13px;font-weight:600;">
                            {{ $trx->product->name ?? '-' }}
                        </div>
                        <div style="font-size:11px;color:var(--text-muted);">
                            {{ $trx->product->category->name ?? '-' }}
                        </div>
                    </td>
                    <td>
                        {{-- Percabangan if-else (poin d) --}}
                        @if($trx->type === 'in')
                            <span class="badge badge-soft-success">
                                <i class="bi bi-arrow-down-left me-1"></i>Masuk
                            </span>
                        @else
                            <span class="badge badge-soft-danger">
                                <i class="bi bi-arrow-up-right me-1"></i>Keluar
                            </span>
                        @endif
                    </td>
                    <td class="text-center fw-bold">{{ number_format($trx->quantity) }}</td>
                    <td class="text-end" style="font-size:13px;">Rp {{ number_format($trx->price, 0, ',', '.') }}</td>
                    <td class="text-end fw-bold" style="font-size:13px;">
                        Rp {{ number_format($trx->total_price, 0, ',', '.') }}
                    </td>
                    <td style="font-size:13px;">{{ $trx->user->name ?? '-' }}</td>
                    <td style="font-size:12px;color:var(--text-muted);">
                        {{ $trx->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td>
                        <a href="{{ route('transactions.show', $trx->id) }}"
                           class="btn btn-sm btn-outline-primary" style="border-radius:6px;">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox" style="font-size:36px;opacity:.3;display:block;margin-bottom:8px;"></i>
                        Belum ada transaksi
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($transactions->hasPages())
    <div class="p-3 border-top d-flex justify-content-between align-items-center">
        <div class="text-muted" style="font-size:13px;">
            {{ $transactions->firstItem() }}–{{ $transactions->lastItem() }} dari {{ $transactions->total() }}
        </div>
        {{ $transactions->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

@endsection
