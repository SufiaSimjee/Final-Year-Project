@extends('layouts.admin_master')

@section('content')
<main>
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg border-0 rounded-lg mt-5">

                    <!-- Card Header -->
                    <div class="card-header text-center bg-light">
                        <h1 class="my-4"><b>Edit Product</b></h1>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body">
                        <!-- Display Validation Errors -->
                        <x-alert-errors class="mb-4" />

                        <!-- Edit Product Form -->
                        <form method="POST" action="{{ route('update.product', $product->id) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <!-- Left Column -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="productCode" class="form-label">Product Code</label>
                                        <input type="text" class="form-control" id="productCode" name="product_code" value="{{ old('product_code', $product->product_code) }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="productName" class="form-label">Product Name</label>
                                        <input type="text" class="form-control" id="productName" name="name" value="{{ old('name', $product->name) }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="category_id" class="form-label">Category</label>
                                        <select class="form-select" name="category_id" required>
                                            <option value="">Select Category</option>
                                            @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="brand_id" class="form-label">Brand</label>
                                        <select class="form-select" name="brand_id" required>
                                            <option value="">Select Brand</option>
                                            @foreach($brands as $brand)
                                            <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>
                                                {{ $brand->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="stockQuantity" class="form-label">Stock Quantity</label>
                                        <input type="number" class="form-control" id="stockQuantity" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="salePrice" class="form-label">Sale Price</label>
                                        <input type="number" step="0.01" class="form-control" id="salePrice" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="warrantyPeriod" class="form-label">Warranty Period (months)</label>
                                        <input type="number" class="form-control" id="warrantyPeriod" name="warranty_period" value="{{ old('warranty_period', $product->warranty_period) }}">
                                    </div>

                                    <div class="mb-3">
                                        <label for="lowStockThreshold" class="form-label">Low Stock Threshold</label>
                                        <input type="number" class="form-control" id="lowStockThreshold" name="low_stock_threshold" value="{{ old('low_stock_threshold', $product->low_stock_threshold) }}">
                                    </div>
                                </div>

                                <!-- Right Column -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control" id="description" name="description" rows="5">{{ old('description', $product->description) }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label for="specifications" class="form-label">Specifications</label>
                                        <textarea class="form-control" id="specifications" name="specifications" rows="5">{{ old('specifications', $product->specifications) }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label for="color" class="form-label">Color</label>
                                        <input type="text" class="form-control" id="color" name="color" value="{{ old('color', $product->color) }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Current Image</label><br>
                                        @if($product->image)
                                        <img src="{{ asset('storage/'.$product->image) }}" alt="Product Image" class="img-fluid mb-2" style="max-height: 200px;">
                                        @else
                                        <p>No image uploaded</p>
                                        @endif
                                    </div>

                                    <div class="mb-3">
                                        <label for="image" class="form-label">Change Image</label>
                                        <input type="file" class="form-control" id="image" name="image">
                                    </div>
                                </div>
                            </div>

                            <!-- Buttons -->
                            <button type="submit" class="btn btn-warning w-100 rounded-pill mt-3">Update Product</button>
                            <button type="reset" class="btn btn-secondary w-100 rounded-pill mt-3">Reset</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</main>
@endsection
