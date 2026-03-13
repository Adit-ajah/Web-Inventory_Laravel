<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - InventoryPro
|--------------------------------------------------------------------------
|
| Semua route aplikasi didefinisikan di sini.
| Menerapkan: Route dengan middleware auth dan role (poin h)
|
*/

// ============================================================
// AUTH ROUTES
// ============================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ============================================================
// AUTHENTICATED ROUTES
// ============================================================
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // --------------------------------------------------------
    // PRODUK
    // --------------------------------------------------------
    Route::resource('products', ProductController::class);

    // --------------------------------------------------------
    // KATEGORI (Admin only)
    // --------------------------------------------------------
    Route::resource('categories', CategoryController::class);

    // --------------------------------------------------------
    // TRANSAKSI
    // --------------------------------------------------------
    Route::prefix('transactions')->name('transactions.')->group(function () {
        Route::get('/', [TransactionController::class, 'index'])->name('index');
        Route::get('/stock-in', [TransactionController::class, 'createIn'])->name('stock-in');
        Route::post('/stock-in', [TransactionController::class, 'storeIn'])->name('stock-in.store');
        Route::get('/stock-out', [TransactionController::class, 'createOut'])->name('stock-out');
        Route::post('/stock-out', [TransactionController::class, 'storeOut'])->name('stock-out.store');
        Route::get('/{id}', [TransactionController::class, 'show'])->name('show');
    });

    // --------------------------------------------------------
    // LAPORAN (Admin only)
    // --------------------------------------------------------
    Route::prefix('reports')->name('reports.')->middleware('role:admin')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/stock', [ReportController::class, 'stockReport'])->name('stock');
        Route::get('/transactions', [ReportController::class, 'transactionReport'])->name('transactions');
        Route::get('/export/pdf', [ReportController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/export/excel', [ReportController::class, 'exportExcel'])->name('export.excel');
    });

    // --------------------------------------------------------
    // USER MANAGEMENT (Admin only)
    // --------------------------------------------------------
    Route::resource('users', UserController::class)->middleware('role:admin');
});
