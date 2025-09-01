<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Customer;
use App\Models\Product;
use App\Models\PurchaseOrder;
use Illuminate\Support\Facades\DB;
use App\Models\SaleDetail;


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

        // Low-stock products
        $lowStockProducts = Product::whereColumn('stock_quantity', '<', 'low_stock_threshold')
            ->select('id', 'product_code', 'name', 'stock_quantity', 'low_stock_threshold', 'image')
            ->get();

        // Most bought product (by number of purchase orders)
        $mostBoughtProduct = PurchaseOrder::select('product_id', DB::raw('COUNT(id) as order_count'))
            ->groupBy('product_id')
            ->orderByDesc('order_count')
            ->with('product')
            ->first();

        // Least bought product (including products with zero orders)
        $leastBoughtProduct = Product::leftJoin('purchase_orders', 'products.id', '=', 'purchase_orders.product_id')
            ->select(
                'products.id',
                'products.name',
                'products.product_code',
                'products.image',
                DB::raw('COUNT(purchase_orders.id) as order_count')
            )
            ->groupBy('products.id', 'products.name', 'products.product_code', 'products.image')
            ->orderBy('order_count', 'asc')
            ->first();

        // Most sold product (based on total quantity in sale_details)
        $mostSoldProduct = DB::table('sale_details')
            ->select('product_id', DB::raw('SUM(quantity) as total_sold'))
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->first();

        // Least sold product (including products with 0 sales)
        $leastSoldProduct = Product::leftJoin('sale_details', 'products.id', '=', 'sale_details.product_id')
            ->select(
                'products.id',
                'products.name',
                'products.product_code',
                'products.image',
                DB::raw('COALESCE(SUM(sale_details.quantity),0) as total_sold')
            )
            ->groupBy('products.id', 'products.name', 'products.product_code', 'products.image')
            ->orderBy('total_sold', 'asc')
            ->first();

        return view('dashboard', compact(
            'totalSuppliers',
            'totalCategories',
            'totalBrands',
            'totalCustomers',
            'lowStockProducts',
            'mostBoughtProduct',
            'leastBoughtProduct',
            'mostSoldProduct',
            'leastSoldProduct'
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

    public function privacyPolicy()
    {
        return view('privacy_policy'); 
    }
}
