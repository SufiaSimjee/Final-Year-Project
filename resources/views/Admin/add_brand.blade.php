@extends('layouts.admin_master')

@section('content')
<main>
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    
                    <!-- Card Header -->
                    <div class="card-header text-center bg-light">
                        <h1 class="my-4">Add New Brand</h1>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body">
                        <!-- Display Validation Errors -->
                        <x-alert-errors class="mb-4" />

                        <!-- Brand Form -->
                        <form method="POST" action="{{ route('insert.brand') }}">
                            @csrf

                            <!-- Brand Name -->
                            <div class="mb-3">
                                <label for="brandName" class="form-label ">Brand Name</label>
                                <input type="text" class="form-control " id="brandName" name="name" placeholder="Enter brand name" required>
                            </div>

                            <!-- Brand Description -->
                            <div class="mb-3">
                                <label for="brandDescription" class="form-label ">Description</label>
                                <textarea class="form-control" id="brandDescription" name="description" placeholder="Enter description" rows="3"></textarea>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-dark w-100 rounded-pill ">
                                Add Brand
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
