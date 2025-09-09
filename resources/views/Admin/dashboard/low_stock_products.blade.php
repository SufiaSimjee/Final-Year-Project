<div class="card mb-3 bg-light">
    <div class="card-body p-2">
        <h3 class="text-danger fw-bold text-center mb-2">Low Stock Products</h3>
        <p class="text-center text-danger mb-3">
            Products below their threshold. Restock to avoid shortages.
        </p>

        @if($lowStockProducts->count() > 0)
        <ul class="list-group list-group-flush" style="max-height:300px; overflow-y:auto;">
            @foreach($lowStockProducts as $product)
            <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                <div class="d-flex align-items-center">
                    @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" width="45" height="45" class="me-3 rounded">
                    @endif
                    <div>
                        <strong class="text-danger fs-6">Name: {{ $product->name }}</strong><br>
                        <small class="text-muted">Code: <span class="fw-bold text-dark">{{ $product->product_code }}</span></small><br>
                        <small class="text-muted">Stock: <span class="fw-bold text-dark">{{ $product->stock_quantity }}</span></small><br>
                        <small class="text-muted">Threshold: <span class="fw-bold text-warning">{{ $product->low_stock_threshold }}</span></small>
                    </div>
                </div>
               
            </li>
            @endforeach
        </ul>
        @else
        <div class="alert alert-success text-center small mb-0" role="alert">
                ✅ All products have sufficient stock.
            </div>
        @endif
    </div>
</div>
