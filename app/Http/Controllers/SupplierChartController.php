<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class SupplierChartController extends Controller
{
    public function topSuppliersChart()
    {
        $suppliers = Supplier::select('suppliers.name', DB::raw('SUM(purchase_orders.total_quantity) as total_imported'))
            ->join('purchase_orders', 'suppliers.id', '=', 'purchase_orders.supplier_id')
            ->groupBy('suppliers.id', 'suppliers.name')
            ->orderByDesc('total_imported')
            ->get();

        $data = $suppliers->pluck('total_imported', 'name');

        return response()->json($data);
    }
}
