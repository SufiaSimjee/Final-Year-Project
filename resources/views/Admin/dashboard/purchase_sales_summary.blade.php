<div class="card mb-3">
    <div class="card-body p-2">
        <h5 class="text-primary fw-bold text-center mb-2">Purchase & Sales Summary</h5>

        <ul class="list-group list-group-flush" style="max-height:300px; overflow-y:auto;">

            <!-- Most Purchased -->
            <li class="list-group-item d-flex justify-content-between align-items-center py-1">
                <div class="d-flex align-items-center">
                    <div>
                        <strong>Most Purchased:</strong> {{ $mostBoughtProduct->product->name ?? 'N/A' }}<br>
                        <small class="text-success">Orders: {{ $mostBoughtProduct->order_count ?? 0 }}</small>
                    </div>
                </div>
                @if($mostBoughtProduct && $mostBoughtProduct->product->image)
                <img src="{{ asset('storage/'.$mostBoughtProduct->product->image) }}" alt="{{ $mostBoughtProduct->product->name }}" width="40" height="40" class="rounded ms-2">
                @endif
            </li>

            <!-- Least Purchased -->
            <li class="list-group-item d-flex justify-content-between align-items-center py-1">
                <div class="d-flex align-items-center">
                    <div>
                        <strong>Least Purchased:</strong> {{ $leastBoughtProduct->name ?? 'N/A' }}<br>
                        <small class="text-danger">Orders: {{ $leastBoughtProduct->order_count ?? 0 }}</small>
                    </div>
                </div>
                @if($leastBoughtProduct && $leastBoughtProduct->image)
                <img src="{{ asset('storage/'.$leastBoughtProduct->image) }}" alt="{{ $leastBoughtProduct->name }}" width="40" height="40" class="rounded ms-2">
                @endif
            </li>

            <!-- Most Sold -->
            <li class="list-group-item d-flex justify-content-between align-items-center py-1">
                <div class="d-flex align-items-center">
                    <div>
                        <strong>Most Sold:</strong> {{ $mostSoldProduct ? \App\Models\Product::find($mostSoldProduct->product_id)->name : 'N/A' }}<br>
                        <small class="text-primary">Quantity: {{ $mostSoldProduct->total_sold ?? 0 }}</small>
                    </div>
                </div>
                @if($mostSoldProduct)
                    @php $product = \App\Models\Product::find($mostSoldProduct->product_id); @endphp
                    @if($product && $product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" width="40" height="40" class="rounded ms-2">
                    @endif
                @endif
            </li>

            <!-- Least Sold -->
            <li class="list-group-item d-flex justify-content-between align-items-center py-1">
                <div class="d-flex align-items-center">
                    <div>
                        <strong>Least Sold:</strong> {{ $leastSoldProduct->name ?? 'N/A' }}<br>
                        <small class="text-warning">Quantity: {{ $leastSoldProduct->total_sold ?? 0 }}</small>
                    </div>
                </div>
                @if($leastSoldProduct && $leastSoldProduct->image)
                <img src="{{ asset('storage/'.$leastSoldProduct->image) }}" alt="{{ $leastSoldProduct->name }}" width="40" height="40" class="rounded ms-2">
                @endif
            </li>

        </ul>
    </div>
</div>
