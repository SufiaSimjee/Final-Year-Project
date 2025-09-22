@extends('layouts.admin_master')

@section('content')
<div class="card shadow-sm m-xl-5">
    <div class="card-header bg-light">
        <i class="fas fa-users me-2"></i> Customers List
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
            <table class="table table-bordered table-hover" id="customersTable" width="100%" cellspacing="0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Phone</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customers as $customer)
                    <tr>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->address }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td>

                            <!-- Add Order -->
                            <a href="{{ route('sales.create', ['customer_id' => $customer->id]) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-cart-plus me-1"></i> Add Order
                            </a>

                            <!-- Edit -->
                            <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-sm btn-warning me-1">
                                <i class="fas fa-edit me-1"></i> Edit
                            </a>

                            <!-- Delete -->
                            <button type="button" class="btn btn-sm btn-danger me-1 mt-2" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $customer->id }}">
                                <i class="fas fa-trash-alt me-1"></i> Delete
                            </button>

                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal{{ $customer->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $customer->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="deleteModalLabel{{ $customer->id }}">Confirm Delete</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            Are you sure you want to delete <strong>{{ $customer->name }}</strong>?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End Modal -->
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
    // Initialize DataTable
    $('#customersTable').DataTable({
        columnDefs: [{
            orderable: false,
            targets: [4]
        }],
        dom: "<'row mb-3'<'col-md-4 d-flex align-items-center'l><'col-md-4 d-flex justify-content-center mb-2 mb-md-0'B><'col-md-4 d-flex justify-content-end'f>>" +
            "<'row'<'col-12'tr>>" +
            "<'row mt-3'<'col-md-5'i><'col-md-7 d-flex justify-content-end'p>>",
        buttons: [{
                extend: 'copyHtml5',
                text: '<i class="fa fa-copy me-1"></i> Copy',
                className: 'btn btn-sm btn-secondary me-1',
                exportOptions: {
                    columns: ':not(:last-child)'
                }
            },
            {
                extend: 'excelHtml5',
                text: '<i class="fa fa-file-excel me-1"></i> Excel',
                className: 'btn btn-sm btn-success me-1',
                exportOptions: {
                    columns: ':not(:last-child)'
                }
            },
            {
                extend: 'pdfHtml5',
                text: '<i class="fa fa-file-pdf me-1"></i> PDF',
                className: 'btn btn-sm btn-danger me-1',
                exportOptions: {
                    columns: ':not(:last-child)'
                }
            },
            {
                extend: 'colvis',
                text: '<i class="fa fa-eye me-1"></i> Columns',
                className: 'btn btn-sm btn-dark',
                exportOptions: {
                    columns: ':not(:last-child)'
                }
            }
        ]
    });
</script>
@endsection