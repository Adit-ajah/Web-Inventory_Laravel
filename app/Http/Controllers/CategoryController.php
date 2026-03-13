<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CategoryController
 *
 * Controller CRUD untuk kategori produk.
 * Extends BaseController (Inheritance - poin h)
 *
 * @package App\Http\Controllers
 */
class CategoryController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin')->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    /**
     * Daftar kategori
     *
     * @return View
     */
    public function index(): View
    {
        $categories = Category::withCount('products')
            ->latest()
            ->paginate(15);

        return view('categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('categories.create');
    }

    /**
     * Simpan kategori baru
     *
     * @param  Request            $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'code'        => 'required|string|max:20|unique:categories,code',
            'description' => 'nullable|string',
        ]);

        $validated['is_active']  = true;
        $validated['created_by'] = auth()->id();

        Category::create($validated);

        return $this->redirectSuccess('categories.index', $this->messages['created']);
    }

    public function edit(int $id): View
    {
        $category = Category::findOrFail($id);
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $category  = Category::findOrFail($id);
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'code'        => "required|string|max:20|unique:categories,code,{$id}",
            'description' => 'nullable|string',
            'is_active'   => 'boolean',
        ]);

        $category->update($validated);
        return $this->redirectSuccess('categories.index', $this->messages['updated']);
    }

    public function destroy(int $id): RedirectResponse
    {
        $category = Category::withCount('products')->findOrFail($id);

        // Percabangan: cek apakah ada produk (poin d)
        if ($category->products_count > 0) {
            return $this->redirectError(
                'categories.index',
                "Kategori tidak bisa dihapus karena masih memiliki {$category->products_count} produk."
            );
        }

        $category->delete();
        return $this->redirectSuccess('categories.index', $this->messages['deleted']);
    }
}
