@extends('layouts.admin_master')

@section('content')
<main>
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header">
                        <h3 class="text-center my-4">Purchase Product: {{ $product->name }}</h3>
                    </div>
                    <div class="card-body">
                        <x-alert-errors />

                        <!-- Tabs -->
                        <ul class="nav nav-tabs" id="purchaseTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="form-tab" data-toggle="tab" href="#form" role="tab">Purchase Form</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="history-tab" data-toggle="tab" href="#history" role="tab">Purchase History</a>
                            </li>
                        </ul>

                        <div class="tab-content mt-3">
                            <!-- Form Tab -->
                            <div class="tab-pane fade show active" id="form" role="tabpanel">
                                <form method="POST" action="{{ route('purchase.store', $product->id) }}">
                                    @csrf
                                    <div class="form-group">
                                        <label for="supplier_id">Supplier</label>
                                        <select name="supplier_id" class="form-control" required>
                                            <option value="">Select Supplier</option>
                                            @foreach($suppliers as $supplier)
                                                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label for="quantity">Quantity</label>
                                        <input type="number" name="quantity" class="form-control" min="1" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="unit_price">Unit Price</label>
                                        <input type="number" name="unit_price" class="form-control" step="0.01" min="0" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="status">Payment / Order Status</label>
                                        <select name="status" class="form-control" required>
                                            <option value="pending">Pending</option>
                                            <option value="received">Store Already Has</option>
                                        </select>
                                    </div>

                                    <button type="submit" class="btn btn-primary">Record Purchase</button>
                                    <a href="{{ route('all.product') }}" class="btn btn-secondary">Cancel</a>
                                </form>
                            </div>

                            <!-- History Tab -->
                            <div class="tab-pane fade" id="history" role="tabpanel">
                                @if($purchaseHistory->count())
                                    <div class="table-responsive mt-3">
                                        <table class="table table-bordered table-striped" id="historyTable" width="100%" cellspacing="0">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th>Supplier</th>
                                                    <th>Quantity</th>
                                                    <th>Unit Price</th>
                                                    <th>Total Price</th>
                                                    <th>Status</th>
                                                    <th>Purchased At</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($purchaseHistory as $purchase)
                                                <tr>
                                                    <td>{{ $purchase->supplier->name }}</td>
                                                    <td>{{ $purchase->quantity }}</td>
                                                    <td>{{ number_format($purchase->unit_price, 2) }}</td>
                                                    <td>{{ number_format($purchase->total_price, 2) }}</td>
                                                    <td>
                                                        <!-- Editable Status Dropdown -->
                                                        <form method="POST" action="{{ route('purchase.updateStatus', $purchase->id) }}">
                                                            @csrf
                                                            <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                                                                <option value="pending" {{ $purchase->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                                <option value="received" {{ $purchase->status == 'received' ? 'selected' : '' }}>Received</option>
                                                            </select>
                                                        </form>
                                                    </td>
                                                    <td>{{ $purchase->created_at->format('d M Y') }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="alert alert-info text-center mt-3">
                                        <i class="fas fa-info-circle"></i> No purchase history available for this product.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@section('script')
<script>
    $(document).ready(function() {
        $('#historyTable').DataTable({
            dom: 'lBfrtip',
            buttons: ['copy', 'excel', 'pdf', 'colvis'],
            paging: true,
            searching: true,
            ordering: true,
        });
    });
</script>
@endsection
