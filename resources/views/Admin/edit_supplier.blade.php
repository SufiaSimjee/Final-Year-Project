@extends('layouts.admin_master')

@section('content')
<main>
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow-lg border-0 rounded-lg mt-5">

                    <!-- Card Header -->
                    <div class="card-header text-center bg-light">
                        <h1 class="my-4"><b>Edit Supplier</b></h1>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body">
                        <!-- Display Validation Errors -->
                        <x-alert-errors class="mb-4" />

                        <!-- Edit Supplier Form -->
                        <form method="POST" action="{{ route('suppliers.update', $supplier->id) }}">
                            @csrf
                            @method('PUT')

                            <!-- Supplier Name -->
                            <div class="mb-3">
                                <label for="supplierName" class="form-label">Supplier Name</label>
                                <input type="text" class="form-control" id="supplierName" name="name" value="{{ old('name', $supplier->name) }}" placeholder="Enter supplier name" required>
                            </div>

                            <!-- Supplier Email -->
                            <div class="mb-3">
                                <label for="supplierEmail" class="form-label">Email</label>
                                <input type="email" class="form-control" id="supplierEmail" name="email" value="{{ old('email', $supplier->email) }}" placeholder="Enter email" required>
                            </div>

                            <!-- Company -->
                            <div class="mb-3">
                                <label for="supplierCompany" class="form-label">Company</label>
                                <input type="text" class="form-control" id="supplierCompany" name="company" value="{{ old('company', $supplier->company) }}" placeholder="Enter company name">
                            </div>

                            <!-- Address -->
                            <div class="mb-3">
                                <label for="supplierAddress" class="form-label">Address</label>
                                <input type="text" class="form-control" id="supplierAddress" name="address" value="{{ old('address', $supplier->address) }}" placeholder="Enter address" required>
                            </div>

                            <!-- Phone -->
                            <div class="mb-3">
                                <label for="supplierPhone" class="form-label">Phone</label>
                                <input type="text" class="form-control" id="supplierPhone" name="phone" value="{{ old('phone', $supplier->phone) }}" placeholder="Enter phone number" required>
                            </div>

                            <!-- Buttons -->
                            <button type="submit" class="btn btn-warning w-100 rounded-pill mt-3">
                                Update Supplier
                            </button>
                            <button type="reset" class="btn btn-secondary w-100 rounded-pill mt-3">Reset</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</main>
@endsection
