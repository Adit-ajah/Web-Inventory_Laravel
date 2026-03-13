@extends('layouts.app')

@section('title', 'Stok Masuk')
@section('page-title', 'Catat Stok Masuk')

@section('content')

<div class="row justify-content-center">
    <div class="col-xl-7">
        <nav class="mb-3" style="font-size:13px;">
            <a href="{{ route('transactions.index') }}" class="text-muted text-decoration-none">
                <i class="bi bi-clock-history me-1"></i>Transaksi
            </a>
            <span class="text-muted mx-2">/</span>
            <span class="text-success">Stok Masuk</span>
        </nav>

        <div class="table-wrapper">
            <div class="table-header" style="background:linear-gradient(135deg,#d1fae5,#a7f3d0);">
                <div class="table-title text-success">
                    <i class="bi bi-box-arrow-in-down-left me-2"></i>Form Stok Masuk
                </div>
                <span class="badge" style="background:#10b981;color:white;">IN</span>
            </div>

            <div class="p-4">
                <form method="POST" action="{{ route('transactions.stock-in.store') }}" id="formStockIn">
                    @csrf

                    @if($errors->any())
                    <div class="alert alert-danger mb-4">
                        @foreach($errors->all() as $error)
                            <div><i class="bi bi-x-circle me-1"></i>{{ $error }}</div>
                        @endforeach
                    </div>
                    @endif

                    {{-- Pilih Produk --}}
                    <div class="mb-3">
                        <label class="form-label">Produk <span class="text-danger">*</span></label>
                        <select name="product_id" class="form-select @error('product_id') is-invalid @enderror"
                                id="productSelect" onchange="loadProductInfo(this)" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                        data-stock="{{ $product->stock }}"
                                        data-price="{{ $product->price }}"
                                        data-unit="{{ $product->unit }}"
                                        {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} ({{ $product->sku }}) - Stok: {{ $product->stock }} {{ $product->unit }}
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Info Produk (dinamis) --}}
                    <div id="productInfo" class="p-3 rounded-3 mb-3 d-none"
                         style="background:#f0fdf4;border:1px solid #bbf7d0;">
                        <div class="row g-2">
                            <div class="col-4">
                                <div style="font-size:11px;color:#065f46;font-weight:600;">STOK SAAT INI</div>
                                <div id="infoStock" style="font-size:20px;font-weight:800;color:#059669;">-</div>
                            </div>
                            <div class="col-4">
                                <div style="font-size:11px;color:#065f46;font-weight:600;">HARGA BELI</div>
                                <div id="infoPrice" style="font-size:14px;font-weight:600;color:#065f46;">-</div>
                            </div>
                            <div class="col-4">
                                <div style="font-size:11px;color:#065f46;font-weight:600;">SATUAN</div>
                                <div id="infoUnit" style="font-size:14px;font-weight:600;color:#065f46;">-</div>
                            </div>
                        </div>
                    </div>

                    {{-- Jumlah --}}
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Jumlah Masuk <span class="text-danger">*</span></label>
                            <input type="number" name="quantity"
                                   class="form-control @error('quantity') is-invalid @enderror"
                                   value="{{ old('quantity', 1) }}" min="1" id="inputQty"
                                   onchange="calcTotal()" required>
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Harga per Unit (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text" style="background:#f8fafc;border-color:var(--border);">Rp</span>
                                <input type="number" name="price"
                                       class="form-control @error('price') is-invalid @enderror"
                                       value="{{ old('price', 0) }}" min="0" step="100"
                                       id="inputPrice" onchange="calcTotal()" required>
                            </div>
                        </div>
                    </div>

                    {{-- Total Kalkulasi --}}
                    <div id="totalCalc" class="p-3 rounded-3 mb-3 d-none"
                         style="background:#eff6ff;border:1px solid #bfdbfe;">
                        <div class="d-flex justify-content-between align-items-center">
                            <span style="font-size:13px;color:#1e40af;font-weight:600;">TOTAL NILAI:</span>
                            <span id="totalValue" style="font-size:18px;font-weight:800;color:#1e40af;">Rp 0</span>
                        </div>
                    </div>

                    {{-- Catatan --}}
                    <div class="mb-4">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" class="form-control" rows="2"
                                  placeholder="Catatan tambahan (opsional)...">{{ old('notes') }}</textarea>
                    </div>

                    <div class="d-flex gap-2 pt-3 border-top">
                        <button type="submit" class="btn btn-success px-4" style="border-radius:10px;font-weight:600;">
                            <i class="bi bi-check-lg me-1"></i> Catat Stok Masuk
                        </button>
                        <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary px-4"
                           style="border-radius:10px;">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    /**
     * Load info produk saat dipilih
     * Menerapkan: DOM manipulation, if-else (poin d & e)
     */
    function loadProductInfo(select) {
        const option = select.options[select.selectedIndex];
        const info   = document.getElementById('productInfo');

        // If-else: cek apakah produk dipilih
        if (select.value) {
            // Ambil data dari data attributes (array-like access - poin f)
            document.getElementById('infoStock').textContent = option.dataset.stock + ' ' + option.dataset.unit;
            document.getElementById('infoPrice').textContent = 'Rp ' + parseInt(option.dataset.price).toLocaleString('id-ID');
            document.getElementById('infoUnit').textContent  = option.dataset.unit;

            // Set harga default
            document.getElementById('inputPrice').value = option.dataset.price;

            info.classList.remove('d-none');
            calcTotal();
        } else {
            info.classList.add('d-none');
            document.getElementById('totalCalc').classList.add('d-none');
        }
    }

    /**
     * Hitung total nilai transaksi
     * Menerapkan: Fungsi kalkulasi (poin e), tipe data float (poin d)
     */
    function calcTotal() {
        const qty     = parseInt(document.getElementById('inputQty').value)   || 0;
        const price   = parseFloat(document.getElementById('inputPrice').value) || 0;
        const total   = qty * price;
        const calcDiv = document.getElementById('totalCalc');

        if (qty > 0 && price > 0) {
            document.getElementById('totalValue').textContent =
                'Rp ' + total.toLocaleString('id-ID');
            calcDiv.classList.remove('d-none');
        } else {
            calcDiv.classList.add('d-none');
        }
    }
</script>
@endpush
