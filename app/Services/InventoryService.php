<?php

namespace App\Services;

use App\Interfaces\InventoryRepositoryInterface;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

/**
 * InventoryService
 *
 * Service layer untuk logika bisnis manajemen inventaris.
 * Menerapkan: Service pattern, implements Interface (poin h & e)
 * Namespace: App\Services (poin i)
 *
 * @package App\Services
 */
class InventoryService implements InventoryRepositoryInterface
{
    /**
     * Model produk
     *
     * @var Product
     */
    protected Product $product;

    /**
     * Constructor - Dependency Injection
     *
     * @param Product $product Model produk
     */
    public function __construct(Product $product)
    {
        $this->product = $product;
    }

    /**
     * {@inheritdoc}
     */
    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return $this->product
            ->with(['category'])
            ->active()
            ->latest()
            ->paginate($perPage);
    }

    /**
     * {@inheritdoc}
     */
    public function findById(int $id): mixed
    {
        return $this->product->with(['category', 'transactions'])->findOrFail($id);
    }

    /**
     * {@inheritdoc}
     */
    public function create(array $data): mixed
    {
        // Generate SKU otomatis jika tidak ada
        if (empty($data['sku'])) {
            $data['sku'] = Product::generateSku();
        }

        return $this->product->create($data);
    }

    /**
     * {@inheritdoc}
     */
    public function update(int $id, array $data): bool
    {
        $product = $this->findById($id);
        return $product->update($data);
    }

    /**
     * {@inheritdoc}
     */
    public function delete(int $id): bool
    {
        $product = $this->findById($id);
        return $product->delete();
    }

    // =============================================
    // TRANSAKSI STOK
    // =============================================

    /**
     * Proses transaksi stok masuk
     * Menerapkan: DB Transaction, if-else, method (poin d & e)
     *
     * @param  int    $productId ID produk
     * @param  int    $quantity  Jumlah masuk
     * @param  float  $price     Harga per unit
     * @param  string $notes     Catatan
     * @param  int    $userId    ID user yang input
     * @return Transaction
     * @throws Exception
     */
    public function processStockIn(
        int $productId,
        int $quantity,
        float $price,
        string $notes = '',
        int $userId = 0
    ): Transaction {
        // Validasi quantity harus positif
        if ($quantity <= 0) {
            throw new Exception('Jumlah stok masuk harus lebih dari 0.');
        }

        // Gunakan DB Transaction untuk konsistensi data
        return DB::transaction(function () use ($productId, $quantity, $price, $notes, $userId) {
            // Ambil produk dengan lock
            $product = Product::lockForUpdate()->findOrFail($productId);

            // Hitung total harga
            $totalPrice = $quantity * $price;

            // Buat record transaksi
            $transaction = Transaction::create([
                'user_id'      => $userId,
                'product_id'   => $productId,
                'type'         => 'in',
                'quantity'     => $quantity,
                'price'        => $price,
                'total_price'  => $totalPrice,
                'reference_no' => Transaction::generateReferenceNo('in'),
                'notes'        => $notes,
                'created_by'   => $userId,
            ]);

            // Update stok produk (increment)
            $product->increment('stock', $quantity);

            Log::info("Stock IN: Product {$productId}, Qty: {$quantity}, By User: {$userId}");

            return $transaction;
        });
    }

    /**
     * Proses transaksi stok keluar
     * Menerapkan: Validasi stok, DB Transaction (poin d)
     *
     * @param  int    $productId ID produk
     * @param  int    $quantity  Jumlah keluar
     * @param  float  $price     Harga per unit
     * @param  string $notes     Catatan
     * @param  int    $userId    ID user
     * @return Transaction
     * @throws Exception
     */
    public function processStockOut(
        int $productId,
        int $quantity,
        float $price,
        string $notes = '',
        int $userId = 0
    ): Transaction {
        // Validasi quantity
        if ($quantity <= 0) {
            throw new Exception('Jumlah stok keluar harus lebih dari 0.');
        }

        return DB::transaction(function () use ($productId, $quantity, $price, $notes, $userId) {
            $product = Product::lockForUpdate()->findOrFail($productId);

            // Cek stok mencukupi
            if ($product->stock < $quantity) {
                throw new Exception(
                    "Stok tidak mencukupi. Stok tersedia: {$product->stock}, diminta: {$quantity}"
                );
            }

            $totalPrice = $quantity * $price;

            $transaction = Transaction::create([
                'user_id'      => $userId,
                'product_id'   => $productId,
                'type'         => 'out',
                'quantity'     => $quantity,
                'price'        => $price,
                'total_price'  => $totalPrice,
                'reference_no' => Transaction::generateReferenceNo('out'),
                'notes'        => $notes,
                'created_by'   => $userId,
            ]);

            // Kurangi stok produk (decrement)
            $product->decrement('stock', $quantity);

            Log::info("Stock OUT: Product {$productId}, Qty: {$quantity}, By User: {$userId}");

            return $transaction;
        });
    }

    // =============================================
    // STATISTIK & LAPORAN
    // =============================================

    /**
     * Ambil statistik ringkasan dashboard
     * Menerapkan: Array untuk menyimpan multiple data (poin f)
     *
     * @return array<string, mixed> Data statistik
     */
    public function getDashboardStats(): array
    {
        // Array untuk menyimpan statistik
        $stats = [
            'total_products'     => Product::active()->count(),
            'total_categories'   => \App\Models\Category::active()->count(),
            'low_stock_count'    => Product::active()->lowStock()->count(),
            'out_of_stock_count' => Product::active()->where('stock', 0)->count(),
            'total_stock_in'     => Transaction::where('type', 'in')
                                        ->whereMonth('created_at', now()->month)
                                        ->sum('quantity'),
            'total_stock_out'    => Transaction::where('type', 'out')
                                        ->whereMonth('created_at', now()->month)
                                        ->sum('quantity'),
        ];

        return $stats;
    }

    /**
     * Ambil data chart pergerakan stok 7 hari terakhir
     * Menerapkan: Penggunaan array dan loop (poin d & f)
     *
     * @return array<string, array> Data untuk chart
     */
    public function getStockMovementChart(): array
    {
        // Array untuk label dan data chart
        $labels  = [];
        $dataIn  = [];
        $dataOut = [];

        // Loop 7 hari ke belakang (poin d - pengulangan for)
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);

            // Tambahkan label tanggal
            $labels[] = $date->format('d M');

            // Hitung total masuk hari ini
            $dataIn[] = Transaction::where('type', 'in')
                ->whereDate('created_at', $date->format('Y-m-d'))
                ->sum('quantity');

            // Hitung total keluar hari ini
            $dataOut[] = Transaction::where('type', 'out')
                ->whereDate('created_at', $date->format('Y-m-d'))
                ->sum('quantity');
        }

        return [
            'labels'   => $labels,
            'data_in'  => $dataIn,
            'data_out' => $dataOut,
        ];
    }

    /**
     * Cari produk berdasarkan keyword
     *
     * @param  string $keyword    Kata kunci pencarian
     * @param  int    $categoryId Filter kategori (opsional)
     * @return LengthAwarePaginator
     */
    public function searchProducts(string $keyword = '', int $categoryId = 0): LengthAwarePaginator
    {
        $query = Product::with('category')->active();

        // If-else untuk filter
        if (!empty($keyword)) {
            $query->search($keyword);
        }

        if ($categoryId > 0) {
            $query->where('category_id', $categoryId);
        }

        return $query->latest()->paginate(15);
    }

    /**
     * Hitung total nilai inventaris
     *
     * @return float Total nilai (harga x stok semua produk)
     */
    public function calculateTotalInventoryValue(): float
    {
        // Ambil semua produk aktif
        $products = Product::active()->get(['price', 'stock']);

        $totalValue = 0.0;

        // Loop untuk kalkulasi total nilai (poin d - pengulangan foreach)
        foreach ($products as $product) {
            $totalValue += $product->price * $product->stock;
        }

        return $totalValue;
    }
}
