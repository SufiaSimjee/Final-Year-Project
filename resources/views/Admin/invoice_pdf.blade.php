<!DOCTYPE html>
<html>
<head>
    <title>Invoice #{{ $sale->id }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="card shadow-sm">
        <div class="card-body">

            <!-- Header -->
            <div class="text-center mb-4">
                <h2 class="fw-bold">Zaw Min Mobile</h2>
                <p class="mb-0">Invoice #{{ $sale->id }}</p>
                <small>Date: {{ $sale->created_at->format('d-m-Y H:i') }}</small>
            </div>

            <!-- Customer Information -->
            <h5 class="fw-bold border-bottom pb-2">Customer Information</h5>
            <table class="table table-sm table-bordered mb-4">
                <tbody>
                    <tr>
                        <th class="w-25">Name</th>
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
                </tbody>
            </table>

            <!-- Sale Information -->
            <h5 class="fw-bold border-bottom pb-2">Sale Information</h5>
            <table class="table table-sm table-bordered mb-4">
                <tbody>
                    <tr>
                        <th class="w-25">Total Quantity</th>
                        <td>{{ $sale->total_quantity }}</td>
                    </tr>
                    <tr>
                        <th>Total Price</th>
                        <td>{{ number_format($sale->total_price, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Order Status</th>
                        <td>{{ ucfirst($sale->order_status) }}</td>
                    </tr>
                    <tr>
                        <th>Payment Status</th>
                        <td>{{ ucfirst($sale->payment_status) }}</td>
                    </tr>
                </tbody>
            </table>

            <!-- Employee Information -->
            @if($sale->user)
            <h5 class="fw-bold border-bottom pb-2">Employee Information</h5>
            <table class="table table-sm table-bordered mb-4">
                <tbody>
                    <tr>
                        <th class="w-25">ID</th>
                        <td>{{ $sale->user->id }}</td>
                    </tr>
                    <tr>
                        <th>Name</th>
                        <td>{{ $sale->user->name }}</td>
                    </tr>
                </tbody>
            </table>
            @endif

            <!-- Products -->
            <h5 class="fw-bold border-bottom pb-2">Products</h5>
            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle">
                    <thead class="table-light">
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
                            <td>{{ number_format($detail->unit_price, 2) }}</td>
                            <td>{{ number_format($detail->total_price, 2) }}</td>
                        </tr>
                        @endforeach
                        <tr class="fw-bold">
                            <td colspan="4" class="text-end">Grand Total</td>
                            <td>{{ number_format($sale->total_price, 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Footer -->
            <div class="text-center mt-4 text-muted">
                Thank you for your purchase! <br>
                Zaw Min Mobile
            </div>

        </div>
    </div>
</div>

</body>
</html>
