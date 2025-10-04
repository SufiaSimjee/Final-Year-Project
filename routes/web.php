<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryChartController;
use App\Http\Controllers\BrandChartController;
use App\Http\Controllers\SupplierChartController;

// get dashboard if logged in
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// ==================== AUTHENTICATED ROUTES ====================
Route::middleware(['auth'])->group(function () {
    // ==================== PRODUCTS ====================
    Route::get('/add-product', [ProductController::class, 'create'])->name('add.product');
    Route::post('/insert-product', [ProductController::class, 'store']);
    Route::get('/all-products', [ProductController::class, 'index'])->name('all.product');
    Route::get('/purchase-products/{id}', [ProductController::class, 'purchaseData']);
    Route::get('/available-products', [ProductController::class, 'availableProducts'])->name('available.products');
    Route::post('/insert-purchase-products', [ProductController::class, 'storePurchase']);
    Route::get('/edit-product/{id}', [ProductController::class, 'edit'])->name('edit.product');
    Route::put('/update-product/{id}', [ProductController::class, 'update'])->name('update.product');
    Route::delete('/delete-product/{id}', [ProductController::class, 'destroy'])->name('delete.product');

    // ==================== CATEGORIES ====================
    Route::get('/all-categories', [CategoryController::class, 'index'])->name('all.categories');
    Route::get('/add-category', [CategoryController::class, 'create'])->name('add.category');
    Route::post('/insert-category', [CategoryController::class, 'store'])->name('insert.category');
    Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/delete-category/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // ==================== BRANDS ====================
    Route::get('/all-brands', [BrandController::class, 'index'])->name('all.brands');
    Route::get('/add-brand', [BrandController::class, 'create'])->name('add.brand');
    Route::post('/insert-brand', [BrandController::class, 'store'])->name('insert.brand');
    Route::get('/brands/{id}/edit', [BrandController::class, 'edit'])->name('brands.edit');
    Route::put('/brands/{id}', [BrandController::class, 'update'])->name('brands.update');
    Route::delete('/delete-brand/{id}', [BrandController::class, 'destroy'])->name('brands.destroy');

    // ==================== PURCHASES ====================
    // Purchase Orders
    Route::get('purchase-orders/create/{supplier_id}', [PurchaseOrderController::class, 'create'])
        ->name('purchase-orders.create');
    Route::post('purchase-orders', [PurchaseOrderController::class, 'store'])->name('purchase-orders.store');
    Route::get('purchase-orders', [PurchaseOrderController::class, 'index'])->name('purchase-orders.index');
    Route::get('purchase-orders/{id}', [PurchaseOrderController::class, 'show'])->name('purchase-orders.show');
    Route::post('purchase-orders/{id}/update-status', [PurchaseOrderController::class, 'updateStatus'])->name('purchase-orders.updateStatus');
    Route::get('purchase-orders/pending', [PurchaseOrderController::class, 'pendingOrders'])->name('purchase-orders.pending');
    Route::get('purchase-orders/{id}/invoice', [PurchaseOrderController::class, 'generateInvoicePdf'])->name('purchase-orders.invoice');

    // -------------------------------- SALES -----------------------------------
    Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
    Route::get('/sales/pending', [SaleController::class, 'pendingSales'])->name('sales.pending');
    Route::get('/sales/create', [SaleController::class, 'create'])->name('sales.create');
    Route::post('/sales/store', [SaleController::class, 'store'])->name('sales.store');
    Route::get('/sales/{id}', [SaleController::class, 'show'])->name('sales.show');
    Route::put('/sales/{id}/update-status', [SaleController::class, 'updateStatus'])->name('sales.update_status');
    Route::get('/sales/{id}/invoice-pdf', [SaleController::class, 'generateInvoicePdf'])->name('sales.invoice.pdf');

    // -------------------------------- Dashboard  -----------------------------------
    Route::get('dashboard/pending-purchases', [PurchaseOrderController::class, 'pendingOrders'])->name('purchase-orders.pending');
    Route::post('/dashboard/pending-purchases/update/{id}', [PurchaseOrderController::class, 'updatePurchaseStatus'])->name('dashboard.pending.update');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/low-stock-products', [DashboardController::class, 'lowStockProducts'])->name('low-stock-products');

    // ==================== CUSTOMERS ====================
    Route::get('/all-customers', [CustomerController::class, 'index'])->name('all.customers');
    Route::get('/add-customer', [CustomerController::class, 'create'])->name('add.customer');
    Route::post('/insert-customer', [CustomerController::class, 'store'])->name('insert.customer');
    Route::get('/customers/{id}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
    Route::put('/customers/{id}', [CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/customers/{id}', [CustomerController::class, 'destroy'])->name('customers.destroy');

    // ==================== SUPPLIERS ====================
    Route::get('/all-suppliers', [SupplierController::class, 'index'])->name('all.suppliers');
    Route::get('/add-supplier', [SupplierController::class, 'create'])->name('add.supplier');
    Route::post('/insert-supplier', [SupplierController::class, 'store'])->name('insert.supplier');
    Route::get('/suppliers/{id}/edit', [SupplierController::class, 'edit'])->name('suppliers.edit');
    Route::put('/suppliers/{id}', [SupplierController::class, 'update'])->name('suppliers.update');
    Route::delete('/delete-supplier/{id}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');

    // -------------------------------- Chart Data endpoints ---------------------------------
    Route::get('/dashboard/monthly-revenue', [DashboardController::class, 'getMonthlyRevenue']);
    Route::get('/dashboard/monthly-spend', [DashboardController::class, 'getMonthlySpend']);

    //--------------------- total products in brand and category -------------------------
    Route::get('/brands/{id}/products', [ProductController::class, 'productsByBrand'])->name('brands.products');
    Route::get('/categories/{id}/products', [ProductController::class, 'productsByCategory'])->name('categories.products');

    //------------------------- Category and brand pie chart -----------------------------------
    Route::get('/category-chart', [CategoryChartController::class, 'getCategoryChart'])
     ->name('category.chart');
    Route::get('/brand-chart', [BrandChartController::class, 'getBrandChart'])
     ->name('brand.chart');
    Route::get('/top-suppliers', [SupplierChartController::class, 'topSuppliersChart'])->name('suppliers.chart');


});

require __DIR__ . '/auth.php';
