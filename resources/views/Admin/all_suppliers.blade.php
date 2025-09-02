@extends('layouts.admin_master')
@section('content')

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-table mr-1"></i>
        Suppliers List
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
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
                            <a href="{{ route('suppliers.edit', $row->id) }}" class="btn btn-sm btn-warning">Edit</a>

                            <!-- Delete Button triggers modal -->
                            <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deleteModal{{ $row->id }}">
                                Delete
                            </button>

                            <!-- Delete Confirmation Modal -->
                            <!-- Delete Confirmation Modal -->
                            <div class="modal fade" id="deleteModal{{ $row->id }}" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel{{ $row->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document"> <!-- Add modal-dialog-centered -->
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="deleteModalLabel{{ $row->id }}">Confirm Delete</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            Are you sure you want to delete <strong>{{ $row->name }}</strong>?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                  <a href="{{ route('purchase-orders.create', $row->id) }}" class="btn btn-sm btn-primary">Purchase</a>


                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Purchase Button -->
                        <a href="{{ route('purchase-orders.create', $row->id) }}" class="btn btn-sm btn-primary">Purchase</a>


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
<link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css"
    rel="stylesheet"
    crossorigin="anonymous" />

<script>
    $('#dataTable').DataTable({
        columnDefs: [{
            bSortable: false,
            targets: [4]  
        }],
        dom: 'lBfrtip',
        buttons: [
            {
                extend: 'copyHtml5',
                exportOptions: {
                    modifier: {
                        page: 'current'
                    },
                    columns: [0, 1, 2, 3]  
                }
            },
            {
                extend: 'excelHtml5',
                exportOptions: {
                    modifier: {
                        page: 'current'
                    },
                    columns: [0, 1, 2, 3]  
                }
            },
            {
                extend: 'pdfHtml5',
                exportOptions: {
                    modifier: {
                        page: 'current'
                    },
                    columns: [0, 1, 2, 3]  
                }
            },
            'colvis'  
        ],
    });
</script>
@endsection