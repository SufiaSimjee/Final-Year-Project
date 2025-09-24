<div class="row g-4">
    <!-- Total Inventory Value -->
    <div class="col-xl-3 col-md-6 col-sm-12">
        <div class="card text-white bg-success bg-gradient rounded-3 shadow-sm mb-4 ">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <div class="fw-semibold fs-6">Total Inventory Value</div>
                   <div class="fs-3 mt-1">MMK{{ number_format($totalInventoryValue, 2) }}</div>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-circle bg-white bg-opacity-25 p-3">
                    <i class="fas fa-dollar-sign fs-4 text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Brands -->
    <div class="col-xl-3 col-md-6 col-sm-12">
        <div class="card bg-warning bg-gradient text-white rounded-3 shadow-sm mb-4">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <div class="fw-semibold fs-6">Total Brands</div>
                    <div class="fw-bold fs-3">{{ $totalBrands ?? 0 }}</div>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-circle bg-white bg-opacity-25 p-3">
                    <i class="fas fa-cogs fs-4 text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Suppliers -->
    <div class="col-xl-3 col-md-6 col-sm-12">
        <div class="card bg-danger bg-gradient text-white rounded-3 shadow-sm mb-4">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <div class="fw-semibold fs-6">Total Suppliers</div>
                    <div class="fw-bold fs-3">{{ $totalSuppliers ?? 0 }}</div>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-circle bg-white bg-opacity-25 p-3">
                    <i class="fas fa-truck fs-4 text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Customers -->
    <div class="col-xl-3 col-md-6 col-sm-12">
        <div class="card bg-secondary bg-gradient text-white rounded-3 shadow-sm mb-4">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <div class="fw-semibold fs-6">Total Customers</div>
                    <div class="fw-bold fs-3">{{ $totalCustomers ?? 0 }}</div>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-circle bg-white bg-opacity-25 p-3">
                    <i class="fas fa-users fs-4 text-white"></i>
                </div>
            </div>
        </div>
    </div>
</div>