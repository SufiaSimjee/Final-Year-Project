@extends('layouts.admin_master')

@section('content')
<div class="container-fluid">
    <h1 class="mt-4">Pending Sales</h1>

    <!-- Alerts -->
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table mr-1"></i> Pending Customer Orders
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="pendingSalesTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Sale ID</th>
                            <th>Customer ID</th>
                            <th>Order Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingSales as $sale)
                            @foreach($sale->saleDetails as $detail)
                                <tr>
                                    <td>{{ $sale->id }}</td>
                                     <td>{{ $sale->customer_id}} </td>
                                    <td>
                                        <form action="{{ route('sales.update_status', $sale->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <select name="order_status" class="form-control" onchange="this.form.submit()">
                                                <option value="pending" {{ $sale->order_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="completed" {{ $sale->order_status == 'completed' ? 'selected' : '' }}>Completed</option>
                                                <!-- <option value="cancelled" {{ $sale->order_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option> -->
                                            </select>
                                        </form>
                                    </td>
                                   <td>
                                                    <a href="{{ route('sales.show', $sale->id) }}" class="btn btn-sm btn-info">View</a>
                                                </td>
                                </tr>
                            @endforeach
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
        $('#pendingSalesTable').DataTable({
            columnDefs: [
                { bSortable: false, targets: [6] }  // Disable sorting for Order Status select box
            ],
            dom: 'lBfrtip',
            buttons: [
                {
                    extend: 'copyHtml5',
                    exportOptions: { columns: [0,1,2,3,4,5,7] } // Export all except Order Status
                },
                {
                    extend: 'excelHtml5',
                    exportOptions: { columns: [0,1,2,3,4,5,7] }
                },
                {
                    extend: 'pdfHtml5',
                    exportOptions: { columns: [0,1,2,3,4,5,7] }
                },
                'colvis'
            ],
            order: [[0, 'desc']] // Sort by Sale ID descending
        });
    });
</script>
@endsection
