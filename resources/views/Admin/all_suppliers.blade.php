@extends('layouts.admin_master')

@section('content')
<div class="card shadow-sm m-xl-5">
    <div class="card-header bg-light">
        <i class="fas fa-truck me-2"></i> Suppliers List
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
            <table class="table table-bordered table-hover" id="suppliersTable" width="100%" cellspacing="0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Company</th>
                        <th>Address</th>
                        <th>Phone</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($suppliers as $row)
                    <tr>
                        <td>{{ $row->name }}</td>
                        <td>{{ $row->email }}</td>
                        <td>{{ $row->company }}</td>
                        <td>{{ $row->address }}</td>

                        <td>{{ $row->phone }}</td>
                        <td>
                            <div class="d-flex flex-wrap gap-1 align-items-center">
                                <!-- Purchase Order Button -->
                                <a href="{{ route('purchase-orders.create', $row->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-shopping-cart me-1"></i> Purchase
                                </a>

                                <!-- Edit Button -->
                                <a href="{{ route('suppliers.edit', $row->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </a>

                                <!-- Delete Button triggers modal -->
                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $row->id }}">
                                    <i class="fas fa-trash-alt me-1"></i> Delete
                                </button>
                            </div>

                            <!-- Delete Confirmation Modal -->
                            <div class="modal fade" id="deleteModal{{ $row->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $row->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="deleteModalLabel{{ $row->id }}">Confirm Delete</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            Are you sure you want to delete <strong>{{ $row->name }}</strong>?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <form action="{{ route('suppliers.destroy', $row->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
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
    $('#suppliersTable').DataTable({
        columnDefs: [{
            orderable: false,
            targets: [5]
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