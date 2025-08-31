<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Customer;
use App\Models\Product;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with summary counts and low-stock products.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Summary counts
        $totalSuppliers = Supplier::count();
        $totalCategories = Category::count();
        $totalBrands = Brand::count();
        $totalCustomers = Customer::count();

        // Low-stock products including id
        $lowStockProducts = Product::whereColumn('stock_quantity', '<', 'low_stock_threshold')
            ->select('id', 'product_code', 'name', 'stock_quantity', 'low_stock_threshold', 'image')
            ->get();

        // Pass all variables to the dashboard view
        return view('dashboard', compact(
            'totalSuppliers',
            'totalCategories',
            'totalBrands',
            'totalCustomers',
            'lowStockProducts'
        ));
    }

    /**
     * Show products with stock below their low stock threshold
     * (for a separate page if needed)
     *
     * @return \Illuminate\View\View
     */
    public function lowStockProducts()
    {
        $lowStockProducts = Product::whereColumn('stock_quantity', '<', 'low_stock_threshold')
            ->select('id', 'product_code', 'name', 'stock_quantity', 'low_stock_threshold', 'image')
            ->get();

        return view('low_stock_products', compact('lowStockProducts'));
    }
}
