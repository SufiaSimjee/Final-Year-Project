@extends('layouts.admin_master')

@section('content')
<main>
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header">
                        <h1 class="text-center font-weight-light my-4"><b>Edit Product</b></h1>
                    </div>
                    <div class="card-body">
                        <x-alert-errors />

                        <form method="POST" action="{{ route('update.product', $product->id) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <!-- Left Column -->
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1" for="product_code">Product Code</label>
                                        <input type="text" class="form-control py-3" name="product_code" value="{{ old('product_code', $product->product_code) }}" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="small mb-1" for="name">Product Name</label>
                                        <input type="text" class="form-control py-3" name="name" value="{{ old('name', $product->name) }}" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="small mb-1" for="category_id">Category</label>
                                        <select class="form-control" name="category_id" required>
                                            <option value="">Select Category</option>
                                            @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="small mb-1" for="brand_id">Brand</label>
                                        <select class="form-control" name="brand_id" required>
                                            <option value="">Select Brand</option>
                                            @foreach($brands as $brand)
                                            <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>
                                                {{ $brand->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="small mb-1" for="stock_quantity">Stock Quantity</label>
                                        <input type="number" class="form-control py-3" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="small mb-1" for="sale_price">Sale Price</label>
                                        <input type="number" step="0.01" class="form-control py-3" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="small mb-1" for="warranty_period">Warranty Period (months)</label>
                                        <input type="number" class="form-control py-3" name="warranty_period" value="{{ old('warranty_period', $product->warranty_period) }}">
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="small mb-1" for="low_stock_threshold">Low Stock Threshold</label>
                                        <input type="number" class="form-control py-3" name="low_stock_threshold" value="{{ old('low_stock_threshold', $product->low_stock_threshold) }}">
                                    </div>
                                </div>

                                <!-- Right Column -->
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1" for="description">Description</label>
                                        <textarea class="form-control py-3" name="description" rows="5">{{ old('description', $product->description) }}</textarea>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="small mb-1" for="specifications">Specifications</label>
                                        <textarea class="form-control py-3" name="specifications" rows="5">{{ old('specifications', $product->specifications) }}</textarea>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="small mb-1" for="color">Color</label>
                                        <input type="text" class="form-control py-3" name="color" value="{{ old('color', $product->color) }}">
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="small mb-1">Current Image</label><br>
                                        @if($product->image)
                                        <img src="{{ asset('storage/'.$product->image) }}" alt="Product Image" class="img-fluid mb-2" style="max-height: 200px;">
                                        @else
                                        <p>No image uploaded</p>
                                        @endif
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="small mb-1" for="image">Change Image</label>
                                        <input type="file" class="form-control py-3" name="image">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mt-4 mb-0">
                                <button type="submit" class="btn btn-primary btn-block">Update Product</button>
                                <a href="{{ route('all.product') }}" class="btn btn-secondary btn-block mt-2">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
