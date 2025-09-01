<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card bg-warning text-white mb-4">
            <div class="card-body">Total Brands</div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <div class="small text-white">{{ $totalBrands ?? 0 }}</div>
                <div class="small text-white"><i class="fas fa-cogs"></i></div>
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
        <div class="card bg-secondary text-white mb-4">
            <div class="card-body">Total Customers</div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <div class="small text-white">{{ $totalCustomers ?? 0 }}</div>
                <div class="small text-white"><i class="fas fa-users"></i></div>
            </div>
        </div>
    </div>
</div>
