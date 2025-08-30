<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function create()
    {
        return view('admin.add_category');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories|max:255',
            'description' => 'nullable|string',
        ]);

        try {
            Category::create($request->all());
            return redirect()->route('all.categories')->with('success', 'Category added successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.')->withInput();
        }
    }
    // Optional: Show all categories
    public function index()
    {
        $categories = Category::all();
        return view('admin.all_categories', compact('categories'));
    }

    // Show edit category form
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.edit_category', compact('category'));
    }

    // Update category data
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|unique:categories,name,' . $id . '|max:255',
            'description' => 'nullable|string',
        ]);

        try {
            $category->update($request->all());
            return redirect()->route('all.categories')->with('success', 'Category updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.')->withInput();
        }
    }

    // Delete category
    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        try {
            $category->delete();
            return redirect()->route('all.categories')->with('success', 'Category deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('all.categories')->with('error', 'Failed to delete category. Please try again.');
        }
    }
}
