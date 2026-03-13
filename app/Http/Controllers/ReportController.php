<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Services\InventoryService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * ReportController
 *
 * Controller untuk laporan inventaris.
 * Menggunakan external library: DomPDF (poin j)
 * Namespace: App\Http\Controllers (poin i)
 *
 * @package App\Http\Controllers
 */
class ReportController extends BaseController
{
    /**
     * @var InventoryService
     */
    protected InventoryService $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
        $this->middleware(['auth', 'role:admin']);
    }

    /**
     * Halaman laporan utama
     *
     * @return View
     */
    public function index(): View
    {
        // Array statistik laporan (poin f)
        $reportData = [
            'total_products'     => Product::active()->count(),
            'total_value'        => $this->inventoryService->calculateTotalInventoryValue(),
            'low_stock'          => Product::active()->lowStock()->count(),
            'transactions_today' => Transaction::whereDate('created_at', today())->count(),
        ];

        return view('reports.index', compact('reportData'));
    }

    /**
     * Laporan stok produk
     *
     * @param  Request $request
     * @return View
     */
    public function stockReport(Request $request): View
    {
        $products = Product::with('category')
            ->active()
            ->when($request->filled('category'), fn($q) => $q->where('category_id', $request->category))
            ->get();

        // Kalkulasi statistik menggunakan loop (poin d - pengulangan)
        $totalValue = 0;
        $lowStock   = 0;

        foreach ($products as $product) {
            $totalValue += $product->price * $product->stock;

            // Percabangan if (poin d)
            if ($product->stock <= $product->min_stock) {
                $lowStock++;
            }
        }

        return view('reports.stock', compact('products', 'totalValue', 'lowStock'));
    }

    /**
     * Laporan transaksi
     *
     * @param  Request $request
     * @return View
     */
    public function transactionReport(Request $request): View
    {
        $dateFrom = $request->get('date_from', now()->startOfMonth()->format('Y-m-d'));
        $dateTo   = $request->get('date_to', now()->format('Y-m-d'));

        $transactions = Transaction::with(['product.category', 'user'])
            ->dateRange($dateFrom, $dateTo)
            ->latest()
            ->get();

        // Kalkulasi total menggunakan array dan loop (poin d & f)
        $summary = [
            'total_in'     => 0,
            'total_out'    => 0,
            'value_in'     => 0.0,
            'value_out'    => 0.0,
        ];

        foreach ($transactions as $trx) {
            if ($trx->type === 'in') {
                $summary['total_in']++;
                $summary['value_in'] += $trx->total_price;
            } else {
                $summary['total_out']++;
                $summary['value_out'] += $trx->total_price;
            }
        }

        return view('reports.transactions', compact('transactions', 'summary', 'dateFrom', 'dateTo'));
    }

    /**
     * Export laporan ke PDF menggunakan DomPDF (External Library - poin j)
     *
     * @return \Illuminate\Http\Response
     */
    public function exportPdf()
    {
        $products = Product::with('category')->active()->get();

        // Kalkulasi menggunakan loop (poin d)
        $totalValue = 0;
        foreach ($products as $p) {
            $totalValue += $p->price * $p->stock;
        }

        // Gunakan DomPDF library (poin j)
        $pdf = Pdf::loadView('reports.pdf-template', compact('products', 'totalValue'))
                  ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-stok-' . now()->format('Y-m-d') . '.pdf');
    }
}
