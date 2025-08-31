<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\DashboardController;


// ==================== AUTHENTICATED ROUTES ====================
Route::middleware(['auth'])->group(function () {

    Route::get('/', fn() => view('welcome'));
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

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

    // ==================== PURCHASES ====================
    Route::get('/purchase-product/{id}', [PurchaseController::class, 'purchaseForm'])->name('purchase.product');
    Route::post('/purchase-product/{id}', [PurchaseController::class, 'storePurchase'])->name('purchase.store');
    Route::post('/purchase-order/{id}/update-status', [PurchaseController::class, 'updatePurchaseStatus'])
        ->name('purchase.updateStatus');

    // -------------------------------- SALES -----------------------------------

    Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
    Route::get('/sales/pending', [SaleController::class, 'pendingSales'])->name('sales.pending');
    Route::get('/sales/create', [SaleController::class, 'create'])->name('sales.create');
    Route::post('/sales/store', [SaleController::class, 'store'])->name('sales.store');
    Route::get('/sales/{id}', [SaleController::class, 'show'])->name('sales.show');
    Route::put('/sales/{id}/update-status', [SaleController::class, 'updateStatus'])->name('sales.update_status');
    Route::get('/sales/{id}/invoice-pdf', [SaleController::class, 'generateInvoicePdf'])->name('sales.invoice.pdf');

    // -------------------------------- Dashboard pending purchase order -----------------------------------
    // web.php
    Route::get('/dashboard/pending-purchases', [PurchaseController::class, 'pendingPurchases'])->name('dashboard.pending');
    Route::post('/dashboard/pending-purchases/update/{id}', [PurchaseController::class, 'updatePurchaseStatus'])->name('dashboard.pending.update');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/low-stock-products', [DashboardController::class, 'lowStockProducts'])
    ->name('low-stock-products');

    // ==================== INVOICES ====================
    Route::get('/add-invoice/{id}', [InvoiceController::class, 'formData']);
    Route::get('/new-invoice', [InvoiceController::class, 'newformData'])->name('new.invoice');
    Route::post('/insert-invoice', [InvoiceController::class, 'store']);
    Route::get('/invoice-details', fn() => view('Admin.invoice_details'))->name('invoice.details');
    Route::get('/all-invoice', [InvoiceController::class, 'allInvoices'])->name('all.invoices');
    Route::get('/sold-products', [InvoiceController::class, 'soldProducts'])->name('sold.products');

    // ==================== ORDERS ====================
    Route::get('/add-order/{name}', [ProductController::class, 'formData'])->name('add.order');
    Route::post('/insert-order', [OrderController::class, 'store']);
    Route::get('/all-orders', [OrderController::class, 'ordersData'])->name('all.orders');
    Route::get('/pending-orders', [OrderController::class, 'pendingOrders'])->name('pending.orders');
    Route::get('/delivered-orders', [OrderController::class, 'deliveredOrders'])->name('delivered.orders');
    Route::get('/new-order', [OrderController::class, 'newformData'])->name('new.order');
    Route::post('/insert-new-order', [OrderController::class, 'newStore']);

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
    Route::get('/delete-supplier/{id}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');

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
});

require __DIR__ . '/auth.php';
