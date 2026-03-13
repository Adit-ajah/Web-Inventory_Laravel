@extends('layouts.app')

@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori')

@section('content')

<div class="row justify-content-center">
    <div class="col-xl-6">

        <nav class="mb-3" style="font-size:13px;">
            <a href="{{ route('categories.index') }}" class="text-muted text-decoration-none">
                <i class="bi bi-tag me-1"></i>Kategori
            </a>
            <span class="text-muted mx-2">/</span>
            <span>Tambah Kategori</span>
        </nav>

        <div class="table-wrapper">
            <div class="table-header">
                <div class="table-title">
                    <i class="bi bi-plus-circle me-2 text-primary"></i>Form Kategori Baru
                </div>
            </div>

            <div class="p-4">
                <form method="POST" action="{{ route('categories.store') }}">
                    @csrf

                    @if($errors->any())
                    <div class="alert alert-danger mb-4">
                        @foreach($errors->all() as $error)
                            <div><i class="bi bi-x-circle me-1"></i>{{ $error }}</div>
                        @endforeach
                    </div>
                    @endif

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" placeholder="Contoh: Elektronik" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Kode <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                                   value="{{ old('code') }}" placeholder="ELK"
                                   style="text-transform:uppercase;font-family:'JetBrains Mono',monospace;"
                                   oninput="this.value=this.value.toUpperCase()" required>
                            @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3"
                                      placeholder="Deskripsi singkat kategori...">{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-primary px-4" style="border-radius:10px;">
                            <i class="bi bi-check-lg me-1"></i> Simpan
                        </button>
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary px-4" style="border-radius:10px;">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
