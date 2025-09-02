<!DOCTYPE html>
<html>
<head>
    <title>Purchase Order #{{ $purchaseOrder->id }}</title>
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
        <h2>Purchase Order #{{ $purchaseOrder->id }}</h2>
        <p><strong>Date:</strong> {{ $purchaseOrder->created_at->format('d-m-Y') }}</p>

        <h4>Supplier Info</h4>
        <p>
            {{ $purchaseOrder->supplier->name }} <br>
            {{ $purchaseOrder->supplier->email }} <br>
            {{ $purchaseOrder->supplier->phone }} <br>
            {{ $purchaseOrder->supplier->company }} <br>
            {{ $purchaseOrder->supplier->address }}
        </p>

        <h4>Order Details</h4>
        <table width="100%" border="1" cellspacing="0" cellpadding="5">
            <thead>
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
                    <td>{{ number_format($item->price, 2) }}</td>
                    <td>{{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="4" align="right">Total</td>
                    <td>{{ number_format($purchaseOrder->total_price, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>
