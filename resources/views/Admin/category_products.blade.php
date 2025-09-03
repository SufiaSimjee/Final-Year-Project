@extends('layouts.admin_master')

@section('content')
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-table mr-1"></i> Products of Category: 
            <span class="text-primary">{{ $category->name }}</span>
        </div>
        <div>
            <strong>Total Products: {{ $productCount }}</strong>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            @if($products->count() > 0)
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Product Code</th>
                        <th>Product Name</th>
                        <th>Description</th>
                        <th>Quantity</th>
                        <th>Sale Price</th>
                        <th>Brand</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td>{{ $product->product_code }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->description ?? '-' }}</td>
                        <td>{{ $product->stock_quantity }}</td>
                        <td>${{ number_format($product->sale_price, 2) }}</td>
                        <td>{{ $product->brand->name ?? 'N/A' }}</td>
                        <td>
                            <!-- Edit Button -->
                            <a href="{{ route('edit.product', $product->id) }}" class="btn btn-sm btn-warning">Edit</a>

                            <!-- Delete Button triggers modal -->
                            <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deleteModal{{ $product->id }}">
                                Delete
                            </button>

                            <!-- Delete Confirmation Modal -->
                            <div class="modal fade" id="deleteModal{{ $product->id }}" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel{{ $product->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="deleteModalLabel{{ $product->id }}">Confirm Delete</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            Are you sure you want to delete <strong>{{ $product->name }}</strong>?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                            <!-- The form for DELETE request -->
                                            <form action="{{ route('delete.product', $product->id) }}" method="POST">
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
            @else
            <div class="alert alert-info">This category has no products yet.</div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    // Initialize DataTable
    $('#dataTable').DataTable({
        columnDefs: [{
            bSortable: false,
            targets: [6] // disable sort on Action column
        }],
        dom: 'lBfrtip',
        buttons: [
            {
                extend: 'copyHtml5',
                exportOptions: {
                    modifier: { page: 'current' },
                    columns: [0, 1, 2, 3, 4, 5],
                    stripHtml: true
                }
            },
            {
                extend: 'excelHtml5',
                exportOptions: {
                    modifier: { page: 'current' },
                    columns: [0, 1, 2, 3, 4, 5],
                    stripHtml: true
                }
            },
            {
                extend: 'pdfHtml5',
                exportOptions: {
                    modifier: { page: 'current' },
                    columns: [0, 1, 2, 3, 4, 5],
                    stripHtml: true
                }
            },
            'colvis'
        ],
    });
</script>
@endsection
