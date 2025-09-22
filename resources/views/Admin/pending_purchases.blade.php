@extends('layouts.admin_master')

@section('content')
<div class="card shadow-sm m-xl-5">
    <div class="card-header bg-light">
        <i class="fas fa-truck me-2"></i> Pending Purchase Orders
    </div>
    <div class="card-body">

        {{-- Alerts --}}
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded mb-3 d-flex align-items-center">
            <i class="fas fa-check-circle me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded mb-3 d-flex align-items-center">
            <i class="fas fa-exclamation-circle me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="pendingPurchaseTable" width="100%" cellspacing="0">
                <thead class="table-light">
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
                            <a href="{{ route('purchase-orders.show', $order->id) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye me-1"></i> View Details
                            </a>
                        </td>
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
        $('#pendingPurchaseTable').DataTable({
            columnDefs: [
                { orderable: false, targets: [4] } // Action column not sortable
            ],
            dom: "<'row mb-3'<'col-md-4 d-flex align-items-center'l><'col-md-4 d-flex justify-content-center mb-2 mb-md-0'B><'col-md-4 d-flex justify-content-end'f>>" +
                 "<'row'<'col-12'tr>>" +
                 "<'row mt-3'<'col-md-5'i><'col-md-7 d-flex justify-content-end'p>>",
            buttons: [
                {
                    extend: 'copyHtml5',
                    text: '<i class="fa fa-copy me-1"></i> Copy',
                    className: 'btn btn-sm btn-secondary me-1',
                    exportOptions: { columns: ':not(:last-child)' }
                },
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel me-1"></i> Excel',
                    className: 'btn btn-sm btn-success me-1',
                    exportOptions: { columns: ':not(:last-child)' }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fa fa-file-pdf me-1"></i> PDF',
                    className: 'btn btn-sm btn-danger me-1',
                    exportOptions: { columns: ':not(:last-child)' }
                },
                {
                    extend: 'colvis',
                    text: '<i class="fa fa-eye me-1"></i> Columns',
                    className: 'btn btn-sm btn-dark',
                    exportOptions: { columns: ':not(:last-child)' }
                }
            ],
            order: [[0, 'desc']] // Default order by Purchase ID descending
        });
    });
</script>
@endsection
