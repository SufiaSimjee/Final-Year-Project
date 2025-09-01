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

        // Most bought product (by total quantity purchased)
        $mostBoughtProduct = PurchaseOrder::select(
            'product_id',
            DB::raw('SUM(quantity) as total_purchased')
        )
            ->groupBy('product_id')
            ->orderByDesc('total_purchased')
            ->with('product')
            ->first();

        // Least bought product (including products with zero purchases)
        $leastBoughtProduct = Product::leftJoin('purchase_orders', 'products.id', '=', 'purchase_orders.product_id')
            ->select(
                'products.id',
                'products.name',
                'products.product_code',
                'products.image',
                DB::raw('COALESCE(SUM(purchase_orders.quantity), 0) as total_purchased')
            )
            ->groupBy('products.id', 'products.name', 'products.product_code', 'products.image')
            ->orderBy('total_purchased', 'asc')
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

    public function getMonthlyRevenue()
{
    $monthlyRevenue = DB::table('sales')
        ->select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('SUM(total_price) as total_revenue')
        )
        ->where('order_status', 'completed')
        ->whereYear('created_at', now()->year)
        ->groupBy(DB::raw('MONTH(created_at)'))
        ->pluck('total_revenue', 'month');

    $fullRevenue = [];
    for ($i = 1; $i <= 12; $i++) {
        $fullRevenue[$i] = $monthlyRevenue->get($i, 0);
    }

    return response()->json($fullRevenue);
}

public function getMonthlySpend()
{
    $monthlySpend = DB::table('purchase_orders')
        ->select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('SUM(total_price) as total_spent')
        )
        ->where('status', 'received')
        ->whereYear('created_at', now()->year)
        ->groupBy(DB::raw('MONTH(created_at)'))
        ->pluck('total_spent', 'month');

    $fullSpend = [];
    for ($i = 1; $i <= 12; $i++) {
        $fullSpend[$i] = $monthlySpend->get($i, 0);
    }

    return response()->json($fullSpend);
}
}
