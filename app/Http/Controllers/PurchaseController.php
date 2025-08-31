<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\PurchaseOrder;

class PurchaseController extends Controller
{
     // Show purchase form
    // Show purchase form with purchase history
    public function purchaseForm($id)
    {
        $product = Product::findOrFail($id);
        $suppliers = Supplier::all();

        // Get all purchase orders for this product
        $purchaseHistory = PurchaseOrder::where('product_id', $id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('Admin.purchase_form', compact('product', 'suppliers', 'purchaseHistory'));
    }

    // Store purchase
    public function storePurchase(Request $request, $id)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
            'status' => 'required|in:pending,received',
        ]);

        $product = Product::findOrFail($id);

        $purchase = new PurchaseOrder();
        $purchase->product_id = $product->id;
        $purchase->supplier_id = $request->supplier_id;
        $purchase->quantity = $request->quantity;
        $purchase->unit_price = $request->unit_price;
        $purchase->total_price = $request->unit_price * $request->quantity;
        $purchase->status = $request->status;
        $purchase->save();

        // If store already has it, update product stock
        if ($request->status == 'received') {
            $product->stock_quantity += $request->quantity;
            $product->save();
        }

        return redirect()->route('all.product')->with('success', 'Purchase recorded successfully!');
    }

    public function updatePurchaseStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:pending,received',
    ]);

    $purchase = PurchaseOrder::findOrFail($id);
    $purchase->status = $request->status;
    $purchase->save();

    // If status changed to 'received', update product stock
    if ($request->status == 'received') {
        $product = $purchase->product;
        $product->stock_quantity += $purchase->quantity;
        $product->save();
    }

    return redirect()->back()->with('success', 'Status updated successfully!');
}

public function pendingPurchases()
{
    $pendingOrders = PurchaseOrder::with('product', 'supplier')
        ->where('status', 'pending')   // Only pending orders
        ->orderBy('created_at', 'desc')
        ->get();

    return view('admin.pending_purchases', compact('pendingOrders'));
}
}