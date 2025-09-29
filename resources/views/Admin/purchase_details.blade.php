@extends('layouts.admin_master')

@section('content')
<main>
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0 rounded-3 mt-5">
                    <div class="card-header">
                        <h3 class="text-center my-4">Purchase Order Details - ID #{{ $purchaseOrder->id }}</h3>
                    </div>

                    <div class="card-body">
                        <!-- Supplier Info -->
                        <h5 class="pb-2">Supplier Information</h5>
                        <table class="table table-bordered align-middle">
                            <tr>
                                <th>Name</th>
                                <td>{{ $purchaseOrder->supplier->name }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $purchaseOrder->supplier->email }}</td>
                            </tr>
                            <tr>
                                <th>Phone</th>
                                <td>{{ $purchaseOrder->supplier->phone }}</td>
                            </tr>
                            <tr>
                                <th>Company</th>
                                <td>{{ $purchaseOrder->supplier->company }}</td>
                            </tr>
                            <tr>
                                <th>Address</th>
                                <td>{{ $purchaseOrder->supplier->address }}</td>
                            </tr>
                        </table>

                        @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        <!-- Purchase Order Info -->
                        <h5 class="mt-4 mb-2">Order Information</h5>

                        <form action="{{ route('purchase-orders.updateStatus', $purchaseOrder->id) }}" method="POST">
                            @csrf
                            <table class="table table-bordered align-middle">
                                <tr>
                                    <th>Total Quantity</th>
                                    <td>{{ $purchaseOrder->total_quantity }}</td>
                                </tr>
                                <tr>
                                    <th>Total Price</th>
                                    <td>MMK {{ number_format($purchaseOrder->total_price,2) }}</td>
                                </tr>
                                <tr>
                                    <th>Order Status</th>
                                    <td>
                                        <select name="order_status" class="form-select">
                                            <option value="pending" {{ $purchaseOrder->order_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="received" {{ $purchaseOrder->order_status == 'received' ? 'selected' : '' }}>Received</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Payment Status</th>
                                    <td>
                                        <select name="payment_status" class="form-select">
                                            <option value="pending" {{ $purchaseOrder->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="paid" {{ $purchaseOrder->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Created At</th>
                                    <td>{{ $purchaseOrder->created_at->format('d-m-Y H:i') }}</td>
                                </tr>
                            </table>
                            <button type="submit" class="btn btn-warning">Update Status</button>
                        </form>

                        <!-- Products in Purchase Order -->
                        <h5 class="mt-4">Products</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Product Name</th>
                                        <th>Quantity</th>
                                        <th>Unit Price</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($purchaseOrder->items as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $item->product->name }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>MMK {{ number_format($item->price, 2) }}</td>
                                        <td>MMK {{ number_format($item->subtotal, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- PDF Invoice Button -->
                        <a href="{{ route('purchase-orders.invoice', $purchaseOrder->id) }}" target="_blank" class="btn btn-success mt-3">
                            <i class="fas fa-download"></i> Download PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection