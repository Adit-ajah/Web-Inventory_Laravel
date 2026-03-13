<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * ProductRequest
 *
 * Form Request untuk validasi data produk.
 * Namespace: App\Http\Requests (poin i)
 *
 * @package App\Http\Requests
 */
class ProductRequest extends FormRequest
{
    /**
     * Tentukan apakah user diizinkan melakukan request ini
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    /**
     * Aturan validasi untuk request
     * Menerapkan: Array aturan validasi (poin f)
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        // Tentukan ID untuk validasi unique pada edit
        $productId = $this->route('product');

        return [
            'category_id' => ['required', 'exists:categories,id'],
            'name'        => ['required', 'string', 'max:150'],
            'sku'         => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('products', 'sku')->ignore($productId)->whereNull('deleted_at'),
            ],
            'description' => ['nullable', 'string'],
            'price'       => ['required', 'numeric', 'min:0'],
            'stock'       => ['required', 'integer', 'min:0'],
            'min_stock'   => ['required', 'integer', 'min:0'],
            'unit'        => ['required', 'string', 'max:20'],
            'image'       => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'is_active'   => ['boolean'],
        ];
    }

    /**
     * Pesan error kustom
     * Menerapkan: Array pesan error (poin f)
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists'   => 'Kategori tidak valid.',
            'name.required'        => 'Nama produk wajib diisi.',
            'name.max'             => 'Nama produk maksimal 150 karakter.',
            'sku.unique'           => 'SKU sudah digunakan oleh produk lain.',
            'price.required'       => 'Harga produk wajib diisi.',
            'price.numeric'        => 'Harga harus berupa angka.',
            'price.min'            => 'Harga tidak boleh negatif.',
            'stock.required'       => 'Stok awal wajib diisi.',
            'stock.integer'        => 'Stok harus berupa bilangan bulat.',
            'min_stock.required'   => 'Stok minimum wajib diisi.',
            'unit.required'        => 'Satuan produk wajib diisi.',
            'image.image'          => 'File harus berupa gambar.',
            'image.max'            => 'Ukuran gambar maksimal 2MB.',
        ];
    }

    /**
     * Persiapkan data sebelum validasi
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        // Pastikan is_active bernilai boolean
        $this->merge([
            'is_active' => $this->boolean('is_active', true),
        ]);
    }
}
