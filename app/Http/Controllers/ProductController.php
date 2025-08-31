<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Supplier;
use App\Models\PurchaseOrder;
use App\Models\User;
use App\Mail\LowStockNotification;
use Illuminate\Support\Facades\Mail;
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
    // public function update(Request $request, $id)
    // {
    //     $product = Product::findOrFail($id);

    //     $request->validate([
    //         'product_code' => 'required|max:255|unique:products,product_code,' . $product->id,
    //         'name' => 'required|max:255',
    //         'category_id' => 'required|exists:categories,id',
    //         'brand_id' => 'required|exists:brands,id',
    //         'description' => 'nullable|string',
    //         'specifications' => 'nullable|string',
    //         'color' => 'nullable|string',
    //         'stock_quantity' => 'required|integer',
    //         'sale_price' => 'required|numeric',
    //         'warranty_period' => 'nullable|integer',
    //         'low_stock_threshold' => 'required|integer',
    //         'image' => 'nullable|image',
    //     ]);

    //     try {
    //         // Handle new image upload
    //         if ($request->hasFile('image')) {
    //             // Delete old image if exists
    //             if ($product->image && Storage::disk('public')->exists($product->image)) {
    //                 Storage::disk('public')->delete($product->image);
    //             }
    //             $imagePath = $request->file('image')->store('products_image', 'public');
    //         } else {
    //             $imagePath = $product->image; // keep old image if no new image uploaded
    //         }

    //         // Update product
    //         $product->update([
    //             'product_code' => $request->input('product_code'),
    //             'name' => $request->input('name'),
    //             'description' => $request->input('description'),
    //             'specifications' => $request->input('specifications'),
    //             'color' => $request->input('color'),
    //             'stock_quantity' => $request->input('stock_quantity'),
    //             'sale_price' => $request->input('sale_price'),
    //             'warranty_period' => $request->input('warranty_period'),
    //             'low_stock_threshold' => $request->input('low_stock_threshold'),
    //             'image' => $imagePath,
    //             'category_id' => $request->input('category_id'),
    //             'brand_id' => $request->input('brand_id'),
    //         ]);

    //         return redirect()->route('all.product')->with('success', 'Product updated successfully!');
    //     } catch (\Exception $e) {
    //         return redirect()->back()->with('error', 'Failed to update product. Please try again.')->withInput();
    //     }
    // }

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
        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products_image', 'public');
        } else {
            $imagePath = $product->image;
        }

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

        // Send low stock email if stock below threshold
        if ($product->stock_quantity <= $product->low_stock_threshold) {
            $admins = User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                Mail::to($admin->email)->send(new LowStockNotification($product));
            }
        }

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

   
}
