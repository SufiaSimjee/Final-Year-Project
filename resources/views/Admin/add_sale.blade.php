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

                                            {{-- Example Product Card --}}
                                            <div class="card mb-3 product-item shadow-sm">
                                                <div class="row g-3 align-items-center p-3">

                                                    <!-- Image -->
                                                    <div class="col-md-2 d-flex justify-content-center align-items-center">
                                                        <img src="" class="img-fluid rounded product-img" style="max-height:80px; object-fit:contain; display:none;">
                                                    </div>

                                                    <!-- Product Info -->
                                                    <div class="col-md-6">
                                                        <select name="products[0][product_id]" class="form-select product-select mb-2" required>
                                                            <option value="">Select Product</option>
                                                            @foreach($products as $product)
                                                                <option value="{{ $product->id }}" 
                                                                        data-image="{{ asset('storage/'.$product->image) }}"
                                                                        data-price="{{ $product->sale_price }}"
                                                                        data-stock="{{ $product->stock_quantity }}">
                                                                    {{ $product->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <div class="d-flex justify-content-between flex-wrap">
                                                            <span class="fw-bold text-muted product-price"></span>
                                                            <span class="text-muted product-stock"></span>
                                                            <span class="fw-bold text-dark product-subtotal"></span>
                                                        </div>
                                                    </div>

                                                    <!-- Quantity & Remove -->
                                                    <div class="col-md-4 d-flex flex-column gap-2">
                                                        <input type="number" name="products[0][quantity]" class="form-control product-quantity" placeholder="Quantity" min="1" required>
                                                        <button type="button" class="btn btn-danger btn-sm remove-product w-100">
                                                            <i class="fas fa-trash-alt me-1"></i> Remove
                                                        </button>
                                                    </div>

                                                </div>
                                            </div>

                                        </div>

                                        <!-- Add More Product Button -->
                                        <button type="button" class="btn btn-outline-secondary btn-sm mt-2" id="add-product">
                                            <i class="fas fa-plus me-1"></i> Add More Product
                                        </button>
                                    </div>

                                    <!-- Totals Sidebar -->
                                    <div class="mb-3 text-end p-3 border rounded bg-light shadow-sm">
                                        <p class="fw-bold mb-1">Total Quantity: <span id="total-quantity">0</span></p>
                                        <p class="fw-bold mb-0">Total Price: MMK <span id="total-price">0</span></p>
                                    </div>

                                    <!-- Submit Button -->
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

                        </div> <!-- tab-content -->

                    </div> <!-- card-body -->
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@section('script')
<script>
$(document).ready(function() {

    let productIndex = 1;

    function updateTotals() {
        let totalQty = 0;
        let totalPrice = 0;

        $('.product-item').each(function() {
            let quantity = Number($(this).find('.product-quantity').val()) || 0;
            let priceText = $(this).find('.product-price').text().replace(/MMK|,/g,'');
            let price = Number(priceText) || 0;

            let subtotal = quantity * price;
            $(this).find('.product-subtotal').text('Subtotal: MMK ' + subtotal.toLocaleString());

            totalQty += quantity;
            totalPrice += subtotal;
        });

        $('#total-quantity').text(totalQty);
        $('#total-price').text(totalPrice.toLocaleString());
    }

    // Product select change
    $(document).on('change', '.product-select', function() {
        let option = $(this).find('option:selected');
        let image = option.data('image');
        let price = option.data('price');
        let stock = option.data('stock');

        let wrapper = $(this).closest('.product-item');
        let imgTag = wrapper.find('.product-img');
        let priceTag = wrapper.find('.product-price');
        let stockTag = wrapper.find('.product-stock');
        let quantityInput = wrapper.find('.product-quantity');

        if (image) {
            imgTag.attr('src', image).show();
            priceTag.text('MMK ' + Number(price).toLocaleString());
            stockTag.text('Available: ' + stock);
            quantityInput.attr('max', stock);
        } else {
            imgTag.hide();
            priceTag.text('');
            stockTag.text('');
            quantityInput.removeAttr('max');
        }

        updateTotals();
    });

    // Quantity input
    $(document).on('input', '.product-quantity', function() {
        let max = $(this).attr('max');
        if (max && Number($(this).val()) > Number(max)) {
            $(this).val(max);
            alert('Quantity cannot exceed available stock!');
        }
        updateTotals();
    });

    // Add product
    $('#add-product').click(function() {
        let row = `
        <div class="card mb-3 product-item shadow-sm">
            <div class="row g-3 align-items-center p-3">
                <div class="col-md-2 d-flex justify-content-center align-items-center">
                    <img src="" class="img-fluid rounded product-img" style="max-height:80px; object-fit:contain; display:none;">
                </div>
                <div class="col-md-6">
                    <select name="products[${productIndex}][product_id]" class="form-select product-select mb-2" required>
                        <option value="">Select Product</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" 
                                    data-image="{{ asset('storage/'.$product->image) }}"
                                    data-price="{{ $product->sale_price }}"
                                    data-stock="{{ $product->stock_quantity }}">
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="d-flex justify-content-between flex-wrap">
                        <span class="fw-bold text-muted product-price"></span>
                        <span class="text-muted product-stock"></span>
                        <span class="fw-bold text-dark product-subtotal"></span>
                    </div>
                </div>
                <div class="col-md-4 d-flex flex-column gap-2">
                    <input type="number" name="products[${productIndex}][quantity]" class="form-control product-quantity" placeholder="Quantity" min="1" required>
                    <button type="button" class="btn btn-danger btn-sm remove-product w-100">
                        <i class="fas fa-trash-alt me-1"></i> Remove
                    </button>
                </div>
            </div>
        </div>`;
        $('#products-wrapper').append(row);
        productIndex++;
        updateTotals();
    });

    // Remove product
    $(document).on('click', '.remove-product', function() {
        $(this).closest('.product-item').remove();
        updateTotals();
    });

    // --- Initialize DataTable for Order History ---
    $('#historyTable').DataTable({
        columnDefs: [
            { orderable: false, targets: [3] } // Disable sorting for Action column
        ],
        dom: "<'row mb-3'<'col-md-4'l><'col-md-4 text-center'B><'col-md-4'f>>" +
             "<'row'<'col-12'tr>>" +
             "<'row mt-3'<'col-md-5'i><'col-md-7'p>>",
        buttons: [
            {
                extend: 'copyHtml5',
                text: '<i class="fa fa-copy me-1"></i> Copy',
                className: 'btn btn-sm btn-secondary me-1',
                exportOptions: { columns: ':not(:last-child)' }
            },
            {
                extend: 'excelHtml5',
                text: '<i class="fa fa-file-excel me-1"></i> Excel',
                className: 'btn btn-sm btn-success me-1',
                exportOptions: { columns: ':not(:last-child)' }
            },
            {
                extend: 'pdfHtml5',
                text: '<i class="fa fa-file-pdf me-1"></i> PDF',
                className: 'btn btn-sm btn-danger me-1',
                exportOptions: { columns: ':not(:last-child)' }
            },
            {
                extend: 'colvis',
                text: '<i class="fa fa-eye me-1"></i> Columns',
                className: 'btn btn-sm btn-light'
            }
        ]
    });

});
</script>
@endsection
