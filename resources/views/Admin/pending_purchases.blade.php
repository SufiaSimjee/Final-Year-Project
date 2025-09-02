@extends('layouts.admin_master')

@section('content')
<div class="container-fluid">
   
   

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table mr-1"></i> Pending Supplier Orders
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="pendingPurchaseTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Purchase ID</th>
                            <th>Supplier</th>
                            <th>Total Quantity</th>
                            <th>Total Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingOrders as $order)
                            <tr>
                                <td>{{ $order->id }}</td>
                                <td>{{ $order->supplier->name }}</td>
                                <td>{{ $order->total_quantity }}</td>
                                <td>{{ number_format($order->total_price, 2) }}</td>
                                <td>
                                    <a href="{{ route('purchase-orders.show', $order->id) }}" class="btn btn-sm btn-info">View Details</a>
                                 
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    $(document).ready(function() {
        $('#pendingPurchaseTable').DataTable({
            columnDefs: [
                { bSortable: false, targets: [4] } 
            ],
            dom: 'lBfrtip',
            buttons: [
                'copy', 'excel', 'pdf', 'colvis'
            ],
            order: [[0, 'desc']] 
        });
    });
</script>
@endsection
