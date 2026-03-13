@extends('layouts.app')

@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')

@section('content')

<div class="row justify-content-center">
    <div class="col-xl-8">

        <nav class="mb-3" style="font-size:13px;">
            <a href="{{ route('products.index') }}" class="text-muted text-decoration-none">
                <i class="bi bi-box-seam me-1"></i>Produk
            </a>
            <span class="text-muted mx-2">/</span>
            <span>Edit: {{ $product->name }}</span>
        </nav>

        <div class="table-wrapper">
            <div class="table-header">
                <div class="table-title">
                    <i class="bi bi-pencil me-2 text-warning"></i>Edit Produk
                </div>
            </div>

            <div class="p-4">
                <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    @if($errors->any())
                    <div class="alert alert-danger mb-4">
                        @foreach($errors->all() as $error)
                            <div><i class="bi bi-x-circle me-1"></i>{{ $error }}</div>
                        @endforeach
                    </div>
                    @endif

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $product->name) }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}"
                                        {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">SKU</label>
                            <input type="text" name="sku" class="form-control @error('sku') is-invalid @enderror"
                                   value="{{ old('sku', $product->sku) }}"
                                   style="font-family:'JetBrains Mono',monospace;">
                            @error('sku') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text" style="background:#f8fafc;border-color:var(--border);">Rp</span>
                                <input type="number" name="price" class="form-control @error('price') is-invalid @enderror"
                                       value="{{ old('price', $product->price) }}" min="0" step="100" required>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Stok Saat Ini</label>
                            <input type="number" name="stock" class="form-control"
                                   value="{{ old('stock', $product->stock) }}" min="0" required>
                            <div class="form-text text-warning">
                                <i class="bi bi-info-circle me-1"></i>
                                Ubah stok via transaksi untuk akurasi riwayat.
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Stok Minimum</label>
                            <input type="number" name="min_stock" class="form-control"
                                   value="{{ old('min_stock', $product->min_stock) }}" min="0">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Satuan <span class="text-danger">*</span></label>
                            <select name="unit" class="form-select" required>
                                @foreach($units as $unit)
                                    <option value="{{ $unit }}"
                                        {{ old('unit', $product->unit) === $unit ? 'selected' : '' }}>
                                        {{ strtoupper($unit) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Gambar Produk</label>
                            @if($product->image)
                            <div class="mb-2">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                     style="max-height:80px;border-radius:8px;border:1px solid var(--border);">
                                <div style="font-size:12px;color:var(--text-muted);">Gambar saat ini</div>
                            </div>
                            @endif
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
                                   accept="image/*" onchange="previewImage(this)">
                            <div class="form-text">Kosongkan jika tidak ingin mengganti gambar.</div>
                            <div id="imagePreview" class="mt-2 d-none">
                                <img id="previewImg" src="" alt="Preview"
                                     style="max-height:100px;border-radius:8px;border:1px solid var(--border);">
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active"
                                       id="isActive" value="1"
                                       {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label fw-600" for="isActive">Produk Aktif</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-warning px-4" style="border-radius:10px;font-weight:600;">
                            <i class="bi bi-check-lg me-1"></i> Perbarui Produk
                        </button>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary px-4" style="border-radius:10px;">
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
    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        const img = document.getElementById('previewImg');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => { img.src = e.target.result; preview.classList.remove('d-none'); };
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.classList.add('d-none');
        }
    }
</script>
@endpush
