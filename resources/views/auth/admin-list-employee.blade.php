@extends('layouts.admin_master')

@section('content')
<div class="card shadow-sm m-xl-5 m-2">
    <div class="card-header bg-light fw-bold">
        <i class="fas fa-address-card me-2"></i> User List
    </div>
    <div class="card-body">

        {{-- Alert --}}
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded  mb-3 d-flex align-items-center">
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
            <table class="table table-bordered table-hover" id="employeeTable" width="100%" cellspacing="0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Email Verified</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employees as $employee)
                    <tr>
                        <td>{{ $employee->name }}</td>
                        <td>{{ $employee->email }}</td>
                        <td class="text-center">
                            @if($employee->email_verified_at)
                            <span class="text-success">&#10004;</span>
                            @else
                            <span class="text-danger">&#10006;</span>
                            @endif
                        </td>
                        <td>{{ $employee->phone }}</td>
                        <td>
                            @if(auth()->user()->role === 'admin')
                            <form action="{{ route('employee.updateRole', $employee->id) }}" method="POST" class="d-flex align-items-center gap-2">
                                @csrf
                                <select name="role" class="form-select form-select-sm">
                                    <option value="admin" {{ $employee->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="manager" {{ $employee->role === 'manager' ? 'selected' : '' }}>Manager</option>
                                    <option value="employee" {{ $employee->role === 'employee' ? 'selected' : '' }}>Employee</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> 
                                </button>
                            </form>
                            @else
                            {{ ucfirst($employee->role) }}
                            @endif
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $employee->id }}">
                                <i class="fas fa-trash-alt"></i> Delete
                            </button>

                            <div class="modal fade" id="deleteModal{{ $employee->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $employee->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="deleteModalLabel{{ $employee->id }}">Confirm Delete</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            Are you sure you want to delete <strong>{{ $employee->name }}</strong>?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <form action="{{ route('admin.delete-employee', $employee->id) }}" method="POST">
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
    $('#employeeTable').DataTable({
        columnDefs: [{
            orderable: false,
            targets: [4, 5]
        }],
        dom: "<'row mb-3'<'col-md-4 d-flex align-items-center'l><'col-md-4 d-flex justify-content-center mb-2 mb-md-0'B><'col-md-4 d-flex justify-content-end'f>>" +
            "<'row'<'col-12'tr>>" +
            "<'row mt-3'<'col-md-5'i><'col-md-7 d-flex justify-content-end'p>>",
        buttons: [{
                extend: 'copyHtml5',
                text: '<i class="fa fa-copy"></i> Copy',
                className: 'btn btn-sm btn-secondary me-1',
                exportOptions: {
                columns: ':not(:last-child)' 
            }
            },
            {
                extend: 'excelHtml5',
                className: 'btn btn-sm btn-success me-1',
                text: '<i class="fa fa-file-excel"></i> Excel',
                exportOptions: {
                columns: ':not(:last-child)' 
            }
            },
            {
                extend: 'pdfHtml5',
                text: '<i class="fa fa-file-pdf"></i> PDF',
                className: 'btn btn-sm btn-danger me-1',
                exportOptions: {
                columns: ':not(:last-child)' 
            }
            },
            {
                extend: 'colvis',
                className: 'btn btn-sm btn-light',
                text: '<i class="fa fa-eye"></i> Columns',
                exportOptions: {
                columns: ':not(:last-child)' 
            }
            }
        ]
    });
</script>
@endsection