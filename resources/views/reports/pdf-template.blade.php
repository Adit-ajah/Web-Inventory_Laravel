<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok - InventoryPro</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #1e293b; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #4f46e5; padding-bottom: 10px; }
        .header h1 { font-size: 18px; margin: 0; color: #4f46e5; }
        .header p { margin: 4px 0 0; color: #64748b; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th { background: #4f46e5; color: white; padding: 7px 10px; text-align: left; font-size: 10px; }
        td { padding: 6px 10px; border-bottom: 1px solid #e2e8f0; }
        tr:nth-child(even) { background: #f8fafc; }
        .badge-success { background: #d1fae5; color: #065f46; padding: 2px 6px; border-radius: 4px; }
        .badge-warning { background: #fef3c7; color: #92400e; padding: 2px 6px; border-radius: 4px; }
        .badge-danger  { background: #fee2e2; color: #991b1b; padding: 2px 6px; border-radius: 4px; }
        .footer { margin-top: 20px; text-align: right; font-size: 10px; color: #94a3b8; }
        .total-row { font-weight: bold; background: #eff6ff; }
    </style>
</head>
<body>
    <div class="header">
        <h1>📦 InventoryPro</h1>
        <p>Laporan Stok Produk — Digenerate: {{ now()->format('d M Y, H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Produk</th>
                <th>SKU</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Min</th>
                <th>Harga</th>
                <th>Nilai</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $i => $product)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->sku }}</td>
                <td>{{ $product->category->name ?? '-' }}</td>
                <td>{{ $product->stock }} {{ $product->unit }}</td>
                <td>{{ $product->min_stock }}</td>
                <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($product->price * $product->stock, 0, ',', '.') }}</td>
                <td>
                    @if($product->stock <= 0)
                        <span class="badge-danger">Habis</span>
                    @elseif($product->stock <= $product->min_stock)
                        <span class="badge-warning">Menipis</span>
                    @else
                        <span class="badge-success">Aman</span>
                    @endif
                </td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="7" style="text-align:right;">TOTAL NILAI INVENTARIS:</td>
                <td colspan="2">Rp {{ number_format($totalValue, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        InventoryPro &copy; {{ date('Y') }} — Dicetak oleh: {{ auth()->user()->name ?? 'System' }}
    </div>
</body>
</html>
