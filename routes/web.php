<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BrandController;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->middleware('auth');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

//product
Route::get('/add-product', function () {
    return view('Admin.add_product');
})->middleware(['auth'])->name('add.product');

Route::post('/insert-product', [ProductController::class, 'store'])->middleware(['auth']);

Route::get('/all-product', [ProductController::class, 'allProduct'])->middleware(['auth'])->name('all.product');

Route::get('/available-products', [ProductController::class, 'availableProducts'])->middleware(['auth'])->name('available.products');

Route::get('/purchase-products/{id}', [ProductController::class, 'purchaseData'])->middleware(['auth']);

Route::post('/insert-purchase-products', [ProductController::class, 'storePurchase'])->middleware(['auth']);


//invoice
Route::get('/add-invoice/{id}', [InvoiceController::class, 'formData'])->middleware(['auth']);

Route::get('/new-invoice', [InvoiceController::class, 'newformData'])->middleware(['auth'])->name('new.invoice');

Route::post('/insert-invoice', [InvoiceController::class, 'store'])->middleware(['auth']);

Route::get('/invoice-details', function () {
    return view('Admin.invoice_details');
})->middleware(['auth'])->name('invoice.details');

Route::get('/all-invoice', [InvoiceController::class, 'allInvoices'])->middleware(['auth'])->name('all.invoices');

Route::get('/sold-products', [InvoiceController::class, 'soldProducts'])->middleware(['auth'])->name('sold.products');
// Route::get('/delete', [InvoiceController::class,'delete']);


//order
Route::get('/add-order/{name}', [ProductController::class, 'formData'])->middleware(['auth'])->name('add.order');

Route::post('/insert-order', [OrderController::class, 'store'])->middleware(['auth']);

Route::get('/all-orders', [OrderController::class, 'ordersData'])->middleware(['auth'])->name('all.orders');

Route::get('/pending-orders', [OrderController::class, 'pendingOrders'])->middleware(['auth'])->name('pending.orders');

Route::get('/delivered-orders', [OrderController::class, 'deliveredOrders'])->middleware(['auth'])->name('delivered.orders');

Route::get('/new-order', [OrderController::class, 'newformData'])->middleware(['auth'])->name('new.order');

Route::post('/insert-new-order', [OrderController::class, 'newStore'])->middleware(['auth']);

// Optional: view all customers
Route::get('/all-customers', [CustomerController::class, 'index'])
    ->name('all.customers')
    ->middleware('auth');

// Show add customer form
Route::get('/add-customer', [CustomerController::class, 'create'])
    ->name('add.customer')
    ->middleware('auth');

// Store customer
Route::post('/insert-customer', [CustomerController::class, 'store'])
    ->name('insert.customer')
    ->middleware('auth');

// Edit customer form
Route::get('/customers/{id}/edit', [CustomerController::class, 'edit'])
    ->name('customers.edit')
    ->middleware('auth');

// Update customer
Route::put('/customers/{id}', [CustomerController::class, 'update'])
    ->name('customers.update')
    ->middleware('auth');

// Delete customer
Route::delete('/customers/{id}', [CustomerController::class, 'destroy'])
    ->name('customers.destroy')
    ->middleware('auth');

//supplier
// Show all suppliers
Route::get('/all-suppliers', [SupplierController::class, 'index'])
    ->name('suppliers.index')
    ->middleware('auth');

// Show add supplier form
Route::get('/add-supplier', [SupplierController::class, 'create'])
    ->name('add.supplier')
    ->middleware('auth');

// Store supplier
Route::post('/insert-supplier', [SupplierController::class, 'store'])
    ->name('insert.supplier')
    ->middleware('auth');

// Optional: view all suppliers
Route::get('/all-suppliers', [SupplierController::class, 'index'])
    ->name('all.suppliers')
    ->middleware('auth');

// Edit supplier
// Edit supplier form
Route::get('/suppliers/{id}/edit', [SupplierController::class, 'edit'])
->name('suppliers.edit')
->middleware('auth');

// Update supplier
Route::put('/suppliers/{id}', [SupplierController::class, 'update'])
->name('suppliers.update')
->middleware('auth');

// Delete supplier
Route::get('/delete-supplier/{id}', [SupplierController::class, 'destroy'])
    ->name('suppliers.destroy')
    ->middleware('auth');

// category
// Show all categories
Route::get('/all-categories', [CategoryController::class, 'index'])
    ->name('all.categories')
    ->middleware('auth');

// Show add category form
Route::get('/add-category', [CategoryController::class, 'create'])
    ->name('add.category')
    ->middleware('auth');

// Store category
Route::post('/insert-category', [CategoryController::class, 'store'])
    ->name('insert.category')
    ->middleware('auth');

// Edit category
// Edit category form
Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])
    ->name('categories.edit')
    ->middleware('auth');

// Update category
Route::put('/categories/{id}', [CategoryController::class, 'update'])
    ->name('categories.update')
    ->middleware('auth');

// Delete category
Route::delete('/delete-category/{id}', [CategoryController::class, 'destroy'])
    ->name('categories.destroy')
    ->middleware('auth');

// Brand
Route::middleware(['auth'])->group(function () {
    // Show all brands
    Route::get('/all-brands', [BrandController::class, 'index'])->name('all.brands');

    // Show add brand form
    Route::get('/add-brand', [BrandController::class, 'create'])->name('add.brand');

    // Store brand
    Route::post('/insert-brand', [BrandController::class, 'store'])->name('insert.brand');

    // Edit brand
    Route::get('/brands/{id}/edit', [BrandController::class, 'edit'])->name('brands.edit');

    // Update brand
    Route::put('/brands/{id}', [BrandController::class, 'update'])->name('brands.update');

    // Delete brand
    Route::delete('/delete-brand/{id}', [BrandController::class, 'destroy'])->name('brands.destroy');
});

require __DIR__ . '/auth.php';
