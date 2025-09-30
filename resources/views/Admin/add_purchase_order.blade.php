@extends('layouts.admin_master')

@section('content')
<main>
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    
                    <!-- Header -->
                    <div class="card-header bg-light">
                        <h3 class="text-center my-4">Purchase Order Management</h3>
                    </div>

                    <div class="card-body">
                        <x-alert-errors />

                        <!-- Tabs -->
                        <ul class="nav nav-tabs" id="purchaseTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active fw-semibold" id="new-order-tab" data-bs-toggle="tab" data-bs-target="#new-order" type="button" role="tab">
                                  <i class="fas fa-cart-plus me-1"></i> New Purchase
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link fw-semibold" id="history-tab" data-bs-toggle="tab" data-bs-target="#history" type="button" role="tab">
                                      <i class="fas fa-history me-1"></i> Purchase History
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content mt-4">
                            
                            <!-- New Purchase -->
                            <div class="tab-pane fade show active" id="new-order" role="tabpanel">
                                <form method="POST" action="{{ route('purchase-orders.store') }}">
                                    @csrf

                                    {{-- Supplier Info --}}
                                    @if($supplier_id && $supplier = $suppliers->where('id', $supplier_id)->first())
                                        <input type="hidden" name="supplier_id" value="{{ $supplier->id }}">
                                        <div class="mb-4">
                                            <label class="form-label fw-bold">Supplier</label>
                                            <div class="p-2 bg-light rounded border">
                                                {{ $supplier->name }} <span class="text-muted">({{ $supplier->email }})</span>
                                            </div>
                                        </div>
                                    @endif

                                    {{-- Products --}}
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Products</label>
                                        <div id="products-wrapper">

                                            {{-- Example Product Row --}}
                                            <div class="card mb-3 product-item shadow-sm">
                                                <div class="row g-3 align-items-center p-3">
                                                    <!-- Image -->
                                                    <div class="col-md-2 d-flex justify-content-center align-items-center">
                                                        <img src="" class="img-fluid rounded product-img" style="max-height:80px; object-fit:contain; display:none;">
                                                    </div>

                                                    <!-- Product Info -->
                                                    <div class="col-md-5">
                                                        <select name="products[0][product_id]" class="form-select product-select mb-2" required>
                                                            <option value="">Select a Product</option>
                                                            @foreach($products as $product)
                                                                <option value="{{ $product->id }}"
                                                                        data-image="{{ asset('storage/'.$product->image) }}"
                                                                        data-stock="{{ $product->stock_quantity }}">
                                                                    {{ $product->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <div class="d-flex justify-content-between flex-wrap">
                                                            <span class="text-muted product-stock"></span>
                                                            <span class="fw-bold text-dark product-subtotal"></span>
                                                        </div>
                                                    </div>

                                                    <!-- Quantity & Unit Price -->
                                                    <div class="col-md-3 d-flex flex-column gap-2">
                                                        <input type="number" name="products[0][quantity]" class="form-control product-quantity" placeholder="Quantity" min="1" required>
                                                        <input type="number" name="products[0][price]" class="form-control product-price-input" placeholder="Unit Price" min="0" step="0.01" required>
                                                    </div>

                                                    <!-- Remove Button -->
                                                    <div class="col-md-2 d-flex align-items-center">
                                                        <button type="button" class="btn btn-danger btn-sm remove-product w-100">
                                                            <i class="fas fa-trash-alt me-1"></i> Remove
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                        <!-- Add More Product -->
                                        <button type="button" class="btn btn-outline-secondary btn-sm mt-2" id="add-product">
                                            + Add More Product
                                        </button>
                                    </div>

                                    <!-- Totals -->
                                    <div class="mb-3 text-end p-3 border rounded bg-light shadow-sm">
                                        <p class="fw-bold mb-1">Total Quantity: <span id="total-quantity">0</span></p>
                                        <p class="fw-bold mb-0">Total Price: MMK <span id="total-price">0</span></p>
                                    </div>

                                    <div class="text-end">
                                        <button type="submit" class="btn btn-dark w-100">
                                            <i class="fas fa-cart-plus me-1"></i> Submit Purchase Order
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- Purchase History -->
                            <div class="tab-pane fade" id="history" role="tabpanel">
                                <div class="table-responsive mt-3">
                                    <table class="table table-bordered table-hover" id="historyTable" width="100%" cellspacing="0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>ID</th>
                                                <th>Total Quantity</th>
                                                <th>Total Price</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($purchaseOrders as $order)
                                                <tr>
                                                    <td>{{ $order->id }}</td>
                                                    <td>{{ $order->total_quantity }}</td>
                                                    <td>MMK{{ number_format($order->total_price, 2) }}</td>
                                                    <td>
                                                        <a href="{{ route('purchase-orders.show', $order->id) }}" class="btn btn-sm btn-info">
                                                            <i class="fas fa-eye me-1"></i> View Details
                                                        </a>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted">No purchase history available</td>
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
$(document).ready(function () {

    let productIndex = 1;

    function updateTotals() {
        let totalQty = 0;
        let totalPrice = 0;

        $('.product-item').each(function() {
            let qty = Number($(this).find('.product-quantity').val()) || 0;
            let price = Number($(this).find('.product-price-input').val()) || 0;
            let subtotal = qty * price;
            $(this).find('.product-subtotal').text('Subtotal: MMK ' + subtotal.toLocaleString());

            totalQty += qty;
            totalPrice += subtotal;
        });

        $('#total-quantity').text(totalQty);
        $('#total-price').text(totalPrice.toLocaleString());
    }

    // Update image and stock on product select
    $(document).on('change', '.product-select', function() {
        let option = $(this).find('option:selected');
        let image = option.data('image');
        let stock = option.data('stock');

        let wrapper = $(this).closest('.product-item');
        let imgTag = wrapper.find('.product-img');
        let stockTag = wrapper.find('.product-stock');

        if(image){
            imgTag.attr('src', image).show();
        } else {
            imgTag.hide();
        }
        stockTag.text('Stock: ' + stock);

        updateTotals();
    });

    // Update totals on quantity or price change
    $(document).on('input', '.product-quantity, .product-price-input', function() {
        updateTotals();
    });

    // Add more product row
    $('#add-product').click(function() {
        let row = `
        <div class="card mb-3 product-item shadow-sm">
            <div class="row g-3 align-items-center p-3">
                <div class="col-md-2 d-flex justify-content-center align-items-center">
                    <img src="" class="img-fluid rounded product-img" style="max-height:80px; object-fit:contain; display:none;">
                </div>
                <div class="col-md-5">
                    <select name="products[${productIndex}][product_id]" class="form-select product-select mb-2" required>
                        <option value="">Select a Product</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" data-image="{{ asset('storage/'.$product->image) }}" data-stock="{{ $product->stock_quantity }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                    <div class="d-flex justify-content-between flex-wrap">
                        <span class="text-muted product-stock"></span>
                        <span class="fw-bold text-dark product-subtotal"></span>
                    </div>
                </div>
                <div class="col-md-3 d-flex flex-column gap-2">
                    <input type="number" name="products[${productIndex}][quantity]" class="form-control product-quantity" placeholder="Quantity" min="1" required>
                    <input type="number" name="products[${productIndex}][price]" class="form-control product-price-input" placeholder="Unit Price" min="0" step="0.01" required>
                </div>
                <div class="col-md-2 d-flex align-items-center">
                    <button type="button" class="btn btn-danger btn-sm remove-product w-100">
                        <i class="fas fa-trash-alt me-1"></i> Remove
                    </button>
                </div>
            </div>
        </div>`;
        $('#products-wrapper').append(row);
        productIndex++;
    });

    // Remove product
    $(document).on('click', '.remove-product', function() {
        $(this).closest('.product-item').remove();
        updateTotals();
    });

    // --- Initialize DataTable for Purchase History ---
    $('#historyTable').DataTable({
        columnDefs: [
            { orderable: false, targets: [3] } // Action column not sortable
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
