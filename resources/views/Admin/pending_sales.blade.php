@extends('layouts.admin_master')

@section('content')
<div class="card shadow-sm m-xl-5">
    <div class="card-header bg-light">
        <i class="fas fa-users me-2"></i> Pending Customer Orders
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
            <table class="table table-bordered table-hover" id="pendingSalesTable" width="100%" cellspacing="0">
                <thead class="table-light">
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
                            <a href="{{ route('sales.show', $sale->id) }}" class="btn btn-sm btn-info">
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
        $('#pendingSalesTable').DataTable({
            columnDefs: [
                { orderable: false, targets: [4] } 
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
                    className: 'btn btn-sm btn-light',
                    exportOptions: { columns: ':not(:last-child)' }
                }
            ],
            order: [[0, 'desc']] 
        });
    });
</script>
@endsection
