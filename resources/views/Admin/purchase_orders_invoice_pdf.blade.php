<!DOCTYPE html>
<html>
<head>
    <title>Purchase Order #{{ $purchaseOrder->id }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            background: #f4f4f4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 40px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        .header h1 {
            margin: 0;
            font-size: 32px;
            color: #007BFF;
        }
        .header p {
            margin: 5px 0;
            font-size: 16px;
            color: #555;
        }
        h4 {
            margin-bottom: 10px;
            margin-top: 30px;
            color: #007BFF;
            border-bottom: 2px solid #eee;
            padding-bottom: 5px;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
        }
        .info-table .column {
            width: 48%;
        }
        .info-table td {
            padding: 5px 0;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .items-table th, .items-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        .items-table th {
            background: #007BFF;
            color: #fff;
        }
        .items-table tr:nth-child(even) {
            background: #f9f9f9;
        }
        .total-row td {
            font-weight: bold;
            font-size: 16px;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            font-size: 14px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <div class="header">
            <h1>Zaw Min Mobile</h1>
            <p>Purchase Order #{{ $purchaseOrder->id }}</p>
            <p>Purchase Date: {{ $purchaseOrder->created_at->format('d-m-Y H:i') }}</p>
        </div>

        <h4>Supplier & Order Information</h4>
        <div class="info-table">
            <table class="column">
                <tr><td><strong>Supplier Name:</strong></td><td>{{ $purchaseOrder->supplier->name }}</td></tr>
                <tr><td><strong>Email:</strong></td><td>{{ $purchaseOrder->supplier->email }}</td></tr>
                <tr><td><strong>Phone:</strong></td><td>{{ $purchaseOrder->supplier->phone }}</td></tr>
                <tr><td><strong>Company:</strong></td><td>{{ $purchaseOrder->supplier->company }}</td></tr>
                <tr><td><strong>Address:</strong></td><td>{{ $purchaseOrder->supplier->address }}</td></tr>
            </table>
            <table class="column">
                <tr><td><strong>Total Quantity:</strong></td><td>{{ $purchaseOrder->total_quantity }}</td></tr>
                <tr><td><strong>Total Price:</strong></td><td>{{ number_format($purchaseOrder->total_price, 2) }}</td></tr>
                <tr><td><strong>Order Status:</strong></td><td>{{ ucfirst($purchaseOrder->order_status) }}</td></tr>
                <tr><td><strong>Payment Status:</strong></td><td>{{ ucfirst($purchaseOrder->payment_status) }}</td></tr>
            </table>
        </div>

        <h4>Products</h4>
        <table class="items-table">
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

        <div class="footer">
            Thank you for your business!
        </div>
    </div>
</body>
</html>
