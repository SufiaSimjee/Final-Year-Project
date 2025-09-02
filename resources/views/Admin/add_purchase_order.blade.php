@extends('layouts.admin_master')

@section('content')
<main>
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header">
                        <h3 class="text-center my-4">Purchase Orders</h3>
                    </div>
                    <div class="card-body">
                        <x-alert-errors />

                        <!-- Tabs -->
                        <ul class="nav nav-tabs" id="purchaseTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="new-order-tab" data-toggle="tab" href="#new-order" role="tab">New Purchase</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="history-tab" data-toggle="tab" href="#history" role="tab">Purchase History</a>
                            </li>
                        </ul>

                        <div class="tab-content mt-3">
                            <!-- New Purchase Form -->
                            <div class="tab-pane fade show active" id="new-order" role="tabpanel">
                                <form method="POST" action="{{ route('purchase-orders.store') }}">
                                    @csrf

                                    {{-- Supplier Info --}}
                                    @if($supplier_id && $supplier = $suppliers->where('id', $supplier_id)->first())
                                        <input type="hidden" name="supplier_id" value="{{ $supplier->id }}">
                                        <div class="form-group">
                                            <label>Supplier</label>
                                            <p class="form-control-plaintext">{{ $supplier->name }} - {{ $supplier->email }}</p>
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
                                                    <input type="number" name="products[0][price]" class="form-control" placeholder="Price" min="0" step="0.01" required>
                                                </div>
                                                <div class="col-md-2">
                                                    <button type="button" class="btn btn-danger btn-sm remove-product">Remove</button>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-secondary btn-sm mt-2" id="add-product">Add More Product</button>
                                    </div>

                                    <button type="submit" class="btn btn-primary">Place Purchase</button>
                                </form>
                            </div>

                            <!-- Purchase History Tab -->
                            <div class="tab-pane fade" id="history" role="tabpanel">
                                <div class="table-responsive mt-3">
                                    <table class="table table-bordered" id="historyTable" width="100%" cellspacing="0">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th>Purchase ID</th>
                                                <th>Total Quantity</th>
                                                <th>Total Price</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($purchaseOrders as $order)
                                            <tr>
                                                <td>{{ $order->id }}</td>
                                                <td>{{ $order->total_quantity }}</td>
                                                <td>{{ number_format($order->total_price,2) }}</td>
                                                <td>
                                                    <a href="{{ route('purchase-orders.show', $order->id) }}" class="btn btn-sm btn-info">View Detail</a>
                                                  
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
                                        <input type="number" name="products[${productIndex}][price]" class="form-control" placeholder="Price" min="0" step="0.01" required>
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
