<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class PurchaseOrderController extends Controller
{
    // Show form to create a new purchase order
    public function create($supplier_id = null)
    {
        $suppliers = Supplier::all();
        $products = Product::all();

        $purchaseOrdersQuery = PurchaseOrder::with('supplier')->orderBy('created_at', 'desc');
        if ($supplier_id) {
            $purchaseOrdersQuery->where('supplier_id', $supplier_id);
        }
        $purchaseOrders = $purchaseOrdersQuery->get();

        return view('admin.add_purchase_order', compact('suppliers', 'products', 'purchaseOrders', 'supplier_id'));
    }

    // Store a new purchase order (stock NOT updated yet)
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'products' => 'required|array',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.price' => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $totalQuantity = 0;
                $totalPrice = 0;

                $productIds = collect($request->products)->pluck('product_id')->toArray();
                $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

                foreach ($request->products as $item) {
                    $totalQuantity += $item['quantity'];
                    $totalPrice += $item['quantity'] * $item['price'];
                }

                $purchaseOrder = PurchaseOrder::create([
                    'supplier_id' => $request->supplier_id,
                    'total_quantity' => $totalQuantity,
                    'total_price' => $totalPrice,
                    'order_status' => 'pending',
                    'payment_status' => 'pending',
                ]);

                foreach ($request->products as $item) {
                    PurchaseOrderItem::create([
                        'purchase_order_id' => $purchaseOrder->id,
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                        'subtotal' => $item['quantity'] * $item['price'],
                    ]);
                }
            });

            return redirect()->back()->with('success', 'Purchase order recorded successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    // List all purchase orders
    public function index(Request $request)
    {
        $suppliers = Supplier::all();
        $products = Product::all();

        $purchaseOrdersQuery = PurchaseOrder::with('supplier')->orderBy('created_at', 'desc');
        if ($request->has('supplier_id') && $request->supplier_id != '') {
            $purchaseOrdersQuery->where('supplier_id', $request->supplier_id);
        }
        $purchaseOrders = $purchaseOrdersQuery->get();

        return view('admin.purchase_orders.index', compact('suppliers', 'products', 'purchaseOrders'));
    }

    // Show details of a purchase order
    public function show($id)
    {
        $purchaseOrder = PurchaseOrder::with(['supplier', 'items.product'])->findOrFail($id);
        return view('admin.purchase_details', compact('purchaseOrder'));
    }

    // Update order & payment status (increment stock when received)
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'order_status' => 'required|in:pending,received',
            'payment_status' => 'required|in:pending,paid',
        ]);

        $purchaseOrder = PurchaseOrder::with('items.product')->findOrFail($id);

        // Increment stock only if moving from pending -> received
        if ($purchaseOrder->order_status != 'received' && $request->order_status == 'received') {
            foreach ($purchaseOrder->items as $item) {
                $product = $item->product;
                $product->stock_quantity += $item->quantity;
                $product->save();
            }
        }

        $purchaseOrder->order_status = $request->order_status;
        $purchaseOrder->payment_status = $request->payment_status;
        $purchaseOrder->save();

        return redirect()->back()->with('success', 'Purchase order status updated successfully!');
    }

    // List pending purchase orders
    public function pendingOrders()
    {
        $pendingOrders = PurchaseOrder::with(['supplier', 'items.product'])
            ->where('order_status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.pending_purchases', compact('pendingOrders'));
    }

    // Generate PDF invoice for a purchase order
    public function generateInvoicePdf($id)
    {
        $purchaseOrder = PurchaseOrder::with(['supplier', 'items.product'])->findOrFail($id);

        $pdf = Pdf::loadView('admin.purchase_orders_invoice_pdf', compact('purchaseOrder'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('PurchaseOrder_' . $purchaseOrder->id . '.pdf');
    }
}
