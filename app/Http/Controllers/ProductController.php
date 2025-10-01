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
    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();
        return view('admin.add_product', compact('categories', 'brands'));
    }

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
            'warranty_period' => 'nullable|integer|max:12',
            'low_stock_threshold' => 'required|integer',
            'image' => 'required|mimes:jpeg,jpg,png|max:2048',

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
                'image' => $imagePath,
                'category_id' => $request->input('category_id'),
                'brand_id' => $request->input('brand_id'),
            ]);

            // Check if the product stock has fallen below the defined low stock threshold
            if ($product->stock_quantity <= $product->low_stock_threshold) {
                // Retrieve all users with roles 'admin' or 'manager' to notify them
                $users = User::whereIn('role', ['admin', 'manager'])->get();
                 // Send a low stock notification email to each admin and manager
                foreach ($users as $user) {
                    Mail::to($user->email)->send(new LowStockNotification($product));
                }
            }
            return redirect()->route('all.product')->with('success', 'Product added successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.')->withInput();
        }
    }

    public function index()
    {
        $products = Product::all();
        return view('admin.all_product', compact('products'));
    }


    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        $brands = Brand::all();

        return view('admin.edit_product', compact('product', 'categories', 'brands'));
    }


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
            'warranty_period' => 'nullable|integer|max:12',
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
                $users = User::whereIn('role', ['admin', 'manager'])->get();
                foreach ($users as $user) {
                    Mail::to($user->email)->send(new LowStockNotification($product));
                }
            }

            return redirect()->route('all.product')->with('success', 'Product updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update product. Please try again.')->withInput();
        }
    }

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

    public function productsByBrand($brandId)
    {
        // Get brand with its products and their categories
        $brand = Brand::findOrFail($brandId);
        $products = Product::with('category')
            ->where('brand_id', $brandId)
            ->get();

        $productCount = $products->count();

        return view('admin.brand_products', compact('brand', 'products', 'productCount'));
    }

    public function productsByCategory($categoryId)
    {
        // Get category with its products and their brands
        $category = Category::findOrFail($categoryId);
        $products = Product::with('brand')
            ->where('category_id', $categoryId)
            ->get();

        $productCount = $products->count();

        return view('admin.category_products', compact('category', 'products', 'productCount'));
    }
}