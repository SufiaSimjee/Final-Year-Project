@extends('layouts.admin_master')

@section('content')
<main>
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header">
                        <h3 class="text-center my-4">Customer Orders</h3>
                    </div>
                    <div class="card-body">
                        <x-alert-errors />

                        <!-- Tabs -->
                        <ul class="nav nav-tabs" id="orderTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="new-order-tab" data-toggle="tab" href="#new-order" role="tab">New Order</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="history-tab" data-toggle="tab" href="#history" role="tab">Order History</a>
                            </li>
                        </ul>

                        <div class="tab-content mt-3">
                            <!-- New Order Form -->
                            <div class="tab-pane fade show active" id="new-order" role="tabpanel">
                                  <x-alert-errors />
                                <form method="POST" action="{{ route('sales.store') }}">
                                    @csrf

                                    {{-- Customer Selection --}}
                                    @if(request()->has('customer_id'))
                                        @php
                                            $selectedCustomer = $customers->where('id', request('customer_id'))->first();
                                        @endphp
                                        <input type="hidden" name="customer_id" value="{{ $selectedCustomer->id }}">
                                        <div class="form-group">
                                            <label>Customer</label>
                                            <p class="form-control-plaintext">{{ $selectedCustomer->name }} - {{ $selectedCustomer->email }}</p>
                                        </div>
                                    @else
                                        <div class="form-group">
                                            <label for="customer_id">Customer</label>
                                            <select name="customer_id" class="form-control" required>
                                                <option value="">Select Customer</option>
                                                @foreach($customers as $customer)
                                                    <option value="{{ $customer->id }}">{{ $customer->name }} - {{ $customer->email }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endif

                                    {{-- Products --}}
                                    <div class="form-group">
                                        <label>Products</label>
                                        <div id="products-wrapper">
                                            <div class="row mb-2 product-item">
                                                <div class="col-md-5">
                                                    <select name="products[0][product_id]" class="form-control" required>
                                                        <option value="">Select Product</option>
                                                        @foreach($products as $product)
                                                            <option value="{{ $product->id }}">{{ $product->name }} (Stock: {{ $product->stock_quantity }})</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <input type="number" name="products[0][quantity]" class="form-control" placeholder="Quantity" min="1" required>
                                                </div>
                                                <div class="col-md-2">
                                                    <button type="button" class="btn btn-danger btn-sm remove-product">Remove</button>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-secondary btn-sm mt-2" id="add-product">Add More Product</button>
                                    </div>

                                    <button type="submit" class="btn btn-primary">Place Order</button>
                                </form>
                            </div>

                            <!-- Order History Tab -->
                            <div class="tab-pane fade" id="history" role="tabpanel">
                                <div class="table-responsive mt-3">
                                    <table class="table table-bordered" id="historyTable" width="100%" cellspacing="0">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th>Sale ID</th>
                                                <th>Customer</th>
                                                <th>Total Quantity</th>
                                                <th>Total Price</th>
                                                <th>Order Status</th>
                                                <th>Payment Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($sales as $sale)
                                            <tr>
                                                <td>{{ $sale->id }}</td>
                                                <td>{{ $sale->customer->name }}</td>
                                                <td>{{ $sale->total_quantity }}</td>
                                                <td>{{ number_format($sale->total_price,2) }}</td>
                                                <td>{{ ucfirst($sale->order_status) }}</td>
                                                <td>{{ ucfirst($sale->payment_status) }}</td>
                                                <td>
                                                    <a href="{{ route('sales.show', $sale->id) }}" class="btn btn-sm btn-info">View</a>
                                                </td>
                                            </tr>
                                            @endforeach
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
            dom: 'lBfrtip',
            buttons: ['copy', 'excel', 'pdf', 'colvis'],
            paging: true,
            searching: true,
            ordering: true,
        });

        // Add product dynamically
        let productIndex = 1;
        $('#add-product').click(function() {
            let productItem = `<div class="row mb-2 product-item">
                                    <div class="col-md-5">
                                        <select name="products[${productIndex}][product_id]" class="form-control" required>
                                            <option value="">Select Product</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}">{{ $product->name }} (Stock: {{ $product->stock_quantity }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" name="products[${productIndex}][quantity]" class="form-control" placeholder="Quantity" min="1" required>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger btn-sm remove-product">Remove</button>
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
