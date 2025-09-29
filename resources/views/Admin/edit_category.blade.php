@extends('layouts.admin_master')

@section('content')
<main>
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow-lg border-0 rounded-lg mt-5">

                    <!-- Card Header -->
                    <div class="card-header text-center bg-light">
                        <h1 class="my-4"><b>Edit Category</b></h1>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body">
                        <!-- Display Validation Errors -->
                        <x-alert-errors class="mb-4" />

                        <!-- Edit Category Form -->
                        <form method="POST" action="{{ route('categories.update', $category->id) }}">
                            @csrf
                            @method('PUT')

                            <!-- Category Name -->
                            <div class="mb-3">
                                <label for="categoryName" class="form-label">Category Name</label>
                                <input type="text" class="form-control" id="categoryName" name="name" value="{{ old('name', $category->name) }}" placeholder="Enter category name" required>
                            </div>

                            <!-- Category Description -->
                            <div class="mb-3">
                                <label for="categoryDescription" class="form-label">Description</label>
                                <textarea class="form-control" id="categoryDescription" name="description" rows="4" placeholder="Enter category description">{{ old('description', $category->description) }}</textarea>
                            </div>

                            <!-- Buttons -->
                            <button type="submit" class="btn btn-warning w-100 rounded-pill mt-3">
                                Update Category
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
