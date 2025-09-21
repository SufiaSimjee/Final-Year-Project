@extends('layouts.admin_master')

@section('content')
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-address-card me-1"></i> User List
    </div>
    <div class="card-body">
        <div class="table-responsive">

            {{-- Success / Danger Alert just below table and above DataTable buttons --}}
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <table class="table table-bordered table-hover" id="employeeTable" width="100%" cellspacing="0">
                <thead>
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
                            <!-- Delete Button triggers modal -->
                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $employee->id }}">
                                <i class="fas fa-trash-alt"></i> Delete
                            </button>

                            <!-- Delete Confirmation Modal -->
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
    $('#employeeTable').DataTable({
        columnDefs: [{ bSortable: false, targets: [4,5] }],
        dom: 'lBfrtip',
        buttons: [
            { extend: 'copyHtml5', text: '<i class="fa fa-copy"></i> Copy', exportOptions: { columns: [0,1,2,3], stripHtml: true } },
            { extend: 'excelHtml5', text: '<i class="fa fa-file-excel"></i> Excel', exportOptions: { columns: [0,1,2,3], stripHtml: true } },
            { extend: 'pdfHtml5', text: '<i class="fa fa-file-pdf"></i> PDF', exportOptions: { columns: [0,1,2,3], stripHtml: true } },
            { extend: 'colvis', text: '<i class="fa fa-eye"></i> Columns' }
        ],
        initComplete: function() {
            var $searchInput = $('#employeeTable_filter input');
            $searchInput.addClass('form-control form-control-sm');
            $searchInput.attr('placeholder','Search users...');
            $searchInput.css('width','auto');
            $('.dt-buttons').addClass('mb-3');
        }
    });
</script>
@endsection
