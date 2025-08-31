<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Product;
use App\Models\Customer;
use App\Models\User;
use App\Mail\LowStockNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use PDF;

class SaleController extends Controller
{
    // Show form to create new sale
    public function create(Request $request)
    {
        $customers = Customer::all();
        $products = Product::all();

        // Get sales history, optionally filter by customer
        $salesQuery = Sale::with('customer')->orderBy('created_at', 'desc');
        if ($request->has('customer_id') && $request->customer_id != '') {
            $salesQuery->where('customer_id', $request->customer_id);
        }
        $sales = $salesQuery->get();

        return view('admin.add_sale', compact('customers', 'products', 'sales'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'products' => 'required|array',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($request) {

                $totalQuantity = 0;
                $totalPrice = 0;

                // Prepare products for lookup
                $productIds = collect($request->products)->pluck('product_id')->toArray();
                $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

                // Check stock availability before creating sale
                foreach ($request->products as $item) {
                    $product = $products[$item['product_id']];
                    if ($item['quantity'] > $product->stock_quantity) {
                        throw new \Exception("Cannot order more than available stock for product: {$product->name}");
                    }
                    $totalQuantity += $item['quantity'];
                    $totalPrice += $product->sale_price * $item['quantity'];
                }

                // Create Sale
                $sale = Sale::create([
                    'customer_id' => $request->customer_id,
                    'total_quantity' => $totalQuantity,
                    'total_price' => $totalPrice,
                    'order_status' => 'pending',
                ]);

                // Create SaleDetails and update stock
                foreach ($request->products as $item) {
                    $product = $products[$item['product_id']];

                    SaleDetail::create([
                        'sale_id' => $sale->id,
                        'product_id' => $product->id,
                        'quantity' => $item['quantity'],
                        'unit_price' => $product->sale_price,
                        'total_price' => $product->sale_price * $item['quantity'],
                    ]);

                    // Reduce stock
                    $product->stock_quantity -= $item['quantity'];
                    $product->save();

                    // Send low stock email if stock falls below threshold
                    if ($product->stock_quantity <= $product->low_stock_threshold) {
                        $admins = User::where('role', 'admin')->get();
                        foreach ($admins as $admin) {
                            Mail::to($admin->email)->send(new LowStockNotification($product));
                        }
                    }
                }
            });

            return redirect()->back()->with('success', 'Order recorded successfully!');
        } catch (\Exception $e) {
            // Catch any error and show it to the user
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    // List all sales
    public function index(Request $request)
    {
        $customers = Customer::all();
        $products = Product::all();

        $salesQuery = Sale::with('customer')->orderBy('created_at', 'desc');
        if ($request->has('customer_id') && $request->customer_id != '') {
            $salesQuery->where('customer_id', $request->customer_id);
        }
        $sales = $salesQuery->get();

        return view('sales.index', compact('customers', 'products', 'sales'));
    }

    // Show sale details
    public function show($id)
    {
        $sale = Sale::with('saleDetails.product', 'customer')->findOrFail($id);
        return view('admin.sale_details', compact('sale'));
    }


    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'order_status' => 'required|in:pending,completed,cancelled',
            'payment_status' => 'required|in:pending,paid',
        ]);

        $sale = Sale::findOrFail($id);
        $sale->order_status = $request->order_status;
        $sale->payment_status = $request->payment_status;
        $sale->save();

        return redirect()->back()->with('success', 'Sale status updated successfully!');
    }

public function pendingSales()
{
    $pendingSales = Sale::with(['customer', 'saleDetails.product'])
        ->where('order_status', 'pending')
        ->orderBy('created_at', 'desc')
        ->get();

    return view('admin.pending_sales', compact('pendingSales'));
}

public function generateInvoicePdf($id)
{
    $sale = Sale::with(['customer', 'saleDetails.product'])->findOrFail($id);

    $pdf = PDF::loadView('admin.invoice_pdf', compact('sale'))
              ->setPaper('a4', 'portrait');

    // Download the PDF with a filename
    return $pdf->download('Invoice_'.$sale->id.'.pdf');
}

}
