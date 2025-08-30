@extends('layouts.admin_master')

@section('content')

<main>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header">
                        <h1 class="text-center font-weight-light my-4"><b>Add New Category</b></h1>
                    </div>
                    <div class="card-body">
                        <x-alert-errors />
                      <form method="POST" action="{{ route('insert.category') }}">
                            @csrf
                            <div class="form-row">
                                <!-- Category Name Field -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="small mb-1" for="inputCategoryName">Category Name</label>
                                        <input class="form-control py-4" name="name" type="text" placeholder="Enter category name" required />
                                    </div>
                                </div>

                                <!-- Category Description Field -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="small mb-1" for="inputCategoryDescription">Description</label>
                                        <input class="form-control py-4" name="description" type="text" placeholder="Enter category description" />
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="form-group mt-4 mb-0">
                                <button class="btn btn-primary btn-block">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

@endsection
