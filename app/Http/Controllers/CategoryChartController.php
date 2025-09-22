<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryChartController extends Controller
{
    public function getCategoryChart()
    {
        $categories = Category::all();
        $data = [];
        foreach ($categories as $category) {
            $data[$category->name] = Product::where('category_id', $category->id)->count();
        }

        return response()->json($data);
    }
}
