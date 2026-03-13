@extends('layouts.app')

@section('title', 'Tambah Produk')
@section('page-title', 'Tambah Produk Baru')

@section('content')

<div class="row justify-content-center">
    <div class="col-xl-8">

        {{-- BREADCRUMB --}}
        <nav class="mb-3" style="font-size:13px;">
            <a href="{{ route('products.index') }}" class="text-muted text-decoration-none">
                <i class="bi bi-box-seam me-1"></i>Produk
            </a>
            <span class="text-muted mx-2">/</span>
            <span>Tambah Produk</span>
        </nav>

        <div class="table-wrapper">
            <div class="table-header">
                <div class="table-title">
                    <i class="bi bi-plus-circle me-2 text-primary"></i>Informasi Produk
                </div>
            </div>

            <div class="p-4">
                <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                    @csrf

                    {{-- Error bag --}}
                    @if($errors->any())
                    <div class="alert alert-danger mb-4">
                        <strong><i class="bi bi-exclamation-circle me-1"></i>Terdapat kesalahan:</strong>
                        <ul class="mb-0 mt-1">
                            {{-- Loop foreach untuk error (poin d) --}}
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="row g-3">
                        {{-- Nama Produk --}}
                        <div class="col-12">
                            <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" placeholder="Masukkan nama produk" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Kategori --}}
                        <div class="col-md-6">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kategori --</option>
                                {{-- Loop foreach (poin d - pengulangan) --}}
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- SKU --}}
                        <div class="col-md-6">
                            <label class="form-label">SKU <small class="text-muted">(kosongkan untuk auto-generate)</small></label>
                            <input type="text" name="sku" class="form-control @error('sku') is-invalid @enderror"
                                   value="{{ old('sku') }}" placeholder="PRD-XXXXX"
                                   style="font-family:'JetBrains Mono',monospace;">
                            @error('sku')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Harga --}}
                        <div class="col-md-4">
                            <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text" style="background:#f8fafc;border-color:var(--border);">Rp</span>
                                <input type="number" name="price" class="form-control @error('price') is-invalid @enderror"
                                       value="{{ old('price', 0) }}" min="0" step="100" required>
                            </div>
                            @error('price')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Stok Awal --}}
                        <div class="col-md-4">
                            <label class="form-label">Stok Awal <span class="text-danger">*</span></label>
                            <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror"
                                   value="{{ old('stock', 0) }}" min="0" required>
                            @error('stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Stok Minimum --}}
                        <div class="col-md-4">
                            <label class="form-label">Stok Minimum</label>
                            <input type="number" name="min_stock" class="form-control @error('min_stock') is-invalid @enderror"
                                   value="{{ old('min_stock', 5) }}" min="0">
                            <div class="form-text">Peringatan jika stok ≤ nilai ini</div>
                        </div>

                        {{-- Satuan --}}
                        <div class="col-md-4">
                            <label class="form-label">Satuan <span class="text-danger">*</span></label>
                            <select name="unit" class="form-select @error('unit') is-invalid @enderror" required>
                                {{-- Loop foreach array satuan (poin d & f) --}}
                                @foreach($units as $unit)
                                    <option value="{{ $unit }}" {{ old('unit', 'pcs') === $unit ? 'selected' : '' }}>
                                        {{ strtoupper($unit) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Deskripsi --}}
                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3"
                                      placeholder="Deskripsi singkat produk...">{{ old('description') }}</textarea>
                        </div>

                        {{-- Gambar --}}
                        <div class="col-12">
                            <label class="form-label">Gambar Produk</label>
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
                                   accept="image/*" onchange="previewImage(this)">
                            <div class="form-text">Format: JPEG, PNG, WebP. Maks: 2MB</div>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div id="imagePreview" class="mt-2 d-none">
                                <img id="previewImg" src="" alt="Preview"
                                     style="max-height:120px;border-radius:8px;border:1px solid var(--border);">
                            </div>
                        </div>

                        {{-- Status Aktif --}}
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active"
                                       id="isActive" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label fw-600" for="isActive">
                                    Produk Aktif
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- TOMBOL --}}
                    <div class="d-flex gap-2 mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-primary px-4" style="border-radius:10px;">
                            <i class="bi bi-check-lg me-1"></i> Simpan Produk
                        </button>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary px-4"
                           style="border-radius:10px;">
                            <i class="bi bi-x-lg me-1"></i> Batal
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
    // Preview gambar sebelum upload
    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        const img = document.getElementById('previewImg');

        // Percabangan if-else (poin d)
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                preview.classList.remove('d-none');
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.classList.add('d-none');
        }
    }
</script>
@endpush
