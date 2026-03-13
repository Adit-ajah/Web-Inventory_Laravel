<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Exception;

/**
 * TransactionController
 *
 * Controller untuk transaksi stok masuk/keluar.
 * Extends BaseController (Inheritance - poin h)
 *
 * @package App\Http\Controllers
 */
class TransactionController extends BaseController
{
    /**
     * @var InventoryService
     */
    protected InventoryService $inventoryService;

    /**
     * Constructor
     *
     * @param InventoryService $inventoryService
     */
    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
        $this->middleware('auth');
    }

    /**
     * Daftar semua transaksi
     *
     * @param  Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $query = Transaction::with(['product.category', 'user']);

        // Filter berdasarkan tipe (poin d - if-else)
        if ($request->filled('type')) {
            $query->ofType($request->type);
        }

        // Filter berdasarkan tanggal
        if ($request->filled('date_from') && $request->filled('date_to')) {
            $query->dateRange($request->date_from, $request->date_to);
        }

        // Filter berdasarkan produk
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        $transactions = $query->latest()->paginate(20);
        $products     = Product::active()->get(['id', 'name', 'sku']);

        return view('transactions.index', compact('transactions', 'products'));
    }

    /**
     * Form tambah transaksi stok masuk
     *
     * @return View
     */
    public function createIn(): View
    {
        $products = Product::active()->with('category')->get();
        return view('transactions.create-in', compact('products'));
    }

    /**
     * Form tambah transaksi stok keluar
     *
     * @return View
     */
    public function createOut(): View
    {
        $products = Product::active()->with('category')->where('stock', '>', 0)->get();
        return view('transactions.create-out', compact('products'));
    }

    /**
     * Proses stok masuk
     *
     * @param  Request            $request
     * @return RedirectResponse
     */
    public function storeIn(Request $request): RedirectResponse
    {
        // Validasi input
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'price'      => 'required|numeric|min:0',
            'notes'      => 'nullable|string|max:255',
        ]);

        try {
            $this->inventoryService->processStockIn(
                productId: (int) $validated['product_id'],
                quantity:  (int) $validated['quantity'],
                price:     (float) $validated['price'],
                notes:     $validated['notes'] ?? '',
                userId:    Auth::id()
            );

            return $this->redirectSuccess('transactions.index', 'Stok masuk berhasil dicatat.');
        } catch (Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Proses stok keluar
     *
     * @param  Request            $request
     * @return RedirectResponse
     */
    public function storeOut(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'price'      => 'required|numeric|min:0',
            'notes'      => 'nullable|string|max:255',
        ]);

        try {
            $this->inventoryService->processStockOut(
                productId: (int) $validated['product_id'],
                quantity:  (int) $validated['quantity'],
                price:     (float) $validated['price'],
                notes:     $validated['notes'] ?? '',
                userId:    Auth::id()
            );

            return $this->redirectSuccess('transactions.index', 'Stok keluar berhasil dicatat.');
        } catch (Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Detail transaksi
     *
     * @param  int  $id
     * @return View
     */
    public function show(int $id): View
    {
        $transaction = Transaction::with(['product.category', 'user'])->findOrFail($id);
        return view('transactions.show', compact('transaction'));
    }
}
