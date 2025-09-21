<div class="card mb-3 bg-light shadow-sm border">
    <div class="card-body p-3">
        <h3 class="text-danger fw-bold text-center mb-3">Low Stock Products</h3>
        <p class="text-center text-danger mb-4">
            Products below their threshold. Restock to avoid shortages.
        </p>

        @if($lowStockProducts->count() > 0)
        <ul class="list-group overflow-auto" style="max-height: 300px;">
            @foreach($lowStockProducts as $product)
            <li class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                <div class="d-flex align-items-center">
                    @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" 
                         alt="{{ $product->name }}" 
                         width="50" height="50" 
                         class="me-3 rounded shadow-sm border">
                    @endif
                    <div>
                        <div class="fw-semibold text-danger">Name: {{ $product->name }}</div>
                        <small class="text-secondary d-block">
                            Code: <span class="fw-bold text-dark">{{ $product->product_code }}</span>
                        </small>
                        <small class="text-secondary d-block">
                            Stock: <span class="fw-bold text-dark">{{ $product->stock_quantity }}</span>
                        </small>
                        <small class="text-secondary d-block">
                            Threshold: <span class="fw-bold text-warning">{{ $product->low_stock_threshold }}</span>
                        </small>
                    </div>
                </div>
            </li>
            @endforeach
        </ul>
        @else
        <div class="alert alert-success text-center small mb-0 d-flex align-items-center justify-content-center gap-2" role="alert">
            <i class="fas fa-check-circle"></i> All products have sufficient stock.
        </div>
        @endif
    </div>
</div>
