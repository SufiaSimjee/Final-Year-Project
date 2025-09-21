<div class="row g-4">
    <!-- Stock -->
    <div class="col-xl-3 col-md-6 col-sm-12">
        <div class="card bg-primary bg-gradient text-white rounded-3 shadow-sm mb-4">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <div class="fw-semibold fs-6">Stock</div>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-circle bg-white bg-opacity-25 p-3">
                    <i class="fas fa-boxes fs-4 text-white"></i>
                </div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between bg-white bg-opacity-10 p-2">
                <a class="small text-white stretched-link" href="{{ route('all.product') }}">View Details</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>

    <!-- Pending Purchase Products -->
    <div class="col-xl-3 col-md-6 col-sm-12">
        <div class="card bg-info bg-gradient text-white rounded-3 shadow-sm mb-4">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <div class="fw-semibold fs-6">Pending Purchase Products</div>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-circle bg-white bg-opacity-25 p-3">
                    <i class="fas fa-truck-loading fs-4 text-white"></i>
                </div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between bg-white bg-opacity-10 p-2">
                <a class="small text-white stretched-link" href="{{ route('purchase-orders.pending') }}">View Details</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>

    <!-- Pending Customer Order -->
    <div class="col-xl-3 col-md-6 col-sm-12">
        <div class="card bg-success bg-gradient text-white rounded-3 shadow-sm mb-4">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <div class="fw-semibold fs-6">Pending Customer Order</div>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-circle bg-white bg-opacity-25 p-3">
                    <i class="fas fa-shopping-cart fs-4 text-white"></i>
                </div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between bg-white bg-opacity-10 p-2">
                <a class="small text-white stretched-link" href="{{ route('sales.pending') }}">View Details</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>

    <!-- Total Categories -->
    <div class="col-xl-3 col-md-6 col-sm-12">
        <div class="card bg-dark bg-gradient text-white rounded-3 shadow-sm mb-4">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <div class="fw-semibold fs-6">Total Categories</div>
                    <div class="fw-bold fs-3">{{ $totalCategories ?? 0 }}</div>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-circle bg-white bg-opacity-25 p-3">
                    <i class="fas fa-tags fs-4 text-white"></i>
                </div>
            </div>
        </div>
    </div>
</div>
