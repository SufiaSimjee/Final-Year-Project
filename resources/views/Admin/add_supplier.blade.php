@extends('layouts.admin_master')

@section('content')
<main>
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    
                    <!-- Card Header -->
                    <div class="card-header text-center bg-light">
                        <h1 class="my-4"><b>Add New Supplier</b></h1>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body">
                        <!-- Display Validation Errors -->
                        <x-alert-errors class="mb-4" />

                        <!-- Supplier Form -->
                        <form method="POST" action="{{ route('insert.supplier') }}">
                            @csrf

                            <!-- Supplier Name -->
                            <div class="mb-3">
                                <label for="supplierName" class="form-label">Supplier Name</label>
                                <input type="text" class="form-control" id="supplierName" name="name" placeholder="Enter supplier name" required>
                            </div>

                            <!-- Supplier Email -->
                            <div class="mb-3">
                                <label for="supplierEmail" class="form-label">Email</label>
                                <input type="email" class="form-control" id="supplierEmail" name="email" placeholder="Enter email" required>
                            </div>

                            <!-- Company -->
                            <div class="mb-3">
                                <label for="supplierCompany" class="form-label">Company</label>
                                <input type="text" class="form-control" id="supplierCompany" name="company" placeholder="Enter company name">
                            </div>

                            <!-- Address -->
                            <div class="mb-3">
                                <label for="supplierAddress" class="form-label">Address</label>
                                <input type="text" class="form-control" id="supplierAddress" name="address" placeholder="Enter address" required>
                            </div>

                            <!-- Phone -->
                            <div class="mb-3">
                                <label for="supplierPhone" class="form-label">Phone</label>
                                <input type="text" class="form-control" id="supplierPhone" name="phone" placeholder="Enter phone number" required>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-dark w-100 rounded-pill">
                                Add Supplier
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
