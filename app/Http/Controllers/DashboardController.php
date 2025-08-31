<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Customer;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with summary counts.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $totalSuppliers = Supplier::count();
        $totalCategories = Category::count();
        $totalBrands = Brand::count();
        $totalCustomers = Customer::count();

        return view('dashboard', compact(
            'totalSuppliers',
            'totalCategories',
            'totalBrands',
            'totalCustomers'
        ));
    }
}
