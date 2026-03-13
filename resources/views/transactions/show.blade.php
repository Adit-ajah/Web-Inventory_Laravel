@extends('layouts.app')

@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')

@section('content')

<div class="row justify-content-center">
    <div class="col-xl-6">
        <nav class="mb-3" style="font-size:13px;">
            <a href="{{ route('transactions.index') }}" class="text-muted text-decoration-none">
                <i class="bi bi-clock-history me-1"></i>Transaksi
            </a>
            <span class="text-muted mx-2">/</span>
            <span>{{ $transaction->reference_no }}</span>
        </nav>

        <div class="table-wrapper">
            <div class="table-header" style="background:{{ $transaction->type === 'in' ? 'linear-gradient(135deg,#d1fae5,#a7f3d0)' : 'linear-gradient(135deg,#fee2e2,#fecaca)' }};">
                <div class="table-title" style="color:{{ $transaction->type === 'in' ? '#065f46' : '#991b1b' }}">
                    <i class="bi bi-{{ $transaction->type === 'in' ? 'box-arrow-in-down-left' : 'box-arrow-up-right' }} me-2"></i>
                    {{ $transaction->type_label }}
                </div>
                <span class="badge" style="background:{{ $transaction->type === 'in' ? '#10b981' : '#ef4444' }};color:white;">
                    {{ strtoupper($transaction->type) }}
                </span>
            </div>

            <div class="p-4">
                <div class="row g-3">
                    <div class="col-12">
                        <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">No. Referensi</div>
                        <code style="font-size:14px;background:#f1f5f9;padding:4px 10px;border-radius:6px;display:inline-block;margin-top:4px;">
                            {{ $transaction->reference_no }}
                        </code>
                    </div>

                    <div class="col-md-6">
                        <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Produk</div>
                        <div class="mt-1" style="font-weight:600;">{{ $transaction->product->name ?? '-' }}</div>
                        <div style="font-size:12px;color:var(--text-muted);">{{ $transaction->product->sku ?? '' }}</div>
                    </div>

                    <div class="col-md-6">
                        <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Kategori</div>
                        <div class="mt-1">
                            <span class="badge badge-soft-info">{{ $transaction->product->category->name ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Jumlah</div>
                        <div class="mt-1" style="font-size:24px;font-weight:800;">
                            {{ number_format($transaction->quantity) }}
                            <span style="font-size:13px;font-weight:500;color:var(--text-muted);">{{ $transaction->product->unit ?? '' }}</span>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Harga/Unit</div>
                        <div class="mt-1" style="font-size:16px;font-weight:600;">
                            Rp {{ number_format($transaction->price, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Total Nilai</div>
                        <div class="mt-1" style="font-size:18px;font-weight:800;color:var(--primary);">
                            Rp {{ number_format($transaction->total_price, 0, ',', '.') }}
                        </div>
                    </div>

                    @if($transaction->notes)
                    <div class="col-12">
                        <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Catatan</div>
                        <div class="mt-1 p-3 rounded-3" style="background:#f8fafc;font-size:14px;">
                            {{ $transaction->notes }}
                        </div>
                    </div>
                    @endif

                    <div class="col-md-6">
                        <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Dicatat Oleh</div>
                        <div class="mt-1" style="font-weight:600;">{{ $transaction->user->name ?? '-' }}</div>
                    </div>

                    <div class="col-md-6">
                        <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Waktu</div>
                        <div class="mt-1" style="font-size:14px;">{{ $transaction->created_at->format('d M Y, H:i') }}</div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top">
                    <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary" style="border-radius:10px;">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
