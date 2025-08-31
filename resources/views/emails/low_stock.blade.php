@component('mail::message')
# Low Stock Alert

The product **{{ $product->name }}** (Code: {{ $product->product_code }}) has reached its low stock threshold.

- Current Stock: {{ $product->stock_quantity }}
- Low Stock Threshold: {{ $product->low_stock_threshold }}

Please restock this product as soon as possible.

Thanks,<br>
{{ config('app.name') }}
@endcomponent
