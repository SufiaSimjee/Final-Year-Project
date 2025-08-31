<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Supplier;
use App\Models\PurchaseOrder;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Show form to create a new product
    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();
        return view('admin.add_product', compact('categories', 'brands'));
    }

    // Store a new product
    public function store(Request $request)
    {
        $request->validate([
            'product_code' => 'required|unique:products|max:255',
            'name' => 'required|max:255',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'description' => 'nullable|string',
            'specifications' => 'nullable|string',
            'color' => 'nullable|string',
            'stock_quantity' => 'required|integer',
            'sale_price' => 'required|numeric',
            'warranty_period' => 'nullable|integer',
            'low_stock_threshold' => 'required|integer',
            'image' => 'nullable|image',
        ]);

        try {
            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('products_image', 'public');
            }
            $product = Product::create([
                'product_code' => $request->input('product_code'),
                'name' => $request->input('name'),
                'description' => $request->input('description'),
                'specifications' => $request->input('specifications'),
                'color' => $request->input('color'),
                'stock_quantity' => $request->input('stock_quantity'),
                'sale_price' => $request->input('sale_price'),
                'warranty_period' => $request->input('warranty_period'),
                'low_stock_threshold' => $request->input('low_stock_threshold'),
                'image' => $imagePath,  // Store the file path
                'category_id' => $request->input('category_id'),
                'brand_id' => $request->input('brand_id'),
            ]);

            return redirect()->route('all.product')->with('success', 'Product added successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.')->withInput();
        }
    }
    // Show all products
    public function index()
    {
        $products = Product::all();
        return view('admin.all_product', compact('products'));
    }

    // Show the edit form for a product
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        $brands = Brand::all();

        return view('admin.edit_product', compact('product', 'categories', 'brands'));
    }

    // Update the product
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'product_code' => 'required|max:255|unique:products,product_code,' . $product->id,
            'name' => 'required|max:255',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'description' => 'nullable|string',
            'specifications' => 'nullable|string',
            'color' => 'nullable|string',
            'stock_quantity' => 'required|integer',
            'sale_price' => 'required|numeric',
            'warranty_period' => 'nullable|integer',
            'low_stock_threshold' => 'required|integer',
            'image' => 'nullable|image',
        ]);

        try {
            // Handle new image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($product->image && Storage::disk('public')->exists($product->image)) {
                    Storage::disk('public')->delete($product->image);
                }
                $imagePath = $request->file('image')->store('products_image', 'public');
            } else {
                $imagePath = $product->image; // keep old image if no new image uploaded
            }

            // Update product
            $product->update([
                'product_code' => $request->input('product_code'),
                'name' => $request->input('name'),
                'description' => $request->input('description'),
                'specifications' => $request->input('specifications'),
                'color' => $request->input('color'),
                'stock_quantity' => $request->input('stock_quantity'),
                'sale_price' => $request->input('sale_price'),
                'warranty_period' => $request->input('warranty_period'),
                'low_stock_threshold' => $request->input('low_stock_threshold'),
                'image' => $imagePath,
                'category_id' => $request->input('category_id'),
                'brand_id' => $request->input('brand_id'),
            ]);

            return redirect()->route('all.product')->with('success', 'Product updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update product. Please try again.')->withInput();
        }
    }


    // Delete product
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        try {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $product->delete();

            return redirect()->route('all.product')->with('success', 'Product deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('all.product')->with('error', 'Failed to delete product. Please try again.');
        }
    }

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
}
