<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $sale->id }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .invoice-card {
            max-width: 800px;
            margin: auto;
            border: none;
            border-radius: 10px;
        }
        .invoice-header {
            background-color: #0d6efd;
            color: #fff;
            padding: 20px;
            border-radius: 10px 10px 0 0;
        }
        .invoice-header h2 {
            margin-bottom: 0;
        }
        .invoice-section {
            margin-bottom: 30px;
        }
        .table th {
            background-color: #f1f3f5;
        }
        .grand-total {
            background-color: #0d6efd;
            color: #fff;
        }
        .footer {
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

<div class="container my-5">
    <div class="card shadow invoice-card">
        <div class="invoice-header text-center">
            <h2>Zaw Min Mobile</h2>
            <p class="mb-0">Invoice #{{ $sale->id }}</p>
            <small>Date: {{ $sale->created_at->format('d-m-Y H:i') }}</small>
        </div>

        <div class="card-body">

            <!-- Customer Information -->
            <div class="invoice-section">
                <h5 class="fw-bold border-bottom pb-2">Customer Information</h5>
                <table class="table table-sm table-borderless mb-0">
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
            </div>

            <!-- Sale Information -->
            <div class="invoice-section">
                <h5 class="fw-bold border-bottom pb-2">Sale Information</h5>
                <table class="table table-sm table-borderless mb-0">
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
            </div>

            <!-- Employee Information -->
            @if($sale->user)
            <div class="invoice-section">
                <h5 class="fw-bold border-bottom pb-2">Employee Information</h5>
                <table class="table table-sm table-borderless mb-0">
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
            </div>
            @endif

            <!-- Products -->
            <div class="invoice-section">
                <h5 class="fw-bold border-bottom pb-2">Products</h5>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle mb-0">
                        <thead>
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
                            <tr class="fw-bold grand-total">
                                <td colspan="4" class="text-end">Grand Total</td>
                                <td>{{ number_format($sale->total_price, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center mt-4 text-muted footer">
                Thank you for your purchase! <br>
                <strong>Zaw Min Mobile</strong>
            </div>

        </div>
    </div>
</div>

</body>
</html>
