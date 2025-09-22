<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandChartController extends Controller
{
    public function getBrandChart()
    {
        $brands = Brand::all();
        $data = [];
        foreach ($brands as $brand) {
            $data[$brand->name] = Product::where('brand_id', $brand->id)->count();
        }

        return response()->json($data);
    }
}
