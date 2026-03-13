<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Services\InventoryService;
use Illuminate\View\View;

/**
 * DashboardController
 *
 * Controller untuk halaman dashboard utama.
 * Extends BaseController (Inheritance - poin h)
 *
 * @package App\Http\Controllers
 */
class DashboardController extends BaseController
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
     * Tampilkan dashboard utama
     * Menerapkan: Array data, method call (poin e & f)
     *
     * @return View
     */
    public function index(): View
    {
        // Ambil statistik dari service (method call - poin e)
        $stats       = $this->inventoryService->getDashboardStats();
        $chartData   = $this->inventoryService->getStockMovementChart();
        $totalValue  = $this->inventoryService->calculateTotalInventoryValue();

        // Produk stok rendah
        $lowStockProducts = Product::active()
            ->lowStock()
            ->with('category')
            ->take(5)
            ->get();

        // Transaksi terbaru
        $recentTransactions = Transaction::with(['product', 'user'])
            ->latest()
            ->take(8)
            ->get();

        // Array kategori data untuk view (poin f - array)
        $dashboardData = [
            'stats'              => $stats,
            'chartData'          => $chartData,
            'totalValue'         => $totalValue,
            'lowStockProducts'   => $lowStockProducts,
            'recentTransactions' => $recentTransactions,
        ];

        return view('dashboard.index', $dashboardData);
    }
}
