@extends('layouts.admin_master')

@section('content')
<div class="container-fluid">
 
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
                            <th>Customer</th>
                            <th>Total Quantity</th>
                            <th>Total Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingSales as $sale)
                            <tr>
                                <td>{{ $sale->id }}</td>
                                <td>{{ $sale->customer->name }}</td>
                                <td>{{ $sale->saleDetails->sum('quantity') }}</td>
                                <td>{{ number_format($sale->saleDetails->sum('total_price'), 2) }}</td>
                                <td>
                                    <a href="{{ route('sales.show', $sale->id) }}" class="btn btn-sm btn-info">View Details</a>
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
        $('#pendingSalesTable').DataTable({
            columnDefs: [
                { bSortable: false, targets: [4,5] }  
            ],
            dom: 'lBfrtip',
            buttons: [
                {
                    extend: 'copyHtml5',
                    exportOptions: { columns: [0,1,2,3] }
                },
                {
                    extend: 'excelHtml5',
                    exportOptions: { columns: [0,1,2,3] }
                },
                {
                    extend: 'pdfHtml5',
                    exportOptions: { columns: [0,1,2,3] }
                },
                'colvis'
            ],
            order: [[0, 'desc']]
        });
    });
</script>
@endsection
