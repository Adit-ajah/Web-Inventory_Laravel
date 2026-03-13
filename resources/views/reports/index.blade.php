@extends('layouts.app')

@section('title', 'Laporan')
@section('page-title', 'Laporan Inventaris')

@section('content')

{{-- RINGKASAN CEPAT --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#e0e7ff;"><i class="bi bi-box-seam-fill" style="color:#4f46e5;"></i></div>
            <div class="stat-value">{{ number_format($reportData['total_products']) }}</div>
            <div class="stat-label">Total Produk Aktif</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#d1fae5;"><i class="bi bi-currency-dollar" style="color:#059669;"></i></div>
            <div class="stat-value" style="font-size:18px;">Rp {{ number_format($reportData['total_value'], 0, ',', '.') }}</div>
            <div class="stat-label">Nilai Inventaris</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef3c7;"><i class="bi bi-exclamation-triangle-fill" style="color:#d97706;"></i></div>
            <div class="stat-value">{{ number_format($reportData['low_stock']) }}</div>
            <div class="stat-label">Produk Stok Rendah</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#cffafe;"><i class="bi bi-arrow-left-right" style="color:#0891b2;"></i></div>
            <div class="stat-value">{{ number_format($reportData['transactions_today']) }}</div>
            <div class="stat-label">Transaksi Hari Ini</div>
        </div>
    </div>
</div>

{{-- MENU LAPORAN --}}
<div class="row g-3">
    <div class="col-md-6 col-xl-4">
        <div class="table-wrapper p-4 text-center" style="transition:transform .2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform=''">
            <div style="width:64px;height:64px;border-radius:16px;background:#e0e7ff;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                <i class="bi bi-boxes" style="font-size:28px;color:#4f46e5;"></i>
            </div>
            <h6 style="font-weight:700;">Laporan Stok Produk</h6>
            <p class="text-muted" style="font-size:13px;">Lihat kondisi stok semua produk saat ini.</p>
            <a href="{{ route('reports.stock') }}" class="btn btn-primary btn-sm" style="border-radius:8px;">
                Lihat Laporan
            </a>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="table-wrapper p-4 text-center" style="transition:transform .2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform=''">
            <div style="width:64px;height:64px;border-radius:16px;background:#d1fae5;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                <i class="bi bi-arrow-left-right" style="font-size:28px;color:#059669;"></i>
            </div>
            <h6 style="font-weight:700;">Laporan Transaksi</h6>
            <p class="text-muted" style="font-size:13px;">Riwayat transaksi stok masuk dan keluar.</p>
            <a href="{{ route('reports.transactions') }}" class="btn btn-success btn-sm" style="border-radius:8px;">
                Lihat Laporan
            </a>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="table-wrapper p-4 text-center" style="transition:transform .2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform=''">
            <div style="width:64px;height:64px;border-radius:16px;background:#fee2e2;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                <i class="bi bi-file-earmark-pdf-fill" style="font-size:28px;color:#ef4444;"></i>
            </div>
            <h6 style="font-weight:700;">Export PDF</h6>
            <p class="text-muted" style="font-size:13px;">Download laporan stok dalam format PDF.</p>
            <a href="{{ route('reports.export.pdf') }}" class="btn btn-danger btn-sm" style="border-radius:8px;" target="_blank">
                Download PDF
            </a>
        </div>
    </div>
</div>

@endsection
