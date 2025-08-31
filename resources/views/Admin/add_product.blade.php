@extends('layouts.admin_master')

@section('content')
<main>
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header">
                        <h1 class="text-center font-weight-light my-4"><b>Add New Product</b></h1>
                    </div>
                    <div class="card-body">
                        <x-alert-errors />

                        <form method="POST" action="{{ url('/insert-product') }}" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <!-- Left Column -->
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="product_code" class="small mb-1">Product Code</label>
                                        <input type="text" class="form-control py-3" name="product_code" value="{{ old('product_code') }}" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="name" class="small mb-1">Product Name</label>
                                        <input type="text" class="form-control py-3" name="name" value="{{ old('name') }}" required>
                                    </div>

                                    <!-- Category Dropdown -->
                                    <div class="form-group mb-3">
                                        <label for="category_id" class="small mb-1">Category</label>
                                        <select class="form-control" name="category_id" required>
                                            <option value="">Select Category</option>
                                            @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Brand Dropdown -->
                                    <div class="form-group mb-3">
                                        <label for="brand_id" class="small mb-1">Brand</label>
                                        <select class="form-control" name="brand_id" required>
                                            <option value="">Select Brand</option>
                                            @foreach($brands as $brand)
                                            <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="stock_quantity" class="small mb-1">Stock Quantity</label>
                                        <input type="number" class="form-control py-3" name="stock_quantity" value="{{ old('stock_quantity') }}" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="sale_price" class="small mb-1">Sale Price</label>
                                        <input type="number" step="0.01" class="form-control py-3" name="sale_price" value="{{ old('sale_price') }}" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="warranty_period" class="small mb-1">Warranty Period (months)</label>
                                        <input type="number" class="form-control py-3" name="warranty_period" value="{{ old('warranty_period') }}">
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="low_stock_threshold" class="small mb-1">Low Stock Threshold</label>
                                        <input type="number" class="form-control py-3" name="low_stock_threshold" value="{{ old('low_stock_threshold', 10) }}">
                                    </div>
                                </div>

                                <!-- Right Column -->
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="description" class="small mb-1">Description</label>
                                        <textarea class="form-control py-3" name="description" rows="5">{{ old('description') }}</textarea>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="specifications" class="small mb-1">Specifications</label>
                                        <textarea class="form-control py-3" name="specifications" rows="5">{{ old('specifications') }}</textarea>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="color" class="small mb-1">Color</label>
                                        <input type="text" class="form-control py-3" name="color" value="{{ old('color') }}">
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="image" class="small mb-1">Product Image</label>
                                        <input type="file" class="form-control py-3" name="image">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mt-4 mb-0">
                                <button type="submit" class="btn btn-primary btn-block">Submit</button>
                              
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
