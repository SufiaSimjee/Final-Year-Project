@extends('layouts.admin_master')

@section('content')
<main>
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-sm border-0 rounded-lg mt-5">

                    <!-- Header -->
                    <div class="card-header bg-light">
                        <h3 class="text-center my-4">Customer Order Management</h3>
                    </div>

                    <div class="card-body">

                        <x-alert-errors />

                        <!-- Tabs -->
                        <ul class="nav nav-tabs" id="orderTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active fw-semibold" id="new-order-tab" data-bs-toggle="tab" data-bs-target="#new-order" type="button" role="tab">
                                    <i class="fas fa-cart-plus me-1"></i> New Order
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link fw-semibold" id="history-tab" data-bs-toggle="tab" data-bs-target="#history" type="button" role="tab">
                                    <i class="fas fa-history me-1"></i> Order History
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content mt-4">

                            <!-- New Order Form -->
                            <div class="tab-pane fade show active" id="new-order" role="tabpanel">
                                <form method="POST" action="{{ route('sales.store') }}">
                                    @csrf

                                    {{-- Customer Selection --}}
                                    @if(request()->has('customer_id'))
                                        @php
                                            $selectedCustomer = $customers->where('id', request('customer_id'))->first();
                                        @endphp
                                        <input type="hidden" name="customer_id" value="{{ $selectedCustomer->id }}">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Customer</label>
                                            <div class="p-2 bg-light rounded border">{{ $selectedCustomer->name }} - {{ $selectedCustomer->email }}</div>
                                        </div>
                                    @else
                                        <div class="mb-3">
                                            <label class="form-label fw-bold" for="customer_id">Customer</label>
                                            <select name="customer_id" class="form-select" required>
                                                <option value="">Select Customer</option>
                                                @foreach($customers as $customer)
                                                    <option value="{{ $customer->id }}">{{ $customer->name }} - {{ $customer->email }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endif

                                    {{-- Products --}}
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Products</label>
                                        <div id="products-wrapper">
                                            <div class="row mb-2 product-item g-2">
                                                <div class="col-md-5">
                                                    <select name="products[0][product_id]" class="form-select" required>
                                                        <option value="">Select Product</option>
                                                        @foreach($products as $product)
                                                            <option value="{{ $product->id }}">{{ $product->name }} (Stock: {{ $product->stock_quantity }})</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <input type="number" name="products[0][quantity]" class="form-control" placeholder="Quantity" min="1" required>
                                                </div>
                                                <div class="col-md-2 d-flex align-items-center">
                                                    <button type="button" class="btn btn-danger btn-sm remove-product"><i class="fas fa-trash-alt"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-outline-secondary btn-sm mt-2" id="add-product">
                                            <i class="fas fa-plus me-1"></i> Add More Product
                                        </button>
                                    </div>

                                    <div class="text-end">
                                        <button type="submit" class="btn btn-dark w-100">
                                            <i class="fas fa-cart-plus me-1"></i> Submit Customer Order
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- Order History Tab -->
                            <div class="tab-pane fade" id="history" role="tabpanel">
                                <div class="table-responsive mt-3">
                                    <table class="table table-bordered table-hover" id="historyTable" width="100%" cellspacing="0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Sale ID</th>
                                                <th>Total Quantity</th>
                                                <th>Total Price</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($sales as $sale)
                                            <tr>
                                                <td>{{ $sale->id }}</td>
                                                <td>{{ $sale->total_quantity }}</td>
                                                <td>MMK{{ number_format($sale->total_price,2) }}</td>
                                                <td>
                                                    <a href="{{ route('sales.show', $sale->id) }}" class="btn btn-sm btn-info">
                                                        <i class="fas fa-eye me-1"></i> View Details
                                                    </a>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">No orders found</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@section('script')
<script>
$(document).ready(function() {

    // Initialize DataTable
    $('#historyTable').DataTable({
        columnDefs: [{ orderable: false, targets: [3] }],
        dom: "<'row mb-3'<'col-md-4 d-flex align-items-center'l><'col-md-4 d-flex justify-content-center mb-2 mb-md-0'B><'col-md-4 d-flex justify-content-end'f>>" +
             "<'row'<'col-12'tr>>" +
             "<'row mt-3'<'col-md-5'i><'col-md-7 d-flex justify-content-end'p>>",
        buttons: [
            { extend: 'copyHtml5', text: '<i class="fa fa-copy me-1"></i> Copy', className: 'btn btn-sm btn-secondary me-1', exportOptions: { columns: ':not(:last-child)' } },
            { extend: 'excelHtml5', text: '<i class="fa fa-file-excel me-1"></i> Excel', className: 'btn btn-sm btn-success me-1', exportOptions: { columns: ':not(:last-child)' } },
            { extend: 'pdfHtml5', text: '<i class="fa fa-file-pdf me-1"></i> PDF', className: 'btn btn-sm btn-danger me-1', exportOptions: { columns: ':not(:last-child)' } },
            { extend: 'colvis', text: '<i class="fa fa-eye me-1"></i> Columns', className: 'btn btn-sm btn-dark', exportOptions: { columns: ':not(:last-child)' } }
        ]
    });

    // Add product dynamically
    let productIndex = 1;
    $('#add-product').click(function() {
        let productItem = `
            <div class="row mb-2 product-item g-2">
                <div class="col-md-5">
                    <select name="products[${productIndex}][product_id]" class="form-select" required>
                        <option value="">Select Product</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }} (Stock: {{ $product->stock_quantity }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="number" name="products[${productIndex}][quantity]" class="form-control" placeholder="Quantity" min="1" required>
                </div>
                <div class="col-md-2 d-flex align-items-center">
                    <button type="button" class="btn btn-outline-danger btn-sm remove-product"><i class="fas fa-trash-alt"></i></button>
                </div>
            </div>`;
        $('#products-wrapper').append(productItem);
        productIndex++;
    });

    // Remove product row
    $(document).on('click', '.remove-product', function() {
        $(this).closest('.product-item').remove();
    });

});
</script>
@endsection
