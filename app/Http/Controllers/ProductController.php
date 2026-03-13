<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * ProductController
 *
 * Controller untuk manajemen produk.
 * Extends BaseController (Inheritance - poin h)
 * Namespace: App\Http\Controllers (poin i)
 *
 * @package App\Http\Controllers
 */
class ProductController extends BaseController
{
    /**
     * Inventory service instance
     *
     * @var InventoryService
     */
    protected InventoryService $inventoryService;

    /**
     * Constructor dengan Dependency Injection
     *
     * @param InventoryService $inventoryService
     */
    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
        // Middleware untuk autentikasi
        $this->middleware('auth');
        // Middleware role admin untuk operasi tertentu
        $this->middleware('role:admin')->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    /**
     * Tampilkan daftar produk
     *
     * @param  Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $keyword    = $request->get('search', '');
        $categoryId = (int) $request->get('category', 0);

        $products   = $this->inventoryService->searchProducts($keyword, $categoryId);
        $categories = Category::active()->get();

        // Array status untuk filter (poin f - array)
        $stockFilters = [
            ''        => 'Semua Stok',
            'low'     => 'Stok Menipis',
            'out'     => 'Habis',
            'normal'  => 'Tersedia',
        ];

        return view('products.index', compact('products', 'categories', 'stockFilters', 'keyword', 'categoryId'));
    }

    /**
     * Tampilkan form tambah produk
     *
     * @return View
     */
    public function create(): View
    {
        $categories = Category::active()->get();

        // Array satuan produk (poin f - array)
        $units = ['pcs', 'kg', 'gram', 'liter', 'ml', 'box', 'lusin', 'karton', 'roll', 'lembar'];

        return view('products.create', compact('categories', 'units'));
    }

    /**
     * Simpan produk baru ke database
     *
     * @param  ProductRequest     $request
     * @return RedirectResponse
     */
    public function store(ProductRequest $request): RedirectResponse
    {
        // Ambil data yang sudah divalidasi
        $validated = $request->validated();

        // Upload gambar jika ada
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        // Panggil service untuk create
        $this->inventoryService->create($validated);

        return $this->redirectSuccess('products.index', $this->messages['created']);
    }

    /**
     * Tampilkan detail produk
     *
     * @param  int  $id
     * @return View
     */
    public function show(int $id): View
    {
        $product      = $this->inventoryService->findById($id);
        $transactions = $product->transactions()->with('user')->latest()->take(10)->get();

        return view('products.show', compact('product', 'transactions'));
    }

    /**
     * Tampilkan form edit produk
     *
     * @param  int  $id
     * @return View
     */
    public function edit(int $id): View
    {
        $product    = $this->inventoryService->findById($id);
        $categories = Category::active()->get();
        $units      = ['pcs', 'kg', 'gram', 'liter', 'ml', 'box', 'lusin', 'karton', 'roll', 'lembar'];

        return view('products.edit', compact('product', 'categories', 'units'));
    }

    /**
     * Update data produk di database
     *
     * @param  ProductRequest     $request
     * @param  int                $id
     * @return RedirectResponse
     */
    public function update(ProductRequest $request, int $id): RedirectResponse
    {
        $validated = $request->validated();
        $product   = $this->inventoryService->findById($id);

        // Handle upload gambar baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $this->inventoryService->update($id, $validated);

        return $this->redirectSuccess('products.index', $this->messages['updated']);
    }

    /**
     * Hapus (soft delete) produk
     *
     * @param  int                $id
     * @return RedirectResponse
     */
    public function destroy(int $id): RedirectResponse
    {
        $product = $this->inventoryService->findById($id);

        // Cek apakah ada transaksi terkait produk ini
        if ($product->transactions()->exists()) {
            return $this->redirectError(
                'products.index',
                'Produk tidak dapat dihapus karena memiliki riwayat transaksi.'
            );
        }

        $this->inventoryService->delete($id);

        return $this->redirectSuccess('products.index', $this->messages['deleted']);
    }
}
