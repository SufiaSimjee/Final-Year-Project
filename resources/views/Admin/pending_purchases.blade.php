@extends('layouts.admin_master')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-table mr-1"></i> Pending Purchase Orders
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Supplier</th>
                        <th>Quantity</th>
                        <th>Total Price</th>
                        <th>Status</th>
                        <th>Purchase At</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingOrders as $order)
                    <tr>
                        <td>{{ $order->product->name }}</td>
                        <td>{{ $order->supplier->name }}</td>
                        <td>{{ $order->quantity }}</td>
                        <td>{{ number_format($order->total_price, 2) }}</td>
                        <td>
                            <form action="{{ route('dashboard.pending.update', $order->id) }}" method="POST">
                                @csrf
                                <select name="status" class="form-control" onchange="this.form.submit()">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="received" {{ $order->status == 'received' ? 'selected' : '' }}>Received</option>
                                </select>
                            </form>
                        </td>
                        <td>{{ $order->created_at->format('d M Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
$(document).ready(function() {
    $('#dataTable').DataTable({
        columnDefs: [
            { bSortable: false, targets: [4] } 
        ],
        dom: 'lBfrtip',
        buttons: [
            {
                extend: 'copyHtml5',
                exportOptions: { columns: [0,1,2,3,5] } 
            },
            {
                extend: 'excelHtml5',
                exportOptions: { columns: [0,1,2,3,5] }
            },
            {
                extend: 'pdfHtml5',
                exportOptions: { columns: [0,1,2,3,5] }
            },
            'colvis'
        ],
    });
});
</script>
@endsection
