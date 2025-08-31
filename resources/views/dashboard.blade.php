@extends('layouts.admin_master')

@section('content')

<main>
    <div class="container-fluid">
        <h1 class="mt-2 mb-3">Welcome {{ Auth::user()->name }}</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>
        <div class="row">
            <div class="col-xl-3 col-md-6">
                <div class="card bg-primary text-white mb-4">
                    <div class="card-body">Stock</div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="{{ route('all.product') }}">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-info text-white mb-4">
                    <div class="card-body">Pending Purchase Products</div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="{{ route('dashboard.pending') }}">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-success text-white mb-4">
                    <div class="card-body">Pending Customer Order</div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="{{ route('sales.pending') }}">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-dark text-white mb-4">
                    <div class="card-body">Total Categories</div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <div class="small text-white">{{ $totalCategories ?? 0 }}</div>
                        <div class="small text-white"><i class="fas fa-user"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Second Row: Summary Cards -->
        <div class="row">
            <div class="col-xl-3 col-md-6">
                <div class="card bg-warning text-white mb-4">
                    <div class="card-body">Total Brands</div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <div class="small text-white">{{ $totalBrands ?? 0 }}</div>
                        <div class="small text-white"><i class="fas fa-tags"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-danger text-white mb-4">
                    <div class="card-body">Total Suppliers</div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <div class="small text-white">{{ $totalSuppliers ?? 0 }}</div>
                        <div class="small text-white"><i class="fas fa-truck"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-dark text-white mb-4">
                    <div class="card-body">Total Customers</div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <div class="small text-white">{{ $totalCustomers ?? 0 }}</div>
                        <div class="small text-white"><i class="fas fa-user"></i></div>
                    </div>
                </div>
            </div>
        </div>

     <!-- Low Stock Products Section -->
<div class="row justify-content-center mt-3 mb-3">
    <div class="col-12 col-md-10 col-lg-8">
        <!-- Heading -->
        <h3 class="mb-2 text-danger fw-bold text-center">Low Stock Products</h3>
        <p class="text-danger fw-bold mb-4 text-center">
            These products have stock below their defined threshold. Restock them to avoid shortages.
        </p>

        @if($lowStockProducts->count() > 0)
            <div class="list-group">
                @foreach($lowStockProducts as $product)
                    <div class="list-group-item list-group-item-action d-flex align-items-center border rounded mb-2 shadow-sm p-3">
                        <!-- Product Image -->
                        @if($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" width="80" height="80" class="me-3 rounded">
                        @else
                            <div class="me-3 bg-light d-flex align-items-center justify-content-center rounded" style="width:80px; height:80px;">N/A</div>
                        @endif

                        <!-- Product Info -->
                        <div class="flex-grow-1">
                            <h5 class="mb-1 text-danger fw-bold">{{ $product->name }}</h5>
                            <small class="text-muted">Code: {{ $product->product_code }}</small><br>
                            <small>Stock: <span class="text-danger fw-bold">{{ $product->stock_quantity }}</span> / Threshold: {{ $product->low_stock_threshold }}</small>
                        </div>

                        <!-- Purchase Button -->
                        <div class="ms-auto">
                            <a href="{{ route('purchase.product', $product->id) }}" class="btn btn-sm btn-primary">Purchase</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-success text-center">
                All products have sufficient stock.
            </div>
        @endif
    </div>
</div>


    </div>
</main>
@endsection