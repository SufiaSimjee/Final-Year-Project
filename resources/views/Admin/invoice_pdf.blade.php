<!DOCTYPE html>
<html>
<head>
    <title>Invoice #{{ $sale->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 14px; color: #333; }
        .invoice-box { width: 100%; margin: auto; padding: 30px; border: 1px solid #eee; }
        .invoice-title { margin-bottom: 20px; }
        .table th { background-color: #f8f8f8; }
        .total-row { font-weight: bold; }
    </style>
</head>
<body>
    <div class="invoice-box">
        <h2>Invoice #{{ $sale->id }}</h2>
        <p><strong>Date:</strong> {{ $sale->created_at->format('d-m-Y') }}</p>

        <h4>Customer Info</h4>
        <p>
            {{ $sale->customer->name }} <br>
            {{ $sale->customer->email }} <br>
            {{ $sale->customer->phone }}
        </p>

        <h4>Sale Details</h4>
        <table width="100%" border="1" cellspacing="0" cellpadding="5">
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
                <tr class="total-row">
                    <td colspan="4" align="right">Total</td>
                    <td>{{ number_format($sale->total_price, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>
