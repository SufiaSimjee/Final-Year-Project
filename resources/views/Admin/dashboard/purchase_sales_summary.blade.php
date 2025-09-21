<div class="card mb-3 bg-light shadow-sm border">
    <div class="card-body p-3">
        <h5 class="text-primary fw-bold text-center mb-3">Purchase & Sales Summary</h5>

        <ul class="list-group list-group-flush table-hover overflow-auto" style="max-height:300px;">

            <!-- Most Purchased -->
            <li class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-2">
                <div>
                    <strong>Most Purchased from Supplier</strong><br>
                    <small class="badge bg-success">
                        {{ $mostBoughtProduct->total_purchased ?? 0 }} qty
                    </small>
                    {{ $mostBoughtProduct->product->name ?? 'N/A' }}
                </div>
                @if($mostBoughtProduct && $mostBoughtProduct->product && $mostBoughtProduct->product->image)
                <img src="{{ asset('storage/'.$mostBoughtProduct->product->image) }}"
                    alt="" width="40" height="40" class="rounded ms-2">
                @endif
            </li>

            <!-- Least Purchased -->
            <li class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-2">
                <div>
                    <strong>Least Purchased from Supplier</strong><br>
                    <small class="badge bg-danger">
                        {{ $leastBoughtProduct->total_purchased ?? 0 }} qty
                    </small>
                    {{ $leastBoughtProduct->name ?? 'N/A' }}
                </div>
                @if($leastBoughtProduct && $leastBoughtProduct->image)
                <img src="{{ asset('storage/'.$leastBoughtProduct->image) }}"
                    alt="" width="40" height="40" class="rounded ms-2">
                @endif
            </li>

            <!-- Most Sold -->
            <li class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-2">
                <div>
                    <strong>Most Sold to Customer</strong><br>
                    <small class="badge bg-primary">{{ $mostSoldProduct->total_sold ?? 0 }} qty</small>
                    {{ $mostSoldProduct ? \App\Models\Product::find($mostSoldProduct->product_id)->name : 'N/A' }}
                </div>
                @if($mostSoldProduct)
                @php $product = \App\Models\Product::find($mostSoldProduct->product_id); @endphp
                @if($product && $product->image)
                <img src="{{ asset('storage/'.$product->image) }}" alt="" width="40" height="40" class="rounded ms-2">
                @endif
                @endif
            </li>

            <!-- Least Sold -->
            <li class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-2">
                <div>
                    <strong>Least Sold to Customer</strong><br>
                    <small class="badge bg-warning">{{ $leastSoldProduct->total_sold ?? 0 }} qty</small>
                    {{ $leastSoldProduct->name ?? 'N/A' }}
                </div>
                @if($leastSoldProduct && $leastSoldProduct->image)
                <img src="{{ asset('storage/'.$leastSoldProduct->image) }}" alt="" width="40" height="40" class="rounded ms-2">
                @endif
            </li>

        </ul>
    </div>
</div>
