<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

// ── Auth Routes ──────────────────────────────────────────────────
Route::get('/', fn() => redirect()->route('login'));
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ── Protected Routes ─────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── POS (Admin + Cashier) ────────────────────────────────────
    Route::middleware('role:admin,cashier')->group(function () {
        Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
        Route::get('/pos/products', [PosController::class, 'getProducts'])->name('pos.products');
        Route::post('/pos/sale', [PosController::class, 'processSale'])->name('pos.sale');
        Route::post('/pos/hold', [PosController::class, 'holdSale'])->name('pos.hold');
        Route::post('/pos/resume/{heldSale}', [PosController::class, 'resumeSale'])->name('pos.resume');
        Route::delete('/pos/held/{heldSale}', [PosController::class, 'deleteHeldSale'])->name('pos.held.delete');
    });

    // ── Products (Admin + Manager) ───────────────────────────────
    Route::middleware('role:admin,manager')->group(function () {
        Route::resource('products', ProductController::class);
        Route::resource('categories', CategoryController::class)->except(['show', 'create', 'edit']);
    });

    // ── Customers (Admin + Cashier) ──────────────────────────────
    Route::middleware('role:admin,cashier,manager')->group(function () {
        Route::resource('customers', CustomerController::class);
    });

    // ── Suppliers (Admin + Manager) ──────────────────────────────
    Route::middleware('role:admin,manager')->group(function () {
        Route::resource('suppliers', SupplierController::class);
    });

    // ── Purchases (Admin + Manager) ──────────────────────────────
    Route::middleware('role:admin,manager')->group(function () {
        Route::resource('purchases', PurchaseController::class)->only(['index', 'create', 'store', 'show']);
    });

    // ── Inventory (Admin + Manager) ──────────────────────────────
    Route::middleware('role:admin,manager')->group(function () {
        Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
        Route::post('/inventory/{product}/adjust', [InventoryController::class, 'adjustStock'])->name('inventory.adjust');
    });

    // ── Sales (All authenticated) ────────────────────────────────
    Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
    Route::get('/sales/{sale}', [SaleController::class, 'show'])->name('sales.show');
    Route::get('/sales/{sale}/invoice', [SaleController::class, 'invoice'])->name('sales.invoice');
    Route::get('/sales/{sale}/receipt', [SaleController::class, 'receipt'])->name('sales.receipt');
    Route::post('/sales/{sale}/direct-print', [\App\Http\Controllers\DirectPrintController::class, 'printReceipt'])->name('sales.direct-print');

    // ── Expenses (Admin + Manager) ───────────────────────────────
    Route::middleware('role:admin,manager')->group(function () {
        Route::resource('expenses', ExpenseController::class)->except(['show']);
    });

    // ── Reports (Admin + Manager) ────────────────────────────────
    Route::middleware('role:admin,manager')->prefix('reports')->name('reports.')->group(function () {
        Route::get('/sales', [ReportController::class, 'sales'])->name('sales');
        Route::get('/products', [ReportController::class, 'products'])->name('products');
        Route::get('/inventory', [ReportController::class, 'inventory'])->name('inventory');
        Route::get('/expenses', [ReportController::class, 'expenses'])->name('expenses');
        Route::get('/profit-loss', [ReportController::class, 'profitLoss'])->name('profit-loss');
    });

    // ── Settings (Admin only) ────────────────────────────────────
    Route::middleware('role:admin')->group(function () {
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    });
});
