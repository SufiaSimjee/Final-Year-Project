@extends('layouts.admin_master')

@section('content')
<main>
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow-lg border-0 rounded-lg mt-5">

                    <!-- Card Header -->
                    <div class="card-header text-center bg-light">
                        <h1 class="my-4"><b>Edit Customer</b></h1>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body">
                        <!-- Display Validation Errors -->
                        <x-alert-errors class="mb-4" />

                        <!-- Edit Customer Form -->
                        <form method="POST" action="{{ route('customers.update', $customers->id) }}">
                            @csrf
                            @method('PUT')

                            <!-- Customer Name -->
                            <div class="mb-3">
                                <label for="customerName" class="form-label">Customer Name</label>
                                <input type="text" class="form-control" id="customerName" name="name" value="{{ old('name', $customers->name) }}" placeholder="Enter customer name" required>
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="customerEmail" class="form-label">Email</label>
                                <input type="email" class="form-control" id="customerEmail" name="email" value="{{ old('email', $customers->email) }}" placeholder="Enter email" required>
                            </div>

                            <!-- Address -->
                            <div class="mb-3">
                                <label for="customerAddress" class="form-label">Address</label>
                                <input type="text" class="form-control" id="customerAddress" name="address" value="{{ old('address', $customers->address) }}" placeholder="Enter address" required>
                            </div>

                            <!-- Phone -->
                            <div class="mb-3">
                                <label for="customerPhone" class="form-label">Phone</label>
                                <input type="text" class="form-control" id="customerPhone" name="phone" value="{{ old('phone', $customers->phone) }}" placeholder="Enter phone number" required>
                            </div>

                            <!-- Buttons -->
                            <button type="submit" class="btn btn-warning w-100 rounded-pill mt-3">
                                Update Customer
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
