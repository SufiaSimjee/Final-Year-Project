@extends('layouts.admin_master')

@section('content')

<main>
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <!-- Card Header -->
                    <div class="card-header text-center bg-light">
                        <h1 class="my-4">Add New Category</h1>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body">
                        <!-- Display Validation Errors -->
                        <x-alert-errors class="mb-4" />

                        <!-- Category Form -->
                        <form method="POST" action="{{ route('insert.category') }}">
                            @csrf

                            <!-- Category Name -->
                            <div class="mb-3">
                                <label for="inputCategoryName" class="form-label ">Category Name</label>
                                <input type="text" class="form-control " id="inputCategoryName" name="name" placeholder="Enter category name" required>
                            </div>

                            <!-- Category Description -->
                            <div class="mb-3">
                                <label for="inputCategoryDescription" class="form-label">Description</label>
                                <textarea class="form-control " id="inputCategoryDescription" name="description" placeholder="Enter description" rows="3"></textarea>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-dark w-100 rounded-pill">
                                Add Category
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
