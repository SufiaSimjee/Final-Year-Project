<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SupplierChartController extends Controller
{
public function topSuppliersChart()
{
    $startOfMonth = Carbon::now()->startOfMonth();
    $endOfMonth = Carbon::now()->endOfMonth();

    $suppliers = Supplier::select('suppliers.name', DB::raw('SUM(purchase_orders.total_quantity) as total_imported'))
        ->join('purchase_orders', 'suppliers.id', '=', 'purchase_orders.supplier_id')
        ->whereBetween('purchase_orders.created_at', [$startOfMonth, $endOfMonth])
        ->groupBy('suppliers.id', 'suppliers.name')
        ->orderByDesc('total_imported')
        ->get();

    $data = $suppliers->pluck('total_imported', 'name');

    return response()->json($data);
}

}
