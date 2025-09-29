@extends('layouts.admin_master')

@section('content')
<main>
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header text-center">
                        <h3 class="my-4">Sale Details - ID #{{ $sale->id }}</h3>
                    </div>
                    <div class="card-body">

                        {{-- Customer Info --}}
                        <h5>Customer Information</h5>
                        <table class="table table-bordered">
                            <tr>
                                <th>Name</th>
                                <td>{{ $sale->customer->name }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $sale->customer->email }}</td>
                            </tr>
                            <tr>
                                <th>Phone</th>
                                <td>{{ $sale->customer->phone }}</td>
                            </tr>
                        </table>

                        {{-- Sale Info --}}
                        <h5 class="mt-4">Sale Information</h5>

                        <form action="{{ route('sales.update_status', $sale->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <table class="table table-bordered">
                                <tr>
                                    <th>Total Quantity</th>
                                    <td>{{ $sale->total_quantity }}</td>
                                </tr>
                                <tr>
                                    <th>Total Price</th>
                                    <td>MMK {{ number_format($sale->total_price,2) }}</td>
                                </tr>
                                <tr>
                                    <th>Order Status</th>
                                    <td>
                                        <select name="order_status" class="form-select">
                                            <option value="pending" {{ $sale->order_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="completed" {{ $sale->order_status == 'completed' ? 'selected' : '' }}>Completed</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Payment Status</th>
                                    <td>
                                        <select name="payment_status" class="form-select">
                                            <option value="pending" {{ $sale->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="paid" {{ $sale->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Created At</th>
                                    <td>{{ $sale->created_at->format('d-m-Y H:i') }}</td>
                                </tr>
                            </table>
                            <button type="submit" class="btn btn-warning">Update Status</button>
                        </form>

                        @if(in_array(auth()->user()->role, ['admin', 'manager']))
                        {{-- Employee Info --}}
                        <h5 class="mt-4">Employee Information</h5>
                        <table class="table table-bordered">
                            <tr>
                                <th>ID</th>
                                <td>{{ $sale->user ? $sale->user->id : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Name</th>
                                <td>{{ $sale->user ? $sale->user->name : 'N/A' }}</td>
                            </tr>
                        </table>
                        @endif

                        {{-- Products in Sale --}}
                        <h5 class="mt-4">Products</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Product Name</th>
                                        <th>Quantity</th>
                                        <th>Unit Price</th>
                                        <th>Total Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sale->saleDetails as $index => $detail)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $detail->product->name }}</td>
                                        <td>{{ $detail->quantity }}</td>
                                        <td>MMK{{ number_format($detail->unit_price, 2) }}</td>
                                        <td>MMK{{ number_format($detail->total_price, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <a href="{{ route('sales.invoice.pdf', $sale->id) }}" target="_blank" class="btn btn-success mt-3">
                            <i class="fas fa-download me-1"></i> Download Invoice PDF
                        </a>

                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection