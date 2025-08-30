@extends('layouts.admin_master')

@section('content')
<main>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header">
                        <h1 class="text-center font-weight-light my-4"><b>Add New Supplier</b></h1>
                    </div>
                    <div class="card-body">
                        <x-alert-errors />
                        <form method="POST" action="{{ route('insert.supplier') }}">
                            @csrf
                            <div class="form-row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="small mb-1" for="name">Supplier Name</label>
                                        <input class="form-control py-4" name="name" type="text" placeholder="Enter supplier name" required />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="small mb-1" for="email">Supplier Email</label>
                                        <input class="form-control py-4" name="email" type="email" placeholder="Enter email" required />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="small mb-1" for="company">Company</label>
                                        <input class="form-control py-4" name="company" type="text" placeholder="Enter company name" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="small mb-1" for="address">Address</label>
                                        <input class="form-control py-4" name="address" type="text" placeholder="Enter address" required />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="small mb-1" for="phone">Phone</label>
                                        <input class="form-control py-4" name="phone" type="text" placeholder="Enter phone number" required />
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mt-4 mb-0">
                                <button class="btn btn-primary btn-block" type="submit">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
