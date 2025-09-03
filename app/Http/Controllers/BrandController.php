<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::all();
        return view('admin.all_brands', compact('brands'));
    }

    public function create()
    {
        return view('admin.add_brand');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:brands|max:255',
            'description' => 'nullable|string',
        ]);

        try {
            Brand::create($request->all());
            return redirect()->route('all.brands')->with('success', 'Brand added successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function edit($id)
    {
        $brand = Brand::findOrFail($id);
        return view('admin.edit_brand', compact('brand'));
    }

    public function update(Request $request, $id)
    {
        $brand = Brand::findOrFail($id);

        $request->validate([
            'name' => 'required|unique:brands,name,' . $id . '|max:255',
            'description' => 'nullable|string',
        ]);

        try {
            $brand->update($request->all());
            return redirect()->route('all.brands')->with('success', 'Brand updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function destroy($id)
    {
        $brand = Brand::findOrFail($id);

        try {
            $brand->delete();
            return redirect()->route('all.brands')->with('success', 'Brand deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('all.brands')->with('error', 'Failed to delete brand.');
        }
    }
}
